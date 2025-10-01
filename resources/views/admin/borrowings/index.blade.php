<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Manajemen Peminjaman") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Peminjaman</h3>

                    <form action="{{ route("admin.borrowings.index") }}" method="GET" class="mb-4 flex flex-wrap gap-4">
                        <input type="text" name="search" placeholder="Cari siswa atau buku..." value="{{ $search }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full md:w-1/3">
                        <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ $status === "pending" ? "selected" : "" }}>Pending</option>
                            <option value="approved" {{ $status === "approved" ? "selected" : "" }}>Disetujui</option>
                            <option value="rejected" {{ $status === "rejected" ? "selected" : "" }}>Ditolak</option>
                            <option value="returned" {{ $status === "returned" ? "selected" : "" }}>Dikembalikan</option>
                            <option value="overdue" {{ $status === "overdue" ? "selected" : "" }}>Terlambat</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Filter</button>
                    </form>

                    @if (session("success"))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session("success") }}</span>
                        </div>
                    @endif
                     @if (session("error"))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session("error") }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <th class="py-3 px-4">Siswa</th>
                                    <th class="py-3 px-4">Buku</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Tanggal Pinjam</th>
                                    <th class="py-3 px-4">Tanggal Jatuh Tempo</th>
                                    <th class="py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($borrowings as $borrowing)
                                    <tr>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->user->name }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->book->title }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $borrowing->getStatusBadgeClass() }}">
                                                {{ $borrowing->getStatusText() }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->requested_at->format("d M Y H:i") }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->due_date ? $borrowing->due_date->format("d M Y") : "-" }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">
                                            <div class="flex space-x-2">
                                                <a href="{{ route("admin.borrowings.show", $borrowing) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                                @if ($borrowing->isPending())
                                                    <form action="{{ route("admin.borrowings.approve", $borrowing) }}" method="POST" onsubmit="return confirm("Setujui peminjaman ini?");">
                                                        @csrf
                                                        <button type="submit" class="text-green-600 hover:text-green-900">Setujui</button>
                                                    </form>
                                                    <form action="{{ route("admin.borrowings.reject", $borrowing) }}" method="POST" onsubmit="return confirm("Tolak peminjaman ini?");">
                                                        @csrf
                                                        <button type="submit" class="text-red-600 hover:text-red-900">Tolak</button>
                                                    </form>
                                                @elseif ($borrowing->isApproved() || $borrowing->isOverdue())
                                                     <form action="{{ route("admin.borrowings.return", $borrowing) }}" method="POST" onsubmit="return confirm("Tandai buku sudah dikembalikan?");">
                                                        @csrf
                                                        <button type="submit" class="text-blue-600 hover:text-blue-900">Kembalikan</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-3 px-4 text-sm text-gray-600 text-center">Tidak ada data peminjaman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $borrowings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


