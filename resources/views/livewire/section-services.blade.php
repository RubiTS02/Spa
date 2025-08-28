<div>
    <x-front>
        @slot('header')
            <!-- Header mejorado con gradientes y elementos decorativos -->
            <section class="relative w-full min-h-[500px] py-24 px-5 text-white font-sans tracking-wide bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('/images/fondo_home.jpg')">
                <!-- Overlay mejorado -->
                <div class="absolute inset-0 bg-gradient-to-br from-black/60 via-black/40 to-black/70"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                
                <!-- Elementos decorativos flotantes -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full blur-2xl animate-pulse"></div>
                    <div class="absolute top-32 right-16 w-12 h-12 bg-rose-300/20 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
                    <div class="absolute bottom-32 left-1/4 w-8 h-8 bg-pink-300/15 rounded-full blur-lg animate-pulse" style="animation-delay: 2s;"></div>
                    <div class="absolute bottom-20 right-1/3 w-16 h-16 bg-white/5 rounded-full blur-2xl animate-pulse" style="animation-delay: 0.5s;"></div>
                </div>

                <div class="relative z-10 md:mt-10 mt-2 lg:px-10 md:px-5 flex flex-col items-center gap-9">
                    <!-- Título principal con animación -->
                    <div class="text-center">
                        <h2 class="text-center text-white lg:text-6xl md:text-5xl text-4xl font-bold font-sans uppercase mb-6 tracking-wide">
                            NUESTROS
                            <span class="bg-gradient-to-r from-rose-300 to-pink-300 bg-clip-text text-transparent">
                                SERVICIOS
                            </span>
                        </h2>
                        <!-- Línea decorativa animada -->
                        <div class="w-32 h-1 bg-gradient-to-r from-rose-300 via-pink-300 to-rose-300 mx-auto rounded-full mb-8 animate-pulse"></div>
                    </div>

                    <!-- Descripción mejorada -->
                    <div class="lg:max-w-[80%] md:max-w-[90%] max-w-[95%] w-full">
                        <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 border border-white/20">
                            <h4 class="text-center text-white md:text-xl text-lg font-light leading-relaxed">
                                Te ofrecemos una amplia gama de servicios diseñados para tu bienestar y relajación. Explora nuestras
                                secciones para encontrar el tratamiento perfecto que te ayude a rejuvenecer y disfrutar de un
                                momento de paz. Desde masajes relajantes hasta cuidados faciales y paquetes completos, cada servicio
                                está pensado para ofrecerte una experiencia de spa inigualable.
                            </h4>
                        </div>
                    </div>
                </div>
            </section>
        @endslot

        <!-- Fondo principal con gradientes y elementos decorativos -->
        <div class="relative bg-gradient-to-br from-white via-rose-50/20 to-pink-50/15 min-h-screen">
            <!-- Elementos decorativos de fondo -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute top-32 left-10 w-64 h-64 bg-rose-100/15 rounded-full blur-3xl"></div>
                <div class="absolute top-64 right-20 w-48 h-48 bg-pink-100/10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-64 left-1/4 w-56 h-56 bg-rose-50/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-32 right-1/3 w-40 h-40 bg-pink-50/15 rounded-full blur-xl"></div>
            </div>

            <div class="relative z-10 mt-20 pb-20">
                @php
                    $i = 0;
                @endphp
                @foreach ($sections as $item)
                    @php
                        $isPair_num = $i;
                        $isPair_num = $isPair_num % 2;
                        if ($isPair_num == 0) {
                            $par = 'flex-row-reverse';
                        } else {
                            $par = 'flex-row';
                        }
                        $i++;
                        $bg = Storage::url($item['path']);
                    @endphp

                    @if ($par == 'flex-row')
                        <a href="{{route('section', ['id' => $item['id'] ])}}" class="group block">
                            <div class="relative mx-6 mb-16 rounded-3xl overflow-hidden shadow-2xl hover:shadow-rose-500/20 transform hover:scale-[1.02] transition-all duration-700">
                                <!-- Imagen de fondo -->
                                <div style="background-image:url('{{ $bg }}');" 
                                     class="flex lg:flex-row mt-5 flex-col-reverse py-20 bg-no-repeat bg-cover bg-center min-h-[400px] relative">
                                    
                                    <!-- Overlay con gradiente -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-black/50 group-hover:from-rose-900/80 group-hover:via-pink-900/40 group-hover:to-rose-900/60 transition-all duration-700"></div>
                                    
                                    <!-- Contenido -->
                                    <div class="relative z-10 flex lg:flex-row flex-col-reverse items-center justify-between w-full px-8 lg:px-16 gap-8">
                                        <!-- Descripción -->
                                        <div class="flex-1 lg:max-w-[50%]">
                                            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 group-hover:bg-white/15 transition-all duration-500">
                                                <p class="text-center lg:text-left text-white lg:text-2xl md:text-xl text-lg font-light leading-relaxed">
                                                    {{ $item['description'] }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Título -->
                                        <div class="flex-1 lg:max-w-[50%] lg:text-right text-center">
                                            <h3 class="text-white text-4xl lg:text-6xl font-bold mb-4 group-hover:text-rose-200 transition-colors duration-500 drop-shadow-2xl">
                                                {{ $item['name'] }}
                                            </h3>
                                            <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 lg:ml-auto mx-auto rounded-full group-hover:from-rose-300 group-hover:to-pink-300 transition-all duration-500"></div>
                                        </div>
                                    </div>

                                    <!-- Elementos decorativos -->
                                    <div class="absolute top-6 left-6 w-8 h-8 bg-white/20 rounded-full blur-sm opacity-60 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    <div class="absolute bottom-6 right-6 w-12 h-12 bg-rose-300/20 rounded-full blur-lg opacity-60 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>

                                <!-- Indicador de hover -->
                                <div class="absolute inset-0 border-4 border-transparent group-hover:border-rose-300/30 rounded-3xl transition-all duration-500"></div>
                            </div>
                        </a>
                    @else
                        <a href="{{route('section', ['id' => $item['id'] ])}}" class="group block">
                            <div class="relative mx-6 mb-16 rounded-3xl overflow-hidden shadow-2xl hover:shadow-rose-500/20 transform hover:scale-[1.02] transition-all duration-700">
                                <!-- Imagen de fondo -->
                                <div style="background-image:url('{{ $bg }}');" 
                                     class="flex lg:flex-row-reverse mt-5 flex-col-reverse py-20 bg-no-repeat bg-cover bg-center min-h-[400px] relative">
                                    
                                    <!-- Overlay con gradiente -->
                                    <div class="absolute inset-0 bg-gradient-to-l from-black/70 via-black/30 to-black/50 group-hover:from-rose-900/80 group-hover:via-pink-900/40 group-hover:to-rose-900/60 transition-all duration-700"></div>
                                    
                                    <!-- Contenido -->
                                    <div class="relative z-10 flex lg:flex-row-reverse flex-col-reverse items-center justify-between w-full px-8 lg:px-16 gap-8">
                                        <!-- Descripción -->
                                        <div class="flex-1 lg:max-w-[50%]">
                                            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 group-hover:bg-white/15 transition-all duration-500">
                                                <p class="text-center lg:text-right text-white lg:text-2xl md:text-xl text-lg font-light leading-relaxed">
                                                    {{ $item['description'] }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Título -->
                                        <div class="flex-1 lg:max-w-[50%] lg:text-left text-center">
                                            <h3 class="text-white text-4xl lg:text-6xl font-bold mb-4 group-hover:text-rose-200 transition-colors duration-500 drop-shadow-2xl">
                                                {{ $item['name'] }}
                                            </h3>
                                            <div class="w-24 h-1 bg-gradient-to-r from-rose-400 to-pink-400 lg:mr-auto mx-auto rounded-full group-hover:from-rose-300 group-hover:to-pink-300 transition-all duration-500"></div>
                                        </div>
                                    </div>

                                    <!-- Elementos decorativos -->
                                    <div class="absolute top-6 right-6 w-8 h-8 bg-white/20 rounded-full blur-sm opacity-60 group-hover:opacity-100 transition-opacity duration-500"></div>
                                    <div class="absolute bottom-6 left-6 w-12 h-12 bg-pink-300/20 rounded-full blur-lg opacity-60 group-hover:opacity-100 transition-opacity duration-500"></div>
                                </div>

                                <!-- Indicador de hover -->
                                <div class="absolute inset-0 border-4 border-transparent group-hover:border-rose-300/30 rounded-3xl transition-all duration-500"></div>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </x-front>
</div>