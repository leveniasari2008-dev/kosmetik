<nav x-data="{ open: false }" class="bg-white shadow-md border-b border-pink-100">

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center space-x-6 flex-shrink-0">

                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">

                    <div class="w-10 h-10 rounded-full bg-pink-500 flex items-center justify-center text-white text-xl">
                        🌸
                    </div>

                    <div>
                        <h1 class="font-bold text-pink-600 text-xl">
                            LEVENIA
                        </h1>

                        <p class="text-xs text-gray-500">
                            Cosmetic Admin
                        </p>
                    </div>

                </a>

                <!-- Menu -->
                <div class="hidden sm:flex space-x-8">

                    <a href="{{ route('dashboard') }}"
                       class="text-gray-700 hover:text-pink-600 font-semibold transition">
                        Dashboard
                    </a>

                    <a href="{{ route('kategori.index') }}"
                       class="text-gray-700 hover:text-pink-600 font-semibold transition">
                        Kategori
                    </a>

                    <a href="{{ route('produk.index') }}"
                       class="text-gray-700 hover:text-pink-600 font-semibold transition">
                        Produk
                    </a>

                </div>

            </div>

            <!-- User -->
            <div class="flex items-center">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="flex items-center space-x-3">

                            <img src="{{ asset('images/admin.jpg') }}"
     style="width:40px; height:40px; border-radius:50%; object-fit:cover;">

                                <div class="font-semibold text-gray-700">
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="text-xs text-gray-500">
                                    Administrator
                                </div>

                            </div>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            👤 Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">

                                🚪 Logout

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

        </div>
    </div>

</nav>