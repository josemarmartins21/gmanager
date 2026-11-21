<?php

namespace App\Services\Sales;

use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Factories\StockMovmentFactory;
use App\Models\Product;
use App\Models\Sale;
use App\Services\Sales\Contracts\SaleInterface;
use App\Trait\QuantityValidationTrait;
use Database\Factories\StockMovementFactory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleService implements SaleInterface
{
    use QuantityValidationTrait;

    public function all(): LengthAwarePaginator
    {
        try {

            $attributes = [
                'sales.total', 
                'sales.id', 
                'sales.total_payed', 
                'sales.status', 
                'sales.created_at', 
                'users.name',
            ];

            return Sale::select($attributes)
            ->leftJoin('users', 'users.id', '=', 'sales.user_id')
            ->orderByDesc('sales.created_at')
            ->paginate(6);
            
        } catch (\Throwable) {
            throw new \Exception("Não foi possível carregar a lista de vendas. Por favor, tente novamente.");
        }
    }
    
    public function save($saleItems = [], $saleDetails = []): void
    {
        try {
            
            $this->checkIfHasProduct($saleItems);

            DB::transaction(function() use ($saleItems, $saleDetails) {
                $products = [];
                $total = 0;
                $totalPayed = $saleDetails['total_payed'] ?? 0;

                foreach ($saleItems as $item) {
                    $this->validateQuantity($item['qty']);

                    $products[$item['product_id']] = Product::query()->lockForUpdate()
                    ->findOrFail($item['product_id']);

                    $total += $products[$item['product_id']]->price * $item['qty'];
                }

                foreach ($products as $product) {
                    $itemQty = $saleItems[$product->id]['qty'];

                    $this->checkQuantity($product, $itemQty);
                    $product->decrement('current_stock', $itemQty);
                }

                $sale = Sale::create([
                    'total' => $total,
                    'total_payed' => $totalPayed,
                    'note' => $saleDetails['note'] ?? null,
                    'status' => $totalPayed >= $total,
                    'user_id' => Auth::user()->id,
                ]);

                foreach ($saleItems as $item) {
                    $sufixName = $product->volume < 2 ? ' litro' : 'ml';



                    $sale->saleItems()->create([
                        'qty' => $item['qty'],
                        'product_name' => $products[$item['product_id']]->name
                        . ' de '. number_format(
                            $products[$item['product_id']]->volume,
                            1,
                            '.', 
                            ',', 
                            ) . $sufixName,
                        'product_price' => $products[$item['product_id']]->price,
                        'subtotal' => $item['qty'] * $products[$item['product_id']]->price,
                    ]);
                }
            });

        } catch (InsufficientStockException $e) {
            throw new \Exception($e->getMessage());
        } catch (ModelNotFoundException) {
            throw new \Exception("O produto seleccionado não é válido para esta venda.");
        } catch (EmptyCartException $th) {
            throw new \Exception($th->getMessage());
        } catch (\Throwable) {
            throw new \Exception("Não foi possível registar a venda. Por favor, tente novamente.");
        }    
        
    }

    private function checkIfHasProduct($products = []): void
    {
        if (count($products) === 0) {
            throw new EmptyCartException("O carrinho está vazio. Adicione pelo menos um produto antes de finalizar a venda.");
        }
    }

    public function delete(Sale $sale): void
    {
        try {
            
            $sale->delete();

        } catch (\Throwable $e) {
            Log::error("Erro ao excluir uma venda", [
                'message' => $e->getMessage(),
            ]);

            throw new \Exception("Não foi possível eliminar a venda. Por favor, tente novamente.");
        }
    }
    
}