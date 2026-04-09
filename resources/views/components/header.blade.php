<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Top bar --}}
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-primary-700 rounded-xl flex items-center justify-center">
                    <span class="text-white font-black text-sm">ZE</span>
                </div>
                <span class="text-xl font-bold text-primary-800 hidden sm:block">Zilu Espumas</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-primary-700 transition">Home</a>
                @foreach(\App\Models\Category::where('active', true)->take(4)->get() as $cat)
                    <a href="{{ route('shop.category', $cat->slug) }}"
                       class="text-sm font-medium text-gray-600 hover:text-primary-700 transition">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </nav>

            {{-- Ações --}}
            <div class="flex items-center gap-3">

                {{-- Carrinho --}}
                <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-primary-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span id="cart-count"
                          class="absolute -top-1 -right-1 w-5 h-5 bg-primary-600 text-white text-xs font-bold rounded-full flex items-center justify-center {{ session('cart') ? '' : 'hidden' }}">
                        {{ count(session('cart', [])) }}
                    </span>
                </a>

                {{-- Usuário --}}
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-primary-700 transition">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold text-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden sm:block">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.outside="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                            <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Meu Perfil</a>
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Meus Pedidos</a>
                            @if(auth()->user()->isAdmin())
                                <hr class="my-1 border-gray-100">
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-primary-600 hover:bg-gray-50 font-medium">Painel Admin</a>
                            @endif
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('auth.logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-50">Sair</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('auth.login') }}"
                       class="text-sm font-medium text-gray-600 hover:text-primary-700 transition hidden sm:block">
                        Entrar
                    </a>
                    <a href="{{ route('auth.register') }}"
                       class="bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                        Cadastrar
                    </a>
                @endauth

                {{-- Mobile menu button --}}
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-600 hover:text-primary-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="md:hidden hidden pb-4 border-t border-gray-100 pt-3">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="px-2 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 rounded-lg hover:bg-gray-50">Home</a>
                @foreach(\App\Models\Category::where('active', true)->take(4)->get() as $cat)
                    <a href="{{ route('shop.category', $cat->slug) }}"
                       class="px-2 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 rounded-lg hover:bg-gray-50">
                        {{ $cat->name }}
                    </a>
                @endforeach
                @guest
                    <hr class="my-2 border-gray-100">
                    <a href="{{ route('auth.login') }}" class="px-2 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 rounded-lg hover:bg-gray-50">Entrar</a>
                @endguest
            </nav>
        </div>

    </div>
</header>

<script>
    function toggleMobileMenu() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    }

    // Alpine.js simples para dropdown sem dependência externa
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[x-data]').forEach(el => {
            let open = false;
            const btn = el.querySelector('button');
            const dropdown = el.querySelector('[x-show]');
            if (!btn || !dropdown) return;

            dropdown.style.display = 'none';

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                open = !open;
                dropdown.style.display = open ? 'block' : 'none';
            });

            document.addEventListener('click', () => {
                open = false;
                dropdown.style.display = 'none';
            });
        });
    });
</script>