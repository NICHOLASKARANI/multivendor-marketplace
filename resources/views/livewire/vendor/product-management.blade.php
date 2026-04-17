<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Product Management</h2>
        @if(!$showForm)
        <button wire:click="create" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Add New Product
        </button>
        @endif
    </div>
    
    @if($showForm)
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-xl font-semibold mb-4">{{ $editingId ? 'Edit' : 'Add' }} Product</h3>
        <form wire:submit.prevent="save">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Product Name</label>
                    <input type="text" wire:model="name" class="w-full border rounded px-3 py-2">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Category</label>
                    <select wire:model="category_id" class="w-full border rounded px-3 py-2">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Price ($)</label>
                    <input type="number" step="0.01" wire:model="price" class="w-full border rounded px-3 py-2">
                    @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Compare Price ($)</label>
                    <input type="number" step="0.01" wire:model="compare_price" class="w-full border rounded px-3 py-2">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Stock Quantity</label>
                    <input type="number" wire:model="stock_quantity" class="w-full border rounded px-3 py-2">
                    @error('stock_quantity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">SKU</label>
                    <input type="text" wire:model="sku" class="w-full border rounded px-3 py-2">
                    @error('sku') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <select wire:model="status" class="w-full border rounded px-3 py-2">
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Short Description</label>
                    <textarea wire:model="short_description" rows="2" class="w-full border rounded px-3 py-2"></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Full Description</label>
                    <textarea wire:model="description" rows="5" class="w-full border rounded px-3 py-2"></textarea>
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Product Images</label>
                    <input type="file" wire:model="images" multiple accept="image/*" class="w-full border rounded px-3 py-2">
                    @error('images.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    
                    @if($existingImages)
                    <div class="grid grid-cols-4 gap-2 mt-2">
                        @foreach($existingImages as $image)
                        <img src="{{ Storage::url($image) }}" class="w-20 h-20 object-cover rounded">
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 flex justify-end space-x-2">
                <button type="button" wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Save Product</button>
            </div>
        </form>
    </div>
    @endif
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($products as $product)
                <tr>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $product->name }}</div>
                        <div class="text-sm text-gray-500">SKU: {{ $product->sku }}</div>
                    </td>
                    <td class="px-6 py-4">${{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4">{{ $product->stock_quantity }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($product->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        <button wire:click="edit({{ $product->id }})" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                        <button wire:click="delete({{ $product->id }})" wire:confirm="Are you sure?" class="text-red-600 hover:text-red-900">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $products->links() }}
        </div>
    </div>
</div>