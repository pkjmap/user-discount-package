<?php
namespace Vendor\UserDiscounts\Events;
class DiscountApplied { public function __construct(public User $user, public Discount $discount, public float $appliedPercentage) {} }