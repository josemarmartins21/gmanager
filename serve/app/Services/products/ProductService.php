<?php

namespace App\Services\products;

use App\Exceptions\InvalidProductPriceException;
use App\Models\Product;
use App\Services\products\contracts\ProductInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use LogicException;

class ProductService implements ProductInterface
{
    
    public function all()
    {
        try {

            $attributes = [
                'name',
                'id',
                'price',
                'current_stock',
                'min_stock',
                'created_at',
                'box_price',
                'volume',
            ];
            
            $product = Product::select($attributes)
            ->orderBy('name')
            ->paginate(12);

            return $product;

        } catch (\Throwable $th) {
            Log::error('Erro ao criar producto', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Não foi possível carregar a lista de produtos. Por favor, tente novamente.');
        }
    }

    public function get(int $id)
    {
        try {

            $product = Product::findOrFail($id);   

            return response()->json([
                'data' => [
                    'product' => $product,
                    'category' => $product->category,
                ],
            ]);

        } catch (ModelNotFoundException) {
            throw new \Exception("Não encontrámos o produto solicitado.");
        }
        catch (\Throwable) {
            throw new \Exception("Não foi possível consultar o produto. Por favor, tente novamente.");
        }
    }

    public function update(Product $product, $data = []): void
    {
        try {

            $this->checkBoxAndProductPrice($data['box_price'], $data['price']);

            if ($data['volume'] !== null)
                $data['volume'] = $this->convertMiliToLiters($data['volume']);

            $product->updateOrFail([
                'name' => Str::ucwords($data['name']),
                'price' => $data['price'],
                'box_price' => $data['box_price'],
                'min_stock' => $data['min_stock'],
                'category_id' => $data['category_id'],
                'volume' => $data['volume'],
            ]);

        } catch (InvalidProductPriceException $th) {
            throw new \Exception($th->getMessage());
        } catch (\Throwable $th) {
            Log::error('Erro ao actualizar producto', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception("Não foi possível actualizar o produto. Por favor, tente novamente.");
            
        }
    }

    public function save($data = []): Product
    {
        try {
            $this->checkBoxAndProductPrice($data['box_price'], $data['price']);

            if ($data['volume'] !== null)
                $data['volume'] = $this->convertMiliToLiters($data['volume']);
        
            return Product::query()->create([
                'name' => Str::ucwords($data['name']),
                'price' => $data['price'],
                'box_price' => $data['box_price'],
                'current_stock' => $data['current_stock'] ?? 0,
                'min_stock' => $data['min_stock'],
                'category_id' => $data['category_id'],
                'volume' => $data['volume'],
                'user_id' => Auth::user()->id,
            ]);

        } catch (InvalidProductPriceException $th) {
            throw new \Exception($th->getMessage());
        } catch (\Throwable $th) {
            Log::error('Erro ao criar producto', [
                'message' => $th->getMessage(),
            ]);

            throw new \Exception('Não foi possível guardar o produto. Por favor, tente novamente.');
        }
    }

    private function checkBoxAndProductPrice(int $boxPrice, int $productPrice): void 
    {
        if ($boxPrice < $productPrice) throw new InvalidProductPriceException();
    }

    private function convertMiliToLiters(int $qty): float | int
    {
        if ($qty < 1000) return $qty;

        $qty = (float) $qty;
             
        return  $qty / 1000;
    }

    public function delete(Product $product): void
    {
        try {

            $product->delete();

        } catch (LogicException) {
            throw new \Exception("Não foi possível eliminar o produto. Por favor, tente novamente.");
            
        } catch (\Throwable) {
            throw new \Exception("Não foi possível eliminar o produto. Por favor, tente novamente.");
            
        }
    }
}