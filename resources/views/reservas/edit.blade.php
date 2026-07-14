<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
            <div class="p-6">
                <!-- Encabezado -->
                <div class="flex items-center mb-6">
                    <i class="fas fa-edit text-3xl text-blue-500 mr-3"></i>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                        Editar Reserva #{{ $reserva->idReserva }}
                    </h1>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                        <p class="font-bold">Por favor corrige los siguientes errores:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reservas.update', $reserva->idReserva) }}" method="POST" class="space-y-6" id="reservaForm">
                    @csrf
                    @method('PUT')

                    <!-- Detalles del Usuario -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Usuario</h2>
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Cliente
                            </label>
                            <select name="user_id" id="user_id" required
                                    class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                <option value="">Selecciona un usuario</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $reserva->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Fechas y Ubicación -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Fechas y Ubicación</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="fechaInicio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Fecha de Inicio
                                </label>
                                <input type="datetime-local" name="fechaInicio" id="fechaInicio" required
                                       value="{{ old('fechaInicio', \Carbon\Carbon::parse($reserva->fechaInicio)->format('Y-m-d\TH:i')) }}"
                                       class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                            </div>

                            <div>
                                <label for="fechaFin" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Fecha de Fin
                                </label>
                                <input type="datetime-local" name="fechaFin" id="fechaFin" required
                                       value="{{ old('fechaFin', \Carbon\Carbon::parse($reserva->fechaFin)->format('Y-m-d\TH:i')) }}"
                                       class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                            </div>

                            <div>
                                <label for="idParkingReserva" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Parking
                                </label>
                                <select name="idParkingReserva" id="idParkingReserva" required
                                        class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                    <option value="">Selecciona un parking</option>
                                    @foreach($parkings as $parking)
                                        <option value="{{ $parking->idParking }}" {{ old('idParkingReserva', $reserva->idParkingReserva) == $parking->idParking ? 'selected' : '' }}>
                                            {{ $parking->nombreParking }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="idPlazaReserva" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Plaza Disponible
                                </label>
                                <select name="idPlazaReserva" id="idPlazaReserva" required
                                        class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white disabled:opacity-50"
                                        data-current-plaza="{{ old('idPlazaReserva', $reserva->idPlazaReserva) }}">
                                    <!-- Aqui las opciones se cargan con JS -->
                                    <option value="{{ $reserva->idPlazaReserva }}" selected>Cargando plaza actual...</option>
                                </select>
                                <p id="plazaHelper" class="mt-1 text-xs text-blue-500"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Detalles del Vehículo y Estado -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Vehículo y Estado</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="matricula" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Matrícula
                                </label>
                                <input type="text" name="matricula" id="matricula" required
                                       value="{{ old('matricula', $reserva->matricula) }}"
                                       pattern="[0-9]{4}[A-Za-z]{3}"
                                       maxlength="7"
                                       placeholder="1234ABC"
                                       class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                            </div>

                            <div>
                                <label for="tipoVehiculo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Tipo de Vehículo
                                </label>
                                <select name="tipoVehiculo" id="tipoVehiculo" required
                                        class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                    <option value="coche" {{ old('tipoVehiculo', $reserva->tipoVehiculo) == 'coche' ? 'selected' : '' }}>Coche</option>
                                    <option value="moto" {{ old('tipoVehiculo', $reserva->tipoVehiculo) == 'moto' ? 'selected' : '' }}>Moto</option>
                                    <option value="furgoneta" {{ old('tipoVehiculo', $reserva->tipoVehiculo) == 'furgoneta' ? 'selected' : '' }}>Furgoneta</option>
                                </select>
                            </div>

                            <div>
                                <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Estado
                                </label>
                                <select name="estado" id="estado" required
                                        class="w-full rounded-md border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                                    <option value="pendiente" {{ old('estado', $reserva->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="en curso" {{ old('estado', $reserva->estado) == 'en curso' ? 'selected' : '' }}>En curso</option>
                                    <option value="cancelada" {{ old('estado', $reserva->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                    <option value="completada" {{ old('estado', $reserva->estado) == 'completada' ? 'selected' : '' }}>Completada</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Precio Estimado
                                </label>
                                <div id="precioEstimado" class="text-4xl font-black text-blue-600 dark:text-blue-400 mt-2">
                                    {{ $reserva->precioEstimado !== null ? number_format($reserva->precioEstimado, 2) . ' €' : 'Gratuito' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit"
                                class="inline-flex justify-center items-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-colors">
                            <i class="fas fa-save mr-2"></i> Guardar Cambios
                        </button>
                        <a href="{{ route('reservas.admin.index') }}" 
                           class="inline-flex justify-center items-center px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">
                            <i class="fas fa-times mr-2"></i> Cancelar
                        </a>
                    </div>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const reservaId = {{ $reserva->idReserva }};
                        const parkingSelect = document.getElementById('idParkingReserva');
                        const plazaSelect = document.getElementById('idPlazaReserva');
                        const fechaInicio = document.getElementById('fechaInicio');
                        const fechaFin = document.getElementById('fechaFin');
                        const helper = document.getElementById('plazaHelper');
                        const precioDiv = document.getElementById('precioEstimado');
                        const tipoVehiculoSelect = document.getElementById('tipoVehiculo');

                        const updatePlazas = async () => {
                            if (!parkingSelect.value || !fechaInicio.value || !fechaFin.value) {
                                plazaSelect.disabled = true;
                                plazaSelect.innerHTML = '<option value="">Selecciona fechas y parking primero</option>';
                                return;
                            }

                            try {
                                helper.textContent = 'Buscando plazas...';
                                plazaSelect.disabled = true;

                                const res = await fetch(`/api/parkings/${parkingSelect.value}/plazas-disponibles?fechaInicio=${fechaInicio.value}&fechaFin=${fechaFin.value}&ignore_reserva_id=${reservaId}`);
                                if (!res.ok) throw new Error('Error al buscar plazas');
                                const plazas = await res.json();

                                const currentPlazaId = parseInt(plazaSelect.getAttribute('data-current-plaza'));
                                plazaSelect.innerHTML = '';
                                
                                if (plazas.length === 0) {
                                    helper.textContent = 'No hay plazas disponibles en ese horario.';
                                } else {
                                    plazas.forEach(plaza => {
                                        const option = document.createElement('option');
                                        option.value = plaza.idPlaza;
                                        option.textContent = `Plaza ${plaza.numeroPlaza} (${plaza.estadoPlaza})`;
                                        if (plaza.idPlaza === currentPlazaId) {
                                            option.selected = true;
                                        }
                                        plazaSelect.appendChild(option);
                                    });
                                    plazaSelect.disabled = false;
                                    helper.textContent = `${plazas.length} plazas disponibles encontradas.`;
                                }
                            } catch (error) {
                                helper.textContent = 'Revisa las fechas. La fecha fin debe ser posterior al inicio.';
                            }
                        };

                        const calculatePrice = async () => {
                            if (!parkingSelect.value || !fechaInicio.value || !fechaFin.value || !tipoVehiculoSelect.value) return;
                            try {
                                const res = await fetch(`/api/parkings/${parkingSelect.value}/calcular-precio?fechaInicio=${fechaInicio.value}&fechaFin=${fechaFin.value}&tipoVehiculo=${tipoVehiculoSelect.value}`);
                                if (res.ok) {
                                    const data = await res.json();
                                    precioDiv.textContent = data.precio !== 'Gratuito' ? `${data.precio} €` : 'Gratuito';
                                } else {
                                    precioDiv.textContent = '-- €';
                                }
                            } catch(e) {
                                precioDiv.textContent = '-- €';
                            }
                        };

                        parkingSelect.addEventListener('change', () => { updatePlazas(); calculatePrice(); });
                        fechaInicio.addEventListener('change', updatePlazas);
                        fechaFin.addEventListener('change', updatePlazas);

                        fechaInicio.addEventListener('input', calculatePrice);
                        fechaFin.addEventListener('input', calculatePrice);
                        tipoVehiculoSelect.addEventListener('change', calculatePrice);

                        // Matricula guardarail
                        const matriculaInput = document.getElementById('matricula');

                        matriculaInput.addEventListener('keypress', function(e) {
                            const char = String.fromCharCode(e.which).toUpperCase();
                            const position = this.value.length;
                            
                            if (position < 4) {
                                if (!/[0-9]/.test(char)) e.preventDefault();
                            } else if (position < 7) {
                                if (!/[A-Z]/.test(char)) e.preventDefault();
                            } else {
                                e.preventDefault();
                            }
                        });

                        matriculaInput.addEventListener('input', function(e) {
                            this.value = this.value.toUpperCase().replace(/\s/g, '');
                        });

                        // Fetch inicial
                        updatePlazas();
                    });
                </script>
            </div>
        </div>
    </div>
</x-app-layout>
