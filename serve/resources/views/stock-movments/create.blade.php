@use('App\Enums\StockMovmentNote')
@extends('layouts.main')
@section('title', 'GManager - Movimentação de Stock')
@section('section', 'Movimentação de Stock')

@section('content')
<x-dashboard.alert />
    <section id="index-container">
       <x-dashboard.content class="md:bg-white md:dark:bg-[var(--dark-fundo-card)] md:p-5">
            <x-dashboard.title-form class="pb-3">
                <x-slot:title>Movimentação de Stock</x-slot:title>
                <x-slot:disclaimer>
                    Os campos obrigatórios estão marcados com *
                </x-slot:disclaimer>
            </x-dashboard.title-form>

            <x-dashboard.form-container 
            method="POST" 
            action="{{ route('stock-movements.store') }}"
            >
            
            <x-dashboard.input-container>
                <x-dashboard.form-label for="product_id">
                    Produto
                </x-dashboard.form-label>
                
                <x-dashboard.input-select name="product_id">
                    <option value="" selected>Seleccione um produto *</option>
                    @foreach ($products as $product)
                        <option 
                        value="{{ $product->id }}" 
                        {{ old('product_id') == $product->id ? 'selected' : '' }}
                        > 
                        {{ $product->name }} 
                        </option>
                    @endforeach
                </x-dashboard.input-select>

            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
            </x-dashboard.input-container>

            <x-dashboard.input-container>
                <x-dashboard.form-label for="type">
                    Tipo de Operação
                </x-dashboard.form-label>
                
                <x-dashboard.input-select name="type">
                    <option value="" selected>Selecione um Tipo de Operação de Stock *</option>
                    @foreach ($allowedOperations as $operations)
                        <option 
                        value="{{ $operations->value }}" 
                        {{ old('type') == $operations->value ? 'selected' : '' }}
                        > 
                        {{ $operations->value }} 
                        </option>
                    @endforeach
                </x-dashboard.input-select>

            <x-input-error :messages="$errors->get('type')" class="mt-2" />
            </x-dashboard.input-container>

            <x-dashboard.input-container>
                <x-dashboard.form-label for="box_price">
                    Preço da Caixa (Grade)
                </x-dashboard.form-label>

                <x-dashboard.form-input type="number" value="{{ old('box_price') }}" name="box_price" id="box_price" placeholder="Preço da caixa/grade *"></x-dashboard.form-input>
                <x-input-error :messages="$errors->get('box_price')" class="mt-2" />
            </x-dashboard.input-container>

            <x-dashboard.input-container>
                <x-dashboard.form-label for="total_units">
                    Quantidade Total
                </x-dashboard.form-label>
                
                <x-dashboard.form-input type="number" name="total_units" id="total_units" placeholder="Quantidade *" value="{{ old('total_units') }}"></x-dashboard.form-input>
                <x-input-error :messages="$errors->get('total_units')" class="mt-2" />
            </x-dashboard.input-container>
                
            <x-dashboard.input-container>
                <x-dashboard.form-label for="units_per_box">
                    Total de unidades por caixa
                </x-dashboard.form-label>

                <x-dashboard.form-input type="number" value="{{ old('units_per_box') }}" name="units_per_box" id="units_per_box" placeholder="Total em cada caixa *" min="3"></x-dashboard.form-input>
                <x-input-error :messages="$errors->get('units_per_box')" class="mt-2" />
            </x-dashboard.input-container>

            <x-dashboard.input-container>
                <x-dashboard.form-label for="box_qty">
                    N.º de caixas
                </x-dashboard.form-label>

                <x-dashboard.form-input type="number" value="{{ old('box_qty') }}" name="box_qty" id="box_qty" placeholder="N.º de caixas/Grade" min="1"></x-dashboard.form-input>
                <x-input-error :messages="$errors->get('box_qty')" class="mt-2" />
            </x-dashboard.input-container>

            
            <x-dashboard.input-container>
                <x-dashboard.form-label for="name">
                    Nota
                </x-dashboard.form-label>

                <x-dashboard.form-input-text :rows="5" type="text" name="note" id="note" placeholder="Nota">
                    {{ old('note') }}
                </x-dashboard.form-input-text>

                <x-input-error :messages="$errors->get('note')" class="mt-2" />
            </x-dashboard.input-container>
            
            <div class="flex items-center">
                <div class="flex-1 pt-6 pl-4 grid grid-cols-2">
                    @foreach (StockMovmentNote::cases() as $item)
                        @if ($loop->iteration <= 4)
                            <p class="mb-2">
                                <input class="cursor-pointer" type="checkbox" name="notes[]" id="{{ strtolower($item->name) }}" value="{{ $item->value }}" {{ in_array($item->value, old('notes', [])) ? 'checked' : '' }}>
                                <label class="cursor-pointer" for="{{ strtolower($item->name) }}">{{ $item->value }}</label>
                            </p>
                        @endif
                    @endforeach
                    <x-input-error :messages="$errors->get('notes[]')" class="mt-2" />
                    @if (count(StockMovmentNote::cases()) > 4)
                        <details class="group/details col-span-2 mt-1">
                            <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-md py-2 text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-200 dark:hover:text-white">
                                <i class="fa-solid fa-chevron-down text-xs transition-transform group-open/details:rotate-180" aria-hidden="true"></i>
                                <span>Ver mais notas</span>
                    </summary>
                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach (StockMovmentNote::cases() as $item)
                                    @if ($loop->iteration > 4)
                                        <p class="mb-2">
                                            <input class="cursor-pointer" type="checkbox" name="notes[]" id="{{ strtolower($item->name) }}" value="{{ $item->value }}" {{ in_array($item->value, old('notes', [])) ? 'checked' : '' }}>
                                            <label class="cursor-pointer" for="{{ strtolower($item->name) }}">{{ $item->value }}</label>
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            </div>
           
            <x-dashboard.input-container>
              <x-dashboard.form-btn>
                    Registar
                </x-dashboard.form-btn>
            </x-dashboard.input-container>
            </x-dashboard.form-container>
       </x-dashboard.content>
    </section>
@endsection  
