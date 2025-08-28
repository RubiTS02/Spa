<div>
    @php
        // Datos de prueba si no existen las secciones
        if (!isset($sections)) {
            $sections = [
                [
                    'id' => 1,
                    'name' => 'Masajes Relajantes',
                    'description' => 'Experimenta la máxima relajación con nuestros masajes especializados que alivian el estrés y rejuvenecen tu cuerpo.',
                    'path' => 'images/masajes.jpg'
                ],
                [
                    'id' => 2, 
                    'name' => 'Cuidados Faciales',
                    'description' => 'Rejuvenece tu piel con nuestros tratamientos faciales premium diseñados para cada tipo de piel.',
                    'path' => 'images/faciales.jpg'
                ],
                [
                    'id' => 3,
                    'name' => 'Aromaterapia',
                    'description' => 'Sumérgete en una experiencia sensorial única con nuestros aceites esenciales y aromas relajantes.',
                    'path' => 'images/aromaterapia.jpg'
                ],
                [
                    'id' => 4,
                    'name' => 'Terapias Corporales',
                    'description' => 'Disfruta de tratamientos corporales completos que nutren y revitalizan tu piel de pies a cabeza.',
                    'path' => 'images/corporales.jpg'
                ]
            ];
        }
    @endphp
    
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
                            Nuestros 
                            <span class="bg-gradient-to-r from-rose-300 to-pink-300 bg-clip-text text-transparent">
                                Servicios
                            </span>
                        </h2>
                        
                        <!-- Línea decorativa animada -->
                        <div class="w-32 h-1 bg-gradient-to-r from-rose-300 via-pink-300 to-rose-300 mx-auto rounded-full mb-8 animate-pulse"></div>
                    </div>
                    
                    <!-- Descripción mejorada -->
                    <div class="mb-10">
                        <p class="font-sans text-lg md:text-xl lg:text-2xl text-white/90 max-w-4xl text-center mx-auto leading-relaxed">
                            Te ofrecemos una amplia gama de servicios diseñados para tu bienestar y relajación. 
                            Explora nuestras secciones para encontrar el tratamiento perfecto que te ayude a 
                            rejuvenecer y disfrutar de un momento de paz. Desde masajes relajantes hasta cuidados 
                            faciales y paquetes completos, cada servicio está pensado para ofrecerte una 
                            <span class="text-rose-300 font-semibold">experiencia de spa inigualable</span>.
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

            <div class="relative z-10 py-20">
                <!-- Grid de servicios -->
                <div class="max-w-7xl mx-auto px-6 space-y-16">
                    @php
                        $i = 0;
                    @endphp
                    @if(isset($sections) && count($sections) > 0)
                        @foreach ($sections as $item)
                        @php
                            $isPair_num = $i;
                            $isPair_num = $isPair_num % 2;
                            $bg = Storage::url($item['path']);
                            $i++;
                        @endphp
                        
                        @if ($isPair_num == 0)
                            <!-- Servicio par (imagen izquierda, contenido derecha) -->
                            <div class="group">
                                <a href="{{ route('section', ['id' => $item['id']]) }}" class="block">
                                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-rose-100/50 hover:shadow-2xl hover:shadow-rose-500/10 transform hover:scale-[1.02] transition-all duration-500">
                                        <div class="flex flex-col lg:flex-row min-h-[500px]">
                                            <!-- Imagen -->
                                            <div class="lg:w-1/2 relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-black/20 z-10"></div>
                                                <img class="object-cover w-full h-full transition-all duration-700 group-hover:scale-110" 
                                                     src="{{ $bg }}" 
                                                     alt="{{ $item['name'] }}"
                                                     onerror="this.onerror=null; this.parentElement.innerHTML=`<div class='w-full h-full bg-gradient-to-br from-rose-200 to-pink-200 flex items-center justify-center'>
                                                         <div class='text-center text-white'>
                                                             <svg class='w-16 h-16 mx-auto mb-4 opacity-80' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                                 <path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'/>
                                                             </svg>
                                                             <p class='text-lg font-bold'>{{ addslashes($item['name']) }}</p>
                                                         </div>
                                                     </div>`;">
                                                
                                                <!-- Overlay decorativo -->
                                                <div class="absolute inset-0 bg-gradient-to-tr from-rose-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                            </div>
                                            
                                            <!-- Contenido -->
                                            <div class="lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center relative">
                                                <!-- Elemento decorativo -->
                                                <div class="absolute top-8 right-8 w-16 h-16 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full opacity-50"></div>
                                                
                                                <div class="relative z-10">
                                                    <!-- Título -->
                                                    <h3 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-gray-800 mb-6 leading-tight">
                                                        {{ $item['name'] }}
                                                    </h3>
                                                    
                                                    <!-- Línea decorativa -->
                                                    <div class="w-16 h-1 bg-gradient-to-r from-rose-400 to-pink-400 rounded-full mb-6"></div>
                                                    
                                                    <!-- Descripción -->
                                                    <p class="text-lg lg:text-xl text-gray-600 leading-relaxed mb-8">
                                                        {{ $item['description'] }}
                                                    </p>
                                                    
                                                    <!-- Botón de acción -->
                                                    <div class="inline-flex items-center gap-3 text-rose-500 font-semibold text-lg group-hover:text-rose-600 transition-colors duration-300">
                                                        <span>Explorar servicio</span>
                                                        <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @else
                            <!-- Servicio impar (contenido izquierda, imagen derecha) -->
                            <div class="group">
                                <a href="{{ route('section', ['id' => $item['id']]) }}" class="block">
                                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-rose-100/50 hover:shadow-2xl hover:shadow-rose-500/10 transform hover:scale-[1.02] transition-all duration-500">
                                        <div class="flex flex-col lg:flex-row-reverse min-h-[500px]">
                                            <!-- Imagen -->
                                            <div class="lg:w-1/2 relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-l from-transparent to-black/20 z-10"></div>
                                                <img class="object-cover w-full h-full transition-all duration-700 group-hover:scale-110" 
                                                     src="{{ $bg }}" 
                                                     alt="{{ $item['name'] }}"
                                                     onerror="this.onerror=null; this.parentElement.innerHTML=`<div class='w-full h-full bg-gradient-to-br from-rose-200 to-pink-200 flex items-center justify-center'>
                                                         <div class='text-center text-white'>
                                                             <svg class='w-16 h-16 mx-auto mb-4 opacity-80' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                                                 <path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'/>
                                                             </svg>
                                                             <p class='text-lg font-bold'>{{ addslashes($item['name']) }}</p>
                                                         </div>
                                                     </div>`;">
                                                
                                                <!-- Overlay decorativo -->
                                                <div class="absolute inset-0 bg-gradient-to-tl from-rose-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                                            </div>
                                            
                                            <!-- Contenido -->
                                            <div class="lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center relative">
                                                <!-- Elemento decorativo -->
                                                <div class="absolute top-8 left-8 w-16 h-16 bg-gradient-to-br from-pink-100 to-rose-100 rounded-full opacity-50"></div>
                                                
                                                <div class="relative z-10 lg:text-right">
                                                    <!-- Título -->
                                                    <h3 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-gray-800 mb-6 leading-tight">
                                                        {{ $item['name'] }}
                                                    </h3>
                                                    
                                                    <!-- Línea decorativa -->
                                                    <div class="w-16 h-1 bg-gradient-to-r from-pink-400 to-rose-400 rounded-full mb-6 lg:ml-auto"></div>
                                                    
                                                    <!-- Descripción -->
                                                    <p class="text-lg lg:text-xl text-gray-600 leading-relaxed mb-8">
                                                        {{ $item['description'] }}
                                                    </p>
                                                    
                                                    <!-- Botón de acción -->
                                                    <div class="inline-flex items-center gap-3 text-rose-500 font-semibold text-lg group-hover:text-rose-600 transition-colors duration-300 lg:justify-end">
                                                        <svg class="w-6 h-6 transform group-hover:-translate-x-2 transition-transform duration-300 order-1 lg:order-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                                                        </svg>
                                                        <span>Explorar servicio</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                @else
                    <!-- Estado vacío cuando no hay secciones -->
                    <div class="text-center py-20">
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-12 shadow-xl border border-rose-100/50 max-w-2xl mx-auto">
                            <svg class="w-16 h-16 mx-auto mb-6 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Servicios en preparación</h3>
                            <p class="text-gray-600">Estamos trabajando en traerte los mejores servicios de spa. ¡Vuelve pronto!</p>
                        </div>
                    </div>
                @endif
                </div>

                <!-- Sección de llamada a la acción -->
                <section class="mt-32 mb-20 px-6">
                    <div class="max-w-4xl mx-auto text-center">
                        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-12 shadow-xl border border-rose-100/50">
                            <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                                ¿Listo para tu experiencia de 
                                <span class="bg-gradient-to-r from-rose-500 to-pink-500 bg-clip-text text-transparent">relajación perfecta</span>?
                            </h3>
                            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                                Reserva tu cita y déjanos consentirte con nuestros tratamientos especializados
                            </p>
                            <a href="{{ route('login') }}">
                                <button class="group py-4 px-10 text-lg font-bold bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 text-white rounded-full shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                                    <span class="relative z-10 flex items-center gap-3">
                                        Reservar ahora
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
        </div>
        <!-- Mapa de ubicación -->
        <section class="px-6 mt-32 mb-20">
            <div class="max-w-6xl mx-auto text-center">
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-8 md:p-12 shadow-xl border border-rose-100/50">
                    <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                        Encuéntranos en el mapa
                    </h3>
                    <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                        Visítanos en nuestra ubicación física para disfrutar de una experiencia relajante y reconfortante.
                    </p>
                    <div class="relative w-full pb-[56.25%] rounded-lg overflow-hidden">
                        <iframe class="absolute top-0 left-0 w-full h-full rounded-lg"
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1112.2110466464007!2d-98.74320512450865!3d20.117557679553578!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d109fe9bc02f25%3A0x814f3b02cef56521!2sCalle%20Gral.%20Vicente%20Segura%20200%2C%20Revoluci%C3%B3n%2C%2042060%20Pachuca%20de%20Soto%2C%20Hgo.!5e1!3m2!1ses!2smx!4v1728857565273!5m2!1ses!2smx"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>
    </x-front>
</div>