<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll Service 3</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0f172a]">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-[#111827] border-r border-slate-800 text-white hidden md:flex flex-col">

        {{-- LOGO --}}
        <div class="p-6 border-b border-slate-800">

            <h1 class="text-3xl font-black tracking-wide">
                Payroll<span class="text-blue-500">X</span>
            </h1>

            <p class="text-slate-400 text-sm mt-1">
                HR Management System
            </p>

        </div>

        {{-- NAVIGATION --}}
        <nav class="flex-1 p-5 space-y-3">

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-blue-600 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">🏠</span>

                <div>
                    <p class="font-semibold">Dashboard</p>

                    <p class="text-xs text-slate-300">
                        Overview system
                    </p>
                </div>

            </a>

            {{-- ADMIN MENU --}}
            @if(auth()->user()->role === 'admin')

            <a href="{{ route('admin.employees.index') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-emerald-600 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">👥</span>

                <div>
                    <p class="font-semibold">Employees</p>

                    <p class="text-xs text-slate-300">
                        Employee management
                    </p>
                </div>

            </a>

            <a href="{{ route('admin.attendances.index') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-yellow-500 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">📅</span>

                <div>
                    <p class="font-semibold">Attendance</p>

                    <p class="text-xs text-slate-300">
                        Daily attendance
                    </p>
                </div>

            </a>

            <a href="{{ route('admin.payrolls.index') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-purple-600 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">💰</span>

                <div>
                    <p class="font-semibold">Payroll</p>

                    <p class="text-xs text-slate-300">
                        Salary system
                    </p>
                </div>

            </a>

            @endif

            {{-- USER MENU --}}
            @if(auth()->user()->role === 'user')

            <a href="{{ route('my.attendances') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-emerald-600 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">📅</span>

                <div>
                    <p class="font-semibold">My Attendance</p>

                    <p class="text-xs text-slate-300">
                        Attendance history
                    </p>
                </div>

            </a>

            <a href="{{ route('my.payrolls') }}"
               class="flex items-center gap-3 bg-slate-800 hover:bg-purple-600 transition-all duration-300 px-5 py-4 rounded-2xl">

                <span class="text-2xl">💵</span>

                <div>
                    <p class="font-semibold">My Payroll</p>

                    <p class="text-xs text-slate-300">
                        Salary history
                    </p>
                </div>

            </a>

            @endif

        </nav>

        {{-- FOOTER --}}
        <div class="p-5 border-t border-slate-800 space-y-4">

            <div class="bg-slate-900 rounded-2xl p-4">

                <p class="text-sm text-slate-400">
                    Logged in as
                </p>

                <h2 class="font-bold text-lg mt-1">
                    {{ auth()->user()->name }}
                </h2>

                <p class="text-xs text-slate-500 mt-2">
                    Build by Rynn ⚡
                </p>

            </div>

            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="w-full bg-red-500 hover:bg-red-600 transition-all duration-300 text-white py-3 rounded-2xl font-bold shadow-xl">

                    Logout

                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1">

        {{-- TOPBAR --}}
        <header class="bg-[#111827] border-b border-slate-800 px-8 py-5 flex items-center justify-between">

            <div>

                <h2 class="text-2xl font-bold text-white">
                    Dashboard
                </h2>

                <p class="text-slate-400 text-sm mt-1">
                    Welcome back, {{ auth()->user()->name }}
                </p>

            </div>

            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="text-sm text-slate-400">
                        System Status
                    </p>

                    <p class="text-green-400 font-semibold">
                        ● Online
                    </p>

                </div>

                <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        {{-- ALERT POPUP --}}
        @if(session('success'))
        <script>
            alert("{{ session('success') }}")
        </script>
        @endif

        @if(session('error'))
        <script>
            alert("{{ session('error') }}")
        </script>
        @endif

        {{-- PAGE CONTENT --}}
        <div class="p-8">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>