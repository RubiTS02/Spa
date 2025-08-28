@props(['variant' => 'default'])

@php
    $isAuthenticated = Auth::check();
    $userRole = $isAuthenticated ? Auth::user()->roles_id : null;
    $isAdmin = $userRole === 1;
    $isUser = $userRole === 2;
@endphp

<!-- Navbar Principal -->
<div class="w-full">
    <nav class="bg-white">
        <div class="flex flex-wrap items-center justify-between mx-auto p-4">
            <!-- Logo y botón sidebar para dashboard -->
            

            <!-- Botón móvil -->
            <button data-collapse-toggle="navbar-user" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-black rounded hover:bg-gray-200 transition-colors duration-300"
                aria-controls="navbar-user" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>

            <!-- Menú de navegación -->
            <div class="hidden w-full md:block md:w-auto" id="navbar-user">
                <ul class="flex flex-col font-sans tracking-wide p-4 mt-4 border rounded-lg bg-white md:flex-row md:space-x-8 md:mt-0 md:border-0 md:bg-transparent">
                    <li>
                        <a href="{{ route('home') }}"
                            class="block py-2 px-3 font-sans tracking-wide text-black rounded hover:text-spa-500 transition-colors duration-300 md:bg-transparent md:p-0"
                            aria-current="page">Home</a>
                    </li>
                    
                    <li>
                        <a href="{{ route('gallery') }}"
                            class="block py-2 px-3 font-sans tracking-wide text-black rounded hover:text-spa-500 transition-colors duration-300 md:bg-transparent md:p-0">Galeria</a>
                    </li>
                    <li>
                        <a href="{{ route('section_services') }}"
                            class="block py-2 px-3 font-sans tracking-wide text-black rounded hover:text-spa-500 transition-colors duration-300 md:bg-transparent md:p-0">Servicios</a>
                    </li>
                    
                    <li>
                        <a href="{{ route('about_us') }}"
                            class="block py-2 px-3 font-sans tracking-wide text-black rounded hover:text-spa-500 transition-colors duration-300 md:bg-transparent md:p-0">Nosotros</a>
                    </li>
                </ul>
            </div>

            <!-- Acciones de usuario -->
            <div class="flex items-center space-x-4">
                @if (!$isAuthenticated)
                    <!-- Usuario no autenticado -->
                    <a href="{{ route('login') }}"
                        class="block py-2 px-3 text-spa-400 rounded hover:bg-transparent md:border-0 hover:font-bold md:p-0 hover:text-spa-700 hover:text-lg transition-all duration-200">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="block py-2 px-3 text-spa-400 rounded hover:bg-transparent md:border-0 hover:font-bold md:p-0 hover:text-spa-700 hover:text-lg transition-all duration-200">
                        Register
                    </a>
                @else
                    <!-- Usuario autenticado -->
                    <ul class="flex items-center">
                        @if ($isUser)
                            <!-- Menú para usuarios regulares -->
                            <li>
                                <button type="button" class="flex text-sm md:me-0" id="user-menu-button"
                                    aria-expanded="false" data-dropdown-toggle="user-dropdown"
                                    data-dropdown-placement="bottom">
                                    <span class="sr-only">Open user menu</span>
                                    <svg class="w-10 h-10 text-spa-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd"
                                            d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </li>
                        @elseif ($isAdmin)
                            <!-- Menú para administradores -->
                            <li>
                                <button type="button" class="flex text-sm md:me-0" id="user-menu-button"
                                    aria-expanded="false" data-dropdown-toggle="user-dropdown"
                                    data-dropdown-placement="bottom">
                                    <span class="sr-only">Open user menu</span>
                                    <svg class="w-10 h-10 text-spa-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd"
                                            d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </li>
                        @endif
                    </ul>

                    <!-- Dropdown del usuario -->
                    <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-lg shadow"
                        id="user-dropdown">
                        <div class="px-4 py-3">
                            <span class="block text-sm text-black">{{ Auth::user()->name }}</span>
                            <span class="block text-sm text-black">{{ Auth::user()->email }}</span>
                        </div>
                        <ul class="py-2" aria-labelledby="user-menu-button">
                            <li>
                                <a href="{{ route('my_profile') }}"
                                    class="block px-4 py-2 text-sm text-black hover:bg-spa-100 hover:text-spa-600 transition-colors duration-300">Ir a mi Perfil</a>
                            </li>
                            @if ($isUser)
                                <li>
                                    <a href="{{ route('my_profile') }}"
                                        class="block px-4 py-2 text-sm text-black hover:bg-spa-100 hover:text-spa-600 transition-colors duration-300">Reservaciones</a>
                                </li>
                            @elseif ($isAdmin)
                                <li>
                                    <a href="{{ route('dashboard') }}"
                                        class="block px-4 py-2 text-sm text-black hover:bg-spa-100 hover:text-spa-600 transition-colors duration-300">DashBoard</a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('logoutUser') }}"
                                    class="block px-4 py-2 text-sm text-black hover:bg-spa-100 hover:text-spa-600 transition-colors duration-300">Sign out</a>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
</div>