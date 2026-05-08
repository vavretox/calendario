<!DOCTYPE html>
<html lang="es-419">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Calendario</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { align-items: center; background: #f5f7fb; color: #1f2937; display: flex; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; justify-content: center; min-height: 100vh; padding: 1rem; }
        main { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); max-width: 440px; padding: 2rem; text-align: center; width: 100%; }
        h1 { color: #111827; font-size: 2rem; margin-bottom: .75rem; }
        p { color: #4b5563; margin-bottom: 1.5rem; }
        a { background: #2563eb; border-radius: 6px; color: #fff; display: inline-block; padding: .75rem 1rem; text-decoration: none; }
    </style>
</head>
<body>
    <main>
        <h1>Mi Calendario</h1>
        <p>Organiza tus eventos y comparte calendarios con tu equipo.</p>
        <a href="{{ route('login') }}">Iniciar sesión</a>
    </main>
</body>
</html>
