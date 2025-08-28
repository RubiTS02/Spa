<div>
    <x-front>
        <div>
            <!-- Hero Section con Breadcrumb -->
            <div class="relative overflow-hidden bg-gradient-to-br from-pink-600 via-rose-600 to-purple-700 py-16">
                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-rose-500 "></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/30"></div>
                
                <!-- Patrón decorativo de fondo -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-10 left-10 w-20 h-20 bg-white rounded-full blur-xl"></div>
                    <div class="absolute top-32 right-20 w-16 h-16 bg-white rounded-full blur-lg"></div>
                    <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white rounded-full blur-md"></div>
                </div>
                
                <div class="relative z-10 max-w-7xl mx-auto px-6">
                    <!-- Breadcrumb elegante -->
                    

                    <!-- Título principal -->
                    <div class="text-center">
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-semibold text-white mb-4 leading-tight font-Kulim uppercase">
                            {{ $breadcrumb['service'] }}
                        </h1>
                        <div class="w-24 h-1 bg-gradient-to-r from-pink-300 to-white mx-auto rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Contenido principal -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 py-20">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        
                        <!-- Galería de imágenes -->
                        <div class="order-2 lg:order-1">
                            <div class="relative group">
                                @if(isset($service['images']) && count($service['images']) > 0)
                                    <div id="controls-carousel" class="relative w-full" data-carousel="static">
                                        <!-- Carousel wrapper -->
                                        <div class="relative h-64 md:h-96 lg:h-[28rem] overflow-hidden rounded-2xl shadow-2xl">
                                            @foreach ($service['images'] as $index => $item)
                                                @php
                                                    $bg = Storage::url($item['path']);
                                                @endphp
                                                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                                                    <img src="{{ $bg }}" 
                                                         onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'absolute inset-0 bg-gradient-to-br from-pink-400 to-rose-500 flex items-center justify-center\'><div class=\'text-center text-white\'><svg class=\'w-16 h-16 mx-auto mb-4 opacity-80\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg><p class=\'text-lg font-medium\'>Imagen del Servicio</p><p class=\'text-sm opacity-80\'>Spa & Wellness</p></div></div>';"
                                                         class="absolute block w-full h-full object-cover -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 transition-transform duration-500 group-hover:scale-105" 
                                                         alt="Imagen del servicio {{ $breadcrumb['service'] }}" />
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Controles del carousel -->
                                        <button type="button"
                                            class="absolute top-1/2 left-4 z-30 flex items-center justify-center w-12 h-12 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full shadow-lg transition-all duration-300 group focus:outline-none hover:scale-110"
                                            data-carousel-prev>
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                            </svg>
                                        </button>
                                        <button type="button"
                                            class="absolute top-1/2 right-4 z-30 flex items-center justify-center w-12 h-12 -translate-y-1/2 bg-white/90 hover:bg-white rounded-full shadow-lg transition-all duration-300 group focus:outline-none hover:scale-110"
                                            data-carousel-next>
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <!-- Imagen por defecto -->
                                    <div class="relative h-64 md:h-96 lg:h-[28rem] bg-gradient-to-br from-pink-400 to-rose-500 rounded-2xl shadow-2xl flex items-center justify-center">
                                        <div class="text-center text-white">
                                            <svg class="w-20 h-20 mx-auto mb-6 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <h3 class="text-2xl font-bold mb-2">{{ $breadcrumb['service'] }}</h3>
                                            <p class="text-lg opacity-90">Servicio de Spa & Wellness</p>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Sombra decorativa -->
                                <div class="absolute -inset-4 bg-gradient-to-r from-pink-500/20 to-rose-500/20 rounded-3xl blur-xl opacity-60 -z-10"></div>
                            </div>
                        </div>

                        <!-- Información del servicio -->
                        <div class="order-1 lg:order-2 space-y-8">
                            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-transform duration-300">
                                <!-- Descripción -->
                                <div class="mb-8">
                                    <h2 class="text-2xl font-bold text-gray-800 mb-4 font-Kulim">Descripción del Servicio</h2>
                                    <p class="text-gray-600 text-lg leading-relaxed font-Kulim">
                                        {{ $service['description'] }}
                                    </p>
                                </div>

                                <!-- Precio destacado -->
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 mb-6 border border-green-100">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Precio del servicio</p>
                                            <p class="text-4xl font-bold text-green-600 font-Kulim">${{ $service['price'] }}</p>
                                        </div>
                                        <div class="bg-green-100 rounded-full p-3">
                                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Duración -->
                                <div class="flex items-center gap-4 mb-8 p-4 bg-gray-50 rounded-xl">
                                    <div class="bg-blue-100 rounded-full p-3">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Duración del servicio</p>
                                        <p class="text-xl font-semibold text-gray-800 font-Kulim">{{ $service['duration'] }} minutos</p>
                                    </div>
                                </div>

                                <!-- Botón de reservación -->
                                <a href="{{ route('reservate', ['id' => $service['id_service']]) }}" class="block w-full">
                                    <button type="button" class="w-full bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white text-xl font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl focus:outline-none focus:ring-4 focus:ring-pink-300 font-Julius">
                                        <span class="flex items-center justify-center gap-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a1 1 0 011 1v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8a1 1 0 011-1h3z"/>
                                            </svg>
                                            HACER MI RESERVACIÓN
                                        </span>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección de video y calificaciones -->
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 py-20">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid lg:grid-cols-2 gap-12 items-start">
                        
                        <!-- Video representativo -->
                        <div>
                            <div class="mb-8">
                                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 font-Kulim">
                                    Video Representativo del Servicio
                                </h2>
                                <div class="w-16 h-1 bg-gradient-to-r from-pink-400 to-rose-400 rounded-full"></div>
                            </div>
                            
                            @if(isset($service['video']) && $service['video'])
                                @php
                                    $video = Storage::url($service['video']);
                                @endphp
                                <div class="relative group">
                                    <video class="w-full h-auto rounded-2xl shadow-2xl" controls 
                                           onerror="this.onerror=null; this.parentElement.innerHTML=`<div class='w-full h-64 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl shadow-2xl flex items-center justify-center'><div class='text-center text-white'><svg class='w-16 h-16 mx-auto mb-4 opacity-80' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'/></svg><p class='text-xl font-bold mb-2'>Video del Servicio</p><p class='opacity-80'>{{ $breadcrumb['service'] }}</p></div></div>`;">
                                        <source src="{{ $video }}">
                                        Su navegador no soporta el elemento de video.
                                    </video>
                                    <div class="absolute -inset-4 bg-gradient-to-r from-pink-500/20 to-rose-500/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-60 transition-opacity duration-500"></div>
                                </div>
                            @else
                                <!-- Video por defecto -->
                                <div class="w-full h-64 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl shadow-2xl flex items-center justify-center group hover:shadow-3xl transition-all duration-300">
                                    <div class="text-center text-white">
                                        <svg class="w-20 h-20 mx-auto mb-4 opacity-80 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-2xl font-bold mb-2">Video del Servicio</p>
                                        <p class="text-lg opacity-90">{{ $breadcrumb['service'] }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Calificaciones -->
                        <div class="lg:pl-8">
                            <div class="bg-white rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-transform duration-300">
                                <div class="text-center mb-8">
                                    <h2 class="text-3xl font-bold text-gray-800 mb-4 font-Julius">
                                        Calificación de este Servicio
                                    </h2>
                                    <div class="w-16 h-1 bg-gradient-to-r from-pink-500 to-rose-500 mx-auto mb-6 rounded-full"></div>
                                </div>
                                
                                <!-- Estrellas -->
                                <div class="flex justify-center mb-6">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                
                                <div class="text-center">
                                    <p class="text-4xl font-bold text-gray-400 mb-2">0.0</p>
                                    <p class="text-gray-500 text-lg font-Julius">0 RESEÑAS</p>
                                </div>
                                
                                <!-- Mensaje motivacional -->
                                <div class="mt-8 p-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl border border-pink-100">
                                    <p class="text-center text-gray-600 text-sm">
                                        ¡Sé el primero en calificar este increíble servicio!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to action final -->
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 py-16">
                <div class="max-w-4xl mx-auto px-6 text-center">
                    <div class="bg-white rounded-3xl shadow-2xl p-12 transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">
                            ¿Listo para una experiencia única?
                        </h3>
                        <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                            Reserva ahora y disfruta de nuestros servicios de clase mundial. Tu bienestar es nuestra prioridad.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('reservate', ['id' => $service['id_service']]) }}">
                                <button class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 text-white text-lg font-bold rounded-full transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a1 1 0 011 1v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8a1 1 0 011-1h3z"/>
                                    </svg>
                                    Reservar Ahora
                                </button>
                            </a>
                            
                            <button class="inline-flex items-center justify-center px-8 py-4 border-2 border-pink-500 hover:bg-pink-500 hover:text-white text-pink-500 text-lg font-bold rounded-full transition-all duration-300 transform hover:scale-105">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                Más Información
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-front>
</div>