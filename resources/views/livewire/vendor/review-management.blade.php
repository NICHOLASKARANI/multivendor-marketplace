<div>
    <div class="mb-6 bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Customer Reviews</h2>
                <p class="text-gray-600 mt-1">Reviews for your products</p>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold text-indigo-600">{{ number_format($average_rating, 1) }}</div>
                <div class="text-yellow-400 text-xl">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($average_rating)) ★ @else ☆ @endif
                    @endfor
                </div>
                <div class="text-sm text-gray-500 mt-1">{{ $reviews->count() }} reviews</div>
            </div>
        </div>
    </div>
    
    <div class="space-y-4">
        @forelse($reviews as $review)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="font-semibold">{{ $review->user->name }}</span>
                        <span class="text-gray-400">•</span>
                        <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <div class="text-yellow-400 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating) ★ @else ☆ @endif
                        @endfor
                    </div>
                    
                    <p class="text-gray-700 mb-2">{{ $review->comment }}</p>
                    
                    <div class="text-sm text-indigo-600">
                        Product: {{ $review->product->name }}
                    </div>
                    
                    @if($review->images)
                    <div class="flex space-x-2 mt-3">
                        @foreach($review->images as $image)
                        <img src="{{ Storage::url($image) }}" class="w-16 h-16 object-cover rounded">
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <p class="text-gray-500">No reviews yet for your products</p>
        </div>
        @endforelse
    </div>
</div>