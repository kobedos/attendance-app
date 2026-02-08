@php $user = Auth::user(); @endphp

<nav class="flex h-screen bg-gray-900 text-gray-200">
    <!-- Sidebar -->
    <div class="flex flex-col w-64 px-4 py-6 space-y-6">
        <!-- Navigation Links -->
        <div class="flex flex-col space-y-2">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-nav-link>
            <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')">
                Employees
            </x-nav-link>
            <x-nav-link :href="route('attendance_logs.index')" :active="request()->routeIs('attendance_logs.*')">
                Attendance Logs
            </x-nav-link>
            <x-nav-link :href="route('access_logs.index')" :active="request()->routeIs('access_logs.*')">
                Access Logs
            </x-nav-link>
            <x-nav-link :href="route('devices.index')" :active="request()->routeIs('devices.*')">
                Devices
            </x-nav-link>
            <x-nav-link :href="route('sync_logs.index')" :active="request()->routeIs('sync_logs.*')">
                Sync Logs
            </x-nav-link>
        </div>

        <!-- Spacer -->
        <div class="flex-grow"></div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 rounded-md hover:bg-gray-800">
                Log Out
            </button>
        </form>

        <!-- User Info -->
        <div class="mt-6 px-4 text-sm text-gray-400">
            {{ $user->name ?? '' }}<br>
            {{ $user->email ?? '' }}
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 bg-gray-800 p-6 overflow-auto">
        {{ $slot ?? '' }}
    </div>
</nav>