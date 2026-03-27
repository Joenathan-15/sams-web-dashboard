<?php

use Livewire\Component;
use App\Models\Grade;
use App\Models\Employee;

new class extends Component
{
    public $grades;

    public $name;
    public $allowance;
    public $rate_per_hour;
    public $overtime_rate_per_hour;

    protected function rules(){
        return [
            'name' => 'required|string|max:255',
            'allowance' => 'required|numeric|min:0',
            'rate_per_hour' => 'required|numeric|min:0',
            'overtime_rate_per_hour' => 'required|numeric|min:0',
        ];
    }

    protected function messages(){
        return [
            'name.required' => 'Nama grade wajib diisi.',
            'name.string' => 'Nama grade harus berupa teks.',
            'name.max' => 'Nama grade tidak boleh lebih dari 255 karakter.',
            'allowance.required' => 'Tunjangan wajib diisi.',
            'allowance.numeric' => 'Tunjangan harus berupa angka.',
            'allowance.min' => 'Tunjangan tidak boleh negatif.',
            'rate_per_hour.required' => 'Tarif per jam wajib diisi.',
            'rate_per_hour.numeric' => 'Tarif per jam harus berupa angka.',
            'rate_per_hour.min' => 'Tarif per jam tidak boleh negatif.',
            'overtime_rate_per_hour.required' => 'Bonus overtime per jam wajib diisi.',
            'overtime_rate_per_hour.numeric' => 'Bonus overtime per jam harus berupa angka.',
            'overtime_rate_per_hour.min' => 'Bonus overtime per jam tidak boleh negatif.',
        ];
    }

    public function render()
    {
        return view('components.pages.admin.grades')->layout('layouts.app', ['title' => 'Grades']);
    }


    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function fetchGrades()
    {
        $this->grades = Grade::all();
        $employeeCounts = Employee::select('grade_id', DB::raw('count(*) as count'))->where('status', 'active')
            ->groupBy('grade_id')
            ->pluck('count', 'grade_id');
        foreach ($this->grades as $grade) {
            $grade->employee_count = $employeeCounts->get($grade->id) ?? 0;
        }
    }

    public function mount()
    {
        $this->fetchGrades();
    }


    public function storeGrade(){
        $this->validate();
        DB::beginTransaction();
        try {
        $grade = new Grade();
        $grade->name = $this->name;
        $grade->allowance = $this->allowance;
        $grade->rate_per_hour = $this->rate_per_hour;
        $grade->overtime_rate_per_hour = $this->overtime_rate_per_hour;
        $grade->save();
        $this->grades = Grade::all();

        // Reset form fields
        $this->reset(['name', 'allowance', 'rate_per_hour', 'overtime_rate_per_hour']);
        $this->fetchGrades();
        DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $this->addError('name', 'Terjadi kesalahan saat menyimpan grade: ' . $e->getMessage());
        }
    }
};
?>

<div class="bg-white p-5 rounded-2xl">
    <div x-data="{ showCreateModal: false }" class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold mb-4">Grades</h1>

        <button x-on:click="showCreateModal = true" class="btn btn-primary">
            Tambah
        </button>

        <div x-show="showCreateModal" x-on:closecreatemodal="alert('test')"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/25">
            <div class="bg-white p-10 lg:w-1/3 sm:w-1/2 min-w-75 rounded-lg shadow-xl" x-on:click.stop>
                <h2 class="text-xl font-bold mb-4">Tambah Grade</h2>
                <div class="divider"></div>
                <form wire:submit.prevent="storeGrade" class="grid gap-5">
                    <div>
                        <label for="name">Nama</label>
                        <input type="text" name="name" id="name" wire:model.live.blur="name"
                            class=" p-2 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            required>
                        @if ($errors->has('name'))
                        <p class="text-red-500 text-xs italic">{{ $errors->first('name') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="allowance">Tunjangan</label>
                        <input type="number" name="allowance" id="allowance" wire:model.live.blur="allowance"
                            step="0.01"
                            class="p-2 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            required>
                        @if ($errors->has('allowance'))
                        <p class="text-red-500 text-xs italic">{{ $errors->first('allowance') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="rate_per_hour">tarif / jam</label>
                        <input type="number" name="rate_per_hour" id="rate_per_hour"
                            wire:model.live.blur="rate_per_hour" step="0.01"
                            class="p-2 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            required>
                        @if ($errors->has('rate_per_hour'))
                        <p class="text-red-500 text-xs italic">{{ $errors->first('rate_per_hour') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="overtime_rate_per_hour">Bonus Overtime / jam</label>
                        <input type="number" name="overtime_rate_per_hour" id="overtime_rate_per_hour"
                            wire:model.live.blur="overtime_rate_per_hour" step="0.01"
                            class="p-2 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"
                            required>
                        @if ($errors->has('overtime_rate_per_hour'))
                        <p class="text-red-500 text-xs italic">{{ $errors->first('overtime_rate_per_hour') }}</p>
                        @endif
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="button" x-on:click="showCreateModal = false"
                            class="btn btn-secondary mr-2">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tunjangan</th>
                    <th>Bonus Overtime</th>
                    <th>Jumlah Member</th>
                </tr>
            </thead>
            <tbody>
                @if($grades->isNotEmpty())
                @foreach($grades as $grade)
                <tr>
                    <td>{{ $grade->name }}</td>
                    <td>${{ number_format($grade->allowance, 0) }}</td>
                    <td>${{ number_format($grade->overtime_rate_per_hour, 0) }} / jam</td>
                    <td>{{ $grade->employee_count }} Member</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data grade.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
