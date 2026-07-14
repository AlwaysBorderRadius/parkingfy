import React, { useState, useEffect } from 'react';
import { reservaService } from '../services/api';

// mostrar fecha bd sin zona horaria
const formatFechaDB = (str) => {
    if (!str) return '—';
    // normalizar fecha
    const clean = str.replace('T', ' ').replace(/\.\d+Z?$/, '').slice(0, 16);
    const [date, time] = clean.split(' ');
    if (!date) return str;
    const [y, m, d] = date.split('-');
    return `${d}/${m}/${y} ${time ?? ''}`.trim();
};

// extraer hora bd
const formatHoraDB = (str) => {
    if (!str) return '—';
    const clean = str.replace('T', ' ').replace(/\.\d+Z?$/, '');
    return clean.slice(11, 16); // 'HH:MM'
};

const MisReservas = () => {
    const [reservas, setReservas] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const fetchReservas = async () => {
        try {
            const data = await reservaService.getMisReservas();
            // console.log("mis reservas bd:", data);
            setReservas(data);
        } catch (err) {
            setError('Error al cargar tus reservas');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchReservas();
    }, []);

    const handleCancel = async (id) => {
        if (!confirm('¿Seguro que quieres cancelar esta reserva?')) return;
        try {
            await reservaService.cancelarReserva(id);
            fetchReservas();
        } catch (err) {
            alert('No se pudo cancelar la reserva.');
        }
    };

    const estadoBadge = (estado) => {
        const styles = {
            'en curso': 'bg-green-100 text-green-700',
            'pendiente': 'bg-yellow-100 text-yellow-700',
            'cancelada': 'bg-red-100 text-red-700',
            'completada': 'bg-blue-100 text-blue-700',
        };
        return styles[estado] ?? 'bg-gray-100 text-gray-700';
    };

    if (loading) return (
        <div className="flex justify-center p-12">
            <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>
    );

    if (error) return (
        <div className="text-center py-12 text-red-500">{error}</div>
    );

    if (reservas.length === 0) return (
        <div className="text-center py-12">
            <div className="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-8 max-w-md mx-auto">
                <i className="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                <h3 className="text-lg font-bold text-gray-600 dark:text-gray-300">No tienes reservas activas</h3>
                <p className="text-sm text-gray-500 mt-2">¡Anímate a reservar una plaza para tu próxima visita!</p>
            </div>
        </div>
    );

    return (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {reservas.map(reserva => (
                <div key={reserva.idReserva} className="bg-white dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                    <div className="p-6">
                        <div className="flex justify-between items-start mb-4">
                            <div>
                                <h3 className="text-lg font-bold text-gray-800 dark:text-white">
                                    {reserva.parking?.nombreParking}
                                </h3>
                                <p className="text-sm text-gray-500">Plaza {reserva.plaza?.numeroPlaza} · {reserva.matricula}</p>
                            </div>
                            <span className={`px-3 py-1 rounded-full text-xs font-bold capitalize ${estadoBadge(reserva.estado)}`}>
                                {reserva.estado}
                            </span>
                        </div>

                        <div className="flex items-center text-sm text-gray-600 dark:text-gray-300 mb-2">
                            <i className="fas fa-clock mr-3 text-blue-500"></i>
                            {/* fecha bd */}
                            <span>
                                {formatFechaDB(reserva.fechaInicio)} – {formatHoraDB(reserva.fechaFin)}
                            </span>
                        </div>

                        <div className="flex items-center text-sm text-gray-600 dark:text-gray-300 mb-6">
                            <i className="fas fa-coins mr-3 text-yellow-500"></i>
                            {reserva.precioEstimado !== null
                                ? <span className="font-bold">Total: {parseFloat(reserva.precioEstimado).toFixed(2)}€</span>
                                : <span className="text-gray-400 italic">Precio no disponible</span>
                            }
                        </div>

                        {reserva.estado !== 'cancelada' && reserva.estado !== 'completada' && (
                            <button
                                onClick={() => handleCancel(reserva.idReserva)}
                                className="w-full py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-colors font-bold text-sm"
                            >
                                <i className="fas fa-times-circle mr-2"></i> Cancelar Reserva
                            </button>
                        )}
                    </div>
                </div>
            ))}
        </div>
    );
};

export default MisReservas;
