@extends('booking.layout')

@section('title', 'Form Booking Tiket')

@section('content')
<div class="flex items-center justify-center min-h-[80vh]">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="bg-blue-600 px-6 py-4 text-white">
            <h1 class="text-2xl font-bold">Form Booking Tiket</h1>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('booking.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Masukkan nama lengkap">
                        @error('nama_lengkap')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="contoh@email.com">
                        @error('email')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">No HP</label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="081234567890">
                        @error('no_hp')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="tipe_tiket" class="block text-sm font-medium text-slate-700 mb-1">Tipe Tiket</label>
                        <select id="tipe_tiket" name="tipe_tiket"
                                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="">-- Pilih Tipe Tiket --</option>
                            <option value="Regular" {{ old('tipe_tiket') == 'Regular' ? 'selected' : '' }}>Regular</option>
                            <option value="VIP" {{ old('tipe_tiket') == 'VIP' ? 'selected' : '' }}>VIP</option>
                        </select>
                        @error('tipe_tiket')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="tanggal_kunjungan" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Kunjungan</label>
                        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        @error('tanggal_kunjungan')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="jumlah_tiket" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" value="{{ old('jumlah_tiket') }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="1-10">
                        @error('jumlah_tiket')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="4"
                              class="w-full rounded-xl border border-slate-300 px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Opsional...">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl transition">
                        Booking Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
