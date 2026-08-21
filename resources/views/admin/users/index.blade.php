@extends('layouts.admin.app')

@section('title', 'Members')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Members
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage administrators and employees.
            </p>
        </div>


        {{-- Create Permission --}}
        @can('users.create')

            <a
                href="{{ route('admin.users.create') }}"
                class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800"
            >
                + Add Member
            </a>

        @endcan

    </div>


    {{-- Success --}}
    @if(session('success'))

        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700">

            {{ session('success') }}

        </div>

    @endif


    {{-- Error --}}
    @if(session('error'))

        <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">

            {{ session('error') }}

        </div>

    @endif


    {{-- Members Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                            Member
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                            Role
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                            Status
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                            Created
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($users as $user)

                        <tr class="hover:bg-gray-50">

                            {{-- Member --}}
                            <td class="px-6 py-4">

                                <div class="font-medium text-gray-900">
                                    {{ $user->name }}
                                </div>

                                <div class="text-sm text-gray-500">
                                    {{ $user->email }}
                                </div>

                            </td>


                            {{-- Role --}}
                            <td class="px-6 py-4">

                                @forelse($user->roles as $role)

                                    <span
                                        class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full
                                        {{ $role->name === 'admin'
                                            ? 'bg-purple-100 text-purple-700'
                                            : 'bg-blue-100 text-blue-700' }}"
                                    >
                                        {{ ucfirst($role->name) }}
                                    </span>

                                @empty

                                    <span class="text-sm text-gray-400">
                                        No role
                                    </span>

                                @endforelse

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @if($user->is_active)

                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                        Active
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            {{-- Created --}}
                            <td class="px-6 py-4 text-sm text-gray-500">

                                {{ $user->created_at?->format('d/m/Y H:i') }}

                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4">

                                <div class="flex justify-end items-center gap-2">


                                    {{-- View --}}
                                    @can('users.view')

                                        <a
                                            href="{{ route('admin.users.show', $user) }}"
                                            class="px-3 py-1.5 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
                                        >
                                            View
                                        </a>

                                    @endcan


                                    {{-- Edit --}}
                                    @can('users.edit')

                                        <a
                                            href="{{ route('admin.users.edit', $user) }}"
                                            class="px-3 py-1.5 text-sm bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200"
                                        >
                                            Edit
                                        </a>

                                    @endcan


                                    {{-- Delete --}}
                                    @can('users.delete')

                                        @if(auth()->id() !== $user->id)

                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.destroy', $user) }}"
                                                onsubmit="return confirm('Delete this member?')"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        @endif

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-6 py-12 text-center text-gray-500"
                            >

                                No members found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($users->hasPages())

            <div class="px-6 py-4 border-t">

                {{ $users->links() }}

            </div>

        @endif

    </div>

</div>

@endsection