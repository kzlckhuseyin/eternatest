<?php

namespace App\Http\Controllers;

use App\Models\License;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function licensesByUser(string $userId): JsonResponse
    {
        $products = Product::whereHas('licenses', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();

        return response()->json($products);
    }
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
    public function store(Request $request, ?string $license_id = null, ?string $user_id = null)
    {
        if (is_null($license_id)) {
            $user_id = $request->input('user_id') ?? $user_id;
        }

        $license = License::find($license_id);

        if (!$license) {
            return response()->json(['message' => 'License not found'], 404);
        }

        $product = $license->product;
        if ($product) {
            $product->decrement('stock');
        }

        return response()->json([
            'message' => 'License purchased successfully',
            'license' => $license,
            'product_stock' => $product->stock ?? 0
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
