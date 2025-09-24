<?php
namespace Vendor\UserDiscounts\Services;
use Illuminate\Support\Facades\DB;
use Vendor\UserDiscounts\Events\DiscountApplied;

class DiscountService
{
    public function assign(User $user, Discount $discount)
    {
        $user->discounts()->syncWithoutDetaching([$discount->id]);
        event(new DiscountAssigned($user, $discount));
    }

    public function revoke(User $user, Discount $discount)
    {
        $user->discounts()->detach($discount->id);
        event(new DiscountRevoked($user, $discount));
    }

    public function eligibleFor(User $user)
    {
        return $user->discounts()->where('active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->get()
                    ->filter(fn($d) => $d->per_user_limit == 0 || $d->pivot->usage_count < $d->per_user_limit);
    }

    public function apply(User $user, float $amount)
    {
        return DB::transaction(function() use ($user, $amount) {
            $eligible = $this->eligibleFor($user)
                            ->sortByDesc('percentage'); // deterministic stacking

            $totalDiscount = 0;
            $max = config('discounts.max_total_percentage', 50);

            foreach ($eligible as $discount) {
                $applicable = min($discount->percentage, $max - $totalDiscount);

                if ($applicable <= 0) break;

                // Concurrency safe increment
                DB::table('user_discounts')
                    ->where('user_id', $user->id)
                    ->where('discount_id', $discount->id)
                    ->where('usage_count', '<', $discount->per_user_limit)
                    ->increment('usage_count');

                $totalDiscount += $applicable;

                DiscountAudit::create([
                    'user_id' => $user->id,
                    'discount_id' => $discount->id,
                    'applied_percentage' => $applicable,
                ]);

                event(new DiscountApplied($user, $discount, $applicable));
            }

            $round = config('discounts.rounding', 'floor');
            return match($round) {
                'ceil' => ceil($amount * (1 - $totalDiscount / 100)),
                'round' => round($amount * (1 - $totalDiscount / 100)),
                default => floor($amount * (1 - $totalDiscount / 100)),
            };
        });
    }
}
