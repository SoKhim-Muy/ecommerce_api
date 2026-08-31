<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Address;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use ApiResponse;

    public function profile(Request $request)
    {
        return $this->successResponse(new UserResource($request->user()), 'Customer profile retrieved successfully');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:users,email,'.$request->user()->id],
        ]);

        $request->user()->update($validated);

        return $this->successResponse(new UserResource($request->user()), 'Customer profile updated successfully');
    }

    public function addresses(Request $request)
    {
        $addresses = $request->user()->addresses()->latest()->get();

        return $this->successResponse($addresses, 'Addresses retrieved successfully');
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line1' => ['required', 'string'],
            'address_line2' => ['nullable', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:30'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $address = Address::create($validated);

        return $this->successResponse($address, 'Address created successfully', [], 201);
    }

    public function showAddress(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only access your own addresses', [], 403);
        }

        return $this->successResponse($address, 'Address retrieved successfully');
    }

    public function updateAddress(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only manage your own addresses', [], 403);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'string', 'max:30'],
            'address_line1' => ['sometimes', 'string'],
            'address_line2' => ['nullable', 'string'],
            'city' => ['sometimes', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['sometimes', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:30'],
        ]);

        $address->update($validated);

        return $this->successResponse($address, 'Address updated successfully');
    }

    public function destroyAddress(Request $request, Address $address)
    {
        if ($address->user_id !== $request->user()->id) {
            return $this->errorResponse('You can only delete your own addresses', [], 403);
        }

        $address->delete();

        return $this->successResponse([], 'Address deleted successfully', [], 204);
    }
}
