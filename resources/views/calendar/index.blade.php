@extends('layouts.app')

@section('title', 'Calendario')

@section('content')
<div class="calendar-shell">
    <aside class="calendar-sidebar" aria-label="Panel del calendario">
        <div class="create-menu-wrap">
            <button type="button" class="create-button" id="createMenuButton" aria-expanded="false" aria-controls="createMenu">
                <span class="create-plus">+</span>
                <span>Crear</span>
                <span class="create-caret">⌄</span>
            </button>
            <div class="create-menu" id="createMenu">
                <button type="button" data-create-type="event">Evento</button>
                <button type="button" data-create-type="task">Tarea</button>
                <button type="button" data-create-type="appointment">Agenda de citas</button>
            </div>
        </div>

        <div class="mini-calendar" id="miniCalendar">
            <div class="mini-calendar-header">
                <strong id="miniCalendarTitle"></strong>
                <div class="mini-calendar-nav">
                    <button type="button" id="miniPrevMonth" aria-label="Mes anterior">‹</button>
                    <button type="button" id="miniNextMonth" aria-label="Mes siguiente">›</button>
                </div>
            </div>
            <div class="mini-calendar-weekdays">
                <span>D</span><span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span>
            </div>
            <div class="mini-calendar-grid" id="miniCalendarGrid"></div>
        </div>

        <div class="people-search">
            <button type="button" id="peopleSearchToggle">
                <span class="people-icon" aria-hidden="true"></span>
                <span>Buscar a gente</span>
            </button>
            <input type="search" id="peopleSearchInput" placeholder="Nombre o correo">
            <div class="people-results" id="peopleResults"></div>
        </div>

        <section class="sidebar-section">
            <div class="sidebar-section-title">
                <span>Compartir calendario</span>
                <a href="{{ route('share.index') }}" aria-label="Compartir calendario">+</a>
            </div>
        </section>

        <section class="sidebar-section">
            <button type="button" class="sidebar-section-toggle" data-toggle-section="myCalendars" aria-expanded="true">
                <span>Mis calendarios</span>
                <span>⌃</span>
            </button>
            <div class="calendar-list" id="myCalendars"></div>
        </section>

        <section class="sidebar-section">
            <button type="button" class="sidebar-section-toggle" data-toggle-section="otherCalendars" aria-expanded="true">
                <span>Otros calendarios</span>
                <span>⌃</span>
            </button>
            <div class="calendar-list" id="otherCalendars">
                <label class="calendar-check static-calendar">
                    <input type="checkbox" id="boliviaHolidaysToggle" checked>
                    <span class="calendar-swatch" style="--calendar-color: #8b95d6;"></span>
                    <span>Festivos en Bolivia</span>
                </label>
            </div>
        </section>
    </aside>

    <section class="calendar-main">
        <div id="calendar"></div>
    </section>
</div>

