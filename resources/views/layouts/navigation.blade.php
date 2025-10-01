<nav x-data="{ open: false }" class="bg-gradient-to-r from-purple-800 to-indigo-700 shadow-lg">
    <!-- Main Navigation Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Side -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('dashboard') }}" class="text-white font-bold text-xl flex items-center">
                        <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Library
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-purple-700' : '' }}">
                        {{ __('Dashboard') }}
                    </a>
                    
                    @auth
                        @if(Auth::user()->isAdmin())
                            <!-- Admin Navigation Links -->
                            @foreach([
                                'admin.books.index' => 'Books',
                                'admin.borrowings.index' => 'Borrowings',
                                'admin.users.index' => 'Users',
                                'admin.notifications.index' => 'Notifications'
                            ] as $route => $label)
                                <a href="{{ route($route) }}" class="text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs($route.'*') ? 'bg-purple-700' : '' }}">
                                    {{ __($label) }}
                                </a>
                            @endforeach
                        @else
                            <!-- Student Navigation Links -->
                            @foreach([
                                'student.dashboard' => 'Available Books',
                                'student.borrowings.history' => 'My Borrowings'
                            ] as $route => $label)
                                <a href="{{ route($route) }}" class="text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs($route) ? 'bg-purple-700' : '' }}">
                                    {{ __($label) }}
                                </a>
                            @endforeach
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            @auth
                <!-- User Menu -->
                <div class="hidden sm:flex sm:items-center">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-white hover:bg-purple-700 px-3 py-2 rounded-md">
                            <img class="h-8 w-8 rounded-full object-cover border-2 border-white" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="{{ Auth::user()->name }}">
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ __('Profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <!-- Guest Menu -->
                <div class="hidden sm:flex sm:items-center space-x-2">
                    <a href="{{ route('login') }}" class="text-white hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="text-white hover:bg-purple-700 px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('Register') }}
                    </a>
                </div>
            @endauth

            <!-- Mobile Menu Button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="text-gray-100 hover:bg-purple-700 p-2 rounded-md">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            @auth
                <a href="{{ route('dashboard') }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('dashboard') ? 'bg-purple-700' : '' }}">
                    {{ __('Dashboard') }}
                </a>

                @if(Auth::user()->isAdmin())
                    <!-- Mobile Admin Links -->
                    @foreach([
                        'admin.books.index' => 'Books',
                        'admin.borrowings.index' => 'Borrowings',
                        'admin.users.index' => 'Users',
                        'admin.notifications.index' => 'Notifications'
                    ] as $route => $label)
                        <a href="{{ route($route) }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs($route.'*') ? 'bg-purple-700' : '' }}">
                            {{ __($label) }}
                        </a>
                    @endforeach
                @else
                    <!-- Mobile Student Links -->
                    @foreach([
                        'student.dashboard' => 'Available Books',
                        'student.borrowings.history' => 'My Borrowings'
                    ] as $route => $label)
                        <a href="{{ route($route) }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs($route) ? 'bg-purple-700' : '' }}">
                            {{ __($label) }}
                        </a>
                    @endforeach
                @endif

                <!-- Mobile User Profile Section -->
                <div class="pt-4 pb-3 border-t border-purple-700">
                    <div class="px-4 flex items-center">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full object-cover border-2 border-white" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" alt="{{ Auth::user()->name }}">
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-white">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium text-purple-200">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        <a href="{{ route('profile.edit') }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium">
                            {{ __('Profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <!-- Mobile Guest Menu -->
                <div class="space-y-1">
                    <a href="{{ route('login') }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}" class="block text-gray-100 hover:bg-purple-700 px-3 py-2 rounded-md text-base font-medium">
                        {{ __('Register') }}
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>


