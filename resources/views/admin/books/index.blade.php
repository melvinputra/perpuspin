<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Manajemen Buku") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Buku</h3>
                        <a href="{{ route("admin.books.create") }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Tambah Buku</a>
                    </div>

                    <form action="{{ route("admin.books.index") }}" method="GET" class="mb-4">
                        <input type="text" name="search" placeholder="Cari buku..." value="{{ $search }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full md:w-1/3">
                        <button type="submit" class="ml-2 px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Cari</button>
                    </form>

                    @if (session("success"))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session("success") }}</span>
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
                                    <a href="{{ route("admin.books.show", $book) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Detail</a>
                                    <a href="{{ route("admin.books.edit", $book) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-600 hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">Edit</a>
                                    <form action="{{ route("admin.books.destroy", $book) }}" method="POST" onsubmit="return confirm("Are you sure?");">
                                        @csrf
                                        @method("DELETE")
                                        <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="col-span-full text-gray-600">Tidak ada buku ditemukan.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


