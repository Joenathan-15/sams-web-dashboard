<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title . " | " .config('app.name') }}</title>
    <link rel="icon" href="{{asset('assets/logo.png')}}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="m-0 p-0 h-screen flex flex-col overflow-hidden bg-gray-100 font-sans">

    <header class="h-20 shrink-0 flex items-center justify-between px-5 bg-white shadow-sm z-10">
        <div class="flex items-center">
            <img src="{{asset('assets/logo.png')}}" alt="SAMS Icon" class="rounded-full object-fill max-w-16 max-h-16 p-2">
            <h1 class="font-semibold text-xl text-gray-800">SAMS</h1>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <!-- Trigger Button -->
            <button @click="open = !open" @click.outside="open = false"
                class="block focus:outline-none rounded-full transition-transform hover:scale-105 cursor-pointer">
                <img src="{{asset('assets/profile.png')}}"
                    alt="Profile" class="rounded-full object-fill max-w-16 max-h-16 p-2">
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50"
                style="display: none;">

                <!-- Optional: User Info Header -->
                <div class="px-4 py-3 border-b border-gray-100 text-sm">
                    <p class="text-gray-500">Masuk Sebagai</p>
                    <p class="font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                </div>

                <!-- Settings Link -->
                <a wire:navigate href="{{ route('account') }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                    Pengaturan
                </a>

                <!-- Sign Out Form -->
                <form method="POST" action="{{ url('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>
    <div class="flex-1 flex overflow-hidden">

        <aside class="w-64 bg-gray-900 flex flex-col overflow-y-auto shrink-0">
            <nav class="flex flex-col gap-1.5 px-3 py-6 w-full text-sm font-medium">

                <a wire:navigate href="{{ url('admin/dashboard') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/dashboard'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/dashboard')
                    ])>
                    <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a wire:navigate href="{{ url('admin/grades') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/grades*'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/grades*')
                    ])>
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2">
                        </path>
                    </svg>
                    <span>Grades</span>
                </a>

                <div x-data="{ open: {{ request()->is('admin/account/*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        @class([ 'w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-colors group cursor-pointer'
                        , 'bg-gray-800 text-white link-active'=> request()->is('admin/account/*'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/account/*')
                        ])>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                            <span>Account</span>
                        </div>
                        <svg :class="{'rotate-90': open}"
                            class="w-4 h-4 opacity-50 group-hover:opacity-100 transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-transition class="pl-11 pr-3 py-1 mt-1 space-y-1" style="display: none;">
                        <a wire:navigate href="{{ url('admin/account/chief') }}"
                            @class([ 'block px-3 py-2 text-sm rounded-lg transition-colors' , 'text-white bg-gray-800'=>
                            request()->is('admin/account/chief'),
                            'text-gray-400 hover:text-white hover:bg-gray-800' => !request()->is('admin/account/chief')
                            ])>Chief</a>
                        <a wire:navigate href="{{ url('admin/account/employee') }}"
                            @class([ 'block px-3 py-2 text-sm rounded-lg transition-colors' , 'text-white bg-gray-800'=>
                            request()->is('admin/account/employee'),
                            'text-gray-400 hover:text-white hover:bg-gray-800' =>
                            !request()->is('admin/account/employee')
                            ])>Employee</a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->is('admin/stash/*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        @class([ 'w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-colors group cursor-pointer'
                        , 'bg-gray-800 text-white link-active'=> request()->is('admin/stash/*'),
                        'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/stash/*')
                        ])>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                </path>
                            </svg>
                            <span>Stash</span>
                        </div>
                        <svg :class="{'rotate-90': open}"
                            class="w-4 h-4 opacity-50 group-hover:opacity-100 transition-transform duration-200"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-transition class="pl-11 pr-3 py-1 mt-1 space-y-1" style="display: none;">
                        <a wire:navigate href="{{ url('admin/stash/deposit') }}"
                            @class([ 'block px-3 py-2 text-sm rounded-lg transition-colors' , 'text-white bg-gray-800'=>
                            request()->is('admin/stash/deposit'),
                            'text-gray-400 hover:text-white hover:bg-gray-800' => !request()->is('admin/stash/deposit')
                            ])>Deposit</a>
                        <a wire:navigate href="{{ url('admin/stash/withdraw') }}"
                            @class([ 'block px-3 py-2 text-sm rounded-lg transition-colors' , 'text-white bg-gray-800'=>
                            request()->is('admin/stash/withdraw'),
                            'text-gray-400 hover:text-white hover:bg-gray-800' =>
                            !request()->is('admin/stash/withdraw')
                            ])>Withdraw</a>
                    </div>
                </div>

                <a href="{{ route('salary') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/salary*'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/salary*')
                    ])>
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span>Salary</span>
                </a>

                <a href="{{ url('admin/document-report') }}"
                    @class([ 'flex items-center justify-between px-3 py-2.5 rounded-lg transition-colors group'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/document-report*'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/document-report*')
                    ])>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span>Document Report</span>
                    </div>
                </a>

                <a href="{{ url('admin/permits') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/permits*'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/permits*')
                    ])>
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    <span>Permits</span>
                </a>

                <a href="{{ url('admin/resignation') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('admin/resignation*'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('admin/resignation*')
                    ])>
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span>Resignation</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto p-5">
            {{ $slot }}
        </main>

    </div>
    @livewireScripts
</body>

</html>
