<?php

namespace App\Http\Livewire\Vendor;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductManagement extends Component
{
    use WithFileUploads;

    public $products = [];
    public $showForm = false;
    public $editingId = null;
    
    // Form fields
    public $name, $short_description, $description, $price, $compare_price;
    public $stock_quantity, $sku, $category_id, $status = 'draft';
    public $images = [];
    public $existingImages = [];
    
    protected $rules = [
        'name' => 'required|min:3|max:255',
        'category_id' => 'required|exists:categories,id',
        'price' => 'required|numeric|min:0',
        'compare_price' => 'nullable|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
        'sku' => 'required|unique:products,sku',
        'description' => 'required|min:20',
        'images.*' => 'image|max:2048',
    ];

    public function mount()
    {
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $this->products = Product::where('vendor_id', Auth::user()->vendor->id)
            ->latest()
            ->paginate(10);
    }

    public function create()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editingId = null;
    }

    public function edit($id)
    {
        $product = Product::where('vendor_id', Auth::user()->vendor->id)->findOrFail($id);
        $this->editingId = $id;
        $this->name = $product->name;
        $this->short_description = $product->short_description;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->compare_price = $product->compare_price;
        $this->stock_quantity = $product->stock_quantity;
        $this->sku = $product->sku;
        $this->category_id = $product->category_id;
        $this->status = $product->status;
        $this->existingImages = $product->images ?? [];
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();
        
        $imagePaths = $this->existingImages;
        foreach ($this->images as $image) {
            $path = $image->store('products', 'public');
            $imagePaths[] = $path;
        }
        
        $data = [
            'vendor_id' => Auth::user()->vendor->id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'short_description' => $this->short_description,
            'description' => $this->description,
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'stock_quantity' => $this->stock_quantity,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'status' => $this->status,
            'images' => $imagePaths,
        ];
        
        if ($this->editingId) {
            Product::find($this->editingId)->update($data);
            session()->flash('message', 'Product updated successfully!');
        } else {
            Product::create($data);
            session()->flash('message', 'Product created successfully!');
        }
        
        $this->resetForm();
        $this->loadProducts();
    }

    public function delete($id)
    {
        Product::where('vendor_id', Auth::user()->vendor->id)->findOrFail($id)->delete();
        $this->loadProducts();
        session()->flash('message', 'Product deleted successfully!');
    }

    public function resetForm()
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->short_description = '';
        $this->description = '';
        $this->price = '';
        $this->compare_price = '';
        $this->stock_quantity = '';
        $this->sku = '';
        $this->category_id = '';
        $this->status = 'draft';
        $this->images = [];
        $this->existingImages = [];
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.vendor.product-management', [
            'categories' => $categories
        ])->layout('layouts.vendor');
    }
}