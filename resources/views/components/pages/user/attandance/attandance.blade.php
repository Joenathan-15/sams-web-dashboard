<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use Livewire\without;
use App\Models\WeeklyAttandance;
use Carbon\Carbon;

new class extends Component
{
    use WithPagination, WithoutUrlPagination;

    public function render()
    {
        $weeklyAttandance = WeeklyAttandance::where('user_id', auth()->id())->latest()->paginate(4);
        return view('components.pages.user.attandance.attandance',[
            "weeklyAttandance" => $weeklyAttandance
        ])->layout('layouts.user_layout', ['title' => 'Attandance']);
    }

    public function newWorkWeek()
    {
        $userId = auth()->id();
        $today = Carbon::now()->format('Y-m-d');

        $existingWeek = WeeklyAttandance::where('user_id', $userId)
            ->where('week_start', '<=', $today)
            ->where('week_end', '>=', $today)
            ->exists();

        if ($existingWeek) {
            session()->flash('errorMessage', 'You already have an active work week!');
            return;
        }

        $weeklyAttandance = new WeeklyAttandance();
        $weeklyAttandance->user_id = $userId;
        $weeklyAttandance->week_start = $today;
        $weeklyAttandance->week_end = Carbon::now()->addDays(6)->format('Y-m-d');
        $weeklyAttandance->save();

        session()->flash('successMessage', 'Work week created successfully!');
    }
};
?>

<div>
    @session('successMessage')
    <div wire:key="alert-{{ uniqid() }}"
        class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 flex justify-between items-center z-50"
        role="alert" x-data="{ show: true }" x-show="show" x-transition>

        <span class="block sm:inline">{{ session('successMessage') }}</span>

        <button type="button" class="text-green-500 hover:text-green-700 cursor-pointer" x-on:click="show = false">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </button>
    </div>
    @endsession
    @session('errorMessage')
    <div wire:key="alert-{{ uniqid() }}"
        class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 flex justify-between items-center z-50"
        role="alert" x-data="{ show: true }" x-show="show" x-transition>

        <span class="block sm:inline">{{ session('errorMessage') }}</span>

        <button type="button" class="text-red-500 hover:text-red-700 cursor-pointer" x-on:click="show = false">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </button>
    </div>
    @endsession

    <div class="flex justify-between items-start mb-6">
        <div class="w-1/2 p-5">
            <div class="mb-5">
                <h2 class="text-3xl font-semibold text-gray-800 mb-5">Attendance</h2>
                <button wire:loading.target="newWorkWeek" wire:loading.attr="disabled" wire:click="newWorkWeek"
                    class="btn btn-primary w-full text-white py-2 px-4 rounded cursor-pointer">
                    <p wire:loading.class='hidden'>New Work Week</p>
                    <p wire:loading class="loading loading-spinner loading-sm"></p>
                </button>
            </div>
            @foreach ($weeklyAttandance as $item)
            <div class="bg-white shadow rounded p-4 mb-4">
                <h3 class="text-xl font-semibold text-gray-700 mb-2">{{
                    Carbon::parse($item->week_start)->locale("id")->translatedFormat('d F Y') }} - {{
                    Carbon::parse($item->week_end)->locale("id")->translatedFormat('d F Y') }}</h3>
                <div class="badge badge-soft badge-warning flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Belum Gajian
                </div>
                <a wire:navigate href="/user/attandance/{{$item->id}}"
                    class="flex w-fit items-center mt-5 text-blue-500 font-semibold cursor-pointer select-none hover:underline">
                    Tabel Kehadiran
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 ml-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </a>
            </div>
            @endforeach
            {{ $weeklyAttandance->links() }}
        </div>
        <img src="{{asset('assets/Calendar-rafiki.svg')}}" alt="Calendar Illustration" class="w-1/3">
    </div>
</div>
