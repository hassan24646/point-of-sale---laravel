<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class Cart
{
    /**
     * Add a product to the cart.
     *
     * @param int $productId  
     * @param int $quantity
     */
    public static function add($productId, $quantity = 1)
    {
        $cart = Session::get('cart', []);
        $store = Product::findOrFail($productId);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product' => $store,
                'quantity' => $quantity
            ];
        }

        Session::put('cart', $cart);
    }

    /**
     * Remove a product from the cart.
     *
     * @param int $productId
     */
    public static function remove($productId)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
    }

    /**
     * Update the quantity of a product in the cart.
     *
     * @param int $productId
     * @param int $quantity
     */
    public static function updateQuantity($productId, $quantity)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put('cart' , $cart);
        }
    }

    /**
     * Get all items in the cart.
     *
     * @return array
     */
    public static function getItems()
    {
        return Session::get('cart', []);
    }

    /**
     * Get the total quantity of items in the cart.
     *
     * @return int
     */
    public static function getTotalQuantity()
    {
        $cart = Session::get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }

    /**
     * Get the total price of items in the cart.
     *
     * @return float
     */
    public static function getTotalPrice()
    {
        $cart = Session::get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['product']->price * $item['quantity'];
        }

        return $total;
    }

    /**
     * Clear the cart.
     */
    public static function clear()
    {
        Session::forget('cart');
    }

    public static function Shipping(){
        if(Session::has('cart') && !empty(Session::get('cart'))){
            return 500;
        }
        else {
            return 0;
        }
    }

}
