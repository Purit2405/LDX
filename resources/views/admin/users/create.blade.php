@extends('layouts.admin.app')

@section('title', 'Create Member')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Create Member
            </h1>

            <p class="text-gray-500 mt-1">
                Add a new member to LDX Elevator.
            </p>
        </div>

        <a
            href="{{ route('admin.users.index') }}"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
        >
            ← Back
        </a>

    </div>


    @if ($errors->any())

        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">

            <ul class="list-disc list-inside text-red-600">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="bg-white rounded-xl shadow-sm border border-gray-200">

        <form
            method="POST"
            action="{{ route('admin.users.store') }}"
            class="p-6 space-y-6"
        >

            @csrf


            {{-- Name --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border-gray-300"
                    placeholder="John Doe"
                >

                @error('name')
                    <p class="text-sm text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Email --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border-gray-300"
                    placeholder="example@ldx.com"
                >

                @error('email')
                    <p class="text-sm text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Role --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Role
                </label>

                <select
                    name="role"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

                    <option value="">
                        Select Role
                    </option>

                    @foreach ($roles as $role)

                        <option
                            value="{{ $role->name }}"
                            @selected(old('role') === $role->name)
                        >
                            {{ ucfirst($role->name) }}
                        </option>

                    @endforeach

                </select>

                @error('role')
                    <p class="text-sm text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Password --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

                @error('password')
                    <p class="text-sm text-red-600 mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Confirm Password --}}
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            {{-- Buttons --}}
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a
                    href="{{ route('admin.users.index') }}"
                    class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800"
                >
                    Create Member
                </button>

            </div>

        </form>

    </div>

</div>

@endsection