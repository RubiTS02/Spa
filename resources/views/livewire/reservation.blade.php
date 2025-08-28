<div>
    <x-front>
        <div class="min-h-screen">
            @if (!$reservation_confirm)
                <!-- Formulario de Reservación -->
                <div class="relative overflow-hidden">
                    <!-- Fondo decorativo estilo Apple -->
                    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                        <div class="absolute top-0 left-0 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse"></div>
                        <div class="absolute top-0 right-0 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse animation-delay-2000"></div>
                        <div class="absolute bottom-0 left-1/2 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse animation-delay-4000"></div>
                    </div>

                    <div class="relative z-10 py-16 px-6">
                        <!-- Título principal -->
                        <div class="text-center mb-12">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full mb-6 shadow-lg">
                                <svg class="w-10 h-10 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a1 1 0 011 1v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8a1 1 0 011-1h3z"/>
                                </svg>
                            </div>
                            <h1 class="text-4xl md:text-5xl lg:text-6xl text-gray-800 font-semibold mb-4 leading-tight font-Kulim uppercase">
                                HACER MI RESERVACIÓN
                            </h1>
                            <div class="w-24 h-1 bg-gradient-to-r from-rose-300 to-pink-300 mx-auto rounded-full mb-8"></div>
                            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                                Completa los siguientes datos para confirmar tu cita y disfrutar de nuestros servicios
                            </p>
                        </div>

                        <!-- Información del servicio -->
                        <div class="max-w-4xl mx-auto mb-12">
                            <div class="bg-white rounded-3xl shadow-xl p-8 border border-rose-100">
                                <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">
                                    Detalles del Servicio
                                </h2>
                                
                                <div class="grid md:grid-cols-3 gap-6">
                                    <!-- Nombre del servicio -->
                                    <div class="text-center p-6 bg-gradient-to-br from-rose-50 to-pink-50 rounded-2xl border border-rose-100">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-rose-100 rounded-full mb-4">
                                            <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <p class="font-Kulim text-lg font-semibold text-gray-700 mb-2">Nombre del servicio</p>
                                        <p class="font-Kulim text-xl font-light text-gray-900">{{ $service_info['name'] }}</p>
                                    </div>

                                    <!-- Precio -->
                                    <div class="text-center p-6 bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl border border-emerald-100">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-emerald-100 rounded-full mb-4">
                                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                            </svg>
                                        </div>
                                        <p class="font-Kulim text-lg font-semibold text-gray-700 mb-2">Precio</p>
                                        <p class="font-Kulim text-2xl font-bold text-emerald-600">${{ $service_info['price'] }}</p>
                                    </div>

                                    <!-- Duración -->
                                    <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-100">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-4">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <p class="font-Kulim text-lg font-semibold text-gray-700 mb-2">Duración</p>
                                        <p class="font-Kulim text-xl font-light text-gray-900">{{ $service_info['duration'] }} Minutos</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario de selección -->
                        <div class="max-w-2xl mx-auto">
                            <div class="bg-white rounded-3xl shadow-xl p-8 border border-rose-100">
                                <h3 class="text-2xl font-bold text-gray-800 mb-8 text-center">
                                    Selecciona Fecha y Hora
                                </h3>

                                <div class="space-y-8">
                                    <!-- Selector de fecha -->
                                    <div class="space-y-4">
                                        <label class="block text-lg font-semibold text-gray-700 font-Kulim">
                                            <span class="flex items-center gap-3 mb-3">
                                                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a1 1 0 011 1v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8a1 1 0 011-1h3z"/>
                                                </svg>
                                                Fecha de la Cita
                                            </span>
                                        </label>
                                        
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z" />
                                                </svg>
                                            </div>
                                            <input wire:model.lazy='date' wire:change='hours' id="default-datepicker" type="date"
                                                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-200 text-gray-900 text-lg rounded-2xl focus:ring-4 focus:ring-rose-100 focus:border-rose-300 transition-all duration-300 hover:border-rose-200">
                                        </div>

                                        @error('date')
                                            <div class="p-4 text-sm text-red-700 bg-red-100 rounded-xl border border-red-200 flex items-center gap-3" role="alert">
                                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <div>
                                                    <span class="font-semibold">Error:</span> {{ $message }}
                                                </div>
                                            </div>
                                        @enderror
                                    </div>

                                    <!-- Selector de hora -->
                                    <div class="space-y-4">
                                        <label class="block text-lg font-semibold text-gray-700 font-Kulim">
                                            <span class="flex items-center gap-3 mb-3">
                                                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Hora Disponible
                                            </span>
                                        </label>

                                        <div class="relative">
                                            <select wire:model.live='time' 
                                                class="w-full px-4 py-4 bg-gray-50 border-2 border-gray-200 text-gray-900 text-lg rounded-2xl focus:ring-4 focus:ring-rose-100 focus:border-rose-300 transition-all duration-300 hover:border-rose-200 appearance-none">
                                                <option value="null" selected disabled>
                                                    @if($date)
                                                        Seleccionar una Hora
                                                    @else
                                                        Primero selecciona una fecha
                                                    @endif
                                                </option>
                                                @if ($date)
                                                    @foreach ($times as $item)
                                                        @php
                                                            $timestamp = strtotime($item['hour']);
                                                        @endphp
                                                        <option value="{{ $item['hour'] }}" {{ $item['state'] }}>
                                                            {{ date('h:i A', $timestamp) }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Botón de reservar -->
                                    <div class="pt-6">
                                        <button wire:click='reservate' type="button"
                                            class="w-full py-4 px-8 text-lg font-bold text-white bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-rose-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                            <span class="flex items-center justify-center gap-3">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Confirmar Reservación
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <!-- Confirmación de Reservación -->
                <div class="relative overflow-hidden py-20 px-6">
                    <!-- Fondo decorativo estilo Apple -->
                    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                        <div class="absolute top-0 left-0 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse"></div>
                        <div class="absolute top-0 right-0 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse animation-delay-2000"></div>
                        <div class="absolute bottom-0 left-1/2 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-2xl animate-pulse animation-delay-4000"></div>
                    </div>

                    <div class="relative z-10 max-w-4xl mx-auto text-center">
                        <!-- Ícono de éxito -->
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full mb-8 shadow-xl">
                            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <!-- Animación de confeti -->
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-full h-full pointer-events-none">
                            <div class="absolute top-20 left-1/4 w-3 h-3 bg-rose-300 rounded-full animate-bounce" style="animation-delay: 0.1s;"></div>
                            <div class="absolute top-32 right-1/4 w-2 h-2 bg-pink-300 rounded-full animate-bounce" style="animation-delay: 0.3s;"></div>
                            <div class="absolute top-24 left-1/3 w-2 h-2 bg-purple-300 rounded-full animate-bounce" style="animation-delay: 0.5s;"></div>
                            <div class="absolute top-28 right-1/3 w-3 h-3 bg-green-300 rounded-full animate-bounce" style="animation-delay: 0.2s;"></div>
                        </div>

                        <!-- Título de éxito -->
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-800 mb-6 leading-tight">
                            🎉 ¡Reservación Confirmada!
                        </h1>
                        
                        <!-- Línea decorativa -->
                        <div class="w-32 h-1 bg-gradient-to-r from-green-400 to-emerald-400 mx-auto rounded-full mb-8"></div>

                        <!-- Mensaje principal -->
                        <div class="bg-white rounded-3xl shadow-xl p-8 mb-8 border border-green-100">
                            <p class="text-lg md:text-xl text-gray-600 leading-relaxed mb-6">
                                Tu reservación ha sido procesada exitosamente. Hemos guardado todos los detalles de tu cita.
                            </p>
                            
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
                                <p class="text-lg text-gray-700">
                                    Puedes revisar los detalles y verificar el estado de tu reservación en tu 
                                    <a href="{{route('my_profile')}}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold hover:underline transition-colors duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Perfil
                                    </a>
                                </p>
                            </div>
                        </div>

                        <!-- Cards informativos -->
                        <div class="grid md:grid-cols-3 gap-6 mb-12">
                            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                                <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Confirmación Rápida</h3>
                                <p class="text-gray-600 text-sm">Te contactaremos pronto para confirmar tu cita</p>
                            </div>

                            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                                <div class="bg-green-100 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Servicio Garantizado</h3>
                                <p class="text-gray-600 text-sm">Tu experiencia de spa será excepcional</p>
                            </div>

                            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                                <div class="bg-purple-100 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Cuidado Personal</h3>
                                <p class="text-gray-600 text-sm">Nos enfocamos en tu bienestar y relajación</p>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{route('my_profile')}}" 
                               class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white text-lg font-bold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Ver Mi Perfil
                            </a>
                            
                            <a href="#" 
                               class="inline-flex items-center justify-center px-8 py-4 border-2 border-rose-300 hover:bg-rose-300 hover:text-white text-rose-600 text-lg font-bold rounded-2xl transition-all duration-300 transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                Volver al Inicio
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </x-front>
</div>