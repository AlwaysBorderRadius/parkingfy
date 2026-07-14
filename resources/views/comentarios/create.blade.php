<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Nuevo Comentario Global</h1>
                        <a href="{{ route('comentarios.index') }}" class="text-blue-500 hover:underline">Volver</a>
                    </div>

                    <!-- El 'create' global asume que queremos postear en la ruta 'store' pero necesitamos pasar un parking. -->
                    <!-- Alternativa: una ruta post global, o usar Javascript para montar la URL del action dynamically. -->
                    <!-- Para simplificar, la ruta /parkings/{id}/comentarios está en el backend. -->
                    <form id="createCommentForm" method="POST" action="{{ isset($selectedParkingId) ? '/parkings/' . $selectedParkingId . '/comentarios' : '' }}">
                        @csrf
                        <div class="mb-4">
                            <label for="parking_selector" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Parking a valorar</label>
                            <select id="parking_selector" class="shadow border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline" required onchange="document.getElementById('createCommentForm').action = '/parkings/' + this.value + '/comentarios';">
                                <option value="">Selecciona un parking...</option>
                                @foreach($parkings as $parking)
                                    <option value="{{ $parking->idParking }}" {{ (isset($selectedParkingId) && $selectedParkingId == $parking->idParking) ? 'selected' : '' }}>{{ $parking->nombreParking }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Puntuación</label>
                            <div class="flex items-center space-x-1" x-data="{ rating: 0, hoverRating: 0 }">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer" 
                                           @mouseenter="hoverRating = {{ $i }}" 
                                           @mouseleave="hoverRating = 0" 
                                           @click="rating = {{ $i }}">
                                        <input type="radio" name="puntuacion" value="{{ $i }}" class="hidden" required x-model="rating">
                                        <svg class="w-8 h-8 transition-colors" 
                                             :class="({{ $i }} <= (hoverRating || rating)) ? 'text-yellow-500' : 'text-gray-300 dark:text-gray-600'" 
                                             fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </label>
                                @endfor
                            </div>
                            @error('puntuacion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-6">
                            <label for="contenido" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Comentario</label>
                            <textarea name="contenido" id="contenido" rows="5" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
                            @error('contenido') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
                                Publicar Comentario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
