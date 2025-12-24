<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Admin override
     * If admin → allow everything
     */
    public function before(User $user)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    /**
     * User can view any product
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * User can view a single product
     */
    public function view(User $user, Product $product)
    {
        return true;
    }

    /**
     * User can create product
     */
    public function create(User $user)
    {
        return true;
    }
     /**
     * Update product (owner only)
     */
    public function update(User $user, Product $product)
    {
        return $user->id === $product->created_by;
    }

    /**
     * Delete product (owner only)
     */
    public function delete(User $user, Product $product)
    {
        return $user->id === $product->created_by;
    }
   
}
