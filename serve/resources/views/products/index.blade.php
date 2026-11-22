@extends('layouts.main')

@section('title', 'GManager - Productos')
@section('section', 'Productos')

@section('content')
    <x-dashboard.alert />
    <section id="index-container">
               <x-dashboard.content>
            <x-dashboard.title-section>
                Productos
            </x-dashboard.title-section>

            <x-dashboard.cards-container>
                    @forelse ($products as $product) 
                        <x-dashboard.card 
                            :data="$product"
                        >
                            <x-slot:header>
                                <h3 class="text-2xl font-semibold">{{ $product->name }}</h3>
                            </x-slot:header>
    
                            <x-slot:body>
                                <ul>
                                    <li class="text-3xl mb-1  text-zinc-100"><x-dashboard.price-format :value="$product->price" /></li>
                                    <li>
                                        @if ($product->volume > 0)
                                            {{ number_format(
                                                $product->volume, $product->volume < 2 ? 1 : 0,'.', ','
                                            ) }}{{ $product->volume < 2 ? ' litro' : 'ml'}} |
                                            
                                        @endif

                                        <span @class([
                                                'text-zinc-400' => $product->current_stock >= $product->min_stock,
                                                'text-red-700' => $product->current_stock < $product->min_stock
                                        ]) >
                                            {{ $product->current_stock }} uni. 
                                        </span>
                                    </li>
                                </ul>
                            </x-slot:body>
    
                            <x-slot:footer>
                                <x-dashboard.card-btn 
                                    class="ver-mais-producto 
                                    bg-blue-600"
                                >
                                    Ver Mais
                                </x-dashboard.card-btn>
    

                                    <x-dashboard.action-btn-container>
                                        <x-dashboard.action-btn 
                                            type="link" 
                                            class="bg-green-700"
                                            href="{{ route('products.edit', ['product' => $product->id]) }}"
                                        >
                                            <i class="fa-solid fa-edit text-xl"></i>
                                        </x-dashboard.action-btn>
        
                                        <form action="{{ route('products.destroy', ['product' => $product->id]) }}" 
                                            method="POST" >
    
                                            @csrf
                                            @method('Delete')
    
                                            <x-dashboard.action-btn onclick="return confirm('Tem a certeza que pretende eliminar?')" class="bg-red-700">
                                                <i class="fa-solid fa-trash text-xl"></i>
                                            </x-dashboard.action-btn>
                                        </form>
                                    </x-dashboard.action-btn-container>
 
                            </x-slot:footer>
                        </x-dashboard.card>
                    @empty 
                    
                    @endforelse
            </x-dashboard.cards-container>
            {{ $products->links() }}
       </x-dashboard.content>
    </section>

    <x-dashboard.float-btn 
        class="bg-blue-600 bottom-8" 
        onclick="abrirModal()"
    >
        <i class="fa-solid fa-ellipsis text-2xl"></i>
    </x-dashboard.float-btn> 

    <x-dashboard.modal >
        <x-dashboard.actions-container>
           <x-dashboard.action-card>
                <x-slot:type>
                    <a  href="{{ route('products.create') }}"
                    title="Novo Producto"
                >
                        <i class="fa-solid fa-plus text-3xl"></i>
                    </a>
                </x-slot:type>
            </x-dashboard.action-card>
            
            <x-dashboard.action-card>
                <x-slot:type>
                    <a href="{{ route('pdfs.download', ['typePdf' => 'cantina-lista-produtos']) }}"
                        title="Exportar em PDF"    
                    >
                        <i class="fa-solid fa-file-pdf text-3xl"></i>
                    </a>
                </x-slot:type>
            </x-dashboard.action-card>
        </x-dashboard.actions-container>
    </x-dashboard.modal>
@endsection 