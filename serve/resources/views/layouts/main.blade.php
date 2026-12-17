@use('Illuminate\Support\Facades\Auth')
@use('App\Helpers\DateHelper')

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('images/icones/qos-logo-sem-fundo.png') }}" type="image/x-icon">


    @vite(['resources/css/app.css', 'resources/js/app.js'])    
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=delete_sweep" />

</head>
<body id="corpo">
    <script>
        if (
            window.matchMedia('(min-width: 1024px)').matches &&
            localStorage.getItem('gmanager.sidebar-collapsed') === 'true'
        ) {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>
    <header>
        <div id="logo">
            <a href="{{ route('home') }}">
                <h1 class="sm:text-5xl text-4xl font-bold brand">GM</h1>
            </a>
            
            <div id="barra-divisao"></div>

            <h1 class="sm:text-4xl text-xl font-bold">@yield('section')</h1>
        </div>

        <div id="data-actual">
            <p>{{ DateHelper::currentExtendedDate() }}</p>
        </div>

        <div id="menu-container">
            <button 
                id="menu" 
                type="button" 
                aria-label="Abrir menu" 
                aria-expanded="false" 
                aria-controls="side-bar"
            >
                <i id="menu-icon" class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    {{-- Backdrop escurecido/desfocado para o menu mobile --}}
    <div 
        id="menu-backdrop" 
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-30 transition-opacity duration-300 ease-out opacity-0 pointer-events-none lg:hidden" 
        aria-hidden="true"
    ></div>

    <main class="principal-container pb-12">
        <section 
            id="side-bar" 
            class="-translate-x-full invisible opacity-0 pointer-events-none lg:translate-x-0 lg:visible lg:opacity-100 lg:pointer-events-auto flex" 
            aria-hidden="true"
        >
            <nav class="mt-5 md:mt-0 flex flex-col w-full">
                <button
                    id="sidebar-toggle"
                    type="button"
                    class="hidden lg:flex items-center justify-center w-10 h-10 mb-3 rounded-lg text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-700 transition-colors"
                    aria-label="Comprimir sidebar"
                    aria-expanded="true"
                    aria-controls="side-bar"
                    title="Comprimir sidebar"
                >
                    <i class="fa-solid fa-angles-left" aria-hidden="true"></i>
                </button>
                <x-dashboard.link-nav-container>
                    <x-dashboard.link-nav href="{{ route('home') }}"
                        title="Página Inicial"
                        :active="request()->routeIs('home')"
                    >
                        <i class="fa-solid fa-house"></i> Página Inicial
                    </x-dashboard.link-nav>
                    <x-dashboard.link-nav 
                        href="{{ route('sales.index') }}"
                        title="Vendas"
                        :active="request()->routeIs('sales.index') || request()->routeIs('sales.create') || request()->routeIs('sales.edit')" 
                    >
                        <i class="fa-solid fa-store"></i>
                        Vendas
                    </x-dashboard.link-nav>
                    
                    <x-dashboard.link-nav 
                        href="{{ route('products.index') }}"
                        title="Produtos"
                        :active="request()->routeIs('products.index') || request()->routeIs('products.create') || request()->routeIs('products.edit') || request()->routeIs('products.show')" 
                    >
                        <i class="fa-solid fa-bag-shopping"></i>
                        Produtos
                    </x-dashboard.link-nav>
                    
                    <x-dashboard.link-nav 
                        href="{{ route('stock-movements.index') }}"
                        title="Gerir Stock"
                        :active="request()->routeIs('stock-movements.index') || request()->routeIs('stock-movements.create') || request()->routeIs('stock-movements.edit')"
                    >
                        <i class="fa-solid fa-arrow-trend-up"></i> Gerir Stock
                    </x-dashboard.link-nav>

                    @can ('admin') 
                        <x-dashboard.link-nav 
                            href="{{ route('dashboard') }}"
                            title="Gerir utilizadores"
                        >
                            <i class="fa-solid fa-people-group"></i> Gerir utilizadores
                        </x-dashboard.link-nav>
                    @endcan
                    
                    <x-dashboard.link-nav 
                        href="{{ route('recycle') }}"
                        title="{{ session()->has('hasExcludedResources') ? 'Lixo' : 'Reciclagem' }}"
                        :active="request()->routeIs('recycle') || 
                        request()->routeIs('sales-recycle.index') || 
                        request()->routeIs('products-recycle.index') " 
                    >
                        @session ('hasExcludedResources') 
                            <i 
                                class="fa-solid fa-trash-can"

                            ></i> Lixo
                        @else   
                            <i class="fa-solid fa-trash-can"></i> Reciclagem 
                        @endsession
                        
                    </x-dashboard.link-nav>
                </x-dashboard.link-nav-container>
            </nav>
        
            <div id="logout-btn">
                
                <form action="{{ route('logout') }}" method="POST">
                    <button 
                        type="submit" 
                        onclick="return confirm('Tem a certeza que deseja terminar a sessão?')"
                        class="text-4xl"    
                        title="Sair"
                    >
                        @csrf

                        <i class="fa-solid fa-right-from-bracket"></i>  Sair
                    </button>
                </form>
            </div>
    </section>
    <section id="principal" class="pb-10">
        @yield('content')
    </section>    
    </main>
    <script src="{{ asset('js/script.js') }}"></script>      
</body>
</html>