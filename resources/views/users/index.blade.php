@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="users-grid">
    <section class="panel">
        <h2>Crear usuario</h2>

        @if($errors->any())
            <div class="form-errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}">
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
                <label for="role">Tipo de usuario</label>
                <select id="role" name="role" required>
                    <option value="funcionario" @selected(old('role', 'funcionario') === 'funcionario')>Funcionario</option>
                    <option value="administrador" @selected(old('role') === 'administrador')>Administrador</option>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <div class="form-group">
                <label for="telegram_chat_id">Chat ID de Telegram</label>
                <input id="telegram_chat_id" type="text" name="telegram_chat_id" value="{{ old('telegram_chat_id') }}" placeholder="Ej: 123456789">
            </div>
            <div class="form-group checkbox-row">
                <input id="notify_telegram" type="checkbox" name="notify_telegram" value="1" @checked(old('notify_telegram'))>
                <label for="notify_telegram">Enviar recordatorios por Telegram</label>
            </div>
            <button type="submit">Crear usuario</button>
        </form>
    </section>

    <section class="panel">
        <h2>Usuarios registrados</h2>

        <div class="user-list">
            @forelse($users as $user)
                <div class="user-card">
                    <div class="user-row">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                            <span>{{ $user->notify_telegram && $user->telegram_chat_id ? 'Telegram activo' : 'Telegram inactivo' }}</span>
                        </div>
                        <span class="role-badge {{ $user->role }}">
                            {{ $user->isAdministrador() ? 'Administrador' : 'Funcionario' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('users.telegram.update', $user) }}" class="telegram-form">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="telegram_chat_id" value="{{ old('telegram_chat_id', $user->telegram_chat_id) }}" placeholder="Chat ID de Telegram">
                        <label>
                            <input type="checkbox" name="notify_telegram" value="1" @checked($user->notify_telegram)>
                            Telegram
                        </label>
                        <button type="submit">Guardar</button>
                    </form>
                </div>
            @empty
                <p class="empty">Todavía no hay usuarios registrados.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .users-grid { display: grid; gap: 2rem; grid-template-columns: minmax(320px, 420px) 1fr; }
    .panel { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); padding: 1.5rem; }
    .panel h2 { margin-bottom: 1.25rem; }
    .form-errors { background: #fee2e2; border-radius: 6px; color: #991b1b; margin-bottom: 1rem; padding: .75rem; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { color: #4b5563; display: block; margin-bottom: .35rem; }
    .form-group input, .form-group select { border: 1px solid #d1d5db; border-radius: 6px; font: inherit; padding: .65rem; width: 100%; }
    .checkbox-row { align-items: center; display: flex; gap: .5rem; }
    .checkbox-row input { width: auto; }
    .checkbox-row label { margin: 0; }
    button { background: #2563eb; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; padding: .65rem 1rem; width: 100%; }
    .user-list { display: grid; gap: .75rem; }
    .user-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; }
    .user-row { align-items: center; display: flex; gap: 1rem; justify-content: space-between; }
    .user-row span { color: #6b7280; display: block; font-size: .9rem; margin-top: .15rem; }
    .telegram-form { align-items: center; border-top: 1px solid #e5e7eb; display: grid; gap: .75rem; grid-template-columns: minmax(160px, 1fr) auto auto; margin-top: 1rem; padding-top: 1rem; }
    .telegram-form input[type="text"] { border: 1px solid #d1d5db; border-radius: 6px; font: inherit; padding: .55rem .65rem; width: 100%; }
    .telegram-form label { align-items: center; color: #4b5563; display: inline-flex; gap: .4rem; white-space: nowrap; }
    .telegram-form button { padding: .55rem .85rem; width: auto; }
    .role-badge { border-radius: 999px; display: inline-block; font-size: .8rem; font-weight: 700; margin: 0; padding: .35rem .65rem; text-transform: uppercase; }
    .role-badge.administrador { background: #dbeafe; color: #1d4ed8; }
    .role-badge.funcionario { background: #dcfce7; color: #166534; }
    .empty { color: #6b7280; }
    @media (max-width: 900px) {
        .users-grid { grid-template-columns: 1fr; }
        .user-row { align-items: flex-start; flex-direction: column; }
        .telegram-form { grid-template-columns: 1fr; }
        .telegram-form button { width: 100%; }
    }
</style>
@endpush
