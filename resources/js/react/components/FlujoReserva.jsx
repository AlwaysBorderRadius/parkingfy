import React, { useState, useEffect } from 'react';
import { reservaService } from '../services/api';
import MapaInteractivo from './MapaInteractivo';

// helpers de fecha
const toLocalISO = (date) => {
    const pad = (n) => String(n).padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
};

// obtener proxima hora en punto
const nextFullHour = (offsetHours = 0) => {
    const d = new Date();
    d.setMinutes(0, 0, 0);
    d.setHours(d.getHours() + 1 + offsetHours);
    return d;
};

const minDateTimeLocal = () => toLocalISO(nextFullHour(0));

// parsear fecha a local
const parseLocalDate = (str) => {
    if (!str) return new Date(NaN);
    return new Date(str);
};

// validar matricula
const isValidMatriculaChar = (currentValue, newChar) => {
    const pos = currentValue.length;
    if (pos >= 7) return false;
    if (pos < 4) return /[0-9]/.test(newChar);
    return /[A-Z]/.test(newChar);
};

const filterMatricula = (raw) => {
    let result = '';
    for (const ch of raw.toUpperCase().replace(/\s/g, '')) {
        if (isValidMatriculaChar(result, ch)) result += ch;
        if (result.length === 7) break;
    }
    return result;
};

const matriculaCompleta = (m) => m.length === 7;

