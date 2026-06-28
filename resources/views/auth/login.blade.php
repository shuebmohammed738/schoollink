<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolLink — Parent Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-blue-50 flex items-center justify-center px-4">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-md p-8">
        {{-- In auth/login.blade.php --}}
        <h1 class="text-2xl font-bold text-[#1A56A0] mb-1">
            {{ $school->name }}
        </h1>
        <p class="text-sm text-slate-500 mb-6">Parent Portal · Powered by SchoolLink</p>

        @if ($errors->any())
        <div class="bg-red-50 text-red-700 text-sm px-4 py-3 rounded-lg mb-4">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="e.g. 0700000001" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-1">4-Digit PIN</label>
                <input type="password" name="pin" maxlength="4"
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="••••" required>
            </div>
            <button type="submit"
                class="w-full bg-[#1A56A0] text-white font-semibold py-2.5 rounded-lg hover:bg-blue-800 transition">
                Login
            </button>
        </form>
    </div>
</body>

</html>