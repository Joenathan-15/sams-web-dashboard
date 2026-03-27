<?php

use Livewire\Component;
use App\Models\Employee;
use App\Models\Grade;
new class extends Component
{
    public $id;
    public $employee;
    public $grades;

    public $name;
    public $badgeNumber;
    public $username;
    public $gradeid;
    public $status;


    public function mount($id)
    {
        $this->employee = Employee::with('user','grade')->find($id);
        if($this->employee == null) {
            session()->flash('errorMessage', 'Employee tidak ditemukan.');
            return redirect()->route('dashboard');
        }
        $this->grades = Grade::all();
        $this->name = $this->employee->user->name;
        $this->badgeNumber = $this->employee->badge_number;
        $this->username = $this->employee->user->username;
        $this->gradeid = $this->employee->grade_id;
        $this->status = $this->employee->status;
    }

    public function render()
    {
        return view('components.pages.admin.account.employee-edit')->layout('layouts.app', ['title' => 'Edit Employee']);
    }

    public function updateEmployee()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'badgeNumber' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $this->employee->user_id,
            'gradeid' => 'required|exists:grades,id',
            'status' => 'required|in:active,non-active',
        ]);

        $this->employee->update([
            'badge_number' => $this->badgeNumber,
            'grade_id' => $this->gradeid,
            'status' => $this->status,
        ]);

        $this->employee->user()->update([
            'username' => $this->username,
            'name' => $this->name,
        ]);

        session()->flash('successMessage', 'Employee updated successfully.');
        return $this->redirect("/admin/account/employee",navigate:true);
    }
};
?>

<div class="flex justify-between items-start gap-5">
    <div class="bg-white shadow rounded p-5 w-2/3">
        <div class="grid gap-5">
            <h5 class="card-title">Edit Employee</h5>
            <form wire:submit.prevent="updateEmployee" class="grid gap-5">
                <div class="grid">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="input input-bordered w-full" id="name" wire:model="name" required>
                </div>
                <div class="grid">
                    <label for="badgeNumber" class="form-label">Badge Number</label>
                    <input type="text" class="input input-bordered w-full" id="badgeNumber" wire:model="badgeNumber"
                        required>
                </div>
                <div class="grid">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="input input-bordered w-full" id="username" wire:model="username" required>
                </div>
                <div class="grid">
                    <label for="gradeid" class="form-label">Grade</label>
                    <select class="input input-bordered w-full" id="gradeid" wire:model="gradeid" required>
                        <option value="">Pilih Grade</option>
                        @foreach($grades as $grade)
                        <option value="{{ $grade->id }}" {{ $grade->id == $this->gradeid ? 'selected' : '' }}>
                            {{ $grade->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid">
                    <label for="status" class="form-label">Status</label>
                    <select class="input input-bordered w-full" id="status" wire:model="status" required>
                        <option value="active" {{ $this->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="non-active" {{ $this->status == 'non-active' ? 'selected' : '' }}>non-active</option>
                    </select>
                </div>
                <div class="flex w-full justify-between gap-5">
                    <a wire:navigate href="{{ route('account.employee') }}" class="btn btn-secondary w-1/3">Kembali</a>
                    <button type="submit" class="btn btn-primary w-1/3">Save</button>
                </div>
            </form>
        </div>
    </div>
    <img src="{{asset('assets/edit_icon.svg')}}" alt="Edit Icons" class="w-1/3">
</div>
