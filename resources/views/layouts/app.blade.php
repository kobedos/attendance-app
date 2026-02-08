@php
    $user = Auth::user();
    $currentRoute = Route::currentRouteName();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <title>{{ config('app.name', 'Attendance') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100">

<header class="md:hidden flex items-center justify-between bg-gray-800 p-4 border-b border-gray-700">
    <div class="text-white font-semibold">{{ config('app.name', 'Attendance') }}</div>
    <button @click="sidebarOpen = true" class="text-white focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>
</header>

<div class="flex h-screen">
    <aside 
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
        class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-800 border-r border-gray-700 flex flex-col p-4 space-y-4 transform md:translate-x-0 transition-transform duration-300 md:relative md:block md:translate-x-0"
    >
        <div class="md:hidden flex justify-end mb-4">
            <button @click="sidebarOpen = false" class="text-white text-xl focus:outline-none">✕</button>
        </div>

        <!-- Navigation Links -->
        <a href="{{ route('dashboard') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'dashboard' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Dashboard</a>
        <a href="{{ route('access_logs.index') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'access_logs.index' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Access Logs</a>

        <!-- Reports -->
        <a href="{{ route('access_logs.todays_attendance') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'access_logs.todays_attendance' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Today's Attendance</a>
        <a href="{{ route('access_logs.daily') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'access_logs.daily' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Daily Report</a>
        <a href="{{ route('access_logs.monthly') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'access_logs.monthly' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Monthly Report</a>
        <a href="{{ route('access_logs.device_report') }}" class="block px-2 py-1 rounded {{ $currentRoute == 'access_logs.device_report' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">Device Report</a>

        <!-- Admin Users -->
        @if($user->is_admin)
            <hr class="border-gray-700 my-2">
            <div class="text-gray-400 uppercase text-xs px-2 mb-1">Admin</div>
            <a href="{{ route('admin.users.index') }}" 
               class="block px-2 py-1 rounded {{ $currentRoute == 'admin.users.index' ? 'bg-gray-700 text-blue-400 font-semibold' : 'text-gray-100 hover:text-blue-400' }}">
               Manage Users
            </a>
        @endif

        <div class="mt-auto">
            <div class="text-sm">{{ $user->name ?? '' }}</div>
            <div class="text-xs text-gray-400">{{ $user->email ?? '' }}</div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full text-left px-2 py-1 rounded hover:bg-gray-700">Log Out</button>
            </form>
        </div>
    </aside>

    <div 
        x-show="sidebarOpen" 
        @click="sidebarOpen = false" 
        class="fixed inset-0 bg-black bg-opacity-50 z-20 md:hidden transition-opacity"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-50"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-50"
        x-transition:leave-end="opacity-0"
    ></div>

    <main class="flex-1 p-6 overflow-auto">
        @yield('content')
    </main>
</div>

</body>
</html>