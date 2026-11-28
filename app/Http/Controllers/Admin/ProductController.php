<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\PlanLimitService;

class ProductController extends Controller
{
    private function restaurant()
    {
        return Restaurant::firstOrFail();
    }

    public function index()
    {
        $restaurant = $this->restaurant();

        $products = Product::with('category')
            ->where('restaurant_id', $restaurant->id)
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact(
            'products',
            'restaurant'
        ));
    }

    public function create()
    {
        $categories = Category::where(
            'restaurant_id',
            $this->restaurant()->id
        )->where('status', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $restaurant = $this->restaurant();
    app(PlanLimitService::class)->check($restaurant, 'products');

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('restaurant_id', $restaurant->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'food_type' => ['required', Rule::in(['veg', 'non_veg'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ]);

        $validated['restaurant_id'] = $restaurant->id;
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(6);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        $categories = Category::where(
            'restaurant_id',
            $product->restaurant_id
        )->orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('restaurant_id', $product->restaurant_id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'food_type' => ['required', Rule::in(['veg', 'non_veg'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name'])
            . '-' . Str::random(6);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function authorizeProduct(Product $product): void
    {
        abort_unless(
            $product->restaurant_id === $this->restaurant()->id,
            404
        );
    }
}
