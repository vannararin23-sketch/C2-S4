<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class ProductController extends Controller
{
    // API Client
    private function apiClient(): PendingRequest
    {
        $baseUrl = rtrim((string) config('services.book_api.base_url'), '/');
        $token = config('services.book_api.token');

        $client = Http::baseUrl($baseUrl)
            ->acceptJson()
            ->timeout(15);

        if (!empty($token)) {
            $client = $client->withToken($token);
        }

        return $client;
    }

    // Home Page
    public function home()
    {
        $featuredProducts = [];
        $apiError = null;

        try {
            $response = $this->apiClient()->get('/products', [
                'limit' => 4,
                'per_page' => 4,
            ]);

            if ($response->successful()) {
                $payload = $response->json();
                $items = data_get(
                    $payload,
                    'data',
                    is_array($payload) ? $payload : []
                );

                $featuredProducts = array_slice(
                    is_array($items) ? $items : [],
                    0,
                    4
                );
            } else {
                $apiError = 'Unable to load featured products from API.';
            }

        } catch (\Throwable $e) {
            report($e);
            $apiError = 'Unable to connect to products API.';
        }

        return view('welcome', [
            'featuredProducts' => $featuredProducts,
            'apiError' => $apiError,
        ]);
    }

    // Products List Page
    public function index()
    {
        $products = Product::paginate(9);

        return view('products.index', compact('products'));
    }

    // Show Create Product Page
    public function create()
    {
        return view('products.create');
    }

    // Save New Product to MySQL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:500',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully!');
    }
}