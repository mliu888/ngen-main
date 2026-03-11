<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CustomerResource;
use App\Http\Resources\Api\VehicleResource;
use App\Http\Resources\Api\InvoiceResource;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Get customer profile (current authenticated customer)
     */
    public function profile(Request $request)
    {
        $customer = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'customer' => new CustomerResource($customer),
                'stats' => [
                    'total_spent' => (float) $customer->getTotalSpent(),
                    'visit_count' => $customer->getVisitCount(),
                    'last_visit' => $customer->getLastVisitDate()?->toIso8601String(),
                ],
            ],
        ]);
    }

    /**
     * Update customer profile
     */
    public function updateProfile(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'preferred_contact_method' => 'nullable|in:phone,mobile,email',
            'marketing_consent' => 'nullable|boolean',
        ]);

        $customer->update($request->only([
            'first_name',
            'last_name',
            'phone',
            'mobile',
            'address',
            'city',
            'state',
            'zip_code',
            'preferred_contact_method',
            'marketing_consent',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => [
                'customer' => new CustomerResource($customer->fresh()),
            ],
        ]);
    }

    /**
     * Get customer vehicles
     */
    public function vehicles(Request $request)
    {
        $customer = $request->user();
        $vehicles = $customer->vehicles()->with('photos')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'vehicles' => VehicleResource::collection($vehicles),
            ],
        ]);
    }

    /**
     * Get customer invoices
     */
    public function invoices(Request $request)
    {
        $customer = $request->user();
        $invoices = $customer->invoices()
            ->with(['vehicle'])
            ->orderBy('invoice_date', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'invoices' => InvoiceResource::collection($invoices),
            ],
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $customer = $request->user();

        if (!Hash::check($request->current_password, $customer->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect',
            ], 400);
        }

        $customer->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully',
        ]);
    }
}
