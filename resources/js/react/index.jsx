import React from 'react';
import { createRoot } from 'react-dom/client';
import ReservaApp from './ReservaApp';

// Buscar el contenedor de la aplicación de reservas
const reservaContainer = document.getElementById('react-reservas-app');

if (reservaContainer) {
    const root = createRoot(reservaContainer);
    root.render(<ReservaApp />);
}
