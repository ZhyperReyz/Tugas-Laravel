@extends('layout')

@section('title', $event->name)

@section('content')
    <a href="{{ route('events.index') }}"
       class="inline-flex text-sm text-blue-600 hover:text-blue-800 mb-4">
        &larr; Kembali ke daftar event
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
        <h1 class="text-2xl font-bold text-slate-900">{{ $event->name }}</h1>

        <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-600">
            <div class="flex items-center gap-2">
                <span class="font-medium text-slate-700">Tanggal:</span>
                <span>{{ $event->event_date->format('d F Y') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-medium text-slate-700">Lokasi:</span>
                <span>{{ $event->location }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-medium text-slate-700">Harga:</span>
                <span>Rp {{ number_format($event->price, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="font-medium text-slate-700">Sisa kuota:</span>
                <span class="text-emerald-700 font-medium">{{ $event->remainingQuota() }}</span>
            </div>
        </div>

        @if ($event->description)
            <div class="mt-5 text-slate-700 leading-relaxed">
                {!! nl2br(e($event->description)) !!}
            </div>
        @endif

        <hr class="my-6 border-slate-200">

        @if ($event->remainingQuota() <= 0)
            <div class="text-center py-4 text-amber-700 font-medium">
                Maaf, kuota untuk event ini sudah habis.
            </div>
        @else
            <form action="{{ route('bookings.store', ['event' => $event->id]) }}"
                  method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="customer_name"
                               class="block text-sm font-medium text-slate-700 mb-1">
                            Nama pemesan
                        </label>
                        <input type="text"
                               id="customer_name"
                               name="customer_name"
                               value="{{ old('customer_name') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-blue-200"
                               placeholder="Nama lengkap">
                        @error('customer_name')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_email"
                               class="block text-sm font-medium text-slate-700 mb-1">
                            Email
                        </label>
                        <input type="email"
                               id="customer_email"
                               name="customer_email"
                               value="{{ old('customer_email') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-blue-200"
                               placeholder="contoh@email.com">
                        @error('customer_email')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="quantity"
                           class="block text-sm font-medium text-slate-700 mb-1">
                        Jumlah tiket
                    </label>
                    <input type="number"
                           id="quantity"
                           name="quantity"
                           min="1"
                           max="{{ $event->remainingQuota() }}"
                           step="1"
                           value="{{ old('quantity', 1) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-blue-200">
                    @error('quantity')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold
                                   px-5 py-2.5 rounded-xl transition">
                        Booking Tiket
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
