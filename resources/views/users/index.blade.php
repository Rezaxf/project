<x-admin-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-700">
        Manajemen Pengguna
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-sm rounded-xl p-6">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
        <h3 class="text-xl font-bold text-gray-800">
            Daftar Akun & Pengaturan Role
        </h3>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="mb-6 flex flex-wrap gap-3">
        <input type="text"
               name="search"
               value="{{ $search ?? request('search') }}"
               placeholder="Cari nama, email, atau role..."
               class="border rounded-lg px-4 py-2 text-sm w-full md:w-72">

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 text-sm font-semibold">
            Cari
        </button>

        @if(!empty($search ?? request('search')))
            <a href="{{ route('users.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white rounded-lg px-4 py-2 text-sm font-semibold">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full w-full text-sm border-collapse">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-600">
                    <th class="py-3 px-4 whitespace-nowrap">ID</th>
                    <th class="py-3 px-4 whitespace-nowrap">Nama</th>
                    <th class="py-3 px-4 whitespace-nowrap">Email</th>
                    <th class="py-3 px-4 whitespace-nowrap">Role Saat Ini</th>
                    <th class="py-3 px-4 whitespace-nowrap">Atur Role</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">{{ $user->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $user->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $user->email }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 py-1 rounded text-xs font-bold
                                {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                                {{ $user->role === 'staff' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $user->role === 'user' ? 'bg-gray-200 text-gray-700' : '' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <form action="{{ route('users.update-role', $user) }}"
                                  method="POST"
                                  class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <select name="role"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm bg-white">
                                    @foreach($roles as $roleOption)
                                        <option value="{{ $roleOption }}"
                                            {{ $user->role === $roleOption ? 'selected' : '' }}>
                                            {{ ucfirst($roleOption) }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit"
                                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold shadow-sm">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-500">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>

</div>
</div>
</div>

</x-admin-layout>