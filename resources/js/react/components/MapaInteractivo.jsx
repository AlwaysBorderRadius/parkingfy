import React, { useState, useEffect, useRef } from 'react';
import { reservaService } from '../services/api';

// renderizar mapa svg
const MapaInteractivo = ({ parkingId, plazasDisponibles, selectedPlaza, onSelect }) => {
    const [plantas, setPlantas] = useState([]);
    const [selectedPlanta, setSelectedPlanta] = useState(null);
    const [plazasVisibles, setPlazasVisibles] = useState([]);
    const [loadingPlantas, setLoadingPlantas] = useState(true);
    const [loadingPlazas, setLoadingPlazas] = useState(false);
    const svgRef = useRef(null);

    // listar ids disponibles sin solapar
    const disponiblesSet = new Set(plazasDisponibles.map(p => p.idPlaza));

    // cargar plantas
    useEffect(() => {
        setLoadingPlantas(true);
        reservaService.getPlantas(parkingId)
            .then(data => {
                setPlantas(data);
                if (data.length > 0) setSelectedPlanta(data[0]);
            })
            .catch(err => console.error('Error cargando plantas:', err))
            .finally(() => setLoadingPlantas(false));
    }, [parkingId]);

    // cargar plazas de la planta
    useEffect(() => {
        if (!selectedPlanta) return;
        setLoadingPlazas(true);
        reservaService.getPlazas(selectedPlanta.idPlanta)
            .then(data => setPlazasVisibles(data))
            .catch(err => console.error('Error cargando plazas:', err))
            .finally(() => setLoadingPlazas(false));
    }, [selectedPlanta]);

    // paleta de colores
    const COLORES = {
        libre: '#10b981',
        reservada: '#a78bfa',
        ocupada: '#f43f5e',
        cerrada: '#f59e0b',
        mantenimiento: '#a855f7',
        seleccionada: '#3b82f6',
        sinConflicto: '#10b981',
    };

    // renderizar svg
    const renderPlazas = () => {
        if (plazasVisibles.length === 0) return null;

        const numPlazas = plazasVisibles.length;
        const numColumnas = Math.ceil(Math.sqrt(numPlazas * 1.5));
        const numFilas = Math.ceil(numPlazas / numColumnas);

        // Dibujo svg estatico (ViewBox)
        const VW = 800, VH = 500;
        const pad = 8;
        const espaciadoX = VW / numColumnas;
        const espaciadoY = VH / numFilas;
        const pW = espaciadoX - pad;
        const pH = espaciadoY - pad;
        const fontSize = Math.max(9, Math.min(14, pW / 3.5));

        return plazasVisibles.map((plaza, index) => {
            const fila = Math.floor(index / numColumnas);
            const columna = index % numColumnas;
            const x = columna * espaciadoX + (espaciadoX - pW) / 2;
            const y = fila * espaciadoY + (espaciadoY - pH) / 2;

            const esCerrada = plaza.estadoPlaza === 'cerrada';
            const esMantenimiento = plaza.estadoPlaza === 'mantenimiento';
            const esOcupada = plaza.estadoPlaza === 'ocupada';
            const esLibre = plaza.estadoPlaza === 'libre';
            const esReservadaFisica = plaza.estadoPlaza === 'reservada';
            const esSeleccionada = selectedPlaza?.idPlaza === plaza.idPlaza;

            // comprobar plaza libre
            const isBookableType = esLibre || esReservadaFisica;
            const esDisponibleSinConflicto = isBookableType && disponiblesSet.has(plaza.idPlaza);
            const esReservadaPorOtro = isBookableType && !disponiblesSet.has(plaza.idPlaza);

            // habilitar click sin solapamiento
            const clickable = esDisponibleSinConflicto;

            // definir color
            let color;
            if (esSeleccionada) color = COLORES.seleccionada;
            else if (esOcupada) color = COLORES.ocupada;
            else if (esCerrada) color = COLORES.cerrada;
            else if (esMantenimiento) color = COLORES.mantenimiento;
            else if (esReservadaPorOtro) color = COLORES.reservada;
            else if (esDisponibleSinConflicto) color = COLORES.libre;
            else color = '#9ca3af';

            return (
                <g
                    key={plaza.idPlaza}
                    onClick={() => clickable && onSelect(plaza)}
                    style={{ cursor: clickable ? 'pointer' : 'not-allowed' }}
                    title={`Plaza ${plaza.numeroPlaza} — ${plaza.estadoPlaza}`}
                >
                    <rect
                        x={x} y={y}
                        width={pW} height={pH}
                        rx={6}
                        fill={color}
                        stroke={esSeleccionada ? '#1d4ed8' : 'white'}
                        strokeWidth={esSeleccionada ? 3 : 1.5}
                        opacity={clickable || esSeleccionada ? 1 : 0.75}
                    />
                    <text
                        x={x + pW / 2} y={y + pH / 2}
                        textAnchor="middle"
                        dominantBaseline="middle"
                        fill="white"
                        fontSize={fontSize}
                        fontWeight="bold"
                        style={{ pointerEvents: 'none', userSelect: 'none' }}
                    >
                        {plaza.numeroPlaza}
                    </text>
                </g>
            );
        });
    };

    // el render
    return (
        <div>
            {/* botones de planta */}
            {loadingPlantas ? (
                <div className="flex items-center py-4 text-gray-500 text-sm">
                    <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600 mr-2"></div>
                    Cargando plantas...
                </div>
            ) : (
                <div className="flex space-x-2 mb-4 overflow-x-auto pb-1">
                    {plantas.map(planta => (
                        <button
                            key={planta.idPlanta}
                            onClick={() => { setSelectedPlanta(planta); onSelect(null); }}
                            className={`px-5 py-2 rounded-xl font-bold whitespace-nowrap transition-all text-sm
                                ${selectedPlanta?.idPlanta === planta.idPlanta
                                    ? 'bg-blue-600 text-white shadow-md'
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200'}`}
                        >
                            {planta.nombrePlanta}
                        </button>
                    ))}
                </div>
            )}

            {/* mapa */}
            <div
                className="relative rounded-2xl overflow-hidden border-2 border-gray-100 dark:border-gray-700"
                style={{ background: '#f1f5f9' }}
            >
                {/* animacion de cargando */}
                {loadingPlazas && (
                    <div className="absolute inset-0 flex items-center justify-center bg-white/70 z-10 rounded-2xl">
                        <div className="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div>
                    </div>
                )}

                {!loadingPlazas && plazasVisibles.length === 0 && (
                    <div className="flex items-center justify-center py-24 text-gray-400">
                        No hay plazas en esta planta.
                    </div>
                )}

                {plazasVisibles.length > 0 && (
                    <svg
                        ref={svgRef}
                        viewBox="0 0 800 500"
                        className="w-full"
                        style={{ display: 'block', minHeight: '300px' }}
                    >
                        <rect x="0" y="0" width="800" height="500" fill="#f1f5f9" />
                        {renderPlazas()}
                    </svg>
                )}
            </div>

            {/* Leyenda */}
            <div className="flex flex-wrap justify-center gap-x-6 gap-y-3 mt-6 text-sm font-semibold text-gray-600 dark:text-gray-300">
                <span className="flex items-center mr-2">
                    <div style={{ width: '14px', height: '14px', borderRadius: '4px', backgroundColor: COLORES.libre }} className="mr-2"></div>Disponible
                </span>
                <span className="flex items-center mr-2">
                    <div style={{ width: '14px', height: '14px', borderRadius: '4px', backgroundColor: COLORES.seleccionada }} className="mr-2"></div>Seleccionada
                </span>
                <span className="flex items-center mr-2">
                    <div style={{ width: '14px', height: '14px', borderRadius: '4px', backgroundColor: COLORES.reservada }} className="mr-2"></div>Reservada
                </span>
                <span className="flex items-center mr-2">
                    <div style={{ width: '14px', height: '14px', borderRadius: '4px', backgroundColor: COLORES.ocupada }} className="mr-2"></div>Ocupada
                </span>
                <span className="flex items-center mr-2">
                    <div style={{ width: '14px', height: '14px', borderRadius: '4px', backgroundColor: COLORES.cerrada }} className="mr-2"></div>Cerrada
                </span>
            </div>

            {/* Mensaje de plaza seleccionada */}
            {selectedPlaza && (
                <div className="mt-4 p-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 rounded-xl text-center">
                    <span className="text-blue-700 dark:text-blue-300 font-bold">
                        ✓ Plaza <strong>{selectedPlaza.numeroPlaza}</strong> seleccionada
                    </span>
                </div>
            )}
        </div>
    );
};

export default MapaInteractivo;
