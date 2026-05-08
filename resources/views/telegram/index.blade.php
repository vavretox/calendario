@extends('layouts.app')

@section('title', 'Telegram')

@section('content')
<div class="telegram-grid">
    <section class="panel">
        <h2>Estado de Telegram</h2>
        <div class="status-grid">
            <div class="status-card {{ $stats['botConfigured'] ? 'ok' : 'bad' }}">
                <span>Bot</span>
                <strong>{{ $stats['botConfigured'] ? 'Configurado' : 'Sin token' }}</strong>
            </div>
            <div class="status-card">
                <span>Ultima ejecucion</span>
                <strong>{{ $stats['lastRunAt'] ? $stats['lastRunAt']->timezone(config('app.timezone'))->format('d/m/Y H:i') : 'Sin registro' }}</strong>
            </div>
            <div class="status-card">
                <span>Ultimo envio correcto</span>
                <strong>{{ $stats['lastSuccessAt'] ? $stats['lastSuccessAt']->timezone(config('app.timezone'))->format('d/m/Y H:i') : 'Sin registro' }}</strong>
            </div>
            <div class="status-card">
                <span>Ventana</span>
                <strong>{{ $stats['windowMinutes'] }} minutos</strong>
            </div>
        </div>

        @if($stats['lastError'])
            <div class="telegram-alert">{{ $stats['lastError'] }}</div>
        @endif
    </section>

    <section class="panel">
        <h2>Enviar prueba</h2>
        <form method="POST" action="{{ route('telegram.test') }}" class="test-form">
            @csrf
            <select name="user_id" required>
                <option value="">Selecciona un usuario con Telegram activo</option>
                @foreach($readyUsers as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                @endforeach
            </select>
            <button type="submit">Enviar prueba</button>
        </form>
    </section>

    <section class="panel messages-panel">
        <h2>Mensajes de eventos</h2>
        <p class="help-text">Puedes usar: <code>{titulo}</code>, <code>{descripcion}</code>, <code>{ubicacion}</code>, <code>{fecha_inicio}</code>, <code>{hora_inicio}</code>, <code>{fecha_fin}</code>, <code>{hora_fin}</code>, <code>{minutos}</code>.</p>
        <form method="POST" action="{{ route('telegram.messages.update') }}" class="messages-form">
            @csrf
            @foreach($stages as $stage)
                <div class="message-card">
                    <div class="message-card-header">
                        <label>
                            <input type="checkbox" name="stages[{{ $stage['key'] }}][enabled]" value="1" @checked($stage['enabled'])>
                            {{ $stage['label'] }}
                        </label>
                    </div>
                    <textarea name="stages[{{ $stage['key'] }}][template]" rows="7" required>{{ $stage['template'] }}</textarea>
                </div>
            @endforeach
            <button type="submit">Guardar mensajes</button>
        </form>
    </section>

    <section class="panel">
        <h2>Proximos recordatorios</h2>
        @forelse($upcomingEvents as $event)
            <div class="list-row">
                <div>
                    <strong>{{ $event['title'] }}</strong>
                    <span>{{ $event['startsAt']->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</span>
                </div>
                <small>{{ $event['recipients']->count() }} destinatario(s)</small>
            </div>
        @empty
            <p class="empty">No hay eventos proximos dentro de la ventana configurada.</p>
        @endforelse
    </section>

    <section class="panel">
        <h2>Usuarios pendientes</h2>
        @forelse($pendingUsers as $user)
            <div class="list-row">
                <div>
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}</span>
                </div>
                <small>{{ $user->notify_telegram ? 'Falta Chat ID' : 'Telegram apagado' }}</small>
            </div>
        @empty
            <p class="empty">Todos los usuarios tienen Telegram listo.</p>
        @endforelse
    </section>
</div>
@endsection

@push('styles')
<style>
    .telegram-grid { display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .panel { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); padding: 1.25rem; }
    .panel h2 { margin-bottom: 1rem; }
    .status-grid { display: grid; gap: .75rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .status-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: .9rem; }
    .status-card span, .list-row span, .list-row small { color: #64748b; display: block; font-size: .9rem; margin-top: .2rem; }
    .status-card strong { color: #0f172a; display: block; margin-top: .25rem; }
    .status-card.ok { border-color: #86efac; }
    .status-card.bad { border-color: #fca5a5; }
    .telegram-alert { background: #fee2e2; border-radius: 6px; color: #991b1b; margin-top: 1rem; padding: .75rem; }
    .test-form { display: grid; gap: .75rem; }
    .test-form select { border: 1px solid #cbd5e1; border-radius: 6px; font: inherit; padding: .65rem; width: 100%; }
    .test-form button { background: #2563eb; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; font-weight: 700; padding: .7rem 1rem; }
    .messages-panel { grid-column: 1 / -1; }
    .help-text { color: #64748b; line-height: 1.45; margin-bottom: 1rem; }
    .help-text code { background: #f1f5f9; border-radius: 4px; color: #0f172a; padding: .12rem .3rem; }
    .messages-form { display: grid; gap: 1rem; }
    .message-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; }
    .message-card-header { align-items: center; display: flex; font-weight: 800; justify-content: space-between; margin-bottom: .65rem; }
    .message-card-header label { align-items: center; color: #0f172a; display: inline-flex; gap: .5rem; }
    .message-card textarea { border: 1px solid #cbd5e1; border-radius: 6px; font: inherit; line-height: 1.45; padding: .7rem; resize: vertical; width: 100%; }
    .messages-form button { background: #991b1b; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; font-weight: 800; padding: .75rem 1rem; }
    .list-row { align-items: center; border: 1px solid #e5e7eb; border-radius: 8px; display: flex; gap: 1rem; justify-content: space-between; margin-bottom: .6rem; padding: .8rem; }
    .empty { color: #64748b; }
    @media (max-width: 900px) {
        .telegram-grid, .status-grid { grid-template-columns: 1fr; }
        .list-row { align-items: flex-start; flex-direction: column; }
    }
</style>
@endpush
