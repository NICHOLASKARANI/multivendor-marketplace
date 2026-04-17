<?php

namespace App\Http\Livewire\Vendor;

use App\Models\Payout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class WalletManagement extends Component
{
    public $amount;
    public $payment_method = 'bank_transfer';
    public $bank_name;
    public $account_name;
    public $account_number;
    public $paypal_email;

    protected $rules = [
        'amount' => 'required|numeric|min:10',
        'payment_method' => 'required|in:bank_transfer,paypal',
    ];

    public function requestPayout()
    {
        $this->validate();
        
        $vendor = Auth::user()->vendor;
        
        if ($vendor->current_balance < $this->amount) {
            session()->flash('error', 'Insufficient balance!');
            return;
        }
        
        $paymentDetails = [];
        if ($this->payment_method === 'bank_transfer') {
            $paymentDetails = [
                'bank_name' => $this->bank_name,
                'account_name' => $this->account_name,
                'account_number' => $this->account_number,
            ];
        } else {
            $paymentDetails = ['paypal_email' => $this->paypal_email];
        }
        
        Payout::create([
            'vendor_id' => $vendor->id,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'payment_details' => $paymentDetails,
            'status' => 'pending',
        ]);
        
        // Deduct from current balance
        $vendor->decrement('current_balance', $this->amount);
        
        session()->flash('message', 'Payout request submitted successfully!');
        $this->reset(['amount', 'bank_name', 'account_name', 'account_number', 'paypal_email']);
    }

    public function render()
    {
        $vendor = Auth::user()->vendor;
        
        $transactions = $vendor->wallet->transactions()->latest()->limit(20)->get();
        $payouts = Payout::where('vendor_id', $vendor->id)->latest()->get();
        
        return view('livewire.vendor.wallet-management', [
            'vendor' => $vendor,
            'transactions' => $transactions,
            'payouts' => $payouts,
        ])->layout('layouts.vendor');
    }
}