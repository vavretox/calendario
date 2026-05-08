# Mi Calendario

Aplicación Laravel para gestionar eventos personales y compartir calendarios con otros usuarios.

## Funciones

- Inicio de sesión y registro de usuarios.
- Vista de calendario mensual, semanal y diaria con FullCalendar.
- Creación, edición, movimiento y eliminación de eventos.
- Eventos de todo el día, color, ubicación y descripción.
- Calendarios compartidos con permisos de solo lectura o edición.
- Interfaz y mensajes en español latinoamericano.

## Credenciales de prueba

Después de ejecutar los seeders:

- Correo electrónico: `test@example.com`
- Contraseña: `password`

## Instalación

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

## Ejecutar el proyecto

```bash
php artisan serve
npm run dev
```

Luego abre la URL que muestre Laravel, normalmente `http://127.0.0.1:8000`.
