<?php
namespace Vendor\UserDiscounts\Events;
class DiscountAssigned { 
    public function __construct(public User $user, public Discount $discount) {} 
}