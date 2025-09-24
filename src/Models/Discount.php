<?php
namespace Vendor\UserDiscounts\Models;
use Illuminate\Database\Eloquent\Model;
class Discount extends Model
{
    protected $fillable = ['name', 'percentage', 'active', 'expires_at', 'per_user_limit'];

    public function users() {
        return $this->belongsToMany(User::class, 'user_discounts')
                    ->withPivot('usage_count')
                    ->withTimestamps();
    }

    public function isActive() {
        return $this->active && (! $this->expires_at || $this->expires_at->isFuture());
    }
}
