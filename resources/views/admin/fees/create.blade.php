<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Update Fees</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <h1 class="font-bold text-lg">Update Fees</h1>
        <a href="{{ route('admin.fees.index') }}" class="text-sm opacity-80 hover:opacity-100">← Back</a>
    </header>

    <main class="max-w-lg mx-auto px-4 py-6">
        <div class="bg-white rounded-xl shadow-sm p-6">

            @if ($errors->any())
            <div class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.fees.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Student</label>
                    <select name="student_id"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">— Select student —</option>
                        @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }} (Class {{ $student->class }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Term</label>
                    <select name="term_id"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">— Select term —</option>
                        @foreach ($terms as $term)
                        <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                            {{ $term->name }} {{ $term->year }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <hr class="border-slate-100 mb-5">

                <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-4">Fee Details</p>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Total Fees (KES)</label>
                    <input type="number" name="total_fees" value="{{ old('total_fees') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 15000" min="0" required>
                </div>

                <div class="mb-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Amount Paid (KES)</label>
                    <input type="number" name="amount_paid" value="{{ old('amount_paid') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 8000" min="0" required>
                </div>

                <p class="text-xs text-slate-400 mb-6">Balance = Total Fees − Amount Paid (shown automatically to parents)</p>

                <button type="submit"
                    class="w-full bg-[#1A56A0] text-white font-semibold py-2.5 rounded-lg hover:bg-blue-800 transition">
                    Save Fee Record
                </button>

            </form>
        </div>
    </main>
</body>

</html>