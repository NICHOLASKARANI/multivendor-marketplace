<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@multivendor.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        // Create categories
        $categories = ['Electronics', 'Fashion', 'Home & Garden', 'Sports', 'Books', 'Toys'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat, 'slug' => Str::slug($cat)]);
        }
        
        // Create sample vendor
        $vendorUser = User::create([
            'name' => 'Sample Vendor',
            'email' => 'vendor@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
        ]);
        
        Vendor::create([
            'user_id' => $vendorUser->id,
            'store_name' => 'Sample Store',
            'store_slug' => 'sample-store',
            'store_description' => 'This is a sample store',
            'phone' => '1234567890',
            'address' => '123 Main St',
            'status' => 'active',
            'commission_rate' => 10.00,
        ]);
        
        // Create customer
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}