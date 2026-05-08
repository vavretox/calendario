@extends('layouts.app')

@section('title', 'Compartir calendario')

@section('content')
<div class="share-grid">
    <section class="panel">
        <h2>Compartir mi calendario</h2>

        <form method="POST" action="{{ route('share.store') }}" class="share-form">
            @csrf
            <div class="form-group">
                <label for="email">Correo electrónico del usuario</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <small>{{ $message }}</small>
                @enderror
            </div>
            <div class="form-group">
                <label for="permission">Permisos</label>
                <select id="permission" name="permission">
                    <option value="view">Solo lectura</option>
                    <option value="edit">Edición</option>
                </select>
                @error('permission')
                    <small>{{ $message }}</small>
                @enderror
            </div>
            <button type="submit">Compartir</button>
        </form>

        <h3>Usuarios con acceso</h3>
        @forelse($sharedCalendars as $share)
            <div class="access-row">
                <div>
                    <strong>{{ $share->sharedWithUser->name }}</strong>
                    <span>{{ $share->sharedWithUser->email }}</span>
                    <span>Permiso: {{ $share->permission === 'view' ? 'Solo lectura' : 'Edición' }}</span>
                </div>
                <form method="POST" action="{{ route('share.remove', $share->sharedWithUser->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger">Revocar</button>
                </form>
            </div>
        @empty
            <p class="empty">No has compartido tu calendario con nadie.</p>
        @endforelse
    </section>

    <section class="panel">
        <h2>Calendarios compartidos conmigo</h2>

        @forelse($sharedWithMe as $share)
            <div class="access-row simple">
                <div>
                    <strong>{{ $share->user->name }}</strong>
                    <span>{{ $share->user->email }}</span>
                    <span>Permiso: {{ $share->permission === 'view' ? 'Solo lectura' : 'Edición' }}</span>
                </div>
            </div>
        @empty
            <p class="empty">No hay calendarios compartidos contigo.</p>
        @endforelse
    </section>
</div>
@endsection

@push('styles')
<style>
    .share-grid { display: grid; gap: 2rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .panel { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); padding: 1.5rem; }
    .panel h2 { margin-bottom: 1.25rem; }
    .panel h3 { margin: 1.5rem 0 1rem; }
    .share-form { margin-bottom: 1.5rem; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { color: #4b5563; display: block; margin-bottom: .35rem; }
    .form-group input, .form-group select { border: 1px solid #d1d5db; border-radius: 6px; font: inherit; padding: .65rem; width: 100%; }
    .form-group small { color: #dc2626; display: block; margin-top: .25rem; }
    button { background: #2563eb; border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; padding: .65rem 1rem; }
    .share-form button { width: 100%; }
    .danger { background: #dc2626; }
    .access-row { align-items: center; border: 1px solid #e5e7eb; border-radius: 8px; display: flex; gap: 1rem; justify-content: space-between; margin-bottom: .75rem; padding: 1rem; }
    .access-row span { color: #6b7280; display: block; font-size: .9rem; margin-top: .15rem; }
    .simple { justify-content: flex-start; }
    .empty { color: #6b7280; }
    @media (max-width: 900px) {
        .share-grid { grid-template-columns: 1fr; }
        .access-row { align-items: flex-start; flex-direction: column; }
    }
</style>
@endpush
