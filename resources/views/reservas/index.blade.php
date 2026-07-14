<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="p-8 border-b border-gray-100 dark:border-gray-700">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-blue-600 rounded-2xl">
                            <i class="fas fa-calendar-check text-2xl text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Gestión de Reservas</h2>
                            <p class="text-gray-500 dark:text-gray-400">Panel administrativo de todas las reservas del sistema</p>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('reservas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl shadow-lg transition inline-flex items-center">
                            <i class="fas fa-plus mr-2"></i>Nueva Reserva
                        </a>
                    </div>
                </div>

                <!-- Filtros -->
                <form action="{{ route('reservas.admin.index') }}" method="GET" class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Buscar (Matrícula, Usuario...)</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="w-full rounded-xl border-gray-200 dark:bg-gray-700 dark:border-gray-600 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="ABC-1234...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Parking</label>
                        <select name="parking" class="w-full rounded-xl border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">Todos los parkings</option>
                            @foreach($parkings as $p)
                                <option value="{{ $p->idParking }}" {{ request('parking') == $p->idParking ? 'selected' : '' }}>
                                    {{ $p->nombreParking }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Estado</label>
                        <select name="estado" class="w-full rounded-xl border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                            <option value="">Cualquier estado</option>
                            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en curso" {{ request('estado') == 'en curso' ? 'selected' : '' }}>En curso</option>
                            <option value="cancelada" {{ request('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            <option value="completada" {{ request('estado') == 'completada' ? 'selected' : '' }}>Completada</option>
                        </select>
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition shadow-lg">
                            Filtrar
                        </button>
                        <a href="{{ route('reservas.admin.index') }}" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-xl hover:bg-gray-200 transition">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID / Fecha</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Parking / Plaza</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Horario</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($reservas as $reserva)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 dark:text-white">#{{ $reserva->idReserva }}</div>
                                    <div class="text-xs text-gray-500">{{ $reserva->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $reserva->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $reserva->user->email }}</div>
                                    <div class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                        {{ $reserva->matricula }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $reserva->parking->nombreParking }}</div>
                                    <div class="text-xs text-gray-500">Plaza #{{ $reserva->plaza->numeroPlaza }} (Planta {{ $reserva->plaza->planta->nombrePlanta }})</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700 dark:text-gray-300">
                                        {{ $reserva->fechaInicio->format('d M, H:i') }} - {{ $reserva->fechaFin->format('H:i') }}
                                    </div>
                                    <div class="text-xs font-bold {{ $reserva->precioEstimado !== null ? 'text-blue-600' : 'text-emerald-600' }}">
                                        {{ $reserva->precioEstimado !== null ? number_format($reserva->precioEstimado, 2) . '€' : 'Gratuito' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $colors = [
                                            'pendiente' => 'bg-yellow-100 text-yellow-800',
                                            'en curso' => 'bg-green-100 text-green-800',
                                            'cancelada' => 'bg-red-100 text-red-800',
                                            'completada' => 'bg-blue-100 text-blue-800'
                                        ];
                                    @endphp
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $colors[$reserva->estado] ?? 'bg-gray-100' }}">
                                        {{ ucfirst($reserva->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center space-x-2" x-data="{ open: false }">
                                        <!-- Ver -->
                                        <a href="{{ route('reservas.show', $reserva) }}" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <!-- Editar -->
                                        <a href="{{ route('reservas.edit', $reserva) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Editar Reserva">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" onsubmit="return confirm('¿Eliminar esta reserva?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No hay reservas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginacion -->
            <div class="p-6 bg-gray-50 dark:bg-gray-700/30">
                {{ $reservas->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
