# Iniciar el Servicio

## Instalacion
1. Clonar el repositorio: `git clone https://github.com/TU_USUARIO/TU_REPO.git projecte-final-parking`
2. Instala los paquetes requeridos:
    - `npm i` (requiere tener Node.js instalado)
    - `composer install` o `composer update` (requiere tener Composer instalado)
3. Usa el `.env` adjunto.
3. Ejecuta `php artisan migrate:refresh --seed` para configurar la base de datos y poblarla con datos de prueba.

## Puesta en marcha
1. Abre 2 ventanas de terminal separadas.
2. En una terminal, ejecuta `php artisan serve` para iniciar la aplicación.
3. En otra terminal, ejecuta `npm run dev` para habilitar la funcionalidad de las vistas.
4. (❌ no necesario en este proyecto) En otra terminal, ejecuta `php artisan reverb:start` para iniciar las vistas en tiempo real de React
5. (❌ no necesario en este proyecto) En otra terminal, ejecuta `php artisan schedule:work` para iniciar la tarea programada cada minuto o `php artisan schedule:run` para iniciarla al momento una sola vez.
6. Abre cualquier vista y te pedira iniciar sesion. El login es (esta en userSeeder):
    - Usuario: admin@admin.admin
    - Contraseña: admin
    - o
    - Usuario: operador@operador.operador
    - Contraseña: operador