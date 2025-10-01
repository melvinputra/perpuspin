<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Detail Buku") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="md:w-1/3">
                            <img src="{{ $book->getCoverImageUrl() }}" alt="{{ $book->title }}" class="w-full h-auto object-cover rounded-lg shadow-md">
                        </div>
                        <div class="md:w-2/3">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $book->title }}</h3>
                            <p class="text-lg text-gray-700 mb-1"><strong>Penulis:</strong> {{ $book->author }}</p>
                            <p class="text-lg text-gray-700 mb-1"><strong>Kategori:</strong> {{ $book->category }}</p>
                            <p class="text-lg text-gray-700 mb-1"><strong>Stok Tersedia:</strong> {{ $book->stock }}</p>
                            <p class="text-lg text-gray-700 mb-4"><strong>Total Stok:</strong> {{ $book->total_stock }}</p>

                            <p class="text-gray-800 mb-4">{{ $book->description }}</p>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                @if ($book->isbn)
                                    <div>
                                        <p class="text-sm text-gray-600">ISBN:</p>
                                        <p class="font-medium text-gray-800">{{ $book->isbn }}</p>
                                    </div>
                                @endif
                                @if ($book->publisher)
                                    <div>
                                        <p class="text-sm text-gray-600">Penerbit:</p>
                                        <p class="font-medium text-gray-800">{{ $book->publisher }}</p>
                                    </div>
                                @endif
                                @if ($book->publish_year)
                                    <div>
                                        <p class="text-sm text-gray-600">Tahun Terbit:</p>
                                        <p class="font-medium text-gray-800">{{ $book->publish_year }}</p>
                                    </div>
                                @endif
                                @if ($book->hasPdf())
                                    <div>
                                        <p class="text-sm text-gray-600">File Digital:</p>
                                        <a href="{{ $book->getPdfUrl() }}" target="_blank" class="text-blue-600 hover:underline">Lihat PDF</a>
                                    </div>
                                @endif
                            </div>

                            <div class="flex space-x-2 mt-6">
                                <a href="{{ route("admin.books.edit", $book) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">Edit Buku</a>
                                <form action="{{ route("admin.books.destroy", $book) }}" method="POST" onsubmit="return confirm("Are you sure you want to delete this book?");">
                                    @csrf
                                    @method("DELETE")
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">Hapus Buku</button>
                                </form>
                                <a href="{{ route("admin.books.index") }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