<div id="eventModal" class="modal">
    <div class="modal-content">
        <h2 id="modalTitle">Nuevo evento</h2>
        <form id="eventForm">
            <input type="hidden" id="eventId">
            <input type="hidden" id="event_type" value="event">
            <div class="form-group">
                <label for="title">Título *</label>
                <input type="text" id="title" required>
            </div>
            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea id="description"></textarea>
            </div>
            <div class="form-group task-hide">
                <label for="location">Ubicación</label>
                <input type="text" id="location">
            </div>
            <div class="date-time-panel">
                <div class="date-time-panel-header">
                    <span>Programación</span>
                    <small>Define cuándo empieza y termina</small>
                </div>
                <div class="date-time-grid">
                    <div class="date-time-field">
                        <label for="start_date">Fecha de inicio *</label>
                        <input type="date" id="start_date" required>
                    </div>
                    <div class="date-time-field">
                        <label for="start_time">Hora de inicio *</label>
                        <div class="time-select-group">
                            <select id="start_hour" aria-label="Hora de inicio" required></select>
                            <span>:</span>
                            <select id="start_minute" aria-label="Minuto de inicio" required></select>
                        </div>
                    </div>
                    <div class="date-time-field">
                        <label for="end_date">Fecha de finalización *</label>
                        <input type="date" id="end_date" required>
                    </div>
                    <div class="date-time-field">
                        <label for="end_time">Hora de finalización *</label>
                        <div class="time-select-group">
                            <select id="end_hour" aria-label="Hora de finalización" required></select>
                            <span>:</span>
                            <select id="end_minute" aria-label="Minuto de finalización" required></select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group checkbox-row">
                <input type="checkbox" id="all_day">
                <label for="all_day">Todo el día</label>
            </div>
            <div class="form-group">
                <label>Color</label>
                <input type="hidden" id="color" value="#4285f4">
                <div class="color-options" id="colorOptions">
                    <button type="button" class="color-option" data-color="#4285f4" style="--event-color: #4285f4;" aria-label="Azul" title="Azul"></button>
                    <button type="button" class="color-option" data-color="#16a34a" style="--event-color: #16a34a;" aria-label="Verde" title="Verde"></button>
                    <button type="button" class="color-option" data-color="#facc15" style="--event-color: #facc15;" aria-label="Amarillo" title="Amarillo"></button>
                    <button type="button" class="color-option" data-color="#f97316" style="--event-color: #f97316;" aria-label="Naranja" title="Naranja"></button>
                    <button type="button" class="color-option" data-color="#dc2626" style="--event-color: #dc2626;" aria-label="Rojo" title="Rojo"></button>
                    <button type="button" class="color-option" data-color="#ec4899" style="--event-color: #ec4899;" aria-label="Rosa" title="Rosa"></button>
                    <button type="button" class="color-option" data-color="#7c3aed" style="--event-color: #7c3aed;" aria-label="Morado" title="Morado"></button>
                    <button type="button" class="color-option" data-color="#0f766e" style="--event-color: #0f766e;" aria-label="Turquesa" title="Turquesa"></button>
                    <button type="button" class="color-option" data-color="#38bdf8" style="--event-color: #38bdf8;" aria-label="Celeste" title="Celeste"></button>
                    <button type="button" class="color-option" data-color="#64748b" style="--event-color: #64748b;" aria-label="Gris" title="Gris"></button>
                    <button type="button" class="color-option" data-color="#111827" style="--event-color: #111827;" aria-label="Negro" title="Negro"></button>
                    <button type="button" class="color-option custom" data-custom="true" style="--event-color: linear-gradient(135deg, #ef4444, #f59e0b, #22c55e, #3b82f6, #8b5cf6);" aria-label="Personalizado" title="Personalizado"></button>
                </div>
                <input type="color" id="custom_color" class="custom-color-input" value="#4285f4" aria-label="Color personalizado">
            </div>
            <div class="form-group task-hide">
                <label>Recordatorios para</label>
                <p class="form-help">El creador del evento recibe el recordatorio si tiene Telegram activo. También puedes agregar otros usuarios.</p>
                <div class="recipient-options" id="recipientOptions">
                    @foreach($reminderUsers as $user)
                        <label class="recipient-option {{ $user['telegramActive'] ? '' : 'is-disabled' }}">
                            <input type="checkbox" value="{{ $user['id'] }}" @disabled(! $user['telegramActive'])>
                            <span>
                                <strong>{{ $user['name'] }}</strong>
                                <small>{{ $user['email'] }} · {{ $user['telegramActive'] ? 'Telegram activo' : 'Telegram inactivo' }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="actions">
                <button type="button" class="button secondary" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="button primary">Guardar</button>
                <button type="button" id="completeTaskButton" class="button success">Completar</button>
                <button type="button" id="deleteButton" class="button danger">Eliminar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .container { margin: 0; max-width: none; padding: .75rem 1rem; width: 100%; }
    .calendar-shell { align-items: stretch; display: grid; gap: 1.15rem; grid-template-columns: 340px minmax(0, 1fr); min-height: calc(100vh - 86px); }
    .calendar-sidebar { align-content: start; color: #334155; display: grid; font-size: 1.08rem; gap: 1.05rem; max-height: calc(100vh - 86px); overflow-y: auto; padding-right: .35rem; position: sticky; top: .75rem; }
    .create-menu-wrap { position: relative; }
    .create-button { align-items: center; background: #fff; border: 1px solid #d9e0ea; border-radius: 16px; box-shadow: 0 8px 18px rgba(15, 23, 42, .10); color: #0f172a; cursor: pointer; display: inline-flex; font: inherit; font-size: 1.08rem; font-weight: 800; gap: .95rem; min-height: 64px; padding: 0 1.45rem; }
    .create-button:hover { background: #fff; }
    .create-plus { font-size: 2rem; font-weight: 400; line-height: 1; }
    .create-caret { color: #374151; font-size: .9rem; }
    .create-menu { background: #fff; border: 1px solid #d1d5db; border-radius: 4px; box-shadow: 0 8px 20px rgba(15, 23, 42, .18); display: none; left: 0; min-width: 156px; padding: .5rem 0; position: absolute; top: calc(100% + .5rem); z-index: 20; }
    .create-menu.is-open { display: grid; }
    .create-menu button { background: transparent; border: 0; color: #1f2937; cursor: pointer; font: inherit; padding: .7rem 1rem; text-align: left; }
    .create-menu button:hover { background: #f3f4f6; }
    .mini-calendar { padding-right: .25rem; }
    .mini-calendar-header { align-items: center; display: flex; justify-content: space-between; margin-bottom: .8rem; }
    .mini-calendar-header strong { color: #0f172a; font-size: 1.15rem; }
    .mini-calendar-nav { display: flex; gap: .35rem; }
    .mini-calendar-nav button { background: transparent; border: 0; border-radius: 999px; color: #374151; cursor: pointer; font-size: 1.55rem; height: 36px; line-height: 1; width: 36px; }
    .mini-calendar-nav button:hover { background: #e5e7eb; }
    .mini-calendar-weekdays, .mini-calendar-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); text-align: center; }
    .mini-calendar-weekdays { color: #64748b; font-size: .9rem; font-weight: 700; margin-bottom: .45rem; }
    .mini-day { align-items: center; background: transparent; border: 0; border-radius: 999px; color: #334155; cursor: pointer; display: inline-flex; font-size: .95rem; height: 42px; justify-content: center; justify-self: center; width: 42px; }
    .mini-day:hover { background: #e8f0fe; }
    .mini-day.is-muted { color: #9ca3af; }
    .mini-day.is-today { border: 1px solid #2563eb; color: #1d4ed8; }
    .mini-day.is-selected { background: #2563eb; color: #fff; font-weight: 700; }
    .people-search { display: grid; gap: .55rem; }
    .people-search button, .people-search input { background: #e9eef6; border: 0; border-radius: 4px; color: #1f2937; font: inherit; min-height: 50px; padding: .75rem 1rem; width: 100%; }
    .people-search button { align-items: center; cursor: pointer; display: flex; gap: .55rem; justify-content: center; }
    .people-icon { border: 2px solid #374151; border-radius: 999px; height: 9px; position: relative; width: 9px; }
    .people-icon::before { border: 2px solid #374151; border-radius: 999px; content: ""; height: 7px; left: -9px; position: absolute; top: 1px; width: 7px; }
    .people-icon::after { border: 2px solid #374151; border-top-left-radius: 10px; border-top-right-radius: 10px; border-bottom: 0; content: ""; height: 7px; left: -10px; position: absolute; top: 9px; width: 22px; }
    .people-search input { display: none; outline: 2px solid transparent; }
    .people-search input.is-visible { display: block; }
    .people-results { display: none; font-size: .82rem; }
    .people-results.is-visible { display: grid; gap: .35rem; }
    .people-result { background: #fff; border: 1px solid #e5e7eb; border-radius: 6px; padding: .45rem .55rem; }
    .people-result small { color: #6b7280; display: block; }
    .sidebar-section { display: grid; gap: .6rem; }
    .sidebar-section-title, .sidebar-section-toggle { align-items: center; color: #0f172a; display: flex; font-size: 1rem; font-weight: 800; justify-content: space-between; }
    .sidebar-section-title a, .sidebar-section-toggle { color: #0f172a; text-decoration: none; }
    .sidebar-section-toggle { background: transparent; border: 0; cursor: pointer; font: inherit; padding: 0; text-align: left; width: 100%; }
    .calendar-list { display: grid; gap: .45rem; }
    .calendar-list.is-collapsed { display: none; }
    .calendar-check { align-items: center; cursor: pointer; display: grid; gap: .75rem; grid-template-columns: 22px minmax(0, 1fr); line-height: 1.45; }
    .calendar-check input { display: none; }
    .calendar-swatch { border: 1px solid var(--calendar-color); border-radius: 2px; height: 20px; position: relative; width: 20px; }
    .calendar-check input:checked + .calendar-swatch { background: var(--calendar-color); }
    .calendar-check input:checked + .calendar-swatch::after { color: #fff; content: "✓"; font-size: .75rem; font-weight: 700; left: 2px; position: absolute; top: -2px; }
    .calendar-main { min-height: calc(100vh - 86px); min-width: 0; }
    #calendar { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(15, 23, 42, .08); height: calc(100vh - 86px); padding: .8rem; }
    #calendar .fc { height: 100%; }
    #calendar .fc-toolbar-title { color: #0f172a; font-weight: 850; }
    #calendar .fc-col-header-cell-cushion { color: #334155; font-weight: 800; text-decoration: none; }
    #calendar .fc-daygrid-day-number { color: #334155; font-weight: 600; text-decoration: none; }
    #calendar .fc-button-primary { background: #243447; border-color: #243447; box-shadow: none; font-weight: 800; }
    #calendar .fc-button-primary:hover, #calendar .fc-button-primary:focus { background: #0f172a; border-color: #0f172a; }
    #calendar .fc-button-primary:not(:disabled).fc-button-active { background: #991b1b; border-color: #991b1b; }
    .fc-event { cursor: pointer; }
    .fc-event-title { font-weight: 700; }
    .modal { align-items: center; background: rgba(15, 23, 42, .55); display: none; inset: 0; justify-content: center; padding: 1rem; position: fixed; z-index: 1000; }
    .modal-content { background: #fff; border-radius: 8px; max-height: 92vh; max-width: 520px; overflow-y: auto; padding: 1.5rem; width: 100%; }
    .modal-content h2 { margin-bottom: 1rem; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { color: #4b5563; display: block; margin-bottom: .35rem; }
    .form-help { color: #6b7280; font-size: .9rem; margin-bottom: .65rem; }
    .form-group input:not([type="checkbox"]):not([type="hidden"]), .form-group textarea { border: 1px solid #d1d5db; border-radius: 6px; font: inherit; padding: .65rem; width: 100%; }
    .form-group textarea { min-height: 82px; resize: vertical; }
    .date-time-panel { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 1rem; padding: 1rem; }
    .date-time-panel-header { align-items: baseline; display: flex; gap: .65rem; justify-content: space-between; margin-bottom: .85rem; }
    .date-time-panel-header span { color: #111827; font-weight: 700; }
    .date-time-panel-header small { color: #64748b; font-size: .82rem; }
    .date-time-grid { display: grid; gap: .85rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .date-time-field label { color: #475569; display: block; font-size: .88rem; font-weight: 700; margin-bottom: .35rem; }
    .date-time-field input, .date-time-field select { background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; color: #0f172a; font: inherit; min-height: 42px; padding: .6rem .7rem; width: 100%; }
    .date-time-field input:focus, .date-time-field select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .14); outline: 0; }
    .date-time-field input:disabled, .date-time-field select:disabled { background: #e5e7eb; color: #64748b; cursor: not-allowed; }
    .time-select-group { align-items: center; display: grid; gap: .45rem; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); }
    .time-select-group span { color: #64748b; font-weight: 800; }
    .checkbox-row { align-items: center; display: flex; gap: .5rem; }
    .checkbox-row label { margin: 0; }
    .color-options { display: grid; gap: .65rem; grid-template-columns: repeat(auto-fill, minmax(38px, 38px)); }
    .color-option { background: var(--event-color); border: 2px solid #fff; border-radius: 6px; box-shadow: 0 0 0 1px rgba(15, 23, 42, .18); cursor: pointer; height: 38px; padding: 0; position: relative; width: 38px; }
    .color-option.custom { background: var(--event-color); }
    .color-option:hover { box-shadow: 0 0 0 3px rgba(37, 99, 235, .16); }
    .color-option.is-selected { border-color: #fff; box-shadow: 0 0 0 3px #2563eb; }
    .color-option.is-selected::after { color: #fff; content: "✓"; font-size: 1rem; font-weight: 800; left: 50%; line-height: 1; position: absolute; text-shadow: 0 1px 2px rgba(0, 0, 0, .45); top: 50%; transform: translate(-50%, -50%); }
    .custom-color-input { display: none; margin-top: .75rem; max-width: 180px; padding: .35rem; }
    .custom-color-input.is-visible { display: block; }
    .recipient-options { border: 1px solid #e5e7eb; border-radius: 8px; display: grid; gap: .35rem; max-height: 180px; overflow-y: auto; padding: .5rem; }
    .recipient-option { align-items: flex-start; border-radius: 6px; color: #374151; cursor: pointer; display: flex; gap: .55rem; margin: 0; padding: .55rem; }
    .recipient-option:hover { background: #f3f4f6; }
    .recipient-option input { margin-top: .2rem; }
    .recipient-option strong { display: block; }
    .recipient-option small { color: #6b7280; display: block; font-size: .8rem; margin-top: .1rem; }
    .recipient-option.is-disabled { cursor: not-allowed; opacity: .58; }
    .actions { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: flex-end; }
    .button { border: 0; border-radius: 6px; color: #fff; cursor: pointer; font: inherit; padding: .65rem 1rem; }
    .primary { background: #2563eb; }
    .secondary { background: #6b7280; }
    .success { background: #16a34a; display: none; }
    .danger { background: #dc2626; display: none; }
    .event-task-mode .task-hide { display: none; }
    @media (max-width: 900px) {
        .container { padding: .75rem; }
        .calendar-shell { grid-template-columns: 1fr; }
        .calendar-sidebar { max-height: none; position: static; }
        .calendar-main, #calendar { min-height: 720px; height: auto; }
        .date-time-grid { grid-template-columns: 1fr; }
        .date-time-panel-header { align-items: flex-start; flex-direction: column; gap: .25rem; }
    }
</style>
@endpush

@push('scripts')
<script>
let calendar;
let currentEvent = null;
const eventsEndpoint = @json(url('/api/events'));
const eventsIndexEndpoint = @json(route('events.index'));
const calendarSidebarData = @json($calendarSidebar);
const reminderUsersData = @json($reminderUsers);
const defaultEventColor = '#4285f4';
const presetColors = ['#4285f4', '#16a34a', '#facc15', '#f97316', '#dc2626', '#ec4899', '#7c3aed', '#0f766e', '#38bdf8', '#64748b', '#111827'];
let miniCalendarDate = new Date();
let selectedMiniDate = new Date();
let visibleCalendarKeys = new Set([
    ...calendarSidebarData.mine.map((calendar) => calendar.key),
    ...calendarSidebarData.shared.map((calendar) => calendar.key)
]);

document.addEventListener('DOMContentLoaded', () => {
    populateTimeSelectors();
    renderCalendarLists();
    renderMiniCalendar();
    bindSidebarControls();

    calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'timeGridWeek',
        locale: 'es',
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día'
        },
        allDayText: 'Todo el día',
        noEventsText: 'No hay eventos para mostrar',
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },
        slotLabelFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },
        editable: true,
        selectable: true,
        selectMirror: true,
        dayMaxEvents: true,
        height: '100%',
        expandRows: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: fetchCalendarEvents,
        datesSet: (info) => {
            selectedMiniDate = new Date(info.start);
            miniCalendarDate = new Date(info.start);
            renderMiniCalendar();
        },
        eventClick: (info) => openEditModal(info.event),
        select: (info) => openCreateModal(info.start, info.end),
        eventDrop: (info) => updateEvent(info.event),
        eventResize: (info) => updateEvent(info.event)
    });

    calendar.render();
});

document.getElementById('eventForm').addEventListener('submit', (event) => {
    event.preventDefault();

    const eventId = document.getElementById('eventId').value;
    const url = eventId ? eventUrl(eventId) : eventsEndpoint;
    const method = eventId ? 'PUT' : 'POST';

    fetch(url, {
        method,
        headers: requestHeaders(),
        body: JSON.stringify(formData())
    })
        .then(handleResponse)
        .then(() => {
            calendar.refetchEvents();
            closeModal();
            Swal.fire('Éxito', eventId ? 'Evento actualizado' : 'Evento creado', 'success');
        })
        .catch((error) => Swal.fire('Error', error.message || 'Ocurrió un error al guardar el evento', 'error'));
});

document.getElementById('deleteButton').addEventListener('click', () => {
    const eventId = document.getElementById('eventId').value;

    if (! eventId) {
        return;
    }

    Swal.fire({
        title: '¿Eliminar evento?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (! result.isConfirmed) {
            return;
        }

        fetch(eventUrl(eventId), {
            method: 'DELETE',
            headers: requestHeaders()
        })
            .then(handleResponse)
            .then(() => {
                calendar.refetchEvents();
                closeModal();
                Swal.fire('Éxito', 'Evento eliminado', 'success');
            })
            .catch((error) => Swal.fire('Error', error.message || 'No se pudo eliminar el evento', 'error'));
    });
});

document.getElementById('completeTaskButton').addEventListener('click', () => {
    if (! currentEvent || currentEvent.extendedProps.eventType !== 'task') {
        return;
    }

    const completedAt = currentEvent.extendedProps.completedAt ? null : new Date().toISOString();

    fetch(eventUrl(currentEvent.id), {
        method: 'PUT',
        headers: requestHeaders(),
        body: JSON.stringify({
            title: cleanTaskTitle(currentEvent.title),
            start_date: dateTimeValue('start'),
            end_date: dateTimeValue('end'),
            event_type: 'task',
            task_due_at: dateTimeValue('start'),
            all_day: true,
            color: document.getElementById('color').value,
            completed_at: completedAt
        })
    })
        .then(handleResponse)
        .then(() => {
            calendar.refetchEvents();
            closeModal();
            Swal.fire('Éxito', completedAt ? 'Tarea completada' : 'Tarea reabierta', 'success');
        })
        .catch((error) => Swal.fire('Error', error.message || 'No se pudo actualizar la tarea', 'error'));
});

document.querySelectorAll('.color-option').forEach((button) => {
    button.addEventListener('click', () => {
        if (button.dataset.custom === 'true') {
            document.getElementById('custom_color').classList.add('is-visible');
            setEventColor(document.getElementById('custom_color').value, true);
            return;
        }

        document.getElementById('custom_color').classList.remove('is-visible');
        setEventColor(button.dataset.color);
    });
});

document.getElementById('custom_color').addEventListener('input', (event) => {
    setEventColor(event.target.value, true);
});

document.getElementById('all_day').addEventListener('change', syncAllDayFields);

function openCreateModal(start, end) {
    currentEvent = null;
    setEventType('event');
    document.getElementById('modalTitle').innerText = 'Nuevo evento';
    document.getElementById('eventForm').reset();
    document.getElementById('eventId').value = '';
    setDateTimeFields('start', start);
    setDateTimeFields('end', end);
    setEventColor(defaultEventColor);
    setReminderUsers([]);
    syncAllDayFields();
    document.getElementById('deleteButton').style.display = 'none';
    document.getElementById('completeTaskButton').style.display = 'none';
    document.getElementById('eventModal').style.display = 'flex';
}

function openEditModal(event) {
    if (event.extendedProps.permission === 'view') {
        Swal.fire('Solo lectura', 'No tienes permiso para editar este evento', 'info');
        return;
    }

    currentEvent = event;
    setEventType(event.extendedProps.eventType || 'event');
    document.getElementById('modalTitle').innerText = event.extendedProps.eventType === 'task' ? 'Editar tarea' : 'Editar evento';
    document.getElementById('eventId').value = event.id;
    document.getElementById('title').value = cleanTaskTitle(event.title);
    document.getElementById('description').value = event.extendedProps.description || '';
    document.getElementById('location').value = event.extendedProps.location || '';
    const taskDueAt = event.extendedProps.eventType === 'task' && event.extendedProps.taskDueAt
        ? event.extendedProps.taskDueAt
        : event.start;
    setDateTimeFields('start', taskDueAt);
    setDateTimeFields('end', event.end || taskDueAt);
    document.getElementById('all_day').checked = event.allDay;
    setEventColor(event.backgroundColor || defaultEventColor);
    setReminderUsers(event.extendedProps.reminderUserIds || []);
    syncAllDayFields();
    document.getElementById('completeTaskButton').innerText = event.extendedProps.completedAt ? 'Reabrir tarea' : 'Completar tarea';
    document.getElementById('completeTaskButton').style.display = event.extendedProps.eventType === 'task' ? 'inline-block' : 'none';
    document.getElementById('deleteButton').style.display = 'inline-block';
    document.getElementById('eventModal').style.display = 'flex';
}

function updateEvent(event) {
    fetch(eventUrl(event.id), {
        method: 'PUT',
        headers: requestHeaders(),
        body: JSON.stringify({
            title: cleanTaskTitle(event.title),
            start_date: event.start.toISOString(),
            end_date: (event.end || event.start).toISOString(),
            all_day: event.allDay,
            event_type: event.extendedProps.eventType || 'event',
            color: event.backgroundColor || defaultEventColor
        })
    })
        .then(handleResponse)
        .then(() => calendar.refetchEvents())
        .catch((error) => {
            calendar.refetchEvents();
            Swal.fire('Error', error.message || 'No se pudo actualizar el evento', 'error');
        });
}

function fetchCalendarEvents(fetchInfo, successCallback, failureCallback) {
    const url = new URL(eventsIndexEndpoint);
    url.searchParams.set('start', fetchInfo.startStr);
    url.searchParams.set('end', fetchInfo.endStr);

    fetch(url, { headers: { 'Accept': 'application/json' } })
        .then(handleResponse)
        .then((events) => {
            const visibleEvents = events.filter((event) => visibleCalendarKeys.has(event.calendarKey || `user:${event.ownerId}`));
            const holidays = document.getElementById('boliviaHolidaysToggle').checked ? boliviaHolidays(fetchInfo.start, fetchInfo.end) : [];

            successCallback([...visibleEvents, ...holidays]);
        })
        .catch(failureCallback);
}

function bindSidebarControls() {
    document.getElementById('createMenuButton').addEventListener('click', () => {
        const menu = document.getElementById('createMenu');
        const isOpen = menu.classList.toggle('is-open');
        document.getElementById('createMenuButton').setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.querySelectorAll('[data-create-type]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('createMenu').classList.remove('is-open');
            document.getElementById('createMenuButton').setAttribute('aria-expanded', 'false');
            openCreateByType(button.dataset.createType);
        });
    });

    document.addEventListener('click', (event) => {
        if (! event.target.closest('.create-menu-wrap')) {
            document.getElementById('createMenu').classList.remove('is-open');
            document.getElementById('createMenuButton').setAttribute('aria-expanded', 'false');
        }
    });

    document.getElementById('miniPrevMonth').addEventListener('click', () => changeMiniMonth(-1));
    document.getElementById('miniNextMonth').addEventListener('click', () => changeMiniMonth(1));
    document.getElementById('boliviaHolidaysToggle').addEventListener('change', () => calendar.refetchEvents());

    document.querySelectorAll('.sidebar-section-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const list = document.getElementById(button.dataset.toggleSection);
            const collapsed = list.classList.toggle('is-collapsed');
            button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            button.querySelector('span:last-child').textContent = collapsed ? '⌄' : '⌃';
        });
    });

    document.getElementById('peopleSearchToggle').addEventListener('click', () => {
        const input = document.getElementById('peopleSearchInput');
        input.classList.toggle('is-visible');
        input.focus();
        renderPeopleResults(input.value);
    });

    document.getElementById('peopleSearchInput').addEventListener('input', (event) => renderPeopleResults(event.target.value));
}

function openCreateByType(type) {
    if (type === 'appointment') {
        window.location.href = @json(route('share.index'));
        return;
    }

    const start = selectedMiniDate && ! Number.isNaN(selectedMiniDate.getTime()) ? new Date(selectedMiniDate) : new Date();
    start.setHours(new Date().getHours(), 0, 0, 0);
    const end = new Date(start.getTime() + 60 * 60 * 1000);

    openCreateModal(start, end);

    if (type === 'task') {
        setEventType('task');
        document.getElementById('modalTitle').innerText = 'Nueva tarea';
        setEventColor('#16a34a');
    }
}

function renderCalendarLists() {
    renderCalendarList('myCalendars', calendarSidebarData.mine);

    if (calendarSidebarData.shared.length) {
        renderCalendarList('otherCalendars', calendarSidebarData.shared);
    }
}

function renderCalendarList(elementId, calendars) {
    const list = document.getElementById(elementId);

    calendars.forEach((calendarItem) => {
        const label = document.createElement('label');
        label.className = 'calendar-check';
        label.innerHTML = `
            <input type="checkbox" checked data-calendar-key="${escapeHtml(calendarItem.key)}">
            <span class="calendar-swatch" style="--calendar-color: ${escapeHtml(calendarItem.color)};"></span>
            <span>${escapeHtml(calendarItem.name)}</span>
        `;

        label.querySelector('input').addEventListener('change', (event) => {
            if (event.target.checked) {
                visibleCalendarKeys.add(calendarItem.key);
            } else {
                visibleCalendarKeys.delete(calendarItem.key);
            }

            calendar.refetchEvents();
        });

        list.appendChild(label);
    });
}

function changeMiniMonth(direction) {
    miniCalendarDate = new Date(miniCalendarDate.getFullYear(), miniCalendarDate.getMonth() + direction, 1);
    renderMiniCalendar();
}

function renderMiniCalendar() {
    const title = document.getElementById('miniCalendarTitle');
    const grid = document.getElementById('miniCalendarGrid');
    const monthStart = new Date(miniCalendarDate.getFullYear(), miniCalendarDate.getMonth(), 1);
    const gridStart = new Date(monthStart);
    gridStart.setDate(1 - monthStart.getDay());

    title.textContent = monthStart.toLocaleDateString('es', { month: 'long', year: 'numeric' });
    grid.innerHTML = '';

    for (let index = 0; index < 42; index++) {
        const date = new Date(gridStart);
        date.setDate(gridStart.getDate() + index);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'mini-day';
        button.textContent = date.getDate();

        if (date.getMonth() !== monthStart.getMonth()) {
            button.classList.add('is-muted');
        }

        if (sameDate(date, new Date())) {
            button.classList.add('is-today');
        }

        if (sameDate(date, selectedMiniDate)) {
            button.classList.add('is-selected');
        }

        button.addEventListener('click', () => {
            selectedMiniDate = date;
            miniCalendarDate = new Date(date.getFullYear(), date.getMonth(), 1);
            calendar.gotoDate(date);
            renderMiniCalendar();
        });

        grid.appendChild(button);
    }
}

function renderPeopleResults(search) {
    const results = document.getElementById('peopleResults');
    const term = search.trim().toLowerCase();
    const matches = reminderUsersData.filter((user) => {
        return ! term || user.name.toLowerCase().includes(term) || user.email.toLowerCase().includes(term);
    }).slice(0, 6);

    results.classList.add('is-visible');
    results.innerHTML = matches.length
        ? matches.map((user) => `
            <div class="people-result">
                <strong>${escapeHtml(user.name)}</strong>
                <small>${escapeHtml(user.email)}</small>
            </div>
        `).join('')
        : '<div class="people-result">Sin resultados</div>';
}

function boliviaHolidays(start, end) {
    const holidays = [
        ['01-01', 'Año Nuevo'],
        ['01-22', 'Día del Estado Plurinacional'],
        ['05-01', 'Día del Trabajo'],
        ['08-06', 'Día de la Independencia'],
        ['11-02', 'Día de Todos los Santos'],
        ['12-25', 'Navidad']
    ];
    const events = [];

    for (let year = start.getFullYear() - 1; year <= end.getFullYear() + 1; year++) {
        holidays.forEach(([monthDay, title]) => {
            const date = `${year}-${monthDay}`;
            const holidayDate = new Date(`${date}T00:00:00`);

            if (holidayDate >= start && holidayDate < end) {
                events.push({
                    id: `bo-holiday-${date}`,
                    title,
                    start: date,
                    allDay: true,
                    backgroundColor: '#8b95d6',
                    borderColor: '#8b95d6',
                    editable: false,
                    extendedProps: {
                        permission: 'view'
                    }
                });
            }
        });
    }

    return events;
}

function formData() {
    return {
        title: document.getElementById('title').value,
        description: document.getElementById('description').value,
        location: document.getElementById('location').value,
        start_date: dateTimeValue('start'),
        end_date: dateTimeValue('end'),
        all_day: document.getElementById('all_day').checked,
        event_type: document.getElementById('event_type').value,
        task_due_at: document.getElementById('event_type').value === 'task' ? dateTimeValue('start') : null,
        color: document.getElementById('color').value,
        reminder_user_ids: selectedReminderUserIds()
    };
}

function requestHeaders() {
    return {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    };
}

function setDateTimeFields(prefix, date) {
    const value = formatDateTimeForInput(date);

    document.getElementById(`${prefix}_date`).value = value.slice(0, 10);
    document.getElementById(`${prefix}_hour`).value = value.slice(11, 13);
    document.getElementById(`${prefix}_minute`).value = value.slice(14, 16);
}

function dateTimeValue(prefix) {
    const date = document.getElementById(`${prefix}_date`).value;
    const hour = document.getElementById(`${prefix}_hour`).value;
    const minute = document.getElementById(`${prefix}_minute`).value;

    return `${date}T${hour}:${minute}`;
}

function syncAllDayFields() {
    const allDay = document.getElementById('all_day').checked;
    const timeFields = [
        document.getElementById('start_hour'),
        document.getElementById('start_minute'),
        document.getElementById('end_hour'),
        document.getElementById('end_minute')
    ];

    if (allDay) {
        document.getElementById('start_hour').value = '00';
        document.getElementById('start_minute').value = '00';
        document.getElementById('end_hour').value = '23';
        document.getElementById('end_minute').value = '59';
    }

    timeFields.forEach((field) => {
        field.disabled = allDay;
    });
}

function populateTimeSelectors() {
    populateSelect(document.getElementById('start_hour'), 0, 23);
    populateSelect(document.getElementById('end_hour'), 0, 23);
    populateSelect(document.getElementById('start_minute'), 0, 59);
    populateSelect(document.getElementById('end_minute'), 0, 59);
}

function populateSelect(select, start, end) {
    select.innerHTML = '';

    for (let value = start; value <= end; value++) {
        const option = document.createElement('option');
        option.value = String(value).padStart(2, '0');
        option.textContent = option.value;
        select.appendChild(option);
    }
}

function formatDateTimeForInput(date) {
    const d = new Date(date);
    const offsetDate = new Date(d.getTime() - d.getTimezoneOffset() * 60000);
    return offsetDate.toISOString().slice(0, 16);
}

function closeModal() {
    document.getElementById('eventModal').style.display = 'none';
    currentEvent = null;
}

function setEventColor(color, forceCustom = false) {
    document.getElementById('color').value = color;
    document.getElementById('custom_color').value = color;
    document.getElementById('custom_color').classList.toggle('is-visible', forceCustom || ! presetColors.includes(color));

    document.querySelectorAll('.color-option').forEach((button) => {
        const isPreset = button.dataset.color === color;
        const isCustom = button.dataset.custom === 'true' && (forceCustom || ! presetColors.includes(color));
        button.classList.toggle('is-selected', isPreset || isCustom);
    });
}

function setEventType(type) {
    const isTask = type === 'task';

    document.getElementById('event_type').value = type;
    document.getElementById('eventModal').classList.toggle('event-task-mode', isTask);
    document.getElementById('all_day').checked = isTask;
    document.querySelector('label[for="title"]').innerText = isTask ? 'Tarea pendiente *' : 'Título *';
    document.querySelector('.date-time-panel-header span').innerText = isTask ? 'Fecha límite' : 'Programación';
    document.querySelector('.date-time-panel-header small').innerText = isTask ? 'La tarea seguirá visible hasta completarse' : 'Define cuándo empieza y termina';
    document.querySelector('label[for="start_date"]').innerText = isTask ? 'Fecha límite *' : 'Fecha de inicio *';
    document.querySelector('label[for="start_time"]').innerText = isTask ? 'Hora límite' : 'Hora de inicio *';
    document.querySelector('label[for="end_date"]').innerText = isTask ? 'Repetir hasta' : 'Fecha de finalización *';
    document.querySelector('label[for="end_time"]').innerText = isTask ? 'Hora final' : 'Hora de finalización *';
    syncAllDayFields();
}

function cleanTaskTitle(title) {
    return String(title || '').replace(/^\[( |x)\]\s*/, '');
}

function selectedReminderUserIds() {
    return Array.from(document.querySelectorAll('#recipientOptions input[type="checkbox"]:checked'))
        .map((input) => Number(input.value));
}

function setReminderUsers(userIds) {
    const selectedIds = userIds.map((id) => Number(id));

    document.querySelectorAll('#recipientOptions input[type="checkbox"]').forEach((input) => {
        input.checked = selectedIds.includes(Number(input.value));
    });
}

function eventUrl(eventId) {
    return `${eventsEndpoint}/${encodeURIComponent(eventId)}`;
}

function sameDate(firstDate, secondDate) {
    return firstDate.getFullYear() === secondDate.getFullYear()
        && firstDate.getMonth() === secondDate.getMonth()
        && firstDate.getDate() === secondDate.getDate();
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[character]));
}

function handleResponse(response) {
    const contentType = response.headers.get('content-type') || '';
    const parseBody = contentType.includes('application/json')
        ? response.json()
        : response.text().then((text) => ({
            message: text ? 'El servidor devolvio una respuesta inesperada.' : 'Respuesta vacia del servidor.'
        }));

    return parseBody.then((data) => {
        if (! response.ok) {
            throw new Error(data.message || data.error || 'Solicitud invalida');
        }

        return data;
    });
}
</script>
@endpush
