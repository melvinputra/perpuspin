<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __("Dashboard Siswa") }}
            </h2>
            <a href="{{ route('student.borrowings.index') }}" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Peminjaman Saya') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Buku Tersedia</h3>
                    <form action="{{ route("student.dashboard") }}" method="GET" class="mb-4">
                        <input type="text" name="search" placeholder="Cari buku..." value="{{ $search }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full md:w-1/3">
                        <button type="submit" class="ml-2 px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Cari</button>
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @forelse ($books as $book)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-4 flex flex-col">
                                <img src="{{ $book->getCoverImageUrl() }}" alt="{{ $book->title }}" class="w-full h-48 object-cover rounded-md mb-4">
                                <h4 class="font-semibold text-lg text-gray-800 truncate">{{ $book->title }}</h4>
                                <p class="text-sm text-gray-600">{{ $book->author }}</p>
                                <p class="text-sm text-gray-600">Stok: {{ $book->stock }}</p>
                                <div class="mt-auto flex justify-end space-x-2 pt-4">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="showBookDetail('{{ $book->id }}', '{{ $book->title }}', '{{ $book->author }}', '{{ $book->description }}', '{{ $book->stock }}', '{{ $book->getCoverImageUrl() }}', '{{ $book->getPdfUrl() ?? "" }}', '{{ $book->hasPdf() ? "true" : "false" }}')">Detail</button>
                                    @if ($book->stock > 0)
                                    <form action="{{ route('student.borrowings.borrow', $book) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('Yakin ingin meminjam buku ini?')">Pinjam</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="col-span-full text-gray-600">Tidak ada buku tersedia.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 mt-8 mb-4">Peminjaman Saya</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow-sm">
                            <thead>
                                <tr class="bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <th class="py-3 px-4">Buku</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Tanggal Pinjam</th>
                                    <th class="py-3 px-4">Jatuh Tempo</th>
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
                                        <td colspan="5" class="py-3 px-4 text-sm text-gray-600 text-center">Tidak ada peminjaman aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <h3 class="text-lg font-medium text-gray-900 mt-8 mb-4">Notifikasi Saya</h3>
                    <div class="space-y-4">
                        @forelse ($notifications as $notification)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-4 flex items-start {{ $notification->is_read ? "opacity-75" : "" }}">
                                <div class="flex-shrink-0 mr-4">
                                    <i class="{{ $notification->getIconClass() }} text-2xl"></i>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-center">
                                        <h4 class="font-semibold text-lg text-gray-800">{{ $notification->title }}</h4>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $notification->getBadgeClass() }}">
                                            {{ $notification->is_read ? "Dibaca" : "Baru" }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mt-1">{{ $notification->message }}</p>
                                    <p class="text-sm text-gray-500 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-600">Tidak ada notifikasi baru.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Book Detail -->
    <div id="bookDetailModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full hidden" style="z-index: 1000;">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalBookTitle"></h3>
                <div class="mt-2 px-7 py-3">
                    <img id="modalBookCover" src="" alt="Book Cover" class="w-full h-64 object-cover rounded-md mb-4">
                    <p class="text-sm text-gray-500" id="modalBookAuthor"></p>
                    <p class="text-sm text-gray-500" id="modalBookStock"></p>
                    <p class="text-sm text-gray-500 mt-2" id="modalBookDescription"></p>
                    <div id="modalPdfLinkContainer" class="mt-4 hidden">
                        <a id="modalPdfLink" href="#" target="_blank" class="text-blue-600 hover:underline">Download PDF</a>
                    </div>
                </div>
                <div class="items-center px-4 py-3">
                    <form id="borrowForm" method="POST" action="">
                        @csrf
                        <input type="hidden" name="book_id" id="modalBookId">
                        <button type="submit" id="borrowButton" class="px-4 py-2 bg-indigo-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Pinjam Buku</button>
                    </form>
                    <button id="closeModal" class="mt-3 px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showBookDetail(id, title, author, description, stock, coverImageUrl, pdfUrl, hasPdf) {
            document.getElementById("modalBookId").value = id;
            document.getElementById("modalBookTitle").innerText = title;
            document.getElementById("modalBookAuthor").innerText = "Penulis: " + author;
            document.getElementById("modalBookDescription").innerText = description;
            document.getElementById("modalBookStock").innerText = "Stok: " + stock;
            document.getElementById("modalBookCover").src = coverImageUrl;

            const borrowButton = document.getElementById("borrowButton");
            const borrowForm = document.getElementById("borrowForm");
            const pdfLinkContainer = document.getElementById("modalPdfLinkContainer");
            const pdfLink = document.getElementById("modalPdfLink");

            if (parseInt(stock) > 0) {
                borrowButton.style.display = "block";
                borrowButton.disabled = false;
                borrowButton.innerText = "Pinjam Buku";
                borrowForm.action = "/student/borrowings/" + id + "/borrow";
            } else {
                borrowButton.style.display = "none";
            }

            if (hasPdf === "true" && parseInt(stock) === 0) {
                pdfLinkContainer.classList.remove("hidden");
                pdfLink.href = pdfUrl;
            } else {
                pdfLinkContainer.classList.add("hidden");
            }

            document.getElementById("bookDetailModal").classList.remove("hidden");
        }

        document.getElementById("closeModal").addEventListener("click", function() {
            document.getElementById("bookDetailModal").classList.add("hidden");
        });

        // Close modal when clicking outside
        window.addEventListener("click", function(event) {
            const modal = document.getElementById("bookDetailModal");
            if (event.target === modal) {
                modal.classList.add("hidden");
            }
        });
    </script>
</x-app-layout>


