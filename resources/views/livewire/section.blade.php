<div>
    <x-front>
        <div>
            @php
                $bg = Storage::url($sections['path']);
            @endphp

            <!-- Hero Section Mejorado -->
            <div class="relative overflow-hidden">
                <!-- Imagen de fondo con overlay mejorado -->
                <div style="background-image:url('{{ $bg }}');" class="bg-no-repeat bg-cover bg-center min-h-[60vh] relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/40 to-black/60"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/30"></div>
                    
                    <!-- Contenido del hero -->
                    <div class="relative z-10 flex flex-col justify-center items-center min-h-[60vh] px-6 text-center">
                        <!-- Breadcrumb elegante -->
                        

                        <!-- Título principal con animación -->
                        <div class="max-w-4xl mx-auto">
                            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                                {{ $sections['name'] }}
                            </h1>
                            
                            <!-- Línea decorativa -->
                            <div class="w-24 h-1 bg-gradient-to-r from-pink-400 to-rose-400 mx-auto mb-8 rounded-full"></div>
                            
                            <!-- Descripción mejorada -->
                            <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto leading-relaxed">
                                {{ $sections['description'] }}
                            </p>
                        </div>

                        <!-- Botón de scroll down -->
                        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                            <div class="w-8 h-12 border-2 border-white/50 rounded-full flex justify-center">
                                <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de servicios mejorada -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 py-20">
                <div class="container mx-auto px-6">
                    <!-- Header de la sección -->
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                            Nuestros Servicios Especializados
                        </h2>
                        <div class="w-16 h-1 bg-gradient-to-r from-pink-500 to-rose-500 mx-auto mb-6 rounded-full"></div>
                        <p class="text-gray-600 max-w-2xl mx-auto font-Karla">
                            Descubre nuestra selección de tratamientos diseñados para tu bienestar y relajación total
                        </p>
                    </div>

                    <!-- Grid de servicios con funcionalidad original -->
                    <div class="px-11 py-5 grid lg:grid-cols-3 md:grid-cols-2 gap-5 mx-3 justify-items-center justify-center">
                        @foreach ($services as $item)
                            @php
                                $bg = Storage::url($item['image']);
                            @endphp
                            <div class="group relative">
                                <!-- Card principal con dimensiones originales -->
                                <div class="lg:w-[467px] w-[367px] lg:h-[584px] h-[484px] relative rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 group">
                                    <a href="{{ route('service', ['id' => $item['services_id']]) }}">
                                        <!-- Imagen con fallback y funcionalidad original -->
                                        <img class="object-cover transition-all duration-300 w-full h-full rounded-[7px] group-hover:blur-sm group-hover:scale-110" 
                                             src="{{ $bg }}" 
                                             onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDY3IiBoZWlnaHQ9IjU4NCIgdmlld0JveD0iMCAwIDQ2NyA1ODQiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJncmFkaWVudCIgeDE9IjAlIiB5MT0iMCUiIHgyPSIxMDAlIiB5Mj0iMTAwJSI+PHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iI0Y5QThENCIvPjxzdG9wIG9mZnNldD0iMTAwJSIgc3RvcC1jb2xvcj0iI0Y0NzVBOCIvPjwvbGluZWFyR3JhZGllbnQ+PC9kZWZzPjxyZWN0IHdpZHRoPSI0NjciIGhlaWdodD0iNTg0IiBmaWxsPSJ1cmwoI2dyYWRpZW50KSIvPjxjaXJjbGUgY3g9IjIzMy41IiBjeT0iMjIwIiByPSI1MCIgZmlsbD0id2hpdGUiIGZpbGwtb3BhY2l0eT0iMC4zIi8+PHBhdGggZD0iTTE4My41IDI4MEwyODMuNSAyODBMMjMzLjUgMzgwTDE4My41IDI4MFoiIGZpbGw9IndoaXRlIiBmaWxsLW9wYWNpdHk9IjAuMyIvPjx0ZXh0IHg9IjIzMy41IiB5PSI0NDAiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxOCIgZmlsbD0id2hpdGUiIGZpbGwtb3BhY2l0eT0iMC43IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5TZXJ2aWNpbyBkZSBTcGE8L3RleHQ+PC9zdmc+'; this.classList.add('opacity-90');" 
                                             alt="{{ $item['name'] }}" />

                                        <!-- Overlay original que aparece en hover -->
                                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                            <div class="text-center px-6 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                                <p class="text-white text-xl font-Karla text-center px-4 leading-relaxed mb-4">
                                                    {{ $item['description'] ?? 'Sin descripción' }}
                                                </p>
                                                
                                                <!-- Botón de acción mejorado -->
                                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-200">
                                                    <span class="inline-flex items-center space-x-2 bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                                        <span>Ver Detalles</span>
                                                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Título original con diseño mejorado -->
                                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-center text-white text-2xl font-normal font-Karla uppercase">
                                            <div class="bg-white/10 backdrop-blur-md px-6 py-3 rounded-full border border-white/20 shadow-lg">
                                                {{ $item['name'] }}
                                            </div>
                                        </div>

                                        <!-- Badge decorativo -->
                                        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            <div class="w-3 h-3 bg-pink-500 rounded-full animate-pulse"></div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Sombra decorativa -->
                                <div class="absolute -inset-4 bg-gradient-to-r from-pink-500/20 to-rose-500/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 -z-10"></div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Call to action final -->
                    <div class="text-center mt-16">
                        <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl mx-auto">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">
                                ¿No encuentras lo que buscas?
                            </h3>
                            <p class="text-gray-600 mb-6 font-Karla">
                                Contáctanos y te ayudaremos a encontrar el servicio perfecto para ti
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                <a href="#" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white rounded-full font-medium transition-all duration-300 transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    Llamar Ahora
                                </a>
                                <a href="#" class="inline-flex items-center justify-center px-6 py-3 border-2 border-pink-500 hover:bg-pink-500 hover:text-white text-pink-500 rounded-full font-medium transition-all duration-300">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                    </svg>
                                    Chat en Vivo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-front>
</div>

