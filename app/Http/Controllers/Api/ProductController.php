<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @tags Products
 */
class ProductController extends Controller
{
    /**
     * List all products.
     *
     * Returns a paginated list of all active products.
     *
     * @operationId listProducts
     * @queryParam search string Search by name or description. Example: laptop
     * @queryParam category string Filter by category. Example: electronics
     * @queryParam per_page integer Number of items per page (default: 15). Example: 10
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->when(
                $request->search,
                fn($q, $search) =>
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            )
            ->when(
                $request->category,
                fn($q, $category) =>
                $q->where('category', $category)
            )
            ->orderByDesc('created_at')
            ->paginate($request->per_page ?? 15);

        return ProductResource::collection($products);
    }

    /**
     * Create a new product.
     *
     * Stores a new product and returns it.
     *
     * @operationId createProduct
     * @response 201 scenario="Created" { "data": { "id": 1, "name": "Laptop Pro", "price": 15000000 } }
     * @response 422 scenario="Validation error"
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201)
            ->getData(true);
    }

    /**
     * Show a product.
     *
     * Returns the detail of a single product by its ID.
     *
     * @operationId getProduct
     * @response 404 scenario="Not found" { "message": "Product not found." }
     */
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product);
    }

    /**
     * Update a product.
     *
     * Updates an existing product. All fields are optional on PATCH.
     *
     * @operationId updateProduct
     * @response 200 scenario="Updated"
     * @response 404 scenario="Not found"
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return new ProductResource($product->fresh());
    }

    /**
     * Delete a product.
     *
     * Soft-deletes a product by its ID.
     *
     * @operationId deleteProduct
     * @response 200 scenario="Deleted" { "message": "Product deleted successfully." }
     * @response 404 scenario="Not found"
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}
