<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Detail Pengguna") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600"><strong>Nama:</strong> {{ $user->name }}</p>
                            <p class="text-gray-600"><strong>Email:</strong> {{ $user->email }}</p>
                            <p class="text-gray-600"><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                            <p class="text-gray-600"><strong>NIS:</strong> {{ $user->nis ?? "-" }}</p>
                            <p class="text-gray-600"><strong>Kelas:</strong> {{ $user->kelas ?? "-" }}</p>
                            <p class="text-gray-600"><strong>Poin:</strong> {{ $user->poin }}</p>
                            <p class="text-gray-600"><strong>Terdaftar Sejak:</strong> {{ $user->created_at->format("d M Y H:i") }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-2">
                        <a href="{{ route("admin.users.edit", $user) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">Edit Pengguna</a>
                        <form action="{{ route("admin.users.destroy", $user) }}" method="POST" onsubmit="return confirm("Are you sure you want to delete this user?");">
                            @csrf
                            @method("DELETE")
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">Hapus Pengguna</button>
                        </form>
                        <a href="{{ route("admin.users.index") }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">Kembali ke Daftar Pengguna</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


