<x-admin-layout>

    <div class="p-6 max-w-3xl">

        <h1 class="text-2xl font-bold mb-6">
            Edit Member
        </h1>


        <form
            method="POST"
            action="{{ route('admin.users.update', $user) }}"
            class="bg-white rounded-xl shadow p-6 space-y-6"
        >

            @csrf
            @method('PUT')


            {{-- Name --}}
            <div>

                <label class="block font-medium mb-2">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            {{-- Email --}}
            <div>

                <label class="block font-medium mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

            </div>


            {{-- Role --}}
            <div>

                <label class="block font-medium mb-2">
                    Role
                </label>

                <select
                    name="role"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

                    @foreach($roles as $role)

                        <option
                            value="{{ $role->name }}"
                            @selected(
                                old(
                                    'role',
                                    $user->getRoleNames()->first()
                                ) === $role->name
                            )
                        >
                            {{ ucfirst($role->name) }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Status --}}
            <div>

                <label class="block font-medium mb-2">
                    Status
                </label>

                <select
                    name="is_active"
                    required
                    class="w-full rounded-lg border-gray-300"
                >

                    <option
                        value="1"
                        @selected($user->is_active)
                    >
                        Active
                    </option>

                    <option
                        value="0"
                        @selected(!$user->is_active)
                    >
                        Inactive
                    </option>

                </select>

            </div>


            <div class="flex gap-3">

                <button
                    type="submit"
                    class="px-5 py-2 bg-gray-900 text-white rounded-lg"
                >
                    Save Changes
                </button>


                <a
                    href="{{ route('admin.users.show', $user) }}"
                    class="px-5 py-2 bg-gray-200 rounded-lg"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-admin-layout>