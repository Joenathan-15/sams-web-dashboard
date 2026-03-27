<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public $chief;

    public $username;
    public $name;
    public $role;

    protected function rules(){
        return[
            'username' => 'required|unique:users,username',
            'name' => 'required',
            'role' => 'required|in:chief,assistant chief A,assistant chief B'
        ];
    }

    protected function messages(){
        return[
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'name.required' => 'Nama wajib diisi',
            'role.required' => 'Role wajib diisi',
            'role.in' => 'Role harus salah satu dari chief, assistant chief A, atau assistant chief B'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount()
    {
        $this->fetchChief();
    }

    public function fetchChief()
    {
        $this->chief = User::where('role', 'chief')->orWhere('role', 'assistant chief A')->orWhere('role', 'assistant chief B')->get();
    }

    public function render()
    {
        return view('components.pages.admin.account.chief')->layout('layouts.app', ['title' => 'Account - Chief']);
    }

    public function saveChief()
    {
        $this->validate();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->name = $this->name;
            $user->role = $this->role;
            $user->password = bcrypt('password'); // Set password default, bisa diubah nanti
            $user->save();
            $this->reset(['username', 'name', 'role']);
        } catch (\Throwable $th) {
            $this->addError('username', 'Gagal menyimpan pengguna');
        }
        $this->fetchChief();
    }

    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
        } catch (\Throwable $th) {
            session()->flash('errorMessage', 'Gagal menghapus pengguna');
            $this->redirect(route('dashboard'),navigate: true);
        }
        $this->fetchChief();
    }
};
?>
<div class="flex justify-between gap-5 p-10 items-start">
    <div class="bg-white p-5 w-full">
        <div x-data="{showAddModal: false}" class="flex justify-between">
            <h1 class="text-2xl font-medium">Chief</h1>
            @if (Auth::user()->role == "chief" || Auth::user()->role == "assistant chief A")

            <button class="btn btn-primary" x-on:click="showAddModal = true">Tambah</button>
            <!-- Modal -->
            <div x-show="showAddModal" class="modal modal-open">
                <div class="modal-box">
                    <h3 class="font-bold text-lg">Tambah Chief</h3>
                    <form wire:submit.prevent="saveChief" class="flex flex-col gap-5 mt-5">
                        <div class="grid">
                            <label for="username">Username</label>
                            <input wire:model.live.blur='username' type="text" placeholder="Username"
                                class="input input-bordered w-full" />
                            @if ($errors->has("username"))
                            <span class="text-error text-sm">{{ $errors->first("username") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="name">Nama</label>
                            <input wire:model.live.blur='name' id="name" type="text" placeholder="Nama"
                                class="input input-bordered w-full" />
                            @if ($errors->has("name"))
                            <span class="text-error text-sm">{{ $errors->first("name") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="selectRole">Pilih Role</label>
                            <select wire:model.live.blur='role' id="selectRole" class="select select-bordered w-full">
                                <option selected>Role</option>
                                <option value="chief">Chief</option>
                                <option value="assistant chief A">Assistant Chief A</option>
                                <option value="assistant chief B">Assistant Chief B</option>
                            </select>
                            @if ($errors->has("role"))
                            <span class="text-error text-sm">{{ $errors->first("role") }}</span>
                            @endif
                        </div>
                        <div class="modal-action">
                            <button type="button" class="btn btn-secondary"
                                x-on:click="showAddModal = false">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
        <div class="divider"></div>
        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Role</th>
                        @if(Auth::user()->role == "chief" || Auth::user()->role == "assistant chief A")
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @if($this->chief->isEmpty())
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada data chief</td>
                    </tr>
                    @else
                    @foreach($this->chief as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ ucFirst($user->role) }}</td>
                        @if (Auth::user()->role == "chief" || Auth::user()->role == "assistant chief A")
                        <td>
                            <button x-on:click="$wire.deleteUser({{ $user->id }})"
                                class="btn btn-sm btn-error text-white"><svg wire:loading.class='hidden'
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span wire:loading class="loading loading-spinner"></span>
                            </button>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <img class="max-w-1/3" src="{{asset('assets/Team spirit-pana.svg')}}" alt="">
</div>
