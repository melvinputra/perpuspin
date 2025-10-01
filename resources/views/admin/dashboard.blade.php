<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Admin Dashboard") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Perpustakaan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-blue-100 p-4 rounded-lg shadow">
                            <p class="text-sm text-blue-600">Total Buku</p>
                            <p class="text-2xl font-bold text-blue-800">{{ $totalBooks }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded-lg shadow">
                            <p class="text-sm text-green-600">Buku Dipinjam</p>
                            <p class="text-2xl font-bold text-green-800">{{ $totalBorrowed }}</p>
                        </div>
                        <div class="bg-purple-100 p-4 rounded-lg shadow">
                            <p class="text-sm text-purple-600">Total Siswa</p>
                            <p class="text-2xl font-bold text-purple-800">{{ $totalStudents }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded-lg shadow">
                            <p class="text-sm text-yellow-600">Permintaan Pending</p>
                            <p class="text-2xl font-bold text-yellow-800">{{ $pendingRequests }}</p>
                        </div>
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 mb-4">Buku Terbaru</h3>
                    <form action="{{ route("admin.dashboard") }}" method="GET" class="mb-4">
                        <input type="text" name="search" placeholder="Cari buku..." value="{{ $search }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full md:w-1/3">
                        <button type="submit" class="ml-2 px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Cari</button>
                    </form>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @forelse ($books as $book)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-4 flex flex-col">
                                <img src="{{ $book->getCoverImageUrl() }}" alt="{{ $book->title }}" class="w-full h-48 object-cover rounded-md mb-4">
                                <h4 class="font-semibold text-lg text-gray-800 truncate">{{ $book->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $book->author }}</p>
                                <p class="text-sm text-gray-600">Stok: {{ $book->stock }}</p>
                                <div class="mt-auto flex justify-end space-x-2 pt-4">
                                    <a href="{{ route("admin.books.show", $book) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Detail</a>
                                    <a href="{{ route("admin.books.edit", $book) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">Edit</a>
                                </div>
                            </div>
                        @empty
                            <p class="col-span-full text-gray-600">Tidak ada buku ditemukan.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Notifikasi Terbaru</h3>
                            @forelse ($notifications as $notification)
                                <div class="flex items-center bg-gray-50 p-3 rounded-lg shadow-sm mb-2">
                                    <div class="flex-shrink-0 {{ $notification->getIconClass() }} mr-3"></div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $notification->title }}</p>
                                        <p class="text-sm text-gray-600">{{ $notification->message }}</p>
                                        <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-600">Tidak ada notifikasi baru.</p>
                            @endforelse
                            <div class="mt-4">
                                <a href="{{ route("admin.notifications.index") }}" class="text-indigo-600 hover:text-indigo-900">Lihat Semua Notifikasi</a>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Peminjaman Terbaru</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white rounded-lg shadow-sm">
                                    <thead>
                                        <tr class="bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                            <th class="py-3 px-4">Siswa</th>
                                            <th class="py-3 px-4">Buku</th>
                                            <th class="py-3 px-4">Status</th>
                                            <th class="py-3 px-4">Tanggal Pinjam</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @forelse ($recentBorrowings as $borrowing)
                                            <tr>
                                                <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->user->name }}</td>
                                                <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->book->title }}</td>
                                                <td class="py-3 px-4">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $borrowing->getStatusBadgeClass() }}">
                                                        {{ $borrowing->getStatusText() }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-4 text-sm text-gray-800">{{ $borrowing->requested_at->format("d M Y") }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-3 px-4 text-sm text-gray-600 text-center">Tidak ada peminjaman terbaru.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route("admin.borrowings.index") }}" class="text-indigo-600 hover:text-indigo-900">Lihat Semua Peminjaman</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


