<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <div>
            <p class="text-xs opacity-75">{{ $parent->school->name }}</p>
            <h1 class="font-bold text-lg">{{ $student?->name ?? 'Dashboard' }}</h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm opacity-80 hover:opacity-100">Logout</button>
        </form>
    </header>

    <main class="max-w-lg mx-auto px-4 py-6 space-y-5">

        {{-- Fee Balance --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Fee Balance — {{ $term?->name }} {{ $term?->year }}</p>
            @if ($feeRecord)
            <p class="text-2xl font-bold {{ $feeRecord->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                KES {{ number_format($feeRecord->balance, 0) }}
            </p>
            <p class="text-sm text-slate-500 mt-1">Paid: KES {{ number_format($feeRecord->amount_paid, 0) }} of KES {{ number_format($feeRecord->total_fees, 0) }}</p>
            @else
            <p class="text-slate-400 text-sm">No fee record for this term.</p>
            @endif
        </div>

        {{-- Results --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-3">Exam Results — {{ $term?->name }}</p>
            @forelse ($results ?? [] as $result)
            <div class="flex justify-between items-center py-2 border-b border-slate-100 last:border-0">
                <span class="text-sm text-slate-700">{{ $result->subject->name }}</span>
                <div class="text-right">
                    <span class="text-sm font-semibold text-slate-800">{{ $result->marks }}/{{ $result->total_marks }}</span>
                    <span class="ml-2 text-xs font-bold text-[#1A56A0]">{{ $result->grade }}</span>
                </div>
            </div>
            @empty
            <p class="text-slate-400 text-sm">No results yet.</p>
            @endforelse
        </div>

        {{-- Latest Announcement --}}
        @if ($announcement)
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
            <p class="text-xs text-blue-400 uppercase tracking-wide mb-1">Latest Announcement</p>
            <p class="font-semibold text-blue-900 mb-1">{{ $announcement->title }}</p>
            <p class="text-sm text-blue-700">{{ $announcement->body }}</p>
        </div>
        @endif

    </main>
</body>

</html>