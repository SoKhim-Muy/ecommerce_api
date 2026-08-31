<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Vendor;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Product::with(['category', 'vendor']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('description', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('featured')) {
            $query->where('featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'latest') {
                $query->latest();
            } elseif ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } else {
                $query->orderBy($request->sort, 'asc');
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate($request->get('per_page', 12));

        return $this->successResponse(ProductResource::collection($products), 'Products retrieved successfully', [
            'total' => $products->total(),
        ]);
    }

    public function show(Product $product)
    {
        return $this->successResponse(new ProductResource($product->load(['category', 'vendor', 'images'])), 'Product retrieved successfully');
    }

    public function store(StoreProductRequest $request)
    {
        $user = $request->user();
        $vendor = $user->vendor ?? Vendor::query()->where('user_id', $user->id)->first();

        if (! $vendor && $user->role !== 'admin') {
            return $this->errorResponse('Only vendors can create products', [], 403);
        }

        $data = $request->validated();
        $data['vendor_id'] = $vendor?->id ?? $user->id;
        $data['slug'] = Str::slug($data['name']);
        $data['featured'] = $request->boolean('featured', false);

        $product = Product::create($data);

        InventoryTransaction::create([
            'product_id' => $product->id,
            'type' => 'stock_in',
            'quantity' => $product->stock,
            'reference' => 'initial-stock',
            'notes' => 'Initial inventory',
        ]);

        return $this->successResponse(new ProductResource($product), 'Product created successfully', [], 201);
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $product->vendor_id !== optional($user->vendor)->id) {
            return $this->errorResponse('You can only manage your own products', [], 403);
        }

        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['featured'] = $request->boolean('featured', $product->featured);
        $product->update($data);

        return $this->successResponse(new ProductResource($product), 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $product->vendor_id !== optional($user->vendor)->id) {
            return $this->errorResponse('You can only delete your own products', [], 403);
        }

        $product->delete();

        return $this->successResponse([], 'Product deleted successfully', [], 204);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function related(Product $product)
    {
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return $this->successResponse(ProductResource::collection($related), 'Related products retrieved successfully');
    }

    public function inventory(Request $request)
    {
        $vendorId = $request->user()->vendor?->id;
        $products = Product::where('vendor_id', $vendorId)->get();

        return $this->successResponse($products, 'Inventory retrieved successfully');
    }

    public function inventoryTransactions(Request $request)
    {
        $vendorId = $request->user()->vendor?->id;
        $items = InventoryTransaction::whereHas('product', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->with('product')->latest()->get();

        return $this->successResponse($items, 'Inventory transactions retrieved successfully');
    }

    public function storeImage(Request $request, Product $product)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $product->vendor_id !== optional($user->vendor)->id) {
            return $this->errorResponse('You can only manage your own product images', [], 403);
        }

        $validated = $request->validate([
            'image' => ['required', 'string'],
        ]);

        $image = ProductImage::create([
            'product_id' => $product->id,
            'image' => $validated['image'],
        ]);

        return $this->successResponse($image, 'Product image added successfully', [], 201);
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $product->vendor_id !== optional($user->vendor)->id) {
            return $this->errorResponse('You can only manage your own product images', [], 403);
        }

        $image->delete();

        return $this->successResponse([], 'Product image deleted successfully', [], 204);
    }
}
