<?php

namespace App\Services\StockMovement;

use App\Enums\StockOperations;
use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockMovement\Contracts\StockMovementInterface;
use App\Trait\QuantityValidationTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use ValueError;

class StockMovementService implements StockMovementInterface
{
    use QuantityValidationTrait;

    public function all(): LengthAwarePaginator
    {
        try {

            $attributes = [
                'stock_movements.product_name',
                'stock_movements.total_units',
                'stock_movements.box_qty',
                'stock_movements.type',
                'stock_movements.box_price',
                'stock_movements.id',
                'stock_movements.created_at',
                'users.name',
            ];

            return StockMovement::select($attributes)
            ->leftJoin('users', 'users.id', '=', 'stock_movements.user_id')
            ->orderByDesc('stock_movements.created_at')
            ->paginate(6);

        } catch (\Throwable) {
            throw new \Exception("Não foi possível carregar a lista de movimentos de stock. Por favor, tente novamente.");
            
        }
    }

    public function save($data = []): void
    {
        try {
            $notes = array_key_exists('notes', $data) ? $data['notes']  : [];

            if (count($notes) > 1) throw new InvalidArgumentException("Apenas uma nota predefinda deve ser selecionada");

            DB::transaction(function() use ($data, $notes) {
                $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($data['product_id']);

                $boxQty = array_key_exists('box_qty', $data) ? $data['box_qty'] : 0;
                $unitsPerBox = array_key_exists('units_per_box', $data) ? $data['units_per_box'] : 0;
                $totUnits = array_key_exists('total_units', $data) ? $data['total_units'] : 0;
                $boxPrice = array_key_exists('box_price', $data) ? $data['box_price'] : 0;

                $qty = $boxQty ? $boxQty * $unitsPerBox : $totUnits;
                $this->updateStock($data['type'], $product, $qty);

                $sufixName = $product->volume < 2 ? ' litro' : 'ml';

                $notes = count($notes)  > 0 ? $notes[0] : '';

                $data['note'] = $data['note'] ?? '' . ' ' . $notes;

                StockMovement::create([
                    'type' => $data['type'],
                    'box_qty' => $boxQty,
                    'units_per_box' => $unitsPerBox,
                    'note' => Str::ucfirst(Str::trim($data['note'])),
                    'total_units' => $qty,
                    'product_name' => $product->name
                        . ' de '. number_format(
                            $product->volume,
                            1,
                            '.', 
                            ',', 
                            ) . $sufixName,
                    'product_id' => $product->id,
                    'box_price' => $boxPrice,
                    'user_id' => Auth::user()->id,
                ]);

                $product->update([
                    'box_price' => $data['box_price'] ?? $product->box_price,
                ]);

            });

        } catch (InvalidArgumentException $e) {
            throw new \Exception($e->getMessage());
            
        } catch (InsufficientStockException $e) {
            throw new \Exception($e->getMessage());

        } catch (ModelNotFoundException) {
            throw new \Exception("Não encontrámos o produto solicitado.");

        } catch (\Throwable $e) {
            Log::error("Erro ao salvar operação de estoque", [
                'message' => $e->getMessage(),
            ]);
            
            throw new \Exception("Não foi possível guardar o movimento de stock. Por favor, tente novamente.");

        }
    }

    private function updateStock(string $type, Product $product, int $qty): void
    {
        try {
            $type = StockOperations::from($type)->value;

            if ($type === 'Entrada') {
                $product->increment('current_stock', $qty);
            } else {
                $this->checkQuantity($product, $qty);
                $product->decrement('current_stock', $qty);
            }

        } catch (InsufficientStockException $e) {
            throw new \Exception($e->getMessage());

        } catch (ValueError) {
            throw new \Exception("O tipo de operação seleccionado não é válido.");

        } catch (\Throwable) {
            throw new \Exception("Não foi possível actualizar o stock. Por favor, tente novamente.");
        }
    }

    public function delete(StockMovement $stockMovement)
    {
        try {
            
            $stockMovement->deleteOrFail();

        } catch (\Throwable) {
            throw new \Exception("Não foi possível eliminar o movimento de stock. Por favor, tente novamente.");
        }
    }
}