<div>
    <x-front>
        @slot('header')
            <section class="relative w-full min-h-[600px] py-24 px-5 text-white font-sans tracking-wide bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('/images/fondo_home.jpg')">
                <!-- Overlay mejorado -->
                <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/40 to-black/70"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                
                <!-- Elementos decorativos flotantes -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-20 left-10 w-32 h-32 bg-rose-300/20 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute top-40 right-16 w-24 h-24 bg-pink-300/15 rounded-full blur-2xl animate-pulse" style="animation-delay: 1s;"></div>
                    <div class="absolute bottom-32 left-1/4 w-20 h-20 bg-rose-200/10 rounded-full blur-xl animate-pulse" style="animation-delay: 2s;"></div>
                    <div class="absolute bottom-20 right-1/3 w-28 h-28 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 0.5s;"></div>
                </div>
                
                <div class="relative z-10 flex flex-col justify-center items-center h-full max-w-6xl mx-auto">
                    <!-- Título principal con animación -->
                    <div class="text-center mb-12">
                        <h2 class="font-sans text-4xl md:text-6xl lg:text-7xl text-white mb-6 max-w-5xl text-center mx-auto leading-tight font-bold uppercase">
                            Galería de 
                            <span class="bg-gradient-to-r from-rose-300 to-pink-300 bg-clip-text text-transparent">
                                Fotografías
                            </span>
                        </h2>
                        
                        <!-- Línea decorativa animada -->
                        <div class="w-32 h-1 bg-gradient-to-r from-rose-300 via-pink-300 to-rose-300 mx-auto rounded-full mb-8 animate-pulse"></div>
                    </div>
                    
                    <!-- Descripción mejorada -->
                    <div class="mb-10">
                        <p class="font-sans text-lg md:text-xl lg:text-2xl text-white/90 max-w-4xl text-center mx-auto leading-relaxed">
                            Un espacio donde podrás explorar la esencia de nuestro spa. Sumérgete en un recorrido visual 
                            por nuestras instalaciones, tratamientos y la relajante atmósfera que ofrecemos. 
                            <span class="text-rose-300 font-semibold">Déjate inspirar por cada detalle</span> 
                            que hemos creado para brindarte una experiencia de bienestar única.
                        </p>
                    </div>
                </div>
            </section>
        @endslot

        <!-- Fondo principal con destellos suaves -->
        <div class="relative bg-gradient-to-br from-white via-rose-50/30 to-pink-50/20 min-h-screen">
            <!-- Elementos decorativos de fondo -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute top-32 left-10 w-64 h-64 bg-rose-100/20 rounded-full blur-3xl"></div>
                <div class="absolute top-64 right-20 w-48 h-48 bg-pink-100/15 rounded-full blur-2xl"></div>
                <div class="absolute bottom-64 left-1/4 w-56 h-56 bg-rose-50/25 rounded-full blur-3xl"></div>
                <div class="absolute bottom-32 right-1/3 w-40 h-40 bg-pink-50/20 rounded-full blur-xl"></div>
            </div>

            <div class="relative z-10">
                <!-- Sección de Servicios -->
                <div>
                    <!-- Título de sección modernizado -->
                    <div class="py-20 px-6">
                        <div class="max-w-4xl mx-auto text-center">
                            <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-12 shadow-xl border border-rose-100/50 mb-16">
                                <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                                    Imágenes de nuestros 
                                    <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Servicios</span>
                                </h3>
                                <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Grid de carruseles de servicios -->
                    <div class="max-w-7xl mx-auto px-6 pb-20">
                        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                            @foreach ($organizedImages as $serviceName => $images)
                                <div class="group">
                                    <!-- Tarjeta del servicio -->
                                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-rose-100/50 hover:shadow-2xl hover:shadow-rose-500/10 transform hover:scale-[1.02] transition-all duration-500">
                                        <!-- Título del servicio -->
                                        <div class="p-6 bg-gradient-to-r from-rose-50 to-pink-50 border-b border-rose-100/50">
                                            <h4 class="text-2xl font-bold text-gray-800 text-center">{{ $serviceName }}</h4>
                                            <div class="w-16 h-0.5 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto mt-3 rounded-full"></div>
                                        </div>

                                        <!-- Carrusel -->
                                        <div class="relative">
                                            <div id="gallery-{{ $serviceName }}" class="relative w-full" data-carousel="slide">
                                                <!-- Carousel wrapper -->
                                                <div class="relative h-80 overflow-hidden">
                                                    @foreach ($images as $index => $image)
                                                        @php
                                                            $photo = Storage::url($image['path_images']);
                                                        @endphp

                                                        <div class="carousel-item {{ $loop->first ? 'active' : 'hidden' }} duration-700 ease-in-out"
                                                            data-carousel-item>
                                                            <img src="{{ $photo }}"
                                                                class="absolute block w-full h-full object-cover"
                                                                alt="{{ $serviceName }}"
                                                                onerror="this.onerror=null; this.parentElement.innerHTML=`<div class='absolute inset-0 bg-gradient-to-br from-rose-200 to-pink-200 flex items-center justify-center'>
                                                                    <div class='text-center text-white'>
                                                                        <svg class='w-16 h-16 mx-auto mb-4 opacity-80' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                                            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'/>
                                                                        </svg>
                                                                        <p class='text-lg font-bold'>{{ addslashes($serviceName) }}</p>
                                                                    </div>
                                                                </div>`;">
                                                            
                                                            <!-- Overlay sutil -->
                                                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Controles del carrusel modernizados -->
                                                <button type="button"
                                                    class="absolute top-1/2 left-4 -translate-y-1/2 z-30 flex items-center justify-center w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 hover:scale-110 transition-all duration-300 group focus:outline-none"
                                                    data-carousel-prev>
                                                    <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                    </svg>
                                                    <span class="sr-only">Previous</span>
                                                </button>
                                                
                                                <button type="button"
                                                    class="absolute top-1/2 right-4 -translate-y-1/2 z-30 flex items-center justify-center w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 hover:scale-110 transition-all duration-300 group focus:outline-none"
                                                    data-carousel-next>
                                                    <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                    <span class="sr-only">Next</span>
                                                </button>

                                                <!-- Indicadores de posición -->
                                                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                                    @foreach ($images as $index => $image)
                                                        <button class="w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors duration-200 {{ $loop->first ? 'bg-white' : '' }}"></button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Footer de la tarjeta -->
                                        <div class="p-4 bg-gradient-to-r from-rose-50/50 to-pink-50/50">
                                            <div class="flex items-center justify-center gap-2 text-sm text-gray-600">
                                                <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span>{{ count($images) }} {{ count($images) == 1 ? 'imagen' : 'imágenes' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sección de Galería del Negocio -->
                <div class="pb-20">
                    <!-- Título de sección modernizado -->
                    <div class="px-6 mb-16">
                        <div class="max-w-4xl mx-auto text-center">
                            <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-12 shadow-xl border border-rose-100/50">
                                <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                                    Galería de nuestro 
                                    <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Negocio</span>
                                </h3>
                                <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full mb-6"></div>
                                <p class="text-lg text-gray-600">
                                    Conoce nuestras instalaciones y el ambiente que hemos creado especialmente para ti
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor para imágenes generales -->
                    <div class="max-w-7xl mx-auto px-6">
                        <div class="bg-white/60 backdrop-blur-sm rounded-3xl p-12 shadow-xl border border-rose-100/50 text-center">
                            <div class="flex flex-col items-center gap-6">
                                <div class="w-20 h-20 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full flex items-center justify-center">
                                    <svg class="w-10 h-10 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-2xl font-bold text-gray-800 mb-2">Próximamente</h4>
                                    <p class="text-gray-600">Estamos preparando una galería completa de nuestras instalaciones</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-front>
</div>