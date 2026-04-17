<?php

namespace App\Http\Livewire\Vendor;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Vendor;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class VendorDashboard extends Component
{
    public $vendor;
    public $stats = [];
    public $recentOrders = [];
    public $chartData = [];

    public function mount()
    {
        $this->vendor = Auth::user()->vendor;
        $this->loadStats();
        $this->loadRecentOrders();
        $this->loadChartData();
    }

    public function loadStats()
    {
        $this->stats = [
            'total_products' => Product::where('vendor_id', $this->vendor->id)->count(),
            'total_orders' => OrderItem::where('vendor_id', $this->vendor->id)->count(),
            'total_sales' => OrderItem::where('vendor_id', $this->vendor->id)
                ->whereHas('order', function($q) {
                    $q->where('status', 'delivered');
                })->sum('vendor_earnings'),
            'pending_orders' => OrderItem::where('vendor_id', $this->vendor->id)
                ->where('status', 'pending')->count(),
            'current_balance' => $this->vendor->current_balance,
        ];
    }

    public function loadRecentOrders()
    {
        $this->recentOrders = OrderItem::where('vendor_id', $this->vendor->id)
            ->with(['order', 'product'])
            ->latest()
            ->limit(10)
            ->get();
    }

    public function loadChartData()
    {
        $sales = OrderItem::where('vendor_id', $this->vendor->id)
            ->whereHas('order', function($q) {
                $q->where('status', 'delivered');
            })
            ->selectRaw('DATE(created_at) as date, SUM(vendor_earnings) as total')
            ->groupBy('date')
            ->limit(30)
            ->get();
            
        $this->chartData = [
            'labels' => $sales->pluck('date'),
            'values' => $sales->pluck('total')
        ];
    }

    public function render()
    {
        return view('livewire.vendor.vendor-dashboard')->layout('layouts.vendor');
    }
}