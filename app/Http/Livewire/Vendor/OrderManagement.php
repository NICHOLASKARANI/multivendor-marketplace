<?php

namespace App\Http\Livewire\Vendor;

use App\Models\OrderItem;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class OrderManagement extends Component
{
    use WithPagination;

    public $status = '';
    public $search = '';

    protected $queryString = ['status', 'search'];

    public function updateStatus($orderItemId, $status)
    {
        $orderItem = OrderItem::where('vendor_id', Auth::user()->vendor->id)
            ->findOrFail($orderItemId);
        
        $orderItem->update(['status' => $status]);
        
        // Update main order status if all items are delivered
        if ($status === 'delivered') {
            $this->checkOrderCompletion($orderItem->order_id);
        }
        
        session()->flash('message', 'Order status updated successfully!');
    }

    private function checkOrderCompletion($orderId)
    {
        $orderItems = OrderItem::where('order_id', $orderId)->get();
        $allDelivered = $orderItems->every(fn($item) => $item->status === 'delivered');
        
        if ($allDelivered) {
            \App\Models\Order::find($orderId)->update(['status' => 'delivered']);
        }
    }

    public function render()
    {
        $orders = OrderItem::where('vendor_id', Auth::user()->vendor->id)
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->search, fn($q) => $q->whereHas('order', fn($q2) => 
                $q2->where('order_number', 'like', "%{$this->search}%")
            ))
            ->with(['order', 'product'])
            ->latest()
            ->paginate(15);

        return view('livewire.vendor.order-management', [
            'orders' => $orders,
            'statuses' => ['pending', 'processing', 'shipped', 'delivered', 'cancelled']
        ])->layout('layouts.vendor');
    }
}