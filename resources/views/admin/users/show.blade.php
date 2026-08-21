<x-admin-layout>

    <div class="p-6">

        <div class="flex justify-between mb-6">

            <div>

                <h1 class="text-2xl font-bold">
                    {{ $user->name }}
                </h1>

                <p class="text-gray-500">
                    {{ $user->email }}
                </p>

            </div>


            @can('users.edit')

                <a
                    href="{{ route('admin.users.edit', $user) }}"
                    class="px-4 py-2 bg-gray-900 text-white rounded-lg"
                >
                    Edit
                </a>

            @endcan

        </div>


        <div class="bg-white rounded-xl shadow p-6">

            <dl class="space-y-5">

                <div>
                    <dt class="font-medium">
                        Name
                    </dt>

                    <dd class="text-gray-600">
                        {{ $user->name }}
                    </dd>
                </div>


                <div>
                    <dt class="font-medium">
                        Email
                    </dt>

                    <dd class="text-gray-600">
                        {{ $user->email }}
                    </dd>
                </div>


                <div>
                    <dt class="font-medium">
                        Role
                    </dt>

                    <dd>

                        @foreach($user->roles as $role)

                            <span class="px-2 py-1 bg-gray-100 rounded">
                                {{ ucfirst($role->name) }}
                            </span>

                        @endforeach

                    </dd>
                </div>


                <div>

                    <dt class="font-medium">
                        Status
                    </dt>

                    <dd>

                        @if($user->is_active)

                            <span class="text-green-600">
                                Active
                            </span>

                        @else

                            <span class="text-red-600">
                                Inactive
                            </span>

                        @endif

                    </dd>

                </div>


                <div>

                    <dt class="font-medium">
                        Created
                    </dt>

                    <dd class="text-gray-600">
                        {{ $user->created_at?->format('d/m/Y H:i') }}
                    </dd>

                </div>

            </dl>

        </div>


        {{-- Password --}}
        @can('users.edit')

            <div class="bg-white rounded-xl shadow p-6 mt-6">

                <h2 class="text-lg font-bold mb-4">
                    Change Password
                </h2>


                <form
                    method="POST"
                    action="{{ route('admin.users.password', $user) }}"
                    class="space-y-4"
                >

                    @csrf
                    @method('PUT')


                    <input
                        type="password"
                        name="password"
                        placeholder="New password"
                        required
                        class="w-full rounded-lg border-gray-300"
                    >


                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm new password"
                        required
                        class="w-full rounded-lg border-gray-300"
                    >


                    <button
                        type="submit"
                        class="px-4 py-2 bg-gray-900 text-white rounded-lg"
                    >
                        Change Password
                    </button>

                </form>

            </div>


            {{-- Activate / Deactivate --}}
            <div class="bg-white rounded-xl shadow p-6 mt-6">

                <h2 class="text-lg font-bold mb-4">
                    Account Status
                </h2>


                @if($user->is_active)

                    <form
                        method="POST"
                        action="{{ route('admin.users.deactivate', $user) }}"
                    >

                        @csrf
                        @method('PUT')

                        <button
                            type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg"
                        >
                            Deactivate Account
                        </button>

                    </form>

                @else

                    <form
                        method="POST"
                        action="{{ route('admin.users.activate', $user) }}"
                    >

                        @csrf
                        @method('PUT')

                        <button
                            type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg"
                        >
                            Activate Account
                        </button>

                    </form>

                @endif

            </div>

        @endcan

    </div>

</x-admin-layout>