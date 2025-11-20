<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'meeting_room_id' => ['required', 'exists:meeting_rooms,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'date_reference' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
        ]);

        $start = Carbon::parse("{$validated['date_reference']} {$validated['start_time']}");
        $end = Carbon::parse("{$validated['date_reference']} {$validated['end_time']}");

        if ($end->lessThanOrEqualTo($start)) {
            return back()
                ->withErrors(['end_time' => 'Jam selesai harus lebih besar daripada jam mulai.'])
                ->withInput();
        }

        if ($start->lessThan(now())) {
            return back()
                ->withErrors(['start_time' => 'Waktu mulai harus berada di masa depan.'])
                ->withInput();
        }

        $hasConflict = Reservation::query()
            ->where('meeting_room_id', $validated['meeting_room_id'])
            ->active()
            ->overlapping($start, $end)
            ->exists();

        if ($hasConflict) {
            return back()
                ->withErrors(['start_time' => 'Rentang waktu ini sudah terisi. Silakan pilih jadwal lain.'])
                ->withInput();
        }

        $request->user()->reservations()->create([
            'meeting_room_id' => $validated['meeting_room_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'start_time' => $start,
            'end_time' => $end,
            'status' => Reservation::STATUS_CONFIRMED,
        ]);

        return redirect()
            ->route('reservations.history')
            ->with('status', 'Reservasi berhasil dibuat.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        abort_unless($reservation->user_id === auth()->id(), 403, 'Reservasi ini hanya bisa dibatalkan oleh pembuatnya.');

        if ($reservation->status === Reservation::STATUS_CANCELLED) {
            return back()->with('status', 'Reservasi sudah dibatalkan sebelumnya.');
        }

        $reservation->cancel();

        return back()->with('status', 'Reservasi berhasil dibatalkan.');
    }

    public function history(Request $request): View
    {
        $reservations = $request->user()
            ->reservations()
            ->with('meetingRoom')
            ->latest('start_time')
            ->paginate(10);

        return view('reservations.history', [
            'reservations' => $reservations,
            'confirmedStatus' => Reservation::STATUS_CONFIRMED,
        ]);
    }
}
