<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-indigo-800 text-white">
            <div class="p-4 text-xl font-bold">Vendor Panel</div>
            <nav class="mt-5">
                <a href="{{ route('vendor.dashboard') }}" class="block py-2 px-4 hover:bg-indigo-700">Dashboard</a>
                <a href="{{ route('vendor.products') }}" class="block py-2 px-4 hover:bg-indigo-700">Products</a>
                <a href="{{ route('vendor.orders') }}" class="block py-2 px-4 hover:bg-indigo-700">Orders</a>
                <a href="{{ route('vendor.wallet') }}" class="block py-2 px-4 hover:bg-indigo-700">Wallet</a>
                <a href="{{ route('vendor.reviews') }}" class="block py-2 px-4 hover:bg-indigo-700">Reviews</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-semibold">@yield('title')</h2>
                    <div class="flex items-center space-x-4">
                        <span>{{ Auth::user()->vendor->store_name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="p-8">
                @if(session()->has('message'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('message') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    @livewireScripts
</body>
</html>