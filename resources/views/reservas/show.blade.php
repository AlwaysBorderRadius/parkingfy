<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
            <div class="p-6">
                <!-- Encabezado -->
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-receipt text-3xl text-blue-500 mr-3"></i>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            Reserva #{{ $reserva->idReserva }}
                        </h1>
                    </div>
                    <div>
                        <span class="px-4 py-2 rounded-full text-sm font-bold uppercase
                            @if($reserva->estado == 'en curso') bg-blue-100 text-blue-800
                            @elseif($reserva->estado == 'pendiente') bg-amber-100 text-amber-800
                            @elseif($reserva->estado == 'cancelada') bg-red-100 text-red-800
                            @else bg-emerald-100 text-emerald-800
                            @endif">
                            {{ $reserva->estado }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información del Usuario -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-100 dark:border-gray-600">
                        <h2 class="text-sm uppercase tracking-wider text-gray-500 dark:text-gray-400 font-bold mb-3">
                            <i class="fas fa-user mr-1"></i> Detalles del Cliente
                        </h2>
                        <div class="space-y-2">
                            <p class="text-gray-900 dark:text-white font-semibold text-lg">{{ $reserva->user->name }}</p>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">
                                <i class="fas fa-envelope w-5 text-center text-gray-400"></i> {{ $reserva->user->email }}
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">
                                <i class="fas fa-id-badge w-5 text-center text-gray-400"></i> ID: {{ $reserva->user->id }}
                            </p>
                        </div>
                    </div>

                    <!-- Información del Vehículo -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-100 dark:border-gray-600">
                        <h2 class="text-sm uppercase tracking-wider text-gray-500 dark:text-gray-400 font-bold mb-3">
                            <i class="fas fa-car mr-1"></i> Vehículo
                        </h2>
                        <div class="space-y-2">
                            <p class="text-gray-900 dark:text-white font-bold text-xl tracking-widest font-mono">
                                {{ $reserva->matricula }}
                            </p>
                            <p class="text-gray-600 dark:text-gray-300 capitalize">
                                @if($reserva->tipoVehiculo == 'coche') <i class="fas fa-car-side mr-1 text-gray-400"></i>
                                @elseif($reserva->tipoVehiculo == 'moto') <i class="fas fa-motorcycle mr-1 text-gray-400"></i>
                                @else <i class="fas fa-truck mr-1 text-gray-400"></i>
                                @endif
                                {{ $reserva->tipoVehiculo }}
                            </p>
                        </div>
                    </div>

                    <!-- Información de Fechas -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-5 rounded-xl border border-gray-100 dark:border-gray-600 md:col-span-2">
                        <h2 class="text-sm uppercase tracking-wider text-gray-500 dark:text-gray-400 font-bold mb-3">
                            <i class="fas fa-clock mr-1"></i> Horario de Reserva
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Entrada Esperada</p>
                                <p class="text-gray-900 dark:text-white font-semibold">
                                    {{ \Carbon\Carbon::parse($reserva->fechaInicio)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Salida Esperada</p>
                                <p class="text-gray-900 dark:text-white font-semibold">
                                    {{ \Carbon\Carbon::parse($reserva->fechaFin)->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="col-span-2 pt-2 border-t border-gray-200 dark:border-gray-600 mt-2">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Duración Total</p>
                                <p class="text-gray-900 dark:text-white font-medium">
                                    {{ \Carbon\Carbon::parse($reserva->fechaInicio)->diffForHumans(\Carbon\Carbon::parse($reserva->fechaFin), true) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Ubicación y Coste -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-xl border border-blue-100 dark:border-blue-800 md:col-span-2">
                        <h2 class="text-sm uppercase tracking-wider text-blue-500 dark:text-blue-400 font-bold mb-3">
                            <i class="fas fa-map-marker-alt mr-1"></i> Detalles de Plaza y Coste
                        </h2>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <p class="text-gray-900 dark:text-white font-bold text-lg">{{ $reserva->parking->nombreParking }}</p>
                                <p class="text-blue-600 dark:text-blue-300">
                                    Planta {{ $reserva->plaza->planta->nombrePlanta }} &mdash; Plaza {{ $reserva->plaza->numeroPlaza }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-blue-500 dark:text-blue-400 mb-1 uppercase font-bold">Coste Estimado</p>
                                <p class="text-3xl font-black text-blue-700 dark:text-blue-300">
                                    {{ number_format($reserva->precioEstimado, 2) }} €
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-3 border-t border-gray-200 dark:border-gray-700 pt-6">
                    <a href="{{ route('reservas.admin.index') }}" 
                       class="inline-flex justify-center items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Volver
                    </a>
                    <a href="{{ route('reservas.edit', $reserva->idReserva) }}" 
                       class="inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i> Editar Reserva
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
