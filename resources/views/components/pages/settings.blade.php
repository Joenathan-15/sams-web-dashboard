<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $username;
    public $name;
    public $oldPassword;
    public $newPassword;

    protected function rules(){
        return [
            'username' => 'required|string|max:255|unique:users,username,'.Auth::id(),
            'name' => 'required|string|max:255',
            'oldPassword' => 'required_with:newPassword|string',
            'newPassword' => 'nullable|string',
        ];
    }

    protected function messages(){
        return [
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'name.required' => 'Nama wajib diisi',
            'oldPassword.required_with' => 'Password lama wajib diisi saat mengubah password',
        ];
    }

    public function mount()
    {
        $user = Auth::user();
        if ($user) {
            $this->username = $user->username;
            $this->name = $user->name;
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function saveProfile()
    {
        $user = Auth::user();
        try{
            DB::beginTransaction();
            $user->username = $this->username;
            $user->name = $this->name;
            $user->save();
            DB::commit();
            session()->flash('successMessage', 'Profil berhasil diperbarui.');
            $this->redirect(route('dashboard'), navigate: true);
        }catch(\Exception $e){
            DB::rollBack();
        }
    }

    public function updatePassword()
    {
        $user = Auth::user();
        if (!Hash::check($this->oldPassword, $user->password)) {
            $this->addError('oldPassword', 'Password lama tidak sesuai');
            return;
        }

        try{
            DB::beginTransaction();
            $user->password = Hash::make($this->newPassword);
            $user->save();
            DB::commit();
            session()->flash('successMessage', 'Password berhasil diperbarui.');
            $this->redirect(route('dashboard'), navigate: true);
        }catch(\Exception $e){
            DB::rollBack();
        }
    }

    public function render()
    {
        return view('components.pages.settings')->layout('layouts.app', ['title' => 'Akun Saya']);
    }
};
?>

<div>
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold mb-4 text-gray-800 p-2">Pengaturan Akun</h1>
    </div>
    <div x-data="{ activeTab: 'account' }"
        class="bg-white w-full rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-6">

        <div class="flex flex-col gap-4 w-1/6">

            <button x-on:click="activeTab = 'account'"
                :class="activeTab === 'account' ? 'bg-rose-500 text-white shadow-sm hover:bg-rose-600' : 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-100'"
                class="flex items-center justify-start gap-2 transition-colors rounded-xl px-4 py-3 font-semibold cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
                    <path fill-rule="evenodd"
                        d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                        clip-rule="evenodd" />
                </svg>
                Akun
            </button>

            <button x-on:click="activeTab = 'password'"
                :class="activeTab === 'password' ? 'bg-rose-500 text-white shadow-sm hover:bg-rose-600' : 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-100'"
                class="flex items-center justify-start gap-2 transition-colors rounded-xl px-4 py-3 font-semibold cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd"
                        d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z"
                        clip-rule="evenodd" />
                </svg>
                Password
            </button>
        </div>

        <div class="w-2/6">
            <form wire:submit="saveProfile" x-show="activeTab === 'account'" x-cloak class="grid gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input wire:model.live.blur="username" type="text" id="username" placeholder="Username"
                        class="border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                    @if ($errors->has('username'))
                    <sub class="text-red-500 text-xs">{{ $errors->first('username') }}</sub>
                    @endif
                </div>
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input wire:model.live.blur="name" type="text" id="name" placeholder="Nama"
                        class="border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                    @if ($errors->has('name'))
                    <sub class="text-red-500 text-xs">{{ $errors->first('name') }}</sub>
                    @endif
                </div>

                <button type="submit" wire:target="saveProfile" wire:loading.attr="disabled"
                    wire:loading.class="opacity-50 cursor-not-allowed"
                    class="bg-green-500 text-white hover:bg-green-600 transition-colors rounded-lg py-2 px-4 font-semibold w-full mt-2 cursor-pointer flex justify-center items-center gap-2">
                    <span wire:loading.remove wire:target="saveProfile">Simpan</span>
                    <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                </button>
            </form>

            <form wire:submit='updatePassword' x-show="activeTab === 'password'" x-cloak class="grid gap-6">
                <div>
                    <label for="oldPassword" class="block text-sm font-medium text-gray-700 mb-1">Password lama</label>
                    <input wire:model.live.blur="oldPassword" type="password" id="oldPassword"
                        placeholder="Password lama"
                        class="border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                    @if ($errors->has('oldPassword'))
                    <sub class="text-red-500 text-xs">{{ $errors->first('oldPassword') }}</sub>
                    @endif
                </div>
                <div>
                    <label for="newPassword" class="block text-sm font-medium text-gray-700 mb-1">Password baru</label>
                    <input wire:model.live.blur="newPassword" type="password" id="newPassword"
                        placeholder="Password baru"
                        class="border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                    @if ($errors->has('newPassword'))
                    <sub class="text-red-500 text-xs">{{ $errors->first('newPassword') }}</sub>
                    @endif
                </div>

                <button type="submit" wire:target="updatePassword" wire:loading.attr="disabled"
                    wire:loading.class="opacity-50 cursor-not-allowed"
                    class="bg-green-500 text-white hover:bg-green-600 transition-colors rounded-lg py-2 px-4 font-semibold w-full mt-2 cursor-pointer flex justify-center items-center gap-2">
                    <span wire:loading.remove wire:target="updatePassword">Simpan</span>
                    <span wire:loading wire:target="updatePassword">Menyimpan...</span>
                </button>
            </form>

        </div>

        <div class="w-3/6 flex justify-center items-center">
            <img src="{{ asset('assets/secure_setting.svg') }}" alt="Profile" class="object-fill w-1/2 p-2">
        </div>

    </div>
</div>
