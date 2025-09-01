<?php

namespace App\Http\Controllers;

use App\Models\CartOperation;
use App\Http\Requests\StoreCartOperationRequest;
use App\Http\Requests\UpdateCartOperationRequest;

class CartOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCartOperationRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(CartOperation $cartOperation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CartOperation $cartOperation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCartOperationRequest $request, CartOperation $cartOperation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CartOperation $cartOperation)
    {
        //
    }
}
