<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Add Parent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen">
    <header class="bg-[#1A56A0] text-white px-6 py-4 flex justify-between items-center">
        <h1 class="font-bold text-lg">Add Parent</h1>
        <a href="{{ route('admin.parents.index') }}" class="text-sm opacity-80 hover:opacity-100">← Back</a>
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

            <form method="POST" action="{{ route('admin.parents.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Parent Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Jane Wanjiku" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 0712345678" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">4-Digit PIN</label>
                    <input type="text" name="pin" maxlength="4"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 5678" required>
                    <p class="text-xs text-slate-400 mt-1">Share this PIN with the parent so they can log in.</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirm PIN</label>
                    <input type="text" name="pin_confirm" maxlength="4"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Repeat the PIN" required>
                </div>

                <hr class="border-slate-100 mb-6">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Student Name</label>
                    <input type="text" name="student_name" value="{{ old('student_name') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Kevin Wanjiku" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Grade / Class</label>
                    <input type="text" name="student_class" value="{{ old('student_class') }}"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. Grade 4 or Form 2" required>
                </div>

                <button type="submit"
                    class="w-full bg-[#1A56A0] text-white font-semibold py-2.5 rounded-lg hover:bg-blue-800 transition">
                    Create Parent Account
                </button>
            </form>
        </div>
    </main>
</body>

</html>