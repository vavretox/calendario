<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Calendario GADT</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { align-items: center; background: linear-gradient(180deg, #ffffff 0%, #f6f8fb 58%, #eef2f7 100%); color: #0f172a; display: flex; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; justify-content: center; min-height: 100vh; padding: 1rem; }
        .auth-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 18px 45px rgba(15, 23, 42, .10); max-width: 430px; overflow: hidden; padding: 0; width: 100%; }
        .auth-header { border-bottom: 1px solid #eef2f7; padding: 1.5rem 2rem 1.25rem; position: relative; }
        .auth-header::before { background: linear-gradient(90deg, #991b1b, #dc2626); content: ""; height: 5px; left: 0; position: absolute; right: 0; top: 0; }
        h1 { color: #991b1b; font-size: 1.45rem; line-height: 1.2; margin-bottom: .35rem; text-transform: uppercase; }
        .subtitle { color: #64748b; font-size: .95rem; }
        form { padding: 1.5rem 2rem 0; }
        .form-group { margin-bottom: 1rem; }
        label { color: #334155; display: block; font-weight: 700; margin-bottom: .45rem; }
        input { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 1rem; min-height: 44px; padding: .75rem; width: 100%; }
        input:focus { border-color: #991b1b; box-shadow: 0 0 0 3px rgba(153, 27, 27, .12); outline: 0; }
        button { background: #991b1b; border: 0; border-radius: 8px; box-shadow: 0 8px 18px rgba(153, 27, 27, .18); color: #fff; cursor: pointer; font-size: 1rem; font-weight: 800; min-height: 46px; padding: .8rem; transition: background .2s, box-shadow .2s, transform .2s; width: 100%; }
        button:hover { background: #7f1d1d; box-shadow: 0 10px 22px rgba(127, 29, 29, .22); transform: translateY(-1px); }
        .auth-link { color: #64748b; line-height: 1.45; padding: 1rem 2rem 1.5rem; text-align: center; }
        .auth-link a { color: #2563eb; text-decoration: none; }
        .error { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; color: #991b1b; margin: 1.25rem 2rem 0; padding: .75rem; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h1>Calendario GADT</h1>
            <div class="subtitle">Acceso institucional al sistema</div>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required>
            </div>
            <button type="submit">Iniciar sesión</button>
        </form>

        <div class="auth-link">
            Para solicitar acceso, contacta al administrador del sistema.
        </div>
    </div>
</body>
</html>
