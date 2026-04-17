@extends('layouts.app')

@section('title', 'Become a Vendor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold mb-6">Become a Vendor</h2>
        
        <form method="POST" action="{{ route('vendor.register.submit') }}">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Store Name</label>
                    <input type="text" name="store_name" value="{{ old('store_name') }}" 
                           class="w-full border rounded px-3 py-2" required>
                    @error('store_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Store Description</label>
                    <textarea name="store_description" rows="4" 
                              class="w-full border rounded px-3 py-2">{{ old('store_description') }}</textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" 
                           class="w-full border rounded px-3 py-2" required>
                    @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <textarea name="address" rows="3" 
                              class="w-full border rounded px-3 py-2" required>{{ old('address') }}</textarea>
                    @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="bg-blue-50 border border-blue-200 rounded p-4">
                    <p class="text-sm text-blue-800">
                        <strong>Important:</strong> Your application will be reviewed by our admin team. 
                        You'll receive an email once your store is approved.
                    </p>
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                    Submit Application
                </button>
            </div>
        </form>
    </div>
</div>
@endsection