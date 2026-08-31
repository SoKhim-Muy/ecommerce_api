<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VendorResource;
use App\Models\Vendor;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VendorController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $vendors = Vendor::with('user')->paginate(12);

        return $this->successResponse(VendorResource::collection($vendors), 'Vendors retrieved successfully', [
            'total' => $vendors->total(),
        ]);
    }

    public function show(Vendor $vendor)
    {
        return $this->successResponse(new VendorResource($vendor->load('user')), 'Vendor retrieved successfully');
    }

    public function profile(Request $request)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return $this->errorResponse('Vendor profile not found', [], 404);
        }

        return $this->successResponse(new VendorResource($vendor), 'Vendor profile retrieved successfully');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string'],
            'phone' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'address' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $vendor = $user->vendor()->firstOrCreate(
            ['user_id' => $user->id],
            ['shop_name' => $validated['shop_name'], 'slug' => Str::slug($validated['shop_name'])]
        );

        $vendor->update([
            'shop_name' => $validated['shop_name'],
            'slug' => Str::slug($validated['shop_name']),
            'description' => $validated['description'] ?? $vendor->description,
            'logo' => $validated['logo'] ?? $vendor->logo,
            'phone' => $validated['phone'] ?? $vendor->phone,
            'email' => $validated['email'] ?? $user->email,
            'address' => $validated['address'] ?? $vendor->address,
            'status' => $validated['status'] ?? 'active',
        ]);

        return $this->successResponse(new VendorResource($vendor), 'Vendor profile updated successfully');
    }
}
