@extends('layout')

@section('title', 'Daftar Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-800">Daftar Booking</h1>
        <p class="text-slate-600 mt-1">Semua booking yang pernah dibuat.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-slate-200">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Kode</th>
                        <th class="px-4 py-3 text-left font-semibold">Event</th>
                        <th class="px-4 py-3 text-left font-semibold">Customer</th>
                        <th class="px-4 py-3 text-left font-semibold">Qty</th>
                        <th class="px-4 py-3 text-left font-semibold">Total</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-mono font-medium text-emerald-700">
                                {{ $booking->booking_code }}
                            </td>
                            <td class="px-4 py-3">{{ $booking->event->name }}</td>
                            <td class="px-4 py-3">
                                <div>{{ $booking->customer_name }}</div>
                                <div class="text-slate-500">{{ $booking->customer_email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $booking->quantity }}</td>
                            <td class="px-4 py-3 font-medium">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="capitalize {{ $booking->status === 'paid' ? 'text-emerald-700' : ($booking->status === 'cancelled' ? 'text-red-700' : 'text-amber-700') }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Belum ada booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-200 flex justify-between items-center">
            <div class="text-slate-600 text-sm">
                {{ $bookings->total() }} booking
            </div>
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
