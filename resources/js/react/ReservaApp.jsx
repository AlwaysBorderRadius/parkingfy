import React, { useState, useEffect } from 'react';
import FlujoReserva from './components/FlujoReserva';
import MisReservas from './components/MisReservas';

const ReservaApp = () => {
    const [view, setView] = useState('booking');

    return (
        <div className="min-h-[600px] bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
            {/* Header Navigation */}
            <div className="flex border-b border-gray-100 dark:border-gray-700">
                <button
                    onClick={() => setView('booking')}
                    className={`flex-1 py-6 px-4 font-bold text-lg transition-colors ${view === 'booking' ? 'text-blue-600 border-b-4 border-blue-600 bg-blue-50/30' : 'text-gray-400 hover:text-gray-600'}`}
                >
                    <i className="fas fa-calendar-plus mr-2"></i> Nueva Reserva
                </button>
                <button
                    onClick={() => setView('my-reservations')}
                    className={`flex-1 py-6 px-4 font-bold text-lg transition-colors ${view === 'my-reservations' ? 'text-blue-600 border-b-4 border-blue-600 bg-blue-50/30' : 'text-gray-400 hover:text-gray-600'}`}
                >
                    <i className="fas fa-list-ul mr-2"></i> Mis Reservas
                </button>
            </div>

            {/* Content Area */}
            <div className="p-8">
                {view === 'booking' ? (
                    <FlujoReserva onComplete={() => setView('my-reservations')} />
                ) : (
                    <MisReservas />
                )}
            </div>
        </div>
    );
};

export default ReservaApp;
