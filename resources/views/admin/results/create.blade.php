<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Enter Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <h1 class="font-bold text-lg">Enter Results</h1>
        <a href="{{ route('admin.results.index') }}" class="text-sm opacity-80 hover:opacity-100">← Back</a>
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

            <form method="POST" action="{{ route('admin.results.store') }}">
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

                <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-4">Subjects & Marks (out of 100)</p>

                <div id="subjects-grid" class="space-y-3">
                    @for ($i = 0; $i < 8; $i++)
                        <div class="flex gap-3">
                        <input type="text" name="results[{{ $i }}][subject_name]"
                            value="{{ old("results.$i.subject_name") }}"
                            class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Subject name">
                        <input type="number" name="results[{{ $i }}][marks]"
                            value="{{ old("results.$i.marks") }}"
                            min="0" max="100"
                            class="w-24 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Marks">
                </div>
                @endfor
        </div>

        <p class="text-xs text-slate-400 mt-3">Leave blank rows empty — they will be ignored.</p>

        <button type="submit"
            class="w-full mt-6 bg-[#1A56A0] text-white font-semibold py-2.5 rounded-lg hover:bg-blue-800 transition">
            Save Results
        </button>

        </form>
        </div>
    </main>
</body>

</html>