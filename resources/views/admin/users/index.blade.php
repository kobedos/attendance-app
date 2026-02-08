@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-white">Users</h1>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add User</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-800 text-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-800 text-red-200 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-gray-900 rounded shadow">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-800 text-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase">Admin</th>
                    <th class="px-6 py-3 text-center text-xs font-medium uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-gray-900 divide-y divide-gray-700 text-gray-200">
                @forelse($users as $user)
                <tr>
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">{{ $user->name }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">{{ $user->role }}</td>
                    <td class="px-6 py-4">{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                    <td class="px-6 py-4 flex justify-center gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-1 bg-yellow-500 text-gray-900 rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-gray-200 rounded hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-400">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 text-gray-200">
        {{ $users->links() }}
    </div>
</div>
@endsection