// Componente ──────────────────────────────────────────────────────────
const FlujoReserva = ({ onComplete }) => {
    const [step, setStep] = useState(1);
    const [parkings, setParkings] = useState([]);
    const [parkingSelected, setParkingSelected] = useState(null);

    // Fechas por defecto: próxima hora en punto y +1h
    const [dates, setDates] = useState({
        inicio: toLocalISO(nextFullHour(0)),
        fin: toLocalISO(nextFullHour(1)),
    });

    const [plazasDisponibles, setPlazasDisponibles] = useState([]);
    const [selectedPlaza, setSelectedPlaza] = useState(null);
    const [loading, setLoading] = useState(false);
    const [loadingParkings, setLoadingParkings] = useState(true);
    const [dateError, setDateError] = useState('');
    const [matriculaError, setMatriculaError] = useState('');
    const [formData, setFormData] = useState({
        matricula: '',
        tipoVehiculo: 'coche'
    });

    const [precioEstimado, setPrecioEstimado] = useState(null);
    const [loadingPrecio, setLoadingPrecio] = useState(false);

    useEffect(() => {
        const parkingsData = window.__PARKINGS__ || [];
        setParkings(Array.isArray(parkingsData) ? parkingsData : []);
        setLoadingParkings(false);
    }, []);

    const handleSelectParking = (parking) => {
        setParkingSelected(parking);
        setDateError('');
        setStep(2);
    };

    // validar fechas
    const validateDates = (ini, fin) => {
        const now = new Date();
        now.setSeconds(0, 0);

        const iniDate = parseLocalDate(ini);
        const finDate = parseLocalDate(fin);

        if (isNaN(iniDate.getTime())) return 'Formato de fecha de entrada no válido.';
        if (isNaN(finDate.getTime())) return 'Formato de fecha de salida no válido.';
        if (iniDate <= now) return 'La hora de entrada debe ser en el futuro.';
        if (finDate <= iniDate) return 'La salida debe ser posterior a la entrada.';
        if (iniDate.getMinutes() !== 0) return 'Solo se permiten reservas en horas en punto (00 minutos).';
        if (finDate.getMinutes() !== 0) return 'Solo se permiten reservas en horas en punto (00 minutos).';
        return '';
    };

    const handleDateChange = (field, value) => {
        const newDates = { ...dates, [field]: value };

        // autoajustar salida
        if (field === 'inicio') {
            const ini = parseLocalDate(value);
            const fin = parseLocalDate(newDates.fin);
            if (!isNaN(ini.getTime()) && fin <= ini) {
                const autoFin = new Date(ini.getTime() + 60 * 60 * 1000);
                newDates.fin = toLocalISO(autoFin);
            }
        }

        setDates(newDates);
        setDateError(validateDates(newDates.inicio, newDates.fin));
    };

    // buscar plazas
    const handleNextStep = async () => {
        if (step === 2) {
            // revalido por si acaso
            const err = validateDates(dates.inicio, dates.fin);
            if (err) { setDateError(err); return; }

            setLoading(true);
            try {
                // console.log("fechas:", dates.inicio, dates.fin);
                const data = await reservaService.getPlazasDisponibles(
                    parkingSelected.idParking, dates.inicio, dates.fin
                );
                // console.log("plazas recibidas de la api:", data);
                setPlazasDisponibles(data);
                setStep(3);
            } catch (err) {
                // console.error("error plazas:", err);
                const msg = err.response?.data?.message || 'Error al consultar disponibilidad.';
                setDateError(msg);
            } finally {
                setLoading(false);
            }
        } else {
            setStep(step + 1);
        }
    };

    // calcular precio final
    useEffect(() => {
        if (step === 4 && parkingSelected && dates.inicio && dates.fin && formData.tipoVehiculo) {
            setLoadingPrecio(true);
            reservaService.calcularPrecio(parkingSelected.idParking, dates.inicio, dates.fin, formData.tipoVehiculo)
                .then(data => setPrecioEstimado(data.precio))
                .catch(() => setPrecioEstimado(null))
                .finally(() => setLoadingPrecio(false));
        }
    }, [step, formData.tipoVehiculo, parkingSelected, dates.inicio, dates.fin]);

    // guardar reserva
    const handleConfirm = async () => {
        const mat = formData.matricula.trim();
        if (!matriculaCompleta(mat)) {
            setMatriculaError('La matrícula debe tener 4 números y 3 letras. Ej: 1234ABC');
            return;
        }

        setLoading(true);
        try {
            // console.log("datos pa la api:", {
            //     idParkingReserva: parkingSelected.idParking,
            //     idPlazaReserva: selectedPlaza.idPlaza,
            //     fechaInicio: dates.inicio,
            //     fechaFin: dates.fin,
            //     matricula: mat,
            //     tipoVehiculo: formData.tipoVehiculo
            // });

            await reservaService.crearReserva({
                idParkingReserva: parkingSelected.idParking,
                idPlazaReserva: selectedPlaza.idPlaza,
                fechaInicio: dates.inicio,
                fechaFin: dates.fin,
                matricula: mat,
                tipoVehiculo: formData.tipoVehiculo
            });
            alert('¡Reserva realizada con éxito!');
            onComplete();
        } catch (err) {
            alert(err.response?.data?.message || 'Error al procesar la reserva.');
        } finally {
            setLoading(false);
        }
    };

    const handleMatriculaChange = (value) => {
        const filtered = filterMatricula(value);
        setFormData({ ...formData, matricula: filtered });
        setMatriculaError('');
    };

    const handleMatriculaKeyDown = (e) => {
        if (e.key.length > 1) return;
        const char = e.key.toUpperCase();
        const pos = formData.matricula.length;

        if (pos < 4) {
            if (!/[0-9]/.test(char)) e.preventDefault();
        } else if (pos < 7) {
            if (!/[A-Z]/.test(char)) e.preventDefault();
        } else {
            e.preventDefault();
        }
    };

    const duracionTexto = () => {
        const ini = parseLocalDate(dates.inicio);
        const fin = parseLocalDate(dates.fin);
        if (isNaN(ini) || isNaN(fin) || fin <= ini) return null;
        const horas = Math.round((fin - ini) / 3600000);
        return horas === 1 ? '1 hora' : `${horas} horas`;
    };

    const stepLabels = ['Parking', 'Horario', 'Plaza', 'Confirmar'];

    return (
        <div className="max-w-4xl mx-auto">
            {/* Barra de progreso */}
            <div className="mb-12 relative" style={{ height: '72px' }}>
                <div className="absolute left-0 right-0" style={{ top: '19px', height: '2px', backgroundColor: '#e5e7eb', zIndex: 0 }}></div>
                <div className="absolute left-0 transition-all duration-500"
                    style={{ top: '19px', height: '2px', width: `${((step - 1) / 3) * 100}%`, backgroundColor: '#3b82f6', zIndex: 1 }}
                ></div>
                <div className="absolute inset-0 flex justify-between items-start" style={{ zIndex: 2 }}>
                    {[1, 2, 3, 4].map((s, i) => (
                        <div key={s} className="flex flex-col items-center" style={{ width: '40px' }}>
                            <div className={`w-10 h-10 rounded-full flex items-center justify-center font-bold transition-all text-sm
                                ${step >= s ? 'bg-blue-600 text-white shadow-md' : 'bg-white border-2 border-gray-300 text-gray-400'}`}>
                                {step > s ? <i className="fas fa-check"></i> : s}
                            </div>
                            <span className={`text-xs mt-2 font-semibold whitespace-nowrap ${step >= s ? 'text-blue-600' : 'text-gray-400'}`}>
                                {stepLabels[i]}
                            </span>
                        </div>
                    ))}
                </div>
            </div>

            {/* parking */}
            {step === 1 && (
                <div>
                    <h2 className="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Selecciona un Parking</h2>
                    {loadingParkings ? (
                        <div className="flex justify-center items-center py-12 text-gray-500">
                            <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-3"></div>
                            Cargando parkings...
                        </div>
                    ) : parkings.length === 0 ? (
                        <div className="text-center py-12 text-gray-400">
                            <i className="fas fa-parking text-5xl mb-4 block"></i>
                            <p>No hay parkings disponibles.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {parkings.map(p => (
                                <button key={p.idParking} onClick={() => handleSelectParking(p)}
                                    className="p-6 text-left rounded-2xl border-2 border-gray-100 hover:border-blue-400 hover:shadow-md bg-white dark:bg-gray-700 dark:border-gray-600 transition-all group">
                                    <div className="font-bold text-lg mb-1 group-hover:text-blue-600 transition-colors text-gray-800 dark:text-white">{p.nombreParking}</div>
                                    <div className="text-sm text-gray-700 dark:text-gray-300">
                                        <i className="fas fa-map-marker-alt mr-2"></i>{p.direccionParking}
                                    </div>
                                    {p.plazasDisponibles !== undefined && (
                                        <div className="mt-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                            <span className="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                                            {p.plazasDisponibles} plazas disponibles
                                        </div>
                                    )}
                                </button>
                            ))}
                        </div>
                    )}
                </div>
            )}

            {/* horario */}
            {step === 2 && (
                <div>
                    <div className="flex items-center mb-6">
                        <div className="mr-3 p-2 bg-blue-50 rounded-xl text-blue-600 font-bold text-sm">{parkingSelected?.nombreParking}</div>
                        <button onClick={() => setStep(1)} className="text-xs text-gray-400 hover:text-blue-500 underline">Cambiar</button>
                    </div>
                    <h2 className="text-2xl font-bold mb-2 text-gray-800 dark:text-white">¿Cuándo vendrás?</h2>
                    <p className="text-sm text-gray-400 mb-6">Solo se pueden reservar horas en punto (p. ej. 10:00, 14:00).</p>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label className="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Entrada</label>
                            <input
                                type="datetime-local"
                                step="3600"
                                min={minDateTimeLocal()}
                                className="w-full p-4 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-blue-500 focus:border-blue-500 text-gray-700 dark:text-gray-300"
                                value={dates.inicio}
                                onChange={(e) => handleDateChange('inicio', e.target.value)}
                            />
                        </div>
                        <div>
                            <label className="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Salida</label>
                            <input
                                type="datetime-local"
                                step="3600"
                                min={dates.inicio || minDateTimeLocal()}
                                className="w-full p-4 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-blue-500 focus:border-blue-500 text-gray-700 dark:text-gray-300"
                                value={dates.fin}
                                onChange={(e) => handleDateChange('fin', e.target.value)}
                            />
                        </div>
                    </div>

                    {/* Error de fechas */}
                    {dateError && (
                        <div className="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl flex items-center text-red-700 text-sm font-medium">
                            <i className="fas fa-exclamation-circle mr-2"></i>{dateError}
                        </div>
                    )}

                    {/* Duración calculada */}
                    {!dateError && duracionTexto() && (
                        <div className="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-xl text-blue-700 dark:text-blue-300 text-sm font-medium">
                            <i className="fas fa-clock mr-2"></i>Duración: <strong>{duracionTexto()}</strong>
                        </div>
                    )}

                    <div className="flex justify-between mt-4">
                        <button onClick={() => setStep(1)} className="px-8 px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-xl font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition">Atrás</button>
                        <button onClick={handleNextStep} disabled={loading || !!dateError}
                            className=" px-4 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition disabled:opacity-50">
                            {loading ? 'Consultando...' : 'Ver plazas disponibles'}
                        </button>
                    </div>
                </div>
            )}

            {/* mapa plazas */}
            {step === 3 && (
                <div>
                    <h2 className="text-2xl font-bold mb-4 text-gray-800 dark:text-white">Elige tu Plaza</h2>
                    <p className="text-gray-500 mb-6 font-medium">Pulsa sobre una plaza libre (verde) para seleccionarla.</p>
                    <MapaInteractivo
                        parkingId={parkingSelected.idParking}
                        plazasDisponibles={plazasDisponibles}
                        selectedPlaza={selectedPlaza}
                        onSelect={setSelectedPlaza}
                    />
                    <div className="flex justify-between mt-8">
                        <button onClick={() => setStep(2)} className="px-8 px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-xl font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition">Atrás</button>
                        <button onClick={handleNextStep} disabled={!selectedPlaza}
                            className="px-8 px-4 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition disabled:opacity-50">
                            Siguiente
                        </button>
                    </div>
                </div>
            )}

            {/* confirmacion */}
            {step === 4 && (
                <div className="bg-gray-50 dark:bg-gray-700/50 p-8 rounded-3xl border border-dashed border-gray-300 dark:border-gray-600">
                    <h2 className="text-2xl font-bold mb-6 text-gray-800 dark:text-white">Confirmación Final</h2>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {/* Resumen */}
                        <div className="space-y-4">
                            <div className="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm">
                                <div className="text-xs text-gray-400 font-bold uppercase mb-1">Parking</div>
                                <div className="font-bold text-gray-700 dark:text-gray-300">{parkingSelected.nombreParking}</div>
                            </div>
                            <div className="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm">
                                <div className="text-xs text-gray-400 font-bold uppercase mb-1">Plaza</div>
                                <div className="font-bold text-blue-600 text-gray-700 dark:text-gray-300">Número {selectedPlaza.numeroPlaza}</div>
                            </div>
                            <div className="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm">
                                <div className="text-xs text-gray-400 font-bold uppercase mb-1">Horario</div>
                                <div className="text-sm font-bold text-gray-700 dark:text-gray-300">
                                    {parseLocalDate(dates.inicio).toLocaleString('es-ES', { dateStyle: 'short', timeStyle: 'short' })}
                                    {' – '}
                                    {parseLocalDate(dates.fin).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}
                                </div>
                                {duracionTexto() && <div className="text-xs text-blue-500 mt-1">({duracionTexto()})</div>}
                            </div>

                            {/* Panel de Precio */}
                            <div className="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-xl border border-blue-100 dark:border-blue-800">
                                <div className="text-xs text-blue-600 dark:text-blue-300 font-bold uppercase mb-1">Precio Estimado</div>
                                <div className="text-3xl font-black text-blue-700 dark:text-blue-400">
                                    {loadingPrecio ? (
                                        <span className="animate-pulse text-xl">Calculando...</span>
                                    ) : (
                                        precioEstimado !== null ? (precioEstimado !== 'Gratuito' ? `${precioEstimado} €` : 'Gratuito') : '-- €'
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Formulario */}
                        <div className="space-y-6">
                            <div>
                                <label className="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Tu Matrícula</label>
                                {/* Indicador visual de progreso */}
                                <div className="flex mb-2 gap-1">
                                    {[...Array(4)].map((_, i) => (
                                        <div key={i} className={`h-1.5 flex-1 rounded-full transition-all ${formData.matricula.length > i ? 'bg-blue-500' : 'bg-gray-200'
                                            }`}></div>
                                    ))}
                                    <div className="w-2"></div>
                                    {[...Array(3)].map((_, i) => (
                                        <div key={i + 4} className={`h-1.5 flex-1 rounded-full transition-all ${formData.matricula.length > i + 4 ? 'bg-emerald-500' : 'bg-gray-200'
                                            }`}></div>
                                    ))}
                                </div>
                                <input
                                    type="text"
                                    placeholder="1234ABC"
                                    maxLength={7}
                                    className={`w-full p-2 rounded-xl border focus:ring-blue-500 focus:border-blue-500 font-bold uppercase tracking-[0.3em] text-lg
                                        ${matriculaError && formData.matricula.length > 0 ? 'border-red-400 bg-red-50' : ''}
                                        ${matriculaCompleta(formData.matricula) ? 'border-emerald-400 bg-emerald-50' : 'border-gray-200 dark:border-gray-600 dark:bg-gray-700'}`}
                                    value={formData.matricula}
                                    onChange={(e) => handleMatriculaChange(e.target.value)}
                                    onKeyDown={handleMatriculaKeyDown}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Tipo de Vehículo</label>
                                <select
                                    className="w-full p-2 rounded-xl border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-blue-500 focus:border-blue-500 text-gray-700 dark:text-gray-300"
                                    value={formData.tipoVehiculo}
                                    onChange={(e) => setFormData({ ...formData, tipoVehiculo: e.target.value })}
                                >
                                    <option value="coche">Coche</option>
                                    <option value="moto">Moto</option>
                                    <option value="furgoneta">Furgoneta</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div className="flex justify-between mt-12 pt-4">
                        <button onClick={() => setStep(3)} className="px-4 py-2 bg-gray-100 dark:bg-gray-700 rounded-xl font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition">Atrás</button>
                        <button onClick={handleConfirm}
                            disabled={loading || !formData.matricula || !!matriculaError}
                            className="px-4 py-2 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 shadow-lg shadow-green-500/30 transition disabled:opacity-50">
                            {loading ? 'Confirmando...' : '¡Confirmar Reserva!'}
                        </button>
                    </div>
                </div>
            )}
        </div>
    );
};

export default FlujoReserva;
