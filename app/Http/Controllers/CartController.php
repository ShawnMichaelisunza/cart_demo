<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Http\Controllers\Controller;
use App\Models\Request as ModelsRequest;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $decrypt = decrypt($id);
        $request = ModelsRequest::findOrFail($decrypt);
        $carts = Cart::where('request_id', $request->id)->get();

        return view('cart.cart', ['carts' => $carts, 'request' => $request]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $decrypt = decrypt($id);
        $modelRequest = ModelsRequest::find($decrypt);

        $storeCart = Cart::create([
            'item_id' => $request->item_id,
            'request_id' => $modelRequest->id,
            'qty' => $request->qty
        ]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
