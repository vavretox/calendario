<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Mi Calendario</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { align-items: center; background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); display: flex; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; justify-content: center; min-height: 100vh; padding: 1rem; }
        .auth-card { background: #fff; border-radius: 10px; box-shadow: 0 18px 50px rgba(15, 23, 42, .22); max-width: 420px; padding: 2rem; width: 100%; }
        h1 { color: #111827; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        label { color: #4b5563; display: block; margin-bottom: .45rem; }
        input { border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem; padding: .75rem; width: 100%; }
        button { background: #2563eb; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font-size: 1rem; padding: .8rem; transition: background .2s; width: 100%; }
        button:hover { background: #1d4ed8; }
        .auth-link { color: #6b7280; margin-top: 1rem; text-align: center; }
        .auth-link a { color: #2563eb; text-decoration: none; }
        .error { background: #fee2e2; border-radius: 6px; color: #991b1b; margin-bottom: 1rem; padding: .75rem; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h1>Crear cuenta</h1>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nombre</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <button type="submit">Registrarse</button>
        </form>

        <div class="auth-link">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        </div>
    </div>
</body>
</html>
