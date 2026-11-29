<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/** Customers see only their own orders (404 for others, to avoid probing). */
class OrderPolicy
{
    public function view(User $user, Order $order): Response
    {
        return $user->isAdmin() || $order->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }

    public function pay(User $user, Order $order): Response
    {
        return $order->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}
