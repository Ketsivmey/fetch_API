<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // ប្រើសម្រាប់ Debugging

class OrderController extends Controller
{
    /**
     * គ្រប់គ្រងការបង្កើត Order ថ្មីតាមរយៈ API request (POST /api/orders)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Validation: កែតម្រូវ 'cart.*.product_id' ទៅជា 'cart.*.id'
        // ដើម្បីឱ្យត្រូវតាម JSON Payload របស់អ្នក។
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'cart' => 'required|array|min:1',

            // ប្រើ 'id' ព្រោះអ្នកផ្ញើ 'id' ក្នុង Postman
            'cart.*.id' => 'required|integer|exists:products,id',

            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric|min:0',
        ]);

        // សម្រាប់ Debugging (នឹងសរសេរទៅកាន់ laravel.log)
        Log::info('Validated order data received:', $data);

        try {
            // 2. Creating the Order: បង្កើត Order ក្នុងតារាង 'orders'
            $order = Order::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                // Assuming 'cart' field in the database is a JSON column
                'cart' => $data['cart'],
            ]);

            // 3. Response: ត្រឡប់ការឆ្លើយតបជា JSON ជាមួយនឹង Status Code 201 (Created)
            return response()->json([
                'message' => 'Order created successfully!',
                'order' => $order
            ], 201);

        } catch (\Exception $e) {
            // 4. Error Handling: ចាប់យកកំហុសក្នុងការរក្សាទុកទិន្នន័យ
            Log::error('Order creation failed:', ['error' => $e->getMessage(), 'data' => $data]);

            return response()->json([
                'message' => 'Failed to create order.',
                'error' => $e->getMessage()
            ], 500); // ប្រើ 500 Internal Server Error
        }
    }
}
