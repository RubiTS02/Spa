<div>
    <x-dashboard>
        <!-- Fondo principal con elementos decorativos -->
        <div class="relative min-h-screen">
            <!-- Elementos decorativos de fondo -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute top-20 left-10 w-64 h-64 bg-rose-100/20 rounded-full blur-3xl"></div>
                <div class="absolute top-64 right-20 w-48 h-48 bg-pink-100/15 rounded-full blur-2xl"></div>
                <div class="absolute bottom-64 left-1/4 w-56 h-56 bg-rose-50/25 rounded-full blur-3xl"></div>
                <div class="absolute bottom-32 right-1/3 w-40 h-40 bg-pink-50/20 rounded-full blur-xl"></div>
            </div>

            <div class="relative z-10">
                <!-- Header principal mejorado -->
                <div class="mb-12">
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-rose-100/50">
                        <h1 class="text-center text-4xl md:text-5xl lg:text-6xl font-bold mb-4">
                            <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">
                                Panel de Control
                            </span>
                            <span class="text-gray-800 block mt-2">Beauty SPA</span>
                        </h1>
                        <div class="w-32 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full mb-4"></div>
                        <p class="text-center text-gray-600 text-lg max-w-3xl mx-auto">
                            Gestiona tu spa de manera eficiente con nuestro sistema integral de administración
                        </p>
                    </div>
                </div>

                <!-- Grid de tarjetas de funcionalidades -->
                <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-8">
                    
                    <!-- Tarjeta 1: Añadir Sección para Servicios -->
                    <div class="group">
                        <div class="bg-white/90 backdrop-blur-sm border border-rose-100/50 rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-rose-500/10 transform hover:scale-105 transition-all duration-500 overflow-hidden">
                            <!-- Header de la tarjeta -->
                            <div class="bg-gradient-to-r from-purple-100 to-violet-100 p-6 border-b border-purple-200/50">
                                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-purple-500 to-violet-500 rounded-2xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-800 text-center mb-2">
                                    Añadir Sección para Servicios
                                </h5>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="p-6 flex flex-col flex-grow">
                                <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                                    Cree y gestione diferentes secciones para clasificar y organizar los servicios que ofrece su spa. Las secciones le permiten agrupar servicios similares, facilitando a sus clientes encontrar exactamente lo que buscan.
                                </p>
                                
                                <a href="{{ route('dashboard_section_services') }}" class="group/btn">
                                    <button class="w-full py-4 px-6 text-white font-semibold bg-gradient-to-r from-purple-500 to-violet-500 hover:from-purple-600 hover:to-violet-600 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            Añadir Sección
                                            <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 2: Añadir Servicio -->
                    <div class="group">
                        <div class="bg-white/90 backdrop-blur-sm border border-rose-100/50 rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-emerald-500/10 transform hover:scale-105 transition-all duration-500 overflow-hidden">
                            <!-- Header de la tarjeta -->
                            <div class="bg-gradient-to-r from-emerald-100 to-teal-100 p-6 border-b border-emerald-200/50">
                                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-2xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-800 text-center mb-2">
                                    Añadir Servicio
                                </h5>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="p-6 flex flex-col flex-grow">
                                <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                                    Añada nuevos servicios a su oferta y así expanda las opciones disponibles para sus clientes. Complete la información necesaria, incluyendo el nombre del servicio, descripción detallada, duración y precio.
                                </p>
                                
                                <a href="{{ route('dashboard_section') }}" class="group/btn">
                                    <button class="w-full py-4 px-6 text-white font-semibold bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            Añadir Servicio
                                            <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 3: Usuarios -->
                    <div class="group">
                        <div class="bg-white/90 backdrop-blur-sm border border-rose-100/50 rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-amber-500/10 transform hover:scale-105 transition-all duration-500 overflow-hidden">
                            <!-- Header de la tarjeta -->
                            <div class="bg-gradient-to-r from-amber-100 to-orange-100 p-6 border-b border-amber-200/50">
                                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                    </svg>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-800 text-center mb-2">
                                    Usuarios
                                </h5>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="p-6 flex flex-col flex-grow">
                                <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                                    Acceda a una lista completa de todos los usuarios registrados en su página. Gestione y supervise su base de clientes de manera eficiente con opciones de filtrado y búsqueda.
                                </p>
                                
                                <a href="#" class="group/btn">
                                    <button class="w-full py-4 px-6 text-white font-semibold bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            Ver Usuarios
                                            <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 4: Ver Reservaciones -->
                    <div class="group">
                        <div class="bg-white/90 backdrop-blur-sm border border-rose-100/50 rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-cyan-500/10 transform hover:scale-105 transition-all duration-500 overflow-hidden">
                            <!-- Header de la tarjeta -->
                            <div class="bg-gradient-to-r from-cyan-100 to-sky-100 p-6 border-b border-cyan-200/50">
                                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-cyan-500 to-sky-500 rounded-2xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m6-10v10m-6 0v2a2 2 0 002 2h2a2 2 0 002-2v-2"/>
                                    </svg>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-800 text-center mb-2">
                                    Ver Reservaciones
                                </h5>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="p-6 flex flex-col flex-grow">
                                <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                                    Acceda a una lista detallada de todas las reservaciones activas, con filtros por fecha, tipo de servicio, o nombre del cliente para encontrar información específica fácilmente.
                                </p>
                                
                                <a href="{{ route('dashboard_reservaciones') }}" class="group/btn">
                                    <button class="w-full py-4 px-6 text-white font-semibold bg-gradient-to-r from-cyan-500 to-sky-500 hover:from-cyan-600 hover:to-sky-600 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            Ver Reservaciones
                                            <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta 5: Crear Reservación -->
                    <div class="group">
                        <div class="bg-white/90 backdrop-blur-sm border border-rose-100/50 rounded-3xl shadow-xl hover:shadow-2xl hover:shadow-rose-500/10 transform hover:scale-105 transition-all duration-500 overflow-hidden">
                            <!-- Header de la tarjeta -->
                            <div class="bg-gradient-to-r from-rose-100 to-pink-100 p-6 border-b border-rose-200/50">
                                <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-rose-500 to-pink-500 rounded-2xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                                <h5 class="text-2xl font-bold text-gray-800 text-center mb-2">
                                    Crear Reservación
                                </h5>
                            </div>

                            <!-- Contenido de la tarjeta -->
                            <div class="p-6 flex flex-col flex-grow">
                                <p class="text-gray-600 leading-relaxed mb-6 flex-grow">
                                    Cree nuevas reservaciones de forma rápida y sencilla. Ingrese la información del cliente, seleccione el servicio y elija la fecha y hora deseadas con confirmación automática.
                                </p>
                                
                                <a href="{{ route('dashboard_reservaciones_create') }}" class="group/btn">
                                    <button class="w-full py-4 px-6 text-white font-semibold bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            Crear Reservación
                                            <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </span>
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección de estadísticas rápidas -->
                <div class="mt-16">
                    <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-xl border border-rose-100/50">
                        <h3 class="text-2xl font-bold text-gray-800 text-center mb-8">
                            Vista Rápida del <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Sistema</span>
                        </h3>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-violet-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">-</p>
                                <p class="text-sm text-gray-600">Secciones</p>
                            </div>
                            
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">-</p>
                                <p class="text-sm text-gray-600">Servicios</p>
                            </div>
                            
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-amber-100 to-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">-</p>
                                <p class="text-sm text-gray-600">Usuarios</p>
                            </div>
                            
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-cyan-100 to-sky-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m6-10v10m-6 0v2a2 2 0 002 2h2a2 2 0 002-2v-2"/>
                                    </svg>
                                </div>
                                <p class="text-2xl font-bold text-gray-800">-</p>
                                <p class="text-sm text-gray-600">Reservaciones</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-dashboard>
</div>