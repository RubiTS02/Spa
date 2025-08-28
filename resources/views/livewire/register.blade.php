<div>
<x-front>
    <div>
        <!-- Fondo principal con gradientes y elementos decorativos -->
        <div class="relative bg-gradient-to-br from-white via-rose-50/30 to-pink-50/20 min-h-screen py-20">
            <!-- Elementos decorativos de fondo -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                <div class="absolute top-32 left-10 w-64 h-64 bg-rose-100/20 rounded-full blur-3xl"></div>
                <div class="absolute top-64 right-20 w-48 h-48 bg-pink-100/15 rounded-full blur-2xl"></div>
                <div class="absolute bottom-64 left-1/4 w-56 h-56 bg-rose-50/25 rounded-full blur-3xl"></div>
                <div class="absolute bottom-32 right-1/3 w-40 h-40 bg-pink-50/20 rounded-full blur-xl"></div>
            </div>

            <!-- Elementos decorativos flotantes -->
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-20 left-10 w-8 h-8 bg-rose-300/20 rounded-full blur-sm animate-pulse"></div>
                <div class="absolute top-40 right-16 w-6 h-6 bg-pink-300/30 rounded-full blur-sm animate-pulse" style="animation-delay: 1s;"></div>
                <div class="absolute bottom-32 left-1/4 w-4 h-4 bg-rose-300/25 rounded-full blur-sm animate-pulse" style="animation-delay: 2s;"></div>
                <div class="absolute bottom-20 right-1/3 w-10 h-10 bg-pink-300/15 rounded-full blur-sm animate-pulse" style="animation-delay: 0.5s;"></div>
            </div>

            <div class="relative z-10 mb-5">
                <div class="max-w-[85%] lg:max-w-[70%] mx-auto">
                    <!-- Contenedor principal del registro -->
                    <div class="group bg-white/95 backdrop-blur-xl shadow-2xl border border-rose-100/50 rounded-3xl overflow-hidden hover:shadow-rose-500/10 transition-all duration-500">
                        <!-- Header con gradiente -->
                        <div class="relative bg-gradient-to-r from-rose-400 to-pink-400 p-8 text-center">
                            <!-- Elementos decorativos en el header -->
                            <div class="absolute inset-0 bg-gradient-to-br from-transparent via-white/10 to-transparent"></div>
                            <div class="absolute top-4 left-4 w-12 h-12 bg-white/10 rounded-full blur-xl"></div>
                            <div class="absolute bottom-4 right-4 w-8 h-8 bg-white/15 rounded-full blur-lg"></div>
                            
                            <div class="relative z-10">
                                <h3 class="font-bold text-4xl text-white mb-2 tracking-wide">REGISTRO</h3>
                                <div class="w-16 h-1 bg-white/60 mx-auto rounded-full mb-3"></div>
                                <p class="text-white/90 text-lg">Únete a nuestro oasis de tranquilidad</p>
                            </div>
                        </div>

                        <!-- Formulario -->
                        <div class="p-8 md:p-10">
                            <div class="px-1 md:px-8 py-5 grid md:grid-cols-2 gap-6">
                                <!-- Campo Nombre -->
                                <div class="mb-5">
                                    <label for="name" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Nombre(s)
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <input type="text" id="name" wire:model.live='name'
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="Tu nombre" />
                                    </div>
                                    @error('name')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Apellidos -->
                                <div class="mb-5">
                                    <label for="last_name" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Apellidos
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <input type="text" id="last_name" wire:model.live='last_name'
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="Tus apellidos" />
                                    </div>
                                    @error('last_name')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Teléfono -->
                                <div class="mb-5">
                                    <label for="number_phone" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Teléfono
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </div>
                                        <input type="number" id="number_phone" wire:model.live='number_phone'
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="Tu número de teléfono" />
                                    </div>
                                    @error('number_phone')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Año de Nacimiento -->
                                <div class="mb-5">
                                    <label for="year" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Año de Nacimiento
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <select name="year" id="year" wire:model.live='year' 
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300 appearance-none cursor-pointer">
                                            <option value="null" selected disabled>Selecciona el Año</option>
                                            @php
                                                $currentYear = date('Y');
                                                $maxYear = $currentYear - 5;
                                                $minYear = $currentYear - 95;
                                            @endphp
                                            @for ($year = $maxYear; $year >= $minYear; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('year')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Email -->
                                <div class="mb-5">
                                    <label for="email" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Correo Electrónico
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                            </svg>
                                        </div>
                                        <input type="email" id="email" wire:model.live='email'
                                            class="w-full pl-12 pr-4 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="ejemplo@correo.com" />
                                    </div>
                                    @error('email')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Contraseña -->
                                <div class="mb-5">
                                    <label for="password" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Contraseña
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                        </div>
                                        <input type="{{ $showPassword }}" id="password" wire:model.live='password'
                                            class="w-full pl-12 pr-14 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="••••••••" />
                                        <div wire:click='showPass'
                                            class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer hover:bg-rose-50 rounded-r-2xl transition-colors duration-200">
                                            @if ($showPassword === 'password')
                                                <svg class="w-5 h-5 text-gray-500 hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                                    <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-500 hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    @error('password')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Campo Confirmar Contraseña -->
                                <div class="mb-5">
                                    <label for="password_confirm" class="block mb-3 text-sm font-semibold text-gray-700 uppercase tracking-wide">
                                        Confirmar Contraseña
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                        </div>
                                        <input type="{{ $showPasswordConfirm }}" id="password_confirm" wire:model.live='password_confirm'
                                            class="w-full pl-12 pr-14 py-4 bg-gray-50/80 border-2 border-gray-200 text-gray-900 text-sm rounded-2xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-400 transition-all duration-300 hover:border-rose-300"
                                            placeholder="••••••••" />
                                        <div wire:click='showPassConfirm'
                                            class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer hover:bg-rose-50 rounded-r-2xl transition-colors duration-200">
                                            @if ($showPasswordConfirm === 'password')
                                                <svg class="w-5 h-5 text-gray-500 hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                                    <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-500 hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                    @error('password_confirm')
                                        <span class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Botón de Registro -->
                            <div class="flex px-2 mb-7">
                                <div class="mx-auto">
                                    <button type="button" wire:click='Register'
                                        class="group relative py-4 px-12 text-lg font-bold bg-gradient-to-r from-rose-400 to-pink-400 hover:from-rose-500 hover:to-pink-500 text-white rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-rose-500/25 transform hover:scale-[1.02] transition-all duration-500 overflow-hidden">
                                        <span class="relative z-10 flex items-center justify-center gap-3">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                            CREAR LA CUENTA
                                        </span>
                                        <!-- Efecto de brillo -->
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Elementos decorativos alrededor del formulario -->
                    <div class="absolute -top-6 -left-6 w-12 h-12 bg-gradient-to-br from-rose-300/30 to-pink-300/30 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-6 -right-6 w-16 h-16 bg-gradient-to-br from-pink-300/20 to-rose-300/20 rounded-full blur-2xl"></div>
                </div>
            </div>
        </div>
    </div>
</x-front>
</div>