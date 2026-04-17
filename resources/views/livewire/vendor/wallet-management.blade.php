<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-green-400 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="text-sm opacity-90">Current Balance</div>
            <div class="text-3xl font-bold mt-2">${{ number_format($vendor->current_balance, 2) }}</div>
        </div>
        
        <div class="bg-gradient-to-r from-blue-400 to-blue-600 rounded-lg shadow p-6 text-white">
            <div class="text-sm opacity-90">Total Earnings</div>
            <div class="text-3xl font-bold mt-2">${{ number_format($vendor->total_earnings, 2) }}</div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-400 to-purple-600 rounded-lg shadow p-6 text-white">
            <div class="text-sm opacity-90">Total Withdrawn</div>
            <div class="text-3xl font-bold mt-2">${{ number_format($vendor->wallet->total_withdrawn ?? 0, 2) }}</div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Request Payout -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Request Payout</h3>
            
            @if(session()->has('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif
            
            <form wire:submit.prevent="requestPayout">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Amount ($)</label>
                        <input type="number" step="0.01" wire:model="amount" 
                               class="w-full border rounded px-3 py-2" 
                               placeholder="Minimum $10">
                        @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Payment Method</label>
                        <select wire:model="payment_method" class="w-full border rounded px-3 py-2">
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="paypal">PayPal</option>
                        </select>
                    </div>
                    
                    @if($payment_method === 'bank_transfer')
                        <div>
                            <label class="block text-sm font-medium mb-1">Bank Name</label>
                            <input type="text" wire:model="bank_name" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Account Name</label>
                            <input type="text" wire:model="account_name" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Account Number</label>
                            <input type="text" wire:model="account_number" class="w-full border rounded px-3 py-2">
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium mb-1">PayPal Email</label>
                            <input type="email" wire:model="paypal_email" class="w-full border rounded px-3 py-2">
                        </div>
                    @endif
                    
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Request Payout
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
            <div class="space-y-3">
                @forelse($transactions as $transaction)
                <div class="border-b pb-3">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-medium">{{ ucfirst($transaction->transaction_type) }}</p>
                            <p class="text-sm text-gray-600">{{ $transaction->description }}</p>
                            <p class="text-xs text-gray-400">{{ $transaction->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold {{ $transaction->type === 'credit' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type === 'credit' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $transaction->status }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No transactions yet</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Payout History -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Payout History</h3>
        <table class="min-w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Date</th>
                    <th class="text-left py-2">Amount</th>
                    <th class="text-left py-2">Method</th>
                    <th class="text-left py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payouts as $payout)
                <tr class="border-b">
                    <td class="py-2">{{ $payout->created_at->format('M d, Y') }}</td>
                    <td class="py-2">${{ number_format($payout->amount, 2) }}</td>
                    <td class="py-2">{{ ucfirst(str_replace('_', ' ', $payout->payment_method)) }}</td>
                    <td class="py-2">
                        <span class="px-2 py-1 text-xs rounded 
                            {{ $payout->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($payout->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($payout->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>