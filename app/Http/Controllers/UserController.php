<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->orderByRaw("role = 'administrador' desc")
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([User::ROLE_ADMINISTRADOR, User::ROLE_FUNCIONARIO])],
            'telegram_chat_id' => ['nullable', 'string', 'max:255'],
            'notify_telegram' => ['nullable', 'boolean'],
        ]);

        $validated['notify_telegram'] = $request->boolean('notify_telegram');

        User::create($validated);

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function updateTelegram(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'telegram_chat_id' => ['nullable', 'string', 'max:255'],
            'notify_telegram' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'telegram_chat_id' => $validated['telegram_chat_id'] ?? null,
            'notify_telegram' => $request->boolean('notify_telegram'),
        ]);

        return back()->with('success', 'Configuración de Telegram actualizada.');
    }
}
