<?php

namespace App\Http\Livewire\Vendor;

use App\Models\Review;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ReviewManagement extends Component
{
    public $reviews;
    public $average_rating = 0;

    public function mount()
    {
        $this->loadReviews();
    }

    public function loadReviews()
    {
        $productIds = Auth::user()->vendor->products->pluck('id');
        
        $this->reviews = Review::whereIn('product_id', $productIds)
            ->where('status', 'approved')
            ->with(['user', 'product'])
            ->latest()
            ->get();
        
        $this->average_rating = Review::whereIn('product_id', $productIds)
            ->where('status', 'approved')
            ->avg('rating') ?? 0;
    }

    public function render()
    {
        return view('livewire.vendor.review-management', [
            'reviews' => $this->reviews,
            'average_rating' => $this->average_rating,
        ])->layout('layouts.vendor');
    }
}