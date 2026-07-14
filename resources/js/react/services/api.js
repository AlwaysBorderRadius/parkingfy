import axios from 'axios';

const api = axios.create({
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
});

// Interceptor para el token CSRF de Laravel
api.interceptors.request.use(config => {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (token) {
        config.headers['X-CSRF-TOKEN'] = token;
    }
    return config;
});

export const reservaService = {
    // Listar reservas del user
    getMisReservas: () => api.get('/api/reservas').then(res => res.data),

    // Obtener plazas disponibles
    getPlazasDisponibles: (parkingId, fechaInicio, fechaFin) =>
        api.get(`/api/parkings/${parkingId}/plazas-disponibles`, { params: { fechaInicio, fechaFin } }).then(res => res.data),

    // Calcular precio
    calcularPrecio: (parkingId, fechaInicio, fechaFin, tipoVehiculo) =>
        api.get(`/api/parkings/${parkingId}/calcular-precio`, { params: { fechaInicio, fechaFin, tipoVehiculo } }).then(res => res.data),

    // Crear reserva
    crearReserva: (data) => api.post('/api/reservas', data).then(res => res.data),

    // Cancelar reserva
    cancelarReserva: (id) => api.put(`/api/reservas/${id}/cancelar`).then(res => res.data),

    // Datos necesarios
    getParkings: () => api.get('/api/parkings').then(res => res.data),
    getPlantas: (parkingId) => api.get(`/api/parkings/${parkingId}/plantas`).then(res => res.data),
    getPlazas: (plantaId) => api.get(`/api/plantas/${plantaId}/plazas`).then(res => res.data),
};

export default api;
