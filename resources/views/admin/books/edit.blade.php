<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Edit Buku") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Judul Buku')" />
                            <x-text-input id="title" class="block mt-1 w-full bg-white" type="text" name="title" :value="old('title', $book->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Author -->
                        <div>
                            <x-input-label for="author" :value="__('Penulis')" />
                            <x-text-input id="author" class="block mt-1 w-full bg-white" type="text" name="author" :value="old('author', $book->author)" required />
                            <x-input-error :messages="$errors->get('author')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <textarea id="description" 
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm bg-white" 
                                name="description" 
                                rows="5"
                                required>{{ old('description', $book->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- ISBN -->
                        <div>
                            <x-input-label for="isbn" :value="__('ISBN (Opsional)')" />
                            <x-text-input id="isbn" class="block mt-1 w-full bg-white" type="text" name="isbn" :value="old('isbn', $book->isbn)" />
                            <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
                        </div>

                        <!-- Publisher -->
                        <div>
                            <x-input-label for="publisher" :value="__('Penerbit (Opsional)')" />
                            <x-text-input id="publisher" class="block mt-1 w-full bg-white" type="text" name="publisher" :value="old('publisher', $book->publisher)" />
                            <x-input-error :messages="$errors->get('publisher')" class="mt-2" />
                        </div>

                        <!-- Publish Year -->
                        <div>
                            <x-input-label for="publish_year" :value="__('Tahun Terbit (Opsional)')" />
                            <x-text-input id="publish_year" class="block mt-1 w-full bg-white" type="number" name="publish_year" :value="old('publish_year', $book->publish_year)" min="1900" max="{{ date('Y') }}" />
                            <x-input-error :messages="$errors->get('publish_year')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div>
                            <x-input-label for="category" :value="__('Kategori')" />
                            <select id="category" name="category" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm bg-white" required>
                                <option value="">Pilih Kategori</option>
                                @foreach(['Novel', 'Sejarah', 'Pelajaran', 'Sains', 'Bahasa', 'Teknologi', 'Agama', 'Lainnya'] as $category)
                                    <option value="{{ $category }}" {{ (old('category', $book->category) == $category) ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <!-- Stock -->
                        <div>
                            <x-input-label for="stock" :value="__('Stok')" />
                            <x-text-input id="stock" class="block mt-1 w-full bg-white" type="number" name="stock" :value="old('stock', $book->stock)" required min="0" />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>

                        <!-- Cover Image -->
                        <div>
                            <x-input-label for="cover_image" :value="__('Gambar Cover (Opsional)')" />
                            @if ($book->cover_image)
                                <div class="mt-2 mb-2">
                                    <img src="{{ $book->getCoverImageUrl() }}" alt="Current Cover" class="w-32 h-32 object-cover rounded-md">
                                </div>
                            @endif
                            <input id="cover_image" type="file" name="cover_image" accept="image/*"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-2" />
                            <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
                        </div>

                        <!-- PDF File -->
                        <div>
                            <x-input-label for="pdf_file" :value="__('File PDF (Opsional, Max 25MB)')" />
                            @if ($book->pdf_file)
                                <div class="mt-2 mb-2">
                                    <p class="text-sm text-gray-600">File saat ini: 
                                        <a href="{{ $book->getPdfUrl() }}" target="_blank" class="text-blue-600 hover:underline">
                                            {{ basename($book->pdf_file) }}
                                        </a>
                                    </p>
                                </div>
                            @endif
                            <input id="pdf_file" type="file" name="pdf_file" accept="application/pdf"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-white p-2" />
                            <x-input-error :messages="$errors->get('pdf_file')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('admin.books.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Buku') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


