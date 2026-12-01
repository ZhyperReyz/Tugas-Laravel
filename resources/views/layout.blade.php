<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event & Booking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center gap-4">
            <a href="{{ route('events.index') }}" class="font-semibold text-blue-700">Event & Booking</a>
            <a href="{{ route('events.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Semua Event</a>
            <a href="{{ route('bookings.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Daftar Booking</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8 md:py-12">
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
