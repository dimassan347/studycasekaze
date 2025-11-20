@extends('layouts.app')

@section('content')
@php
    $heroStats = [
        ['label' => 'Ruang Aktif', 'value' => $stats['rooms']],
        ['label' => 'Reservasi', 'value' => $stats['reservations']],
        ['label' => 'Pengguna', 'value' => $stats['users']],
    ];
@endphp

<section class="hero">
    <div class="page-shell">
        <div class="hero-grid">
            <div>
                <p style="color:#2563eb;font-weight:600;margin:0;">RuangMeet Dashboard</p>
                <h1 class="hero-title">Kelola Ruang Rapat dalam Satu Tempat</h1>
                <p class="hero-subtitle">Lihat ketersediaan, pilih tanggal, dan buat reservasi hanya dengan beberapa klik. Tampilan baru dirancang untuk memudahkan tim memantau jadwal.</p>
                <div class="hero-stats">
                    @foreach ($heroStats as $stat)
                        <div class="hero-stat">{{ $stat['value'] }}+<span>{{ $stat['label'] }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="hero-media">
                <img src="https://images.unsplash.com/photo-1524758870432-af57e54afa26?auto=format&fit=crop&w=900&q=80" alt="Meeting room illustration">
            </div>
        </div>
        <form class="search-panel" method="GET">
            <div class="field">
                <label>Tanggal Reservasi</label>
                <input type="date" id="date" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
            </div>
            <div class="field">
                <label>Lokasi</label>
                <input type="text" value="Semua lokasi" readonly>
            </div>
            <div class="field">
                <label>Status</label>
                <input type="text" value="Langsung tampil" readonly>
            </div>
            <button type="submit">Cari</button>
        </form>
    </div>
</section>

<section class="secondary-section">
    <div class="page-shell">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;">
            <div>
                <p style="color:#2563eb;font-weight:600;margin:0;">Daftar Ruang</p>
                <h2 style="margin:0;">Pilih ruang favorit untuk {{ $selectedDate->format('d M Y') }}</h2>
            </div>
            @auth
                <a class="outline-btn" href="{{ route('reservations.history') }}">Riwayat Reservasi</a>
            @else
                <a class="outline-btn" href="{{ route('login') }}">Masuk untuk Reservasi</a>
            @endauth
        </div>

        @if($rooms->isEmpty())
            <div class="secondary-card" style="margin-top:2rem;">Belum ada data ruang rapat. Tambahkan melalui seeder atau dashboard admin.</div>
        @else
            <div class="room-gallery">
                @foreach ($rooms as $room)
                    <article class="room-card">
                        @php
                            $roomImage = $room->image_path ? asset('storage/' . $room->image_path) : 'https://source.unsplash.com/collection/483251/600x400?sig=' . $room->id;
                        @endphp
                        <img src="{{ $roomImage }}" alt="{{ $room->name }}">
                        <div class="room-card-body">
                            <h3 style="margin:0;">{{ $room->name }}</h3>
                            <p class="muted">{{ $room->location ?? 'Lokasi belum diatur' }}</p>
                            <p class="muted">Kapasitas {{ $room->capacity }} orang</p>
                            @if($room->amenities)
                                <div class="badge-row">
                                    @foreach (array_slice($room->amenities, 0, 3) as $amenity)
                                        <span class="pill">{{ $amenity }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="room-card-footer">
                            <span>{{ $room->reservations->isEmpty() ? 'Slot tersedia penuh' : $room->reservations->count() . ' slot terpakai' }}</span>
                            <a class="primary-btn" style="padding:0.5rem 1.2rem;font-size:0.9rem;" href="{{ route('rooms.show', ['meetingRoom' => $room, 'date' => $selectedDate->format('Y-m-d')]) }}">Detail</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
