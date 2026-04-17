<div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-gray-500 text-sm">Total Products</div>
            <div class="text-3xl font-bold">{{ $stats['total_products'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-gray-500 text-sm">Total Orders</div>
            <div class="text-3xl font-bold">{{ $stats['total_orders'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-gray-500 text-sm">Total Sales</div>
            <div class="text-3xl font-bold">${{ number_format($stats['total_sales'], 2) }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-gray-500 text-sm">Pending Orders</div>
            <div class="text-3xl font-bold">{{ $stats['pending_orders'] }}</div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-gray-500 text-sm">Current Balance</div>
            <div class="text-3xl font-bold">${{ number_format($stats['current_balance'], 2) }}</div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
            <div class="space-y-3">
                @foreach($recentOrders as $order)
                <div class="border-b pb-3">
                    <div class="flex justify-between">
                        <div>
                            <p class="font-medium">Order #{{ $order->order->order_number }}</p>
                            <p class="text-sm text-gray-600">{{ $order->product->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">${{ number_format($order->vendor_earnings, 2) }}</p>
                            <p class="text-sm text-gray-600">{{ $order->status }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Sales Chart</h3>
            <canvas id="salesChart" class="w-full h-64"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Sales ($)',
                data: @json($chartData['values']),
                borderColor: 'rgb(99, 102, 241)',
                tension: 0.1
            }]
        }
    });
</script>
@endpush