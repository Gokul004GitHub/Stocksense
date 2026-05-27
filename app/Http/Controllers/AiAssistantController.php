<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiAssistantService;
use App\Models\Product;
use App\Models\Category;

class AiAssistantController extends Controller
{
    public function __construct(private AiAssistantService $ai) {}

    public function index()
    {
        /** @var int $totalProducts */
        $totalProducts = Product::count();

        /** @var int $inStock */
        $inStock = Product::inStock()->count();

        /** @var int $lowStock */
        $lowStock = Product::lowStock()->count();

        /** @var int $outOfStock */
        $outOfStock = Product::outOfStock()->count();

        $stats = [
            'total_products' => $totalProducts,
            'in_stock'       => $inStock,
            'low_stock'      => $lowStock,
            'out_of_stock'   => $outOfStock,
        ];

        $categories = Category::withCount('products')->where('is_active', true)->get();

        return view('ai.assistant', compact('stats', 'categories'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message'               => 'required|string|max:2000',
            'history'               => 'sometimes|array',
            'history.*.role'        => 'required|in:user,assistant',
            'history.*.content'     => 'required|string|max:5000',
        ]);

        $inventoryContext = $this->buildInventoryContext($request->input('message', ''));

        try {
            $response = $this->ai->chat(
                message:          $request->input('message', ''),
                history:          $request->input('history', []),
                inventoryContext: $inventoryContext,
            );

            $products = $this->detectProducts($request->input('message', ''));

            return response()->json([
                'success'  => true,
                'reply'    => $response,
                'products' => $products,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'reply'   => "I sincerely apologize — I'm having a brief technical hiccup. Please try again in a moment. I'm right here to help! 😊",
            ]);
        }
    }

    private function buildInventoryContext(string $message): string
    {
        /** @var \Illuminate\Database\Eloquent\Collection $lowStock */
        $lowStock = Product::lowStock()->with('category')->limit(5)->get();

        /** @var \Illuminate\Database\Eloquent\Collection $outOfStock */
        $outOfStock = Product::outOfStock()->limit(5)->get();

        $terms     = array_filter(explode(' ', strtolower($message)), fn ($t) => strlen($t) > 3);
        $mentioned = collect();

        if (! empty($terms)) {
            $mentioned = Product::where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('name', 'like', "%{$term}%")
                      ->orWhere('sku', 'like', "%{$term}%");
                }
            })->with('category')->limit(3)->get();
        }

        $ctx = "=== LIVE INVENTORY DATA ===\n";

        if ($mentioned->isNotEmpty()) {
            $ctx .= "\nProducts matching this query:\n";
            foreach ($mentioned as $p) {
                $ctx .= "- {$p->name} (SKU: {$p->sku}) | \${$p->price} | {$p->stock_quantity} units | {$p->stock_status} | Category: {$p->category?->name}\n";
            }
        }

        if ($lowStock->isNotEmpty()) {
            $ctx .= "\nLow stock warnings:\n";
            foreach ($lowStock as $p) {
                $ctx .= "- {$p->name}: {$p->stock_quantity} units left (reorder at {$p->reorder_point})\n";
            }
        }

        if ($outOfStock->isNotEmpty()) {
            $ctx .= "\nOut of stock:\n";
            foreach ($outOfStock as $p) {
                $ctx .= "- {$p->name} (SKU: {$p->sku})\n";
            }
        }

        return $ctx;
    }

    private function detectProducts(string $message): array
    {
        $terms = collect(explode(' ', strtolower($message)))
            ->filter(fn ($t) => strlen($t) > 3);

        if ($terms->isEmpty()) {
            return [];
        }

        return Product::where(function ($q) use ($terms) {
            foreach ($terms as $term) {
                $q->orWhere('name', 'like', "%{$term}%")
                  ->orWhere('sku', 'like', "%{$term}%");
            }
        })
        ->with('category')->limit(3)->get()
        ->map(fn ($p) => [
            'id'           => $p->id,
            'name'         => $p->name,
            'sku'          => $p->sku,
            'price'        => number_format((float) $p->price, 2),
            'stock'        => $p->stock_quantity,
            'stock_status' => $p->stock_status,
            'category'     => $p->category?->name,
        ])->toArray();
    }
}
