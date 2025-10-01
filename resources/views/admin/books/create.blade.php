<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Tambah Buku Baru") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route("admin.books.store") }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__("Judul Buku")" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old("title")" required autofocus />
                            <x-input-error :messages="$errors->get("title")" class="mt-2" />
                        </div>

                        <!-- Author -->
                        <div class="mt-4">
                            <x-input-label for="author" :value="__("Penulis")" />
                            <x-text-input id="author" class="block mt-1 w-full" type="text" name="author" :value="old("author")" required />
                            <x-input-error :messages="$errors->get("author")" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__("Deskripsi")" />
                            <textarea id="description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="description" required>{{ old("description") }}</textarea>
                            <x-input-error :messages="$errors->get("description")" class="mt-2" />
                        </div>

                        <!-- ISBN -->
                        <div class="mt-4">
                            <x-input-label for="isbn" :value="__("ISBN (Opsional)")" />
                            <x-text-input id="isbn" class="block mt-1 w-full" type="text" name="isbn" :value="old("isbn")" />
                            <x-input-error :messages="$errors->get("isbn")" class="mt-2" />
                        </div>

                        <!-- Publisher -->
                        <div class="mt-4">
                            <x-input-label for="publisher" :value="__("Penerbit (Opsional)")" />
                            <x-text-input id="publisher" class="block mt-1 w-full" type="text" name="publisher" :value="old("publisher")" />
                            <x-input-error :messages="$errors->get("publisher")" class="mt-2" />
                        </div>

                        <!-- Publish Year -->
                        <div class="mt-4">
                            <x-input-label for="publish_year" :value="__("Tahun Terbit (Opsional)")" />
                            <x-text-input id="publish_year" class="block mt-1 w-full" type="number" name="publish_year" :value="old("publish_year")" min="1900" max="{{ date("Y") }}" />
                            <x-input-error :messages="$errors->get("publish_year")" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div class="mt-4">
                            <x-input-label for="category" :value="__("Kategori")" />
                            <x-text-input id="category" class="block mt-1 w-full" type="text" name="category" :value="old("category")" required />
                            <x-input-error :messages="$errors->get("category")" class="mt-2" />
                        </div>

                        <!-- Stock -->
                        <div class="mt-4">
                            <x-input-label for="stock" :value="__("Stok")" />
                            <x-text-input id="stock" class="block mt-1 w-full" type="number" name="stock" :value="old("stock")" required min="0" />
                            <x-input-error :messages="$errors->get("stock")" class="mt-2" />
                        </div>

                        <!-- Cover Image -->
                        <div class="mt-4">
                            <x-input-label for="cover_image" :value="__("Gambar Cover (Opsional)")" />
                            <input id="cover_image" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" type="file" name="cover_image" accept="image/*" />
                            <x-input-error :messages="$errors->get("cover_image")" class="mt-2" />
                        </div>

                        <!-- PDF File -->
                        <div class="mt-4">
                            <x-input-label for="pdf_file" :value="__("File PDF (Opsional, Max 25MB)")" />
                            <input id="pdf_file" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" type="file" name="pdf_file" accept="application/pdf" />
                            <x-input-error :messages="$errors->get("pdf_file")" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __("Tambah Buku") }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


