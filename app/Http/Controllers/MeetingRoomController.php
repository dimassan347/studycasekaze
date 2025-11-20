<?php

namespace App\Http\Controllers;

use App\Models\MeetingRoom;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MeetingRoomController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $this->resolveDate($request->input('date'));
        $endOfDay = $selectedDate->copy()->endOfDay();

        $rooms = MeetingRoom::with(['reservations' => function ($query) use ($selectedDate, $endOfDay) {
            $query->active()
                ->whereBetween('start_time', [$selectedDate, $endOfDay])
                ->orderBy('start_time');
        }])->orderBy('name')->get();

        $stats = [
            'rooms' => $rooms->count(),
            'reservations' => Reservation::count(),
            'users' => User::count(),
        ];

        return view('rooms.index', [
            'rooms' => $rooms,
            'selectedDate' => $selectedDate,
            'stats' => $stats,
        ]);
    }

    public function show(Request $request, MeetingRoom $meetingRoom)
    {
        $selectedDate = $this->resolveDate($request->query('date'));
        $endOfDay = $selectedDate->copy()->endOfDay();

        $meetingRoom->load(['reservations' => function ($query) use ($selectedDate, $endOfDay) {
            $query->active()
                ->whereBetween('start_time', [$selectedDate, $endOfDay])
                ->with('user')
                ->orderBy('start_time');
        }]);

        return view('rooms.show', [
            'room' => $meetingRoom,
            'selectedDate' => $selectedDate,
        ]);
    }

    private function resolveDate(?string $date): Carbon
    {
        try {
            return Carbon::parse($date ?: now()->toDateString())->startOfDay();
        } catch (\Throwable $e) {
            return now()->startOfDay();
        }
    }
}
