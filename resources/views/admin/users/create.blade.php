@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-lg">
    <h1 class="text-2xl font-semibold mb-6 text-white">Create User</h1>

    <form action="{{ route('admin.users.store') }}" method="POST" class="bg-gray-900 p-6 rounded shadow text-gray-200">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-200">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full mt-1 p-2 border border-gray-700 rounded bg-gray-800 text-gray-200">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-200">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full mt-1 p-2 border border-gray-700 rounded bg-gray-800 text-gray-200">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-200">Password</label>
            <input type="password" name="password" class="w-full mt-1 p-2 border border-gray-700 rounded bg-gray-800 text-gray-200">
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-200">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full mt-1 p-2 border border-gray-700 rounded bg-gray-800 text-gray-200">
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_admin" class="mr-2" {{ old('is_admin') ? 'checked' : '' }}>
                <span>Is Admin</span>
            </label>
        </div>

        <div class="mb-4">
            <label class="block text-gray-200">Role</label>
            <input type="text" name="role" value="{{ old('role', 'user') }}" class="w-full mt-1 p-2 border border-gray-700 rounded bg-gray-800 text-gray-200">
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-800">Back</a>
            <button type="submit" class="px-4 py-2 bg-green-500 text-gray-900 rounded hover:bg-green-600">Create</button>
        </div>
    </form>
</div>
@endsection