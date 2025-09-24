<?php

namespace Vendor\UserDiscounts\Events;
class DiscountRevoked { public function __construct(public User $user, public Discount $discount) {} }