@extends('layout')

@section('title', 'Daftar Event')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-800">Daftar Event</h1>
        <p class="text-slate-600 mt-1">Pilih event yang ingin Anda kunjungi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($events as $event)
            <a href="{{ route('events.show', $event->id) }}"
               class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 hover:shadow-md transition block">
                <h2 class="text-lg font-semibold text-slate-900">{{ $event->name }}</h2>

                <div class="mt-3 text-sm text-slate-600 space-y-1">
                    <div class="flex justify-between">
                        <span>Tanggal</span>
                        <span class="font-medium text-slate-800">{{ $event->event_date->format('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Lokasi</span>
                        <span class="font-medium text-slate-800">{{ $event->location }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Harga</span>
                        <span class="font-medium text-slate-800">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Sisa kuota</span>
                        <span class="font-medium text-emerald-700">{{ $event->remainingQuota() }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-12 text-slate-600">
                Belum ada event.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $events->links() }}
    </div>
@endsection
