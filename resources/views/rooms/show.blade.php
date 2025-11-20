@extends('layouts.app')

@section('content')
<style>
    .room-wrapper {
        padding: 2rem 0 3rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .room-hero {
        background: #fff;
        border-radius: 30px;
        padding: 2.5rem;
        box-shadow: 0 25px 45px rgba(15, 23, 42, 0.12);
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 2rem;
    }
    .room-hero h1 {
        margin: 0;
        font-size: 2.4rem;
    }
    .room-hero p {
        margin: 0.5rem 0 0;
        color: #64748b;
    }
    .room-hero img {
        border-radius: 24px;
        height: 260px;
        object-fit: cover;
        width: 100%;
    }
    .room-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .room-detail-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 18px 35px rgba(15, 23, 42, 0.08);
    }
    .room-schedule {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 18px 35px rgba(15, 23, 42, 0.08);
    }
    .room-schedule table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    .room-schedule th,
    .room-schedule td {
        border-bottom: 1px solid #e5e7eb;
        padding: 0.75rem 0;
        text-align: left;
    }
    .reservation-card {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 18px 35px rgba(15, 23, 42, 0.08);
    }
    .reservation-card form {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }
    .reservation-card label {
        display: block;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.4rem;
    }
    .reservation-card input,
    .reservation-card textarea {
        width: 100%;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 0.85rem 1rem;
        font-size: 1rem;
        background: #f8fafc;
    }
    .reservation-card button {
        border-radius: 16px;
        border: none;
        padding: 1rem;
        font-weight: 600;
        background: linear-gradient(120deg, #2563eb, #4338ca);
        color: #fff;
        cursor: pointer;
    }
    .reservation-card .time-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        align-items: end;
        max-width: 520px;
        margin: 0 auto;
    }
    .badge-stack {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .badge-stack span {
        background: #eef2ff;
        color: #312e81;
        padding: 0.4rem 0.9rem;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .time-spinner {
        width: 100%;
    }
</style>
<div class="page-shell room-wrapper">
    <div class="room-hero">
        <div>
            <a href="{{ route('rooms.index') }}" class="outline-btn" style="margin-bottom:1rem;display:inline-flex;align-items:center;gap:0.5rem;">← Semua Ruang</a>
            <h1>{{ $room->name }}</h1>
            <p>{{ $room->location ?? 'Lokasi belum diatur' }}</p>
            <div style="margin-top:1rem;display:flex;gap:0.75rem;flex-wrap:wrap;">
                <span class="pill">📅 {{ $selectedDate->format('d M Y') }}</span>
                <span class="pill">👥 Kapasitas {{ $room->capacity }} orang</span>
            </div>
        </div>
        @php
            $roomImage = $room->image_path ? asset('storage/' . $room->image_path) : 'https://source.unsplash.com/collection/483251/600x400?sig=' . ($room->id + 50);
        @endphp
        <img src="{{ $roomImage }}" alt="Foto ruang {{ $room->name }}">
    </div>

    <div class="room-detail-grid">
        <div class="room-detail-card">
            <h3>Fasilitas</h3>
            @if($room->amenities)
                <div class="badge-stack">
                    @foreach ($room->amenities as $amenity)
                        <span>{{ $amenity }}</span>
                    @endforeach
                </div>
            @else
                <p class="muted">Belum ada data fasilitas.</p>
            @endif
        </div>
        <div class="room-detail-card">
            <h3>Informasi</h3>
            <p class="muted">Reservasi dilakukan berdasarkan tanggal pilihan Anda. Pastikan jam mulai dan selesai tidak berbenturan dengan jadwal yang sudah ada.</p>
        </div>
    </div>

    <div class="room-schedule">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
            <h2 style="margin:0;">Jadwal {{ $selectedDate->format('d M Y') }}</h2>
            <span class="pill" style="background:{{ $room->reservations->isEmpty() ? '#d1fae5' : '#fee2e2' }};color:{{ $room->reservations->isEmpty() ? '#047857' : '#b91c1c' }};">
                {{ $room->reservations->isEmpty() ? 'Slot kosong' : $room->reservations->count().' Jadwal terisi' }}
            </span>
        </div>
        @if($room->reservations->isEmpty())
            <div class="history-empty" style="margin-top:1rem;">Belum ada reservasi pada ruang ini.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Judul</th>
                        <th>Pembuat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($room->reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->start_time->format('H:i') }} - {{ $reservation->end_time->format('H:i') }}</td>
                            <td>{{ $reservation->title }}</td>
                            <td>{{ $reservation->user->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @auth
        <div class="reservation-card">
            <div>
                <h2 style="margin-top:0;">Buat Reservasi</h2>
                <p class="muted">Isi detail agenda dan jadwal yang diinginkan.</p>
            </div>
            <form action="{{ route('reservations.store') }}" method="POST">
                @csrf
                <input type="hidden" name="meeting_room_id" value="{{ $room->id }}">
                <input type="hidden" name="date_reference" value="{{ old('date_reference', $selectedDate->format('Y-m-d')) }}">
                <div>
                    <label for="title">Judul Pertemuan</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Contoh: Sync Product Roadmap">
                </div>
                <div>
                    <label for="description">Agenda / Catatan</label>
                    <textarea name="description" id="description" rows="3" placeholder="Opsional, isi detail agenda">{{ old('description') }}</textarea>
                </div>
                @php
                    $startTime = old('start_time', '08:00');
                    $startParts = explode(':', $startTime);
                    $startHour = $startParts[0] ?? '08';
                    $startMinute = $startParts[1] ?? '00';
                    $endTime = old('end_time', '09:00');
                    $endParts = explode(':', $endTime);
                    $endHour = $endParts[0] ?? '09';
                    $endMinute = $endParts[1] ?? '00';
                @endphp
                <div class="time-grid">
                    <div>
                        <label>Jam Mulai</label>
                        <div class="time-spinner" data-time-spinner data-time-step="5">
                            <input type="hidden" name="start_time" value="{{ $startTime }}" data-time-target>
                            <div class="spinner-column">
                                <button type="button" data-time-action="hour-up">▲</button>
                                <input type="number" min="0" max="23" value="{{ $startHour }}" data-time-hour="true">
                                <button type="button" data-time-action="hour-down">▼</button>
                            </div>
                            <span>:</span>
                            <div class="spinner-column">
                                <button type="button" data-time-action="minute-up">▲</button>
                                <input type="number" min="0" max="59" step="5" value="{{ $startMinute }}" data-time-minute="true">
                                <button type="button" data-time-action="minute-down">▼</button>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label>Jam Selesai</label>
                        <div class="time-spinner" data-time-spinner data-time-step="5">
                            <input type="hidden" name="end_time" value="{{ $endTime }}" data-time-target>
                            <div class="spinner-column">
                                <button type="button" data-time-action="hour-up">▲</button>
                                <input type="number" min="0" max="23" value="{{ $endHour }}" data-time-hour="true">
                                <button type="button" data-time-action="hour-down">▼</button>
                            </div>
                            <span>:</span>
                            <div class="spinner-column">
                                <button type="button" data-time-action="minute-up">▲</button>
                                <input type="number" min="0" max="59" step="5" value="{{ $endMinute }}" data-time-minute="true">
                                <button type="button" data-time-action="minute-down">▼</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit">Ajukan Reservasi</button>
            </form>
        </div>
    @else
        <div class="history-empty" style="margin-top:1rem;">
            <strong><a href="{{ route('login') }}">Masuk</a></strong> atau <strong><a href="{{ route('register') }}">daftar akun</a></strong> untuk mengajukan reservasi.
        </div>
    @endauth
</div>
@endsection
