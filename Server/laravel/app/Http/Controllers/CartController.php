<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart as CartProduct;
class CartController extends Controller
{
        function addToCart(Request $request){
        CartProduct::updateOrCreate(
            [
                'user_id' => 1,
                'product_id' => $request->productID
            ],
            [
                'quantity' => $request->quantity
            ]
        );

        return response()->json(['message' => 'Product added to cart successfully'], 201);
    }

    function deleteCartProduct($id){
        CartProduct::destroy($id);
        return response()->json(['message' => 'Cart product deleted successfully'], 200);
    }

    function getCartProducts()
    {
        $cartProducts = CartProduct::where('user_id', 1)->with('product')->get();
    return response()->json($cartProducts);
    }

    function updateCartProduct()
    {
        $cartId = request()->input('cartId');
        $quantity = request()->input('quantity');

        $cartProduct = CartProduct::find($cartId);
        if ($cartProduct) {
            $cartProduct->quantity = $quantity;
            $cartProduct->save();

            return response()->json(['message' => 'Cart product quantity updated successfully'], 200);
        } else {
            return response()->json(['message' => 'Cart product not found'], 404);
        }
    }
}
