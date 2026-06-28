<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <h1 class="font-bold text-lg">SchoolLink Admin</h1>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="text-sm opacity-80 hover:opacity-100">Logout</button>
        </form>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-6 space-y-6">

        {{-- Post Announcement --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-semibold text-slate-800 mb-3">Post Announcement</h2>
            @if (session('success'))
            <div class="text-sm text-green-700 bg-green-50 px-4 py-2 rounded-lg mb-3">{{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.announcements.store') }}">
                @csrf
                <input type="text" name="title" placeholder="Title"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('title') }}" required>
                @error('title')<p class="text-red-500 text-xs mb-2">{{ $message }}</p>@enderror
                <textarea name="body" placeholder="Message to parents..." rows="3"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('body') }}</textarea>
                @error('body')<p class="text-red-500 text-xs mb-2">{{ $message }}</p>@enderror
                <button type="submit" class="bg-[#1A56A0] text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-blue-800 transition">
                    Post Announcement
                </button>
            </form>
        </div>

        {{-- Students List --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-semibold text-slate-800 mb-3">Students ({{ $students->count() }})</h2>
            @forelse ($students as $student)
            <div class="flex justify-between py-2 border-b border-slate-100 last:border-0">
                <span class="text-sm text-slate-700">{{ $student->name }}</span>
                <span class="text-xs text-slate-400">{{ $student->class }} | {{ $student->admission_no }}</span>
            </div>
            @empty
            <p class="text-slate-400 text-sm">No students yet.</p>
            @endforelse
        </div>


        {{-- Quick Links --}}
        <div class="grid grid-cols-2 gap-3 mt-2">
            <a href="{{ route('admin.results.create') }}"
                class="bg-white border border-slate-200 rounded-xl p-4 text-center shadow-sm hover:shadow-md transition">
                <p class="text-2xl mb-1">📝</p>
                <p class="text-sm font-semibold text-slate-700">Enter Results</p>
            </a>
            <a href="{{ route('admin.fees.create') }}"
                class="bg-white border border-slate-200 rounded-xl p-4 text-center shadow-sm hover:shadow-md transition">
                <p class="text-2xl mb-1">💰</p>
                <p class="text-sm font-semibold text-slate-700">Update Fees</p>
            </a>
            <a href="{{ route('admin.parents.index') }}"
                class="bg-white border border-slate-200 rounded-xl p-4 text-center shadow-sm hover:shadow-md transition">
                <p class="text-2xl mb-1">👨‍👩‍👧</p>
                <p class="text-sm font-semibold text-slate-700">Manage Parents</p>
            </a>
            <a href="{{ route('admin.results.index') }}"
                class="bg-white border border-slate-200 rounded-xl p-4 text-center shadow-sm hover:shadow-md transition">
                <p class="text-2xl mb-1">📊</p>
                <p class="text-sm font-semibold text-slate-700">View Results</p>
            </a>
        </div>

        {{-- Recent Announcements --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-semibold text-slate-800 mb-3">Recent Announcements</h2>
            @forelse ($announcements as $a)
            <div class="py-2 border-b border-slate-100 last:border-0">
                <p class="text-sm font-medium text-slate-800">{{ $a->title }}</p>
                <p class="text-xs text-slate-400">{{ $a->created_at->diffForHumans() }}</p>
            </div>
            @empty
            <p class="text-slate-400 text-sm">No announcements yet.</p>
            @endforelse
        </div>


    </main>
</body>

</html>