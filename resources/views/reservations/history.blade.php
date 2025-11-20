@extends('layouts.app')

@section('content')
<style>
    .history-wrapper {
        padding: 2rem 0 3rem;
    }
    .history-hero {
        background: #111827;
        color: #fff;
        border-radius: 28px;
        padding: 2rem 2.5rem;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }
    .history-hero h1 {
        margin: 0;
        font-size: 2rem;
    }
    .history-hero p {
        margin: 0.35rem 0 0;
        color: rgba(255,255,255,0.8);
    }
    .history-hero a {
        border-radius: 999px;
        background: #fff;
        color: #111827;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-decoration: none;
    }
    .history-empty {
        margin-top: 2rem;
        background: #fff;
        border-radius: 24px;
        padding: 2.5rem;
        text-align: center;
        box-shadow: 0 25px 45px rgba(15, 23, 42, 0.08);
    }
    .history-list {
        margin-top: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .history-card {
        background: #fff;
        border-radius: 24px;
        padding: 1.75rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }
    .history-card-header {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }
    .status-chip {
        padding: 0.3rem 0.9rem;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .status-confirmed {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }
    .history-card-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    .history-card button {
        border-radius: 999px;
        border: none;
        background: #dc2626;
        color: #fff;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        cursor: pointer;
    }
    .history-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        font-size: 0.95rem;
        color: #475569;
    }
    .pagination {
        margin-top: 2rem;
        text-align: center;
    }
</style>
<div class="page-shell history-wrapper">
    <div class="history-hero">
        <div>
            <h1>Riwayat Reservasi</h1>
            <p>Kelola reservasi yang pernah dibuat dan batalkan jika rencana berubah.</p>
        </div>
        <a href="{{ route('rooms.index') }}">+ Buat Reservasi Baru</a>
    </div>

    @if($reservations->count() === 0)
        <div class="history-empty">
            <h3>Belum ada reservasi</h3>
            <p>Mulai booking ruang rapat favorit Anda sekarang.</p>
        </div>
    @else
        <div class="history-list">
            @foreach ($reservations as $reservation)
                <article class="history-card">
                    <div class="history-card-header">
                        <div>
                            <h3 style="margin:0;">{{ $reservation->meetingRoom->name }}</h3>
                            <p class="muted" style="margin:0;">{{ $reservation->title }}</p>
                        </div>
                        <span class="status-chip {{ $reservation->status === 'cancelled' ? 'status-cancelled' : 'status-confirmed' }}">{{ ucfirst($reservation->status) }}</span>
                    </div>
                    <div class="history-meta">
                        <div>
                            <strong>Waktu</strong>
                            <p style="margin:0;">{{ $reservation->start_time->format('d M Y H:i') }} - {{ $reservation->end_time->format('H:i') }}</p>
                        </div>
                        <div>
                            <strong>Agenda</strong>
                            <p style="margin:0;">{{ $reservation->description ?? 'Tidak ada catatan' }}</p>
                        </div>
                    </div>
                    @if($reservation->status === $confirmedStatus)
                        <div class="history-card-actions">
                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Batalkan</button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
        <div class="pagination">
            {{ $reservations->links() }}
        </div>
    @endif
</div>
@endsection
