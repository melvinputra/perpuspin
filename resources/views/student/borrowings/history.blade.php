<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Riwayat Peminjaman Saya") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Riwayat Peminjaman</h3>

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
                                    <th class="py-3 px-4">Buku</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Tanggal Pinjam</th>
                                    <th class="py-3 px-4">Jatuh Tempo</th>
                                    <th class="py-3 px-4">Tanggal Kembali</th>
                                    <th class="py-3 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($borrowings as $borrowing)
                                    <tr>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->book->title }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $borrowing->getStatusBadgeClass() }}">
                                                {{ $borrowing->getStatusText() }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->requested_at->format("d M Y H:i") }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->due_date ? $borrowing->due_date->format("d M Y") : "-" }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->returned_at ? $borrowing->returned_at->format("d M Y H:i") : "-" }}</td>
                                        <td class="py-3 px-4 text-sm text-gray-800">
                                            @if ($borrowing->isPending())
                                                <form action="{{ route("student.borrowings.cancel", $borrowing) }}" method="POST" onsubmit="return confirm("Batalkan peminjaman ini?");">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Batalkan</button>
                                                </form>
                                            @elseif ($borrowing->isRejected() && $borrowing->book->hasPdf())
                                                <a href="{{ $borrowing->book->getPdfUrl() }}" target="_blank" class="text-blue-600 hover:text-blue-900">Download PDF</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-3 px-4 text-sm text-gray-600 text-center">Tidak ada riwayat peminjaman.</td>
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


