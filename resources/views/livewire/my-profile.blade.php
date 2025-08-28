<div>
  <!-- Navbar unificado -->
  <x-navbar variant="white" />

  <!-- Contenedor principal -->
  <div class="max-w-screen-xl mx-auto px-4 py-12 space-y-12">
    <!-- Card Perfil -->
    <div class="rounded-2xl bg-white/70 dark:bg-white/10 border border-gray-300 dark:border-gray-700 shadow-xl p-6">
      <h2 class="text-3xl font-bold text-center text-spa-400 mb-6">Información del Perfil</h2>
      <div class="flex flex-col md:flex-row items-center justify-center gap-5 text-center">
        <div class="w-20 h-20 rounded-full bg-spa-400 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
          </svg>
        </div>
        <div>
          <h3 class="text-xl font-semibold">{{ Auth::user()->name }} {{ Auth::user()->lastname }}</h3>
          <p class="text-gray-500">{{ Auth::user()->email }}</p>
        </div>
      </div>
    </div>

    <!-- Card Reservaciones próximas -->
    <div class="rounded-2xl bg-white/70 dark:bg-white/10 border border-gray-300 dark:border-gray-700 shadow-xl p-6">
      <h2 class="text-3xl font-bold text-center text-spa-400 mb-6">Mis Reservaciones</h2>
      
      @if(count($reservations) > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          @foreach($reservations as $reservation)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow duration-300">
              @if($reservation['image'])
                <img src="{{ asset('storage/' . $reservation['image']) }}" alt="{{ $reservation['name_service'] }}" class="w-full h-48 object-cover">
              @else
                <div class="w-full h-48 bg-gradient-to-br from-spa-400 to-spa-600 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-white opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                  </svg>
                </div>
              @endif
              
              <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $reservation['name_service'] }}</h3>
                <div class="space-y-2 text-sm text-gray-600">
                  <p><span class="font-semibold">Fecha:</span> {{ $reservation['date'] }}</p>
                  <p><span class="font-semibold">Hora:</span> {{ $reservation['time'] }}</p>
                  <p><span class="font-semibold">Duración:</span> {{ $reservation['duration'] }} min</p>
                  <p><span class="font-semibold">Precio:</span> ${{ number_format($reservation['price'], 2) }}</p>
                  <p><span class="font-semibold">Estado:</span> 
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                      @if($reservation['status'] == 'confirmed') bg-green-100 text-green-800
                      @elseif($reservation['status'] == 'pending') bg-yellow-100 text-yellow-800
                      @else bg-red-100 text-red-800 @endif">
                      {{ $reservation['status_messaage'] }}
                    </span>
                  </p>
                  <p><span class="font-semibold">Días restantes:</span> {{ $reservation['days_remaining'] }}</p>
                </div>
                
                @if($reservation['status'] == 'pending')
                  <button wire:click="cancelReservation({{ $reservation['id'] }})" 
                          class="mt-4 w-full bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                    Cancelar Reservación
                  </button>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-12">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <h3 class="text-lg font-medium text-gray-900 mb-2">No tienes reservaciones</h3>
          <p class="text-gray-500 mb-6">¡Agenda tu primera cita y disfruta de nuestros servicios!</p>
          <a href="{{ route('section_services') }}" class="inline-flex items-center px-4 py-2 bg-spa-400 hover:bg-spa-500 text-white font-medium rounded-lg transition-colors duration-200">
            Ver Servicios
          </a>
        </div>
      @endif
    </div>
  </div>

  <!-- Modal de confirmación de cancelación -->
  @if($messageConfirmDelete)
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Confirmar Cancelación</h3>
        <p class="text-gray-600 mb-6">¿Estás seguro de que quieres cancelar esta reservación? Esta acción no se puede deshacer.</p>
        <div class="flex justify-end space-x-3">
          <button wire:click="$set('messageConfirmDelete', false)" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium">
            Cancelar
          </button>
          <button wire:click="confirmCancelReservation" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg">
            Sí, Cancelar
          </button>
        </div>
      </div>
    </div>
  @endif
</div>