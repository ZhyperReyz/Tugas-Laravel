@extends('layout')

@section('title', 'Detail Booking')

@section('content')
    <a href="{{ route('events.index') }}"
       class="inline-flex text-sm text-blue-600 hover:text-blue-800 mb-4">
        &larr; Kembali ke daftar event
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-emerald-600 px-6 py-4 text-white">
            <h1 class="text-2xl font-bold">Booking Berhasil</h1>
        </div>

        <div class="p-6 md:p-8">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6">
                <p class="text-sm text-slate-500 uppercase tracking-wide">Kode Booking</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700 font-mono">
                    {{ $booking->booking_code }}
                </p>
            </div>

            <div class="space-y-3 text-slate-700">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Nama pemesan</span>
                    <span>{{ $booking->customer_name }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Email</span>
                    <span>{{ $booking->customer_email }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Event</span>
                    <span>{{ $booking->event->name }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Lokasi</span>
                    <span>{{ $booking->event->location }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Tanggal event</span>
                    <span>{{ $booking->event->event_date->format('d F Y') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Jumlah tiket</span>
                    <span>{{ $booking->quantity }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Harga per tiket</span>
                    <span>Rp {{ number_format($booking->event->price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Total harga</span>
                    <span class="font-bold text-slate-900">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Status</span>
                    <span class="capitalize {{ $booking->status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $booking->status }}
                    </span>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('events.index') }}"
                   class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl font-medium transition">
                    Lihat Event Lain
                </a>
                <a href="{{ route('bookings.index') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-medium transition">
                    Daftar Booking
                </a>
            </div>
        </div>
    </div>
@endsection
