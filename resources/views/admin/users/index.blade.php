<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Manajemen Pengguna") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Pengguna</h3>
                        <a href="{{ route("admin.users.create") }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Tambah Pengguna</a>
                    </div>

                    <form action="{{ route("admin.users.index") }}" method="GET" class="mb-4 flex flex-wrap gap-4">
                        <input type="text" name="search" placeholder="Cari nama, email, atau NIS..." value="{{ $search }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full md:w-1/3">
                        <select name="role" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua Role</option>
                            <option value="admin" {{ $role === "admin" ? "selected" : "" }}>Admin</option>
                            <option value="siswa" {{ $role === "siswa" ? "selected" : "" }}>Siswa</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Filter</button>
                    </form>

                    @if (session("success"))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session("success") }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <th class="py-3 px-4">Nama</th>
                                    <th class="py-3 px-4">Email</th>
                                    <th class="py-3 px-4">Role</th>
                                    <th class="py-3 px-4">NIS</th>
                                    <th class="py-3 px-4">Kelas</th>
                                    <th class="py-3 px-4">Poin</th>
                                    <th class="py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $user->name }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $user->email }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ ucfirst($user->role) }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $user->nis ?? "-" }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $user->kelas ?? "-" }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $user->poin }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">
                                            <div class="flex space-x-2">
                                                <a href="{{ route("admin.users.show", $user) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                                <a href="{{ route("admin.users.edit", $user) }}" class="text-green-600 hover:text-green-900">Edit</a>
                                                <form action="{{ route("admin.users.destroy", $user) }}" method="POST" onsubmit="return confirm("Are you sure?");">
                                                    @csrf
                                                    @method("DELETE")
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-3 px-4 text-sm text-gray-600 text-center">Tidak ada pengguna ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


