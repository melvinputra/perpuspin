<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __("Notifikasi Admin") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Notifikasi</h3>
                        <form action="{{ route("admin.notifications.markAllAsRead") }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Tandai Semua Dibaca</button>
                        </form>
                    </div>

                    @if (session("success"))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session("success") }}</span>
                        </div>
                    @endif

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
                                    <div class="mt-3 flex space-x-2">
                                        @if (!$notification->is_read)
                                            <form action="{{ route("admin.notifications.markAsRead", $notification) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-blue-600 hover:text-blue-900 text-sm">Tandai Dibaca</button>
                                            </form>
                                        @endif
                                        <form action="{{ route("admin.notifications.destroy", $notification) }}" method="POST" onsubmit="return confirm("Are you sure you want to delete this notification?");">
                                            @csrf
                                            @method("DELETE")
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-600">Tidak ada notifikasi.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


