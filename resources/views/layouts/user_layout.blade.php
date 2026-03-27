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
            <img src="{{asset('assets/logo.png')}}" alt="SAMS Icon"
                class="rounded-full object-fill max-w-16 max-h-16 p-2">
            <h1 class="font-semibold text-xl text-gray-800">SAMS</h1>
        </div>

        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false"
                class="block focus:outline-none rounded-full transition-transform hover:scale-105 cursor-pointer">
                <img src="{{asset('assets/profile.png')}}" alt="Profile"
                    class="rounded-full object-fill max-w-16 max-h-16 p-2">
            </button>

            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50"
                style="display: none;">

                <div class="px-4 py-3 border-b border-gray-100 text-sm">
                    <p class="text-gray-500">Masuk Sebagai</p>
                    <p class="font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                </div>

                <a wire:navigate href="{{ route('account') }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors">
                    Pengaturan
                </a>

                <form method="POST" action="{{ route('logout') }}">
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

                <a wire:navigate href="{{ route('user.dashboard') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('user/dashboard'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('user/dashboard')
                    ])>
                    <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a wire:navigate href="{{ route('user.stash') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('user/stash'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('user/stash')
                    ])>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span>Stash</span>
                </a>

                <a wire:navigate href="{{ route('user.attandance') }}"
                    @class([ 'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors'
                    , 'bg-rose-500 text-white link-active'=> request()->is('user/attandance'),
                    'text-gray-300 hover:bg-gray-800 hover:text-white' => !request()->is('user/attandance')
                    ])>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>

                    <span>Attendance</span>
                </a>

                <a wire:navigate href="{{ url('admin/permits') }}"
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

                <a wire:navigate href="{{ url('admin/resignation') }}"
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
