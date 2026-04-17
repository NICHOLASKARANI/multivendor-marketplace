<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VendorController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'store_name' => 'required|unique:vendors|max:255',
            'store_description' => 'nullable|string',
            'phone' => 'required|string',
            'address' => 'required|string',
        ]);
        
        $user = Auth::user();
        
        $vendor = Vendor::create([
            'user_id' => $user->id,
            'store_name' => $request->store_name,
            'store_slug' => Str::slug($request->store_name),
            'store_description' => $request->store_description,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'pending',
            'commission_rate' => 10.00,
        ]);
        
        $user->update(['role' => 'vendor']);
        
        return redirect()->route('vendor.dashboard')
            ->with('message', 'Your vendor application has been submitted for review!');
    }
}