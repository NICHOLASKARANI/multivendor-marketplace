<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id', 'balance', 'pending_balance', 'total_withdrawn'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'total_withdrawn' => 'decimal:2',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function addBalance($amount, $type, $description = null)
    {
        $this->balance += $amount;
        $this->save();

        return $this->transactions()->create([
            'amount' => $amount,
            'type' => 'credit',
            'transaction_type' => $type,
            'status' => 'completed',
            'description' => $description,
            'reference' => uniqid('txn_'),
        ]);
    }

    public function deductBalance($amount, $type, $description = null)
    {
        if ($this->balance < $amount) {
            throw new \Exception('Insufficient balance');
        }

        $this->balance -= $amount;
        $this->save();

        return $this->transactions()->create([
            'amount' => $amount,
            'type' => 'debit',
            'transaction_type' => $type,
            'status' => 'completed',
            'description' => $description,
            'reference' => uniqid('txn_'),
        ]);
    }
}