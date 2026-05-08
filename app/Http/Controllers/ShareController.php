<?php

namespace App\Http\Controllers;

use App\Models\SharedCalendar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShareController extends Controller
{
    public function index(): View
    {
        $sharedCalendars = SharedCalendar::where('user_id', Auth::id())
            ->with('sharedWithUser')
            ->get();

        $sharedWithMe = SharedCalendar::where('shared_with_user_id', Auth::id())
            ->with('user')
            ->get();

        return view('calendar.share', compact('sharedCalendars', 'sharedWithMe'));
    }

    public function share(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'permission' => ['required', 'in:view,edit'],
        ]);

        $userToShare = User::where('email', $validated['email'])->firstOrFail();

        if ($userToShare->id === Auth::id()) {
            return back()->with('error', 'No puedes compartir tu calendario contigo mismo');
        }

        $share = SharedCalendar::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'shared_with_user_id' => $userToShare->id,
            ],
            ['permission' => $validated['permission']]
        );

        return back()->with(
            'success',
            $share->wasRecentlyCreated ? 'Calendario compartido correctamente' : 'Permisos actualizados'
        );
    }

    public function remove(int $id): RedirectResponse
    {
        $deleted = SharedCalendar::where('user_id', Auth::id())
            ->where('shared_with_user_id', $id)
            ->delete();

        if ($deleted) {
            return back()->with('success', 'Acceso revocado');
        }

        return back()->with('error', 'No se encontró el recurso');
    }
}
