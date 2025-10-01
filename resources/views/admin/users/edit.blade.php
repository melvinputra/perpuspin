<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Edit Pengguna") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route("admin.users.update", $user) }}">
                        @csrf
                        @method("PUT")

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__("Nama")" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old("name", $user->name)" required autofocus />
                            <x-input-error :messages="$errors->get("name")" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div class="mt-4">
                            <x-input-label for="email" :value="__("Email")" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old("email", $user->email)" required />
                            <x-input-error :messages="$errors->get("email")" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mt-4">
                            <x-input-label for="password" :value="__("Password (Biarkan kosong jika tidak ingin mengubah)")" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get("password")" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div class="mt-4">
                            <x-input-label for="password_confirmation" :value="__("Konfirmasi Password")" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get("password_confirmation")" class="mt-2" />
                        </div>

                        <!-- Role -->
                        <div class="mt-4">
                            <x-input-label for="role" :value="__("Role")" />
                            <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="siswa" {{ old("role", $user->role) === "siswa" ? "selected" : "" }}>Siswa</option>
                                <option value="admin" {{ old("role", $user->role) === "admin" ? "selected" : "" }}>Admin</option>
                            </select>
                            <x-input-error :messages="$errors->get("role")" class="mt-2" />
                        </div>

                        <!-- NIS (Optional for Siswa) -->
                        <div class="mt-4">
                            <x-input-label for="nis" :value="__("NIS (Nomor Induk Siswa) - Opsional")" />
                            <x-text-input id="nis" class="block mt-1 w-full" type="text" name="nis" :value="old("nis", $user->nis)" />
                            <x-input-error :messages="$errors->get("nis")" class="mt-2" />
                        </div>

                        <!-- Kelas (Optional for Siswa) -->
                        <div class="mt-4">
                            <x-input-label for="kelas" :value="__("Kelas (Opsional)")" />
                            <x-text-input id="kelas" class="block mt-1 w-full" type="text" name="kelas" :value="old("kelas", $user->kelas)" />
                            <x-input-error :messages="$errors->get("kelas")" class="mt-2" />
                        </div>

                         <!-- Poin (Optional) -->
                        <div class="mt-4">
                            <x-input-label for="poin" :value="__("Poin (Opsional)")" />
                            <x-text-input id="poin" class="block mt-1 w-full" type="number" name="poin" :value="old("poin", $user->poin)" min="0" />
                            <x-input-error :messages="$errors->get("poin")" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __("Update Pengguna") }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


