<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TopProductsBycategoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        try {
            $validated = $request->validate([
                'category' => 'nullable|string',
            ]);

            $this->topProducts($validated['category']);

        } catch (\Throwable $th) {
            Log::error('Erro ao filtrar os productos mais vendidos no mês', [
                'message' => $th->getMessage(),
            ]);

            return back()->with('error', 'Algo deu errado. Por favor, tente novamente');
        }
    }

    private static function topProducts(string $filter): array
    {
        $products = Product::query()
            ->select([
                'products.id',
                'products.name',
                DB::raw('SUM(sale_items.qty) as total_sold')
            ])
            ->join('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereMonth('sale_items.created_at', now()->month)
            ->whereYear('sale_items.created_at', now()->year)
            ->where('category.name', $filter)
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->get();

        $grandTotal = $products->sum('total_sold');

        return $products->map(function ($product) use ($grandTotal) {

            $percentage = $grandTotal > 0
                ? ($product->total_sold / $grandTotal) * 100
                : 0;

            return [
                'name' => $product->name,
                'total_sold' => $product->total_sold,
                'percentage' => round($percentage, 1),
                'bar_width' => round($percentage),
            ];

        })->toArray();
    }
}
