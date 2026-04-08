<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
// We no longer strictly need the Storage facade, but we'll keep the File facade as an alternative
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File; // Use for directory creation

class ProductController extends Controller
{
    // Helper function for consistent JSON response
    public function jsonResponse($status, $message, $product = null)
    {
        // Set the HTTP status code to match 'status' field
        return response()->json([
            'status' => $status,
            'message' => $message,
            'product' => $product
        ], $status);
    }

    public function getProductAll()
    {
        $products = Product::query()->orderBy('id', 'DESC')->get();
        return $this->jsonResponse(200, "Get Product Success", $products);
    }

    public function AddProduct(Request $request)
    {
        $input = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imagePaths = [];
        // **NEW**: Define the target directory inside public
        $uploadDir = public_path('upload');

        if ($request->hasFile('image')) {
            // **NEW**: Ensure the directory exists
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0777, true, true);
            }

            foreach ($request->file('image') as $file) {
                // Generate a unique filename to prevent conflicts
                $filename = time() . '_' . $file->getClientOriginalName();

                // **CHANGE**: Use move() to put the file directly into the public/upload directory
                $file->move($uploadDir, $filename);

                // **CHANGE**: Store the public URL path
                // The stored path will be like: /upload/1763019796_Macbook Air.jpg
                $imagePaths[] = '/upload/' . $filename;
            }
        }

        $input['image'] = $imagePaths;

        try {
            $product = Product::create($input);
            return $this->jsonResponse(201, 'Add Product Success', $product);
        } catch (\Exception $e) {
            // Handle unexpected database errors
            return $this->jsonResponse(500, 'Failed to create product.', ['error' => $e->getMessage()]);
        }
    }

    public function Updateproduct(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->jsonResponse(404, "Product Not Found");
        }

        $input = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'category' => 'required|string|max:255',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imagePaths = $product->image ?? []; // Get current images (auto-converted to array by Model Cast)
        // **NEW**: Define the target directory inside public
        $uploadDir = public_path('upload');

        if ($request->hasFile('image')) {
            // **NEW**: Clear old images (you might want a more sophisticated delete/update logic)
            // If you want to delete the *actual files*, you would need to iterate through $product->image
            // and use File::delete(public_path($path)) before clearing $imagePaths.

            $imagePaths = [];

             // **NEW**: Ensure the directory exists
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0777, true, true);
            }

            foreach ($request->file('image') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();

                // **CHANGE**: Use move() to put the file directly into the public/upload directory
                $file->move($uploadDir, $filename);

                // **CHANGE**: Store the public URL path
                $imagePaths[] = '/upload/' . $filename;
            }
        }

        $product->fill($input); // Fill all validated fields
        $product->image = $imagePaths;

        $product->save();

        return $this->jsonResponse(200, 'Update Product Success', $product);
    }

    // ... (rest of the methods remain the same)

    public function Deleteproduct($id)
    {
        // NOTE: This logic does NOT delete the actual image files.
        // To do that, you would need to retrieve the product first,
        // iterate over its 'image' paths, and use File::delete(public_path($path)).
        $deleteCount = Product::destroy($id);

        if ($deleteCount > 0) {
            return $this->jsonResponse(200, "Delete Product Success");
        } else {
            return $this->jsonResponse(404, "Product Not Found/Delete Failed");
        }
    }

    public function Searchproduct($name)
    {
        $result = Product::query()->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($name) . '%'])->get();

        if ($result->count() > 0) {
            return $this->jsonResponse(200, "Search Product Success", $result);
        } else {
            return $this->jsonResponse(404, "Product Not Found", []);
        }
    }

    public function Detailproduct($id)
    {
        try {
            $result = Product::findOrFail($id);
            return $this->jsonResponse(200, "Detail Product Success", $result);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->jsonResponse(404, "Product Not Found");
        }
    }
}
