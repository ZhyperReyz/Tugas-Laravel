@extends('booking.layout')

@section('title', 'Booking Berhasil')

@section('content')
<div class="flex items-center justify-center min-h-[80vh]">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-emerald-500 px-6 py-4 text-white">
            <h1 class="text-2xl font-bold">Booking Berhasil</h1>
        </div>

        <div class="p-6 md:p-8">
            <div class="mb-6">
                <p class="text-slate-600">Terima kasih, booking Anda telah berhasil dibuat.</p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6">
                <p class="text-sm text-slate-500 uppercase tracking-wide">Kode Booking</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $booking->kode_booking }}</p>
            </div>

            <div class="space-y-3 text-slate-700">
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Nama</span>
                    <span>{{ $booking->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Email</span>
                    <span>{{ $booking->email }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">No HP</span>
                    <span>{{ $booking->no_hp }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Tipe Tiket</span>
                    <span>{{ $booking->tipe_tiket }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Tanggal Kunjungan</span>
                    <span>{{ \Carbon\Carbon::parse($booking->tanggal_kunjungan)->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 pb-2">
                    <span class="font-medium">Jumlah Tiket</span>
                    <span>{{ $booking->jumlah_tiket }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-medium">Status</span>
                    <span class="capitalize text-amber-600">{{ $booking->status }}</span>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('booking.create') }}" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl font-medium transition">
                    Buat Booking Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
