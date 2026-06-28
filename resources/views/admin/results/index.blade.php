<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <h1 class="font-bold text-lg">Results</h1>
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-sm opacity-80 hover:opacity-100">← Dashboard</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="text-sm opacity-80 hover:opacity-100">Logout</button>
            </form>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-6">

        @if (session('success'))
        <div class="bg-green-50 text-green-700 text-sm px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold text-slate-800">All Students</h2>
            <a href="{{ route('admin.results.create') }}"
                class="bg-[#1A56A0] text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-800 transition">
                + Enter Results
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm divide-y divide-slate-100">
            @forelse ($students as $student)
            <div class="px-5 py-4 flex justify-between items-center">
                <div>
                    <p class="font-medium text-slate-800">{{ $student->name }}</p>
                    <p class="text-sm text-slate-500">Class {{ $student->class }}</p>
                </div>
                <span class="text-xs {{ $student->results->count() > 0 ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }} px-3 py-1 rounded-full font-medium">
                    {{ $student->results->count() }} subject(s)
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-400 text-sm">No students found.</div>
            @endforelse
        </div>

    </main>
</body>

</html>