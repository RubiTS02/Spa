<!-- Navbar unificado para dashboard -->
<x-navbar variant="dashboard" />

<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-72 h-screen pt-20 transition-transform -translate-x-full bg-gradient-to-b from-white via-rose-50/30 to-pink-50/20 border-r border-rose-100/50 backdrop-blur-sm lg:translate-x-0 shadow-xl"
    aria-label="Sidebar">
    
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-20 -left-10 w-32 h-32 bg-rose-200/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-40 -right-10 w-24 h-24 bg-pink-200/15 rounded-full blur-2xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-40 h-40 bg-rose-100/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative h-full px-4 pb-4 overflow-y-auto">
        <!-- Header del sidebar -->
        <div class="mb-8 pt-4">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 shadow-lg border border-rose-100/50">
                <h3 class="text-lg font-bold text-gray-800 text-center">
                    Panel de <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Control</span>
                </h3>
                <div class="w-16 h-0.5 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto mt-2 rounded-full"></div>
            </div>
        </div>

        <ul class="space-y-3 font-medium">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}"
                    class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-rose-100 to-pink-100 group-hover:from-rose-200 group-hover:to-pink-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-rose-600 transition duration-300 group-hover:text-rose-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                    </div>
                    <span class="ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Dashboard</span>
                </a>
            </li>

            <!-- Inbox -->
            <li>
                <a href="#" class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-100 group-hover:from-blue-200 group-hover:to-indigo-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-blue-600 transition duration-300 group-hover:text-blue-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="m17.418 3.623-.018-.008a6.713 6.713 0 0 0-2.4-.569V2h1a1 1 0 1 0 0-2h-2a1 1 0 0 0-1 1v2H9.89A6.977 6.977 0 0 1 12 8v5h-2V8A5 5 0 1 0 0 8v6a1 1 0 0 0 1 1h8v4a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-4h6a1 1 0 0 0 1-1V8a5 5 0 0 0-2.582-4.377ZM6 12H4a1 1 0 0 1 0-2h2a1 1 0 0 1 0 2Z"/>
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Inbox</span>
                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-full shadow-lg animate-pulse">3</span>
                </a>
            </li>

            <!-- Sección Servicios -->
            <li>
                <a href="{{ route('dashboard_section_services') }}"
                    class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-purple-100 to-violet-100 group-hover:from-purple-200 group-hover:to-violet-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-purple-600 transition duration-300 group-hover:text-purple-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M3 6a2 2 0 0 1 2-2h5.532a2 2 0 0 1 1.536.72l1.9 2.28H3V6Zm0 3v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9H3Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Sección Servicios</span>
                </a>
            </li>

            <!-- Servicios -->
            <li>
                <a href="{{route('dashboard_section')}}" class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100 group-hover:from-emerald-200 group-hover:to-teal-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-emerald-600 transition duration-300 group-hover:text-emerald-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13.09 3.294c1.924.95 3.422 1.69 5.472.692a1 1 0 0 1 1.438.9v9.54a1 1 0 0 1-.562.9c-2.981 1.45-5.382.24-7.25-.701a38.739 38.739 0 0 0-.622-.31c-1.033-.497-1.887-.812-2.756-.77-.76.036-1.672.357-2.81 1.396V21a1 1 0 1 1-2 0V4.971a1 1 0 0 1 .297-.71c1.522-1.506 2.967-2.185 4.417-2.255 1.407-.068 2.653.453 3.72.967.225.108.443.216.655.32Z"/>
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Servicios</span>
                </a>
            </li>

            <!-- Clientes -->
            <li>
                <a href="{{ route('dashboard_clientes') }}"
                    class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 group-hover:from-amber-200 group-hover:to-orange-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-amber-600 transition duration-300 group-hover:text-amber-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                            <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z" />
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Clientes</span>
                </a>
            </li>

            <!-- Reservaciones -->
            <li>
                <a href="{{ route('dashboard_reservaciones') }}"
                    class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-100 to-sky-100 group-hover:from-cyan-200 group-hover:to-sky-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-cyan-600 transition duration-300 group-hover:text-cyan-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M8 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1h2a2 2 0 0 1 2 2v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h2Zm6 1h-4v2H9a1 1 0 0 0 0 2h6a1 1 0 1 0 0-2h-1V4Zm-3 8a1 1 0 0 1 1-1h3a1 1 0 1 1 0 2h-3a1 1 0 0 1-1-1Zm-2-1a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H9Zm2 5a1 1 0 0 1 1-1h3a1 1 0 1 1 0 2h-3a1 1 0 0 1-1-1Zm-2-1a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H9Z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Reservaciones</span>
                </a>
            </li>

            <!-- Products -->
            <li>
                <a href=""
                    class="group flex items-center p-4 text-gray-700 rounded-2xl hover:bg-white/80 hover:shadow-lg hover:border hover:border-rose-100/50 transition-all duration-300 backdrop-blur-sm">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-pink-100 to-rose-100 group-hover:from-pink-200 group-hover:to-rose-200 transition-all duration-300">
                        <svg class="w-5 h-5 text-pink-600 transition duration-300 group-hover:text-pink-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                            <path d="M17 5.923A1 1 0 0 0 16 5h-3V4a4 4 0 1 0-8 0v1H2a1 1 0 0 0-1 .923L.086 17.846A2 2 0 0 0 2.08 20h13.84a2 2 0 0 0 1.994-2.153L17 5.923ZM7 9a1 1 0 0 1-2 0V7h2v2Zm0-5a2 2 0 1 1 4 0v1H7V4Zm6 5a1 1 0 1 1-2 0V7h2v2Z" />
                        </svg>
                    </div>
                    <span class="flex-1 ms-4 font-semibold group-hover:text-gray-800 transition-colors duration-300">Productos</span>
                </a>
            </li>

            <!-- Separador -->
            <li class="pt-4">
                <div class="border-t border-rose-200/50 pt-4">
                    <!-- Logout -->
                    @auth
                    <a href="{{ url('/logout') }}"
                        class="group flex items-center p-4 text-red-600 rounded-2xl hover:bg-red-50/80 hover:shadow-lg hover:border hover:border-red-100/50 transition-all duration-300 backdrop-blur-sm">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-red-100 to-rose-100 group-hover:from-red-200 group-hover:to-rose-200 transition-all duration-300">
                            <svg class="w-5 h-5 text-red-600 transition duration-300 group-hover:text-red-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3" />
                            </svg>
                        </div>
                        <span class="flex-1 ms-4 font-semibold group-hover:text-red-700 transition-colors duration-300">Cerrar Sesión</span>
                    </a>
                    @endauth
                </div>
            </li>
        </ul>

        <!-- Footer del sidebar -->
        <div class="mt-8 mb-4">
            <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-4 shadow-lg border border-rose-100/50 text-center">
                <div class="flex items-center justify-center w-12 h-12 mx-auto mb-3 bg-gradient-to-br from-rose-100 to-pink-100 rounded-xl">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-700">Sistema de Gestión</p>
                <p class="text-xs text-gray-500">Spa & Wellness</p>
            </div>
        </div>
    </div>
</aside>

<div class="p-4 lg:ml-72">
    <div class="p-4 mt-14">
        {{ $slot }}
    </div>
</div>