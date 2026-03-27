<?php

use Livewire\Component;
use App\Models\Employee;
use App\Models\Grade;
use App\Models\User;

new class extends Component
{
    public $employees;
    public $status = 'active';
    public $queryName = '';
    public $grades;

    public $name;
    public $badgeNumber;
    public $username;
    public $password;
    public $confirmPassword;
    public $gradeid;

    protected function rules(){
        return[
            'name' => 'required',
            'badgeNumber' => 'nullable',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|',
            'confirmPassword' => 'required|same:password',
            'gradeid' => 'required|exists:grades,id'
        ];
    }

    protected function messages(){
        return[
            'name.required' => 'Nama wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'confirmPassword.required' => 'Konfirmasi password wajib diisi',
            'confirmPassword.same' => 'Konfirmasi password tidak cocok',
            'gradeid.required' => 'Grade wajib diisi',
            'gradeid.exists' => 'Grade tidak valid'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function fetchEmployees()
    {
    $this->employees = Employee::with(['user', 'grade', 'createdBy'])->where('status', $this->status)->when($this->queryName, function ($query) {
            $query->whereHas('user', function ($subQuery) {
                $subQuery->where('name', 'like', '%' . $this->queryName . '%');
            });
        })
        ->get();
    }


    public function fetchGrades()
    {
        $this->grades = Grade::all();
    }

     public function mount()
    {
        $this->fetchEmployees();
        $this->fetchGrades();
    }

    public function render()
    {
        return view('components.pages.admin.account.employee')->layout('layouts.app', ['title' => 'Account - Employee']);
    }

    public function saveEmployee()
    {
        $this->validate();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->name = $this->name;
            $user->password = bcrypt($this->password);
            $user->save();


            $employee = new Employee();
            $employee->badge_number = $this->badgeNumber;
            $employee->grade_id = $this->gradeid;
            $employee->status = 'active';
            $employee->user_id = $user->id;
            $employee->created_by = auth()->user()->id;
            $employee->save();
            $this->reset(['name', 'badgeNumber', 'username', 'password', 'confirmPassword', 'gradeid']);
            $this->fetchEmployees();
        } catch (\Exception $e) {
            dd($e->getMessage());
            $this->addError('name', 'Terjadi kesalahan saat menyimpan data');
        }
    }
};
?>
<div class="flex justify-between gap-5 p-10 items-start">
    <div class="bg-white p-5 w-full">
        <div x-data="{showAddModal: false}" class="flex justify-between">
            <h1 class="text-2xl font-medium">Employee</h1>
            <button class="btn btn-primary" x-on:click="showAddModal = true">Tambah</button>
            <!-- Modal -->
            <div x-show="showAddModal" class="modal modal-open">
                <div class="modal-box">
                    <h3 class="font-bold text-lg">Tambah Pengguna</h3>
                    <form wire:submit.prevent="saveEmployee" class="flex flex-col gap-5 mt-5">
                        <div class="grid">
                            <label for="name">Nama</label>
                            <input wire:model.live.blur='name' id="name" type="text" placeholder="Nama"
                                class="input input-bordered w-full" />
                            @if ($errors->has("name"))
                            <span class="text-error text-sm">{{ $errors->first("name") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="badgeNumber">Nomor Badge</label>
                            <input wire:model.live.blur='badgeNumber' id="badgeNumber" type="text"
                                placeholder="Nomor Badge" class="input input-bordered w-full" />
                            @if ($errors->has("badgeNumber"))
                            <span class="text-error text-sm">{{ $errors->first("badgeNumber") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="username">Username</label>
                            <input wire:model.live.blur='username' id="username" type="text" placeholder="Username"
                                class="input input-bordered w-full" />
                            @if ($errors->has("username"))
                            <span class="text-error text-sm">{{ $errors->first("username") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="password">Password</label>
                            <input autocomplete wire:model.live.blur='password' id="password" type="password"
                                placeholder="Password" class="input input-bordered w-full" />
                            @if ($errors->has("password"))
                            <span class="text-error text-sm">{{ $errors->first("password") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="confirmPassword">Konfirmasi Password</label>
                            <input autocomplete wire:model.live.blur='confirmPassword' id="confirmPassword"
                                type="password" placeholder="Konfirmasi Password" class="input input-bordered w-full" />
                            @if ($errors->has("confirmPassword"))
                            <span class="text-error text-sm">{{ $errors->first("confirmPassword") }}</span>
                            @endif
                        </div>
                        <div class="grid">
                            <label for="selectGrade">Grade</label>
                            <select wire:model.live.blur='gradeid' id="selectGrade"
                                class="select select-bordered w-full">
                                <option selected>Pilih Grade</option>
                                @foreach($this->grades as $grade)
                                <option value="{{ $grade->id }}">{{ ucFirst($grade->name) }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has("gradeid"))
                            <span class="text-error text-sm">{{ $errors->first("gradeid") }}</span>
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
        </div>
        <div class="flex justify-between">
            <select x-on:change="$wire.fetchEmployees()" wire:model="status"
                class="select select-bordered w-full max-w-xs mt-5">
                <option value="active">Active Members</option>
                <option value="non-active">non-active Members</option>
            </select>
            <input type="text" wire:model="queryName" x-on:input.debounce.300ms="$wire.fetchEmployees()"
                placeholder="Masukan Nama" class="input input-bordered w-full max-w-xs mt-5" />
        </div>
        <div class="divider"></div>
        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Badge Number</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th>Terakhir Duty</th>
                        <th>Registered By</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody x-data="{showEditModal: false}">
                    @if($this->employees->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data employee</td>
                    </tr>
                    @else
                    @foreach($this->employees as $employee)
                    <tr>
                        <td>{{ $employee->user->username }}</td>
                        <td>{{ $employee->user->name }}</td>
                        <td>{{ $employee->badge_number }}</td>
                        <td>{{ ucFirst($employee->grade->name) }}</td>
                        <td>{{ ucFirst($employee->status) }}</td>
                        <td>{{ $employee->last_duty ?? "-" }}</td>
                        <td>{{ $employee->createdBy->username }}</td>
                        <td>
                            <a href="/admin/account/employee/{{ $employee->id }}/edit" wire:navigate
                                class="btn btn-sm btn-primary"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
