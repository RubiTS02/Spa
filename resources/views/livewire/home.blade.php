<div>
    <x-front>
        @slot('header')
            <section class="relative w-full min-h-[600px] py-24 px-5 text-white font-sans tracking-wide bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('/images/fondo_home.jpg')">
                <!-- Overlay mejorado -->
                <div class="absolute inset-0 bg-gradient-to-br from-black/50 via-black/30 to-black/60"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                
                <!-- Elementos decorativos flotantes -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-20 left-10 w-24 h-24 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
                    <div class="absolute top-40 right-16 w-16 h-16 bg-rose-300/20 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
                    <div class="absolute bottom-32 left-1/4 w-12 h-12 bg-pink-300/15 rounded-full blur-lg animate-pulse" style="animation-delay: 2s;"></div>
                    <div class="absolute bottom-20 right-1/3 w-20 h-20 bg-white/5 rounded-full blur-2xl animate-pulse" style="animation-delay: 0.5s;"></div>
                </div>
                
                <div class="relative z-10 flex flex-col justify-center items-center h-full max-w-6xl mx-auto">
                    <!-- Título principal con animación -->
                    <div class="text-center mb-8">
                        <h2 class="font-sans text-3xl md:text-5xl lg:text-6xl text-white mb-6 max-w-4xl text-center mx-auto leading-tight font-bold">
                            Bienvenido a tu 
                            <span class="bg-gradient-to-r from-rose-300 to-pink-300 bg-clip-text text-transparent">
                                Oasis de Tranquilidad
                            </span>
                        </h2>
                        
                        <!-- Línea decorativa animada -->
                        <div class="w-32 h-1 bg-gradient-to-r from-rose-300 via-pink-300 to-rose-300 mx-auto rounded-full mb-8 animate-pulse"></div>
                    </div>
                    
                    <!-- Descripción con efecto typewriter -->
                    <div class="mb-10 min-h-[60px] flex items-center justify-center">
                        <h4 class="font-sans text-lg md:text-xl lg:text-2xl text-white/90 max-w-3xl text-center mx-auto">
                            <span id="description" class="inline-block"></span>
                            <span class="inline-block w-0.5 h-6 bg-rose-300 ml-1 animate-pulse"></span>
                        </h4>
                    </div>
                    
                    <!-- Botón mejorado -->
                    <div class="transform hover:scale-105 transition-transform duration-300">
                        <a href="{{ route('login') }}">
                            <button type="button"
                                class="group relative py-4 px-10 text-lg font-bold bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 text-white rounded-full shadow-2xl hover:shadow-rose-500/25 transition-all duration-500 overflow-hidden">
                                <span class="relative z-10 flex items-center gap-3">
                                    CONOCER MÁS
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </span>
                                <!-- Efecto de brillo -->
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                            </button>
                        </a>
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
                <!-- Servicios Destacados -->
                <section class="py-20 px-6">
                    <div class="max-w-7xl mx-auto">
                        <!-- Título de sección -->
                        <div class="text-center mb-16">
                            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                                Servicios <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Destacados</span>
                            </h2>
                            <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full mb-6"></div>
                            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                                Descubre nuestros tratamientos más populares diseñados para tu bienestar
                            </p>
                        </div>

                        <!-- Grid de servicios -->
                        <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-8 justify-items-center">
                            @php
                                $i = 0;
                            @endphp
                            @foreach ($sections as $item)
                                @php
                                    $bg = Storage::url($item['path']);
                                    $i++;
                                @endphp
                                @if ($i <= 3)
                                    <div class="group transform hover:scale-105 transition-all duration-500">
                                        <div class="w-[320px] h-[420px] relative rounded-3xl shadow-xl bg-white overflow-hidden border border-rose-100/50 hover:shadow-2xl hover:shadow-rose-500/10">
                                            <a href="{{ route('section', ['id' => $item['id']]) }}">
                                                <div class="relative h-full">
                                                    <img class="object-cover w-full h-full transition-all duration-500 group-hover:scale-110" 
                                                         src="{{ $bg }}" 
                                                         onerror="this.onerror=null; this.parentElement.innerHTML=`<div class='w-full h-full bg-gradient-to-br from-rose-200 to-pink-200 flex items-center justify-center'>
                                                             <div class='text-center text-white'>
                                                                 <svg class='w-16 h-16 mx-auto mb-4 opacity-80' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                                     <path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'/>
                                                                 </svg>
                                                                 <p class='text-lg font-bold'>{{ addslashes($item['name']) }}</p>
                                                             </div>
                                                         </div>`;">
                                                    
                                                    <!-- Overlay con gradiente -->
                                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-60"></div>
                                                    
                                                    <!-- Overlay de hover -->
                                                    <div class="absolute inset-0 bg-gradient-to-t from-rose-600/80 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                                                        <div class="text-center p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                                            <p class="text-white text-lg leading-relaxed mb-4">
                                                                {{ $item['description'] ?? 'Descripción no disponible' }}
                                                            </p>
                                                            <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-white text-sm font-medium">
                                                                <span>Ver más</span>
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            
                                            <!-- Título del servicio -->
                                            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20">
                                                <div class="bg-white/95 backdrop-blur-md rounded-full px-6 py-3 border border-white/50 shadow-lg">
                                                    <span class="text-gray-800 text-lg font-bold uppercase">{{ $item['name'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Sombra decorativa -->
                                        <div class="absolute -inset-4 bg-gradient-to-r from-rose-500/10 to-pink-500/10 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 -z-10"></div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Botón ver todos -->
                        <div class="flex justify-center mt-16">
                            <a href="{{ route('section_services') }}">
                                <button class="group py-4 px-10 text-lg font-bold bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 text-white rounded-full shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                    <span class="relative z-10 flex items-center gap-3">
                                        Todos nuestros servicios
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                                </button>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Testimonios -->
                <section class="py-20 px-6 bg-gradient-to-br from-white via-rose-50/20 to-pink-50/10">
                    <div class="max-w-7xl mx-auto">
                        <!-- Título de sección -->
                        <div class="text-center mb-16">
                            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                                Lo que dicen nuestros <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">clientes</span>
                            </h2>
                            <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full mb-6"></div>
                            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                                Descubre lo que opinan quienes ya han vivido una experiencia de relajación total con nosotros.
                            </p>
                        </div>

                        <!-- Grid de testimonios -->
                        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 xl:grid-cols-3">
                            <!-- Testimonio 1 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "Increíble atención y ambiente relajante. Volveré sin duda."
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/women/68.jpg" alt="Laura Méndez">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Laura Méndez</h4>
                                        <p class="text-sm text-gray-500">Cliente frecuente</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonio 2 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "Los masajes fueron excepcionales, me ayudaron mucho con el estrés."
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/men/35.jpg" alt="Carlos Ruiz">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Carlos Ruiz</h4>
                                        <p class="text-sm text-gray-500">Consultor</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonio 3 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "Una experiencia única desde la entrada hasta el último minuto."
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/women/45.jpg" alt="Sandra López">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Sandra López</h4>
                                        <p class="text-sm text-gray-500">Diseñadora gráfica</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonio 4 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "La atención fue excelente y el ambiente súper relajante. Me encantó cada detalle."
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/women/68.jpg" alt="Claudia Pérez">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Claudia Pérez</h4>
                                        <p class="text-sm text-gray-500">Diseñadora Gráfica</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonio 5 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "Un lugar mágico, perfecto para desconectar del estrés del trabajo. Volveré muy pronto."
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/men/35.jpg" alt="Andrés Gómez">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Andrés Gómez</h4>
                                        <p class="text-sm text-gray-500">Ingeniero de Software</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonio 6 -->
                            <div class="group bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl border border-rose-100/50 transform hover:-translate-y-2 transition-all duration-300">
                                <div class="mb-6">
                                    <div class="flex text-rose-400 mb-4">
                                        @for($star = 1; $star <= 5; $star++)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 leading-relaxed text-lg">
                                        "Los tratamientos son increíbles y el personal muy profesional. ¡Totalmente recomendado!"
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <img class="w-14 h-14 rounded-full object-cover ring-4 ring-rose-100" src="https://randomuser.me/api/portraits/women/22.jpg" alt="Marcela Ruiz">
                                    <div class="ml-4">
                                        <h4 class="font-bold text-gray-800">Marcela Ruiz</h4>
                                        <p class="text-sm text-gray-500">Coach de Vida</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="mt-10 mb-20">
                    <section class="py-20 px-6">
                        <div class="max-w-7xl mx-auto">
                            <!-- Título de sección -->
                            <div class="text-center mb-16">
                                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-4">
                                    Productos <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">Destacados</span>
                                </h2>
                                <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 mx-auto rounded-full mb-6"></div>
                                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                                    Consiéntete con nuestras recomendaciones exclusivas
                                </p>
                            </div>

                            <!-- Grid de productos -->
                            <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-8 justify-items-center">
                                @for ($j = 0; $j < 3; $j++)
                                    <div class="group transform hover:scale-105 transition-all duration-500">
                                        <div class="w-[320px] h-[420px] relative rounded-3xl shadow-xl bg-white overflow-hidden border border-rose-100/50 hover:shadow-2xl hover:shadow-rose-500/10">
                                            <div class="relative h-full">
                                                <img class="object-cover w-full h-full transition-all duration-500 group-hover:scale-110" 
                                                     src="/images/product.jpeg" 
                                                     alt="Producto {{ $j+1 }}">
                                                
                                                <!-- Overlay con gradiente -->
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-60"></div>

                                                <!-- Overlay de hover -->
                                                <div class="absolute inset-0 bg-gradient-to-t from-rose-600/80 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center">
                                                    <div class="text-center p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                                        <p class="text-white text-lg leading-relaxed mb-4">
                                                            Producto de relajación para el hogar.
                                                        </p>
                                                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-white text-sm font-medium">
                                                            <span>Ver más</span>
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Título del producto -->
                                            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20">
                                                <div class="bg-white/95 backdrop-blur-md rounded-full px-6 py-3 border border-white/50 shadow-lg text-center">
                                                    <span class="text-gray-800 text-lg font-bold uppercase">Producto {{ $j+1 }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Sombra decorativa -->
                                        <div class="absolute -inset-4 bg-gradient-to-r from-rose-500/10 to-pink-500/10 rounded-3xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 -z-10"></div>
                                    </div>
                                @endfor
                            </div>

                            <!-- Botón ver todos -->
                             <div class="flex justify-center mt-16">
                            <a href="{{ route('section_services') }}">
                                <button class="group py-4 px-10 text-lg font-bold bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 text-white rounded-full shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                    <span class="relative z-10 flex items-center gap-3">
                                        Todos nuestros servicios
                                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                                </button>
                            </a>
                        </div>
                        </div>
                    </section>
                </div>
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const text = "Descubre bienestar, belleza y relajación total.";
                const target = document.getElementById("description");
                let index = 0;

                function type() {
                    if (index < text.length) {
                        target.innerHTML += text.charAt(index);
                        index++;
                        setTimeout(type, 20); // much faster speed
                    }
                }

                target.innerHTML = "";
                type();
            });
        </script>
        @endpush
    </x-front>
</div>
