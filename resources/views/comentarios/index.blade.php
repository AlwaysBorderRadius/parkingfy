<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Título y Botón Nueva Planta -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex items-center">
                            <i class="fas fa-comments text-3xl text-blue-500 mr-3"></i>
                            <h1 class="text-2xl font-semibold">Gestión de Comentarios</h1>
                        </div>
                        <a href="{{ route('comentarios.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Nuevo Comentario
                        </a>
                    </div>
                
            
                    @if (session('success'))
                        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm" role="alert">
                            <p class="font-bold">¡Éxito!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <!-- Filtros -->
                    <form method="GET" action="{{ route('comentarios.index') }}" class="mb-6 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl flex items-end space-x-4">
                        <div class="flex-1">
                            <label for="parking_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Filtrar por Parking</label>
                            <select name="parking_id" id="parking_id" class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <option value="">Todos los parkings</option>
                                @foreach($parkingsList as $p)
                                    <option value="{{ $p->idParking }}" {{ request('parking_id') == $p->idParking ? 'selected' : '' }}>{{ $p->nombreParking }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="per_page" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mostrar</label>
                            <select name="per_page" id="per_page" class="w-24 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-md transition-colors"><i class="fas fa-filter mr-2"></i>Filtrar</button>
                        </div>
                    </form>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-inner">

                        @forelse($parkings as $parking)
                            <div class="mb-8 bg-gray-100 dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden" 
                                 x-data="{ 
                                     expanded: {{ request()->has('parking_id') ? 'true' : 'false' }}, 
                                     currentPage: 1, 
                                     perPage: {{ (int)$perPage }}, 
                                     get totalPages() { return Math.ceil({{ $parking->comentarios->count() }} / this.perPage) } 
                                 }">
                                
                                <!-- Cabecera del Parking -->
                                <div class="p-6 bg-white dark:bg-gray-900 dark:border-gray-700 flex justify-between items-center cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-700" @click="expanded = !expanded">
                                    <div class="flex items-center space-x-4">
                                        <div class="bg-blue-600 text-white p-3 rounded-xl shadow-md">
                                            <i class="fas fa-parking text-2xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $parking->nombreParking }}</h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                                <i class="fas fa-map-marker-alt mr-1"></i> {{ $parking->direccionParking }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-6">
                                        <div class="text-center">
                                            <span class="block text-xl font-bold text-yellow-500">
                                                ★ {{ $parking->puntuacionMedia }}
                                            </span>
                                            <span class="text-xs text-gray-500">Puntuación Media</span>
                                        </div>
                                        <div class="text-center">
                                            <span class="block text-xl font-bold text-blue-600 dark:text-blue-400">
                                                {{ $parking->comentarios->count() }}
                                            </span>
                                            <span class="text-xs text-gray-500">Comentarios</span>
                                        </div>
                                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform duration-300" :class="{'rotate-180': expanded}"></i>
                                    </div>
                                </div>

                                <!-- Lista de Comentarios -->
                                <div x-show="expanded" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                                    <div class="p-6 bg-gray-50 dark:bg-gray-900">
                                        
                                        <div class="space-y-4">
                                            @foreach($parking->comentarios as $index => $comentario)
                                                <div x-show="currentPage === Math.ceil({{ $index + 1 }} / perPage)"
                                                     x-transition
                                                     style="display: none;"
                                                     class="p-4 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-600 shadow-sm hover:shadow-md transition-shadow relative">
                                                    
                                                    <div class="flex justify-between items-start mb-3">
                                                        <div class="flex items-center space-x-3">
                                                            <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                                                {{ substr($comentario->user->name, 0, 1) }}
                                                            </div>
                                                            <div>
                                                                <span class="font-bold text-gray-800 dark:text-white block">{{ $comentario->user->name }}</span>
                                                                <span class="text-gray-400 text-xs">{{ $comentario->created_at->format('d M Y, H:i') }} ({{ $comentario->created_at->diffForHumans() }})</span>
                                                            </div>
                                                        </div>
                                                        <div class="flex text-yellow-500">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <svg class="w-4 h-4 {{ $i <= $comentario->puntuacion ? 'text-yellow-500' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                                </svg>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    
                                                    <p class="text-gray-700 dark:text-gray-300 mt-2 mb-4 pl-13 border-l-2 border-transparent hover:border-gray-200 dark:hover:border-gray-600 transition-colors">
                                                        "{{ $comentario->contenido }}"
                                                    </p>
                                                    
                                                    <div class="border-t border-gray-100 dark:border-gray-600 flex justify-between items-center" style="padding-top: .75rem;">
                                                        <form action="{{ route('comentarios.like', $comentario) }}" method="POST" class="flex items-center text-sm space-x-1">
                                                            @csrf
                                                            <button type="submit" class="flex items-center mr-1 transition-colors relative z-10 focus:outline-none {{ $comentario->likes->contains('id', auth()->id()) ? 'text-blue-600 font-bold' : 'text-gray-400 hover:text-blue-500' }}">
                                                                <i class="fas fa-thumbs-up mr-1 text-lg"></i>
                                                            </button>
                                                            <span class="text-gray-500 dark:text-gray-400">{{ $comentario->likes_count ?? 0 }} usuarios encontraron esto útil</span>
                                                        </form>

                                                        <div class="flex space-x-2">
                                                            <a href="{{ route('comentarios.edit', $comentario) }}" class="flex items-center space-x-1 text-sm text-blue-500 border-transparent hover:text-white hover:bg-blue-500 transition-colors px-3 py-1.5 rounded-lg border hover:border-blue-500 shadow-sm relative z-10">
                                                                <i class="fas fa-edit mr-1"></i>
                                                                <span>Editar</span>
                                                            </a>
                                                            <form action="{{ route('comentarios.destroy', $comentario) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este comentario del usuario {{ $comentario->user->name }}? Esta acción no se puede deshacer.');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="flex items-center space-x-1 text-sm text-red-500 border-transparent hover:text-white hover:bg-red-500 transition-colors px-3 py-1.5 rounded-lg border hover:border-red-500 shadow-sm relative z-10">
                                                                    <i class="fas fa-trash-alt mr-1"></i>
                                                                    <span>Eliminar</span>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Controles de Paginación Interna del Acordeón -->
                                        <template x-if="totalPages > 1">
                                            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center text-sm">
                                                <button @click.prevent="if(currentPage > 1) currentPage--" 
                                                        :disabled="currentPage === 1"
                                                        class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-100 dark:hover:bg-gray-700 transition shadow-sm font-medium">
                                                    <i class="fas fa-chevron-left mr-1"></i> Anterior
                                                </button>
                                                <div class="text-gray-600 dark:text-gray-400 font-medium">
                                                    Página <span x-text="currentPage" class="text-blue-600 dark:text-blue-400 font-bold"></span> de <span x-text="totalPages" class="font-bold"></span>
                                                </div>
                                                <button @click.prevent="if(currentPage < totalPages) currentPage++" 
                                                        :disabled="currentPage === totalPages"
                                                        class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-100 dark:hover:bg-gray-700 transition shadow-sm font-medium">
                                                    Siguiente <i class="fas fa-chevron-right ml-1"></i>
                                                </button>
                                            </div>
                                        </template>

                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-3xl shadow-sm">
                                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-100 text-blue-500 mb-6">
                                    <i class="fas fa-comments text-3xl"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">No hay comentarios todavía</h3>
                                <p class="text-gray-500 max-w-sm mx-auto">Prueba a ajustar los filtros o el parking, o sé el primero en añadir uno.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
