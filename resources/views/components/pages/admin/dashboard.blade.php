<?php

use Livewire\Component;

new class extends Component
{
    public function render()
    {
        return view('components.pages.admin.dashboard')->layout('layouts.app',["title" => "Dashboard"]);
    }
};
?>

<div>
    @session('successMessage')
    <div class="bg-green-100 border border-green-400 text-green-700 px-2 py-3 rounded relative mb-4 flex justify-between items-center"
        role="alert" x-data="{ show: true }" x-show="show">
        <span class="block sm:inline">{{ session('successMessage') }}</span>
        <button class="text-green-500 hover:text-green-700 cursor-pointer" x-on:click="show=false">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </button>
    </div>
    @endsession
    @session('errorMessage')
    <div class="bg-red-100 border border-red-400 text-red-700 px-2 py-3 rounded relative mb-4 flex justify-between items-center"
        role="alert" x-data="{ show: true }" x-show="show">
        <span class="block sm:inline">{{ session('errorMessage') }}</span>
        <button class="text-red-500 hover:text-red-700 cursor-pointer" x-on:click="show=false">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </button>
    </div>
    @endsession
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <p class="text-gray-600">This is the Dashboard page.</p>
</div>
