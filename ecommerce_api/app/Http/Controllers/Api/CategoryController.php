<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sort')) {
            $direction = $request->get('direction', 'asc');
            $query->orderBy($request->sort, $direction);
        } else {
            $query->latest();
        }

        $categories = $query->paginate($request->get('per_page', 12));

        return $this->successResponse(CategoryResource::collection($categories), 'Categories retrieved successfully', [
            'total' => $categories->total(),
            'current_page' => $categories->currentPage(),
        ]);
    }

    public function show(Category $category)
    {
        return $this->successResponse(new CategoryResource($category), 'Category retrieved successfully');
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        $category = Category::create($data);

        return $this->successResponse(new CategoryResource($category), 'Category created successfully', [], 201);
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $category->update($data);

        return $this->successResponse(new CategoryResource($category), 'Category updated successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return $this->successResponse([], 'Category deleted successfully', [], 204);
    }

    public function products(Category $category)
    {
        $products = $category->products()->paginate(12);

        return $this->successResponse($products, 'Category products retrieved successfully');
    }
}
