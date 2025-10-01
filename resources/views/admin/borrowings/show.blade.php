<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Detail Peminjaman") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Peminjaman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600"><strong>Siswa:</strong> {{ $borrowing->user->name }} ({{ $borrowing->user->email }})</p>
                            <p class="text-gray-600"><strong>Buku:</strong> {{ $borrowing->book->title }} oleh {{ $borrowing->book->author }}</p>
                            <p class="text-gray-600"><strong>Status:</strong> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $borrowing->getStatusBadgeClass() }}">{{ $borrowing->getStatusText() }}</span></p>
                            <p class="text-gray-600"><strong>Tanggal Permintaan:</strong> {{ $borrowing->requested_at->format("d M Y H:i") }}</p>
                            @if ($borrowing->approved_at)
                                <p class="text-gray-600"><strong>Tanggal Disetujui:</strong> {{ $borrowing->approved_at->format("d M Y H:i") }}</p>
                            @endif
                            @if ($borrowing->due_date)
                                <p class="text-gray-600"><strong>Jatuh Tempo:</strong> {{ $borrowing->due_date->format("d M Y") }} ({{ $borrowing->getDaysUntilDue() }} hari lagi)</p>
                            @endif
                            @if ($borrowing->returned_at)
                                <p class="text-gray-600"><strong>Tanggal Kembali:</strong> {{ $borrowing->returned_at->format("d M Y H:i") }}</p>
                            @endif
                            @if ($borrowing->admin_notes)
                                <p class="text-gray-600"><strong>Catatan Admin:</strong> {{ $borrowing->admin_notes }}</p>
                            @endif
                            @if ($borrowing->penalty_applied)
                                <p class="text-red-600"><strong>Penalty Diterapkan:</strong> Ya (Poin siswa berkurang 50)</p>
                            @endif
                        </div>
                        <div>
                            <img src="{{ $borrowing->book->getCoverImageUrl() }}" alt="{{ $borrowing->book->title }}" class="w-48 h-auto object-cover rounded-lg shadow-md">
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-2">
                        @if ($borrowing->isPending())
                            <form action="{{ route("admin.borrowings.approve", $borrowing) }}" method="POST">
                                @csrf
                                <x-primary-button type="submit" class="bg-green-600 hover:bg-green-500">
                                    Setujui Peminjaman
                                </x-primary-button>
                            </form>
                            <form action="{{ route("admin.borrowings.reject", $borrowing) }}" method="POST">
                                @csrf
                                <x-danger-button type="submit" class="bg-red-600 hover:bg-red-500">
                                    Tolak Peminjaman
                                </x-danger-button>
                            </form>
                        @elseif ($borrowing->isApproved() || $borrowing->isOverdue())
                            <form action="{{ route("admin.borrowings.return", $borrowing) }}" method="POST">
                                @csrf
                                <x-primary-button type="submit" class="bg-blue-600 hover:bg-blue-500">
                                    Tandai Dikembalikan
                                </x-primary-button>
                            </form>
                        @endif
                        <a href="{{ route("admin.borrowings.index") }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">Kembali ke Daftar Peminjaman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


