<?php

use Livewire\Component;
use App\Models\WeeklyAttandance;
use App\Models\DailyAttandance;
use Carbon\Carbon;

new class extends Component
{
    public $weeklyAttandance;
    public $dailyAttandance;

    public $date;
    public $onduty;
    public $offduty;
    public $revive = 0;
    public $treatment = 0;
    public $majopr = 0;
    public $minopr = 0;
    public $autopsy = 0;
    public $burial = 0;
    public $editingAttendanceId;

    public $totalWorkingHours = 0;
    public $fistAidUsage = 0;
    public $estimatedSalary = 0;
    public $totalOvertimeHours = 0;
    public $excessiveSalary = 0;

    protected function rules(){
        return[
            'date' => 'required|date',
            'onduty' => 'required',
            'offduty' => 'required',
            'revive' => 'nullable|numeric|min:0',
            'treatment' => 'nullable|numeric|min:0',
            'majopr' => 'nullable|numeric|min:0',
            'minopr' => 'nullable|numeric|min:0',
            'autopsy' => 'nullable|numeric|min:0',
            'burial' => 'nullable|numeric|min:0',
        ];
    }

    protected function messages(){
        return[
            'date.required' => 'Tanggal wajib diisi',
            'date.date' => 'Format tanggal tidak valid',
            'onduty.required' => 'On Duty wajib diisi',
            'offduty.required' => 'Off Duty wajib diisi',
            'revive.numeric' => 'Revive harus berupa angka',
            'revive.min' => 'Revive tidak boleh negatif',
            'treatment.numeric' => 'Treatment harus berupa angka',
            'treatment.min' => 'Treatment tidak boleh negatif',
            'majopr.numeric' => 'Opr. Major harus berupa angka',
            'majopr.min' => 'Opr. Major tidak boleh negatif',
            'minopr.numeric' => 'Opr. Minor harus berupa angka',
            'minopr.min' => 'Opr. Minor tidak boleh negatif',
            'autopsy.numeric' => 'Autopsy harus berupa angka',
            'autopsy.min' => 'Autopsy tidak boleh negatif',
            'burial.numeric' => 'Burial harus berupa angka',
            'burial.min' => 'Burial tidak boleh negatif',
        ];
    }

    public function resetInput(){
        $this->date = null;
        $this->onduty = null;
        $this->offduty = null;
        $this->revive = 0;
        $this->treatment = 0;
        $this->majopr = 0;
        $this->minopr = 0;
        $this->autopsy = 0;
        $this->burial = 0;
        $this->editingAttendanceId = null;
    }

    public function calculateSummary(){
        $this->totalWorkingHours = 0;
        $this->fistAidUsage = 0;
        $this->estimatedSalary = 0;
        $this->totalOvertimeHours = 0;
        foreach ($this->dailyAttandance as $attandance) {
            $onDuty = Carbon::parse($attandance->on_duty);
            $offDuty = Carbon::parse($attandance->off_duty);

            if ($offDuty->lessThan($onDuty)) {
                $offDuty->addDay();
            }

            $this->totalWorkingHours += $onDuty->floatDiffInHours($offDuty);

            $this->fistAidUsage += $attandance->revived + $attandance->treatment;
        }
        if($this->totalWorkingHours > 30){
            $this->totalOvertimeHours = $this->totalWorkingHours - 30;
            // idk if it need to fixed at 30 or can more still count
            $this->totalWorkingHours = 30;
        }
        // still considering
        $this->estimatedSalary = ($this->totalWorkingHours * Auth::user()->employee->grade->rate_per_hour) + Auth::user()->employee->grade->allowance + ($this->totalOvertimeHours * Auth::user()->employee->grade->overtime_rate_per_hour);
        // Sisa Gaji Max 200.000
        if($this->estimatedSalary > 200000){
            $this->excessiveSalary = $this->estimatedSalary - 200000;
            $this->estimatedSalary = 200000;
        }
    }

    public function fetchDailyAttandance(){
        $this->dailyAttandance = DailyAttandance::where('weekly_attandance_id', $this->weeklyAttandance->id)->get();
        $this->calculateSummary();
    }

    public function mount(String $id){
        $this->weeklyAttandance = WeeklyAttandance::find($id);
        $this->fetchDailyAttandance();
        $this->calculateSummary();
    }

    public function editAttendance($id){
        $attendance = DailyAttandance::find($id);
        $this->editingAttendanceId = $id;
        $this->date = $attendance->date;
        $this->onduty = $attendance->on_duty;
        $this->offduty = $attendance->off_duty;
        $this->revive = $attendance->revived;
        $this->treatment = $attendance->treatment;
        $this->majopr = $attendance->surgMaj;
        $this->minopr = $attendance->surgMin;
        $this->autopsy = $attendance->autopsy;
        $this->burial = $attendance->burial;
        $this->dispatch('attendance-edit');
    }

    public function updateAttendance(){
        $this->validate();
        $attendance = DailyAttandance::find($this->editingAttendanceId);
        if(!$attendance){
            $this->addError('date', 'Kehadiran tidak ditemukan');
            return;
        }
        if($this->date < $this->weeklyAttandance->week_start || $this->date > $this->weeklyAttandance->week_end){
            $this->addError('date', 'Tanggal harus berada dalam periode mingguan');
            return;
        }
        $attendance->on_duty = $this->onduty;
        $attendance->off_duty = $this->offduty;
        $attendance->revived = $this->revive;
        $attendance->treatment = $this->treatment;
        $attendance->surgMaj = $this->majopr;
        $attendance->surgMin = $this->minopr;
        $attendance->autopsy = $this->autopsy;
        $attendance->burial = $this->burial;
        $attendance->save();
        $this->resetInput();
        $this->fetchDailyAttandance();
        $weeklyAttandance = WeeklyAttandance::find($this->weeklyAttandance->id);
        if(!$weeklyAttandance){
            $this->addError("date", "Periode mingguan tidak ditemukan");
            return;
            }
        $weeklyAttandance->total_hours = $this->totalWorkingHours;
        $weeklyAttandance->overtime_hours = $this->totalOvertimeHours;
        $weeklyAttandance->excessive_salary = $this->excessiveSalary;
        $weeklyAttandance->save();
        $this->dispatch('attendance-saved');
    }

    public function deleteAttendance($id){
        $attendance = DailyAttandance::find($id);
        if(!$attendance){
            return;
        }
        $attendance->delete();
        $this->fetchDailyAttandance();
    }

    public function render()
    {
        return view('components.pages.user.attandance.details-attandance')->layout('layouts.user_layout', ['title' => 'Attandance Details']);
    }

    public function storeAttendance(){;
        $this->validate();
        if($this->date < $this->weeklyAttandance->week_start || $this->date > $this->weeklyAttandance->week_end){
            $this->addError('date', 'Tanggal harus berada dalam periode mingguan');
            return;
            }
        $dailyAttandance = DailyAttandance::where('weekly_attandance_id', $this->weeklyAttandance->id)
            ->where('user_id', Auth::user()->id)
            ->where('date', $this->date)
            ->first();
        if($dailyAttandance){
            $this->addError("date", "Kehadiran untuk tanggal ini sudah ada");
            return;
        }
        $attendance = new DailyAttandance();
        $attendance->weekly_attandance_id = $this->weeklyAttandance->id;
        $attendance->user_id = Auth::user()->id;
        $attendance->date = $this->date;
        $attendance->on_duty = $this->onduty;
        $attendance->off_duty = $this->offduty;
        $attendance->revived = $this->revive;
        $attendance->treatment = $this->treatment;
        $attendance->surgMaj = $this->majopr;
        $attendance->surgMin = $this->minopr;
        $attendance->autopsy = $this->autopsy;
        $attendance->burial = $this->burial;
        $attendance->save();
        $this->resetInput();
        $this->fetchDailyAttandance();
        $weeklyAttandance = WeeklyAttandance::find($this->weeklyAttandance->id);
        if(!$weeklyAttandance){
            $this->addError("date", "Periode mingguan tidak ditemukan");
            return;
        }
        $weeklyAttandance->total_hours = $this->totalWorkingHours;
        $weeklyAttandance->overtime_hours = $this->totalOvertimeHours;
        $weeklyAttandance->excessive_salary = $this->excessiveSalary;
        $weeklyAttandance->save();
        $this->dispatch('attendance-saved');
    }
};
?>

<div>
    <h1 class="text-3xl font-semibold">Attendance</h1>
    <div class="flex mt-5 gap-5">
        <div class="w-1/5 bg-white rounded-lg p-4 shadow">
            <h2 class="text-xl font-semibold">Total Jam Duty</h2>
            <p>{{ round($this->totalWorkingHours,2) }} Jam</p>
        </div>
        <div class="w-1/5 bg-white rounded-lg p-4 shadow">
            <h2 class="text-xl font-semibold">Total Duty Overtime</h2>
            <p>{{ round($this->totalOvertimeHours,2) }} Jam</p>
        </div>
        <div class="w-1/5 bg-white rounded-lg p-4 shadow">
            <h2 class="text-xl font-semibold">Pemakaian First Aid</h2>
            <p>{{ $this->fistAidUsage }}</p>
        </div>
        <div class="w-1/5 bg-white rounded-lg p-4 shadow">
            {{-- TODO:Not working yet --}}
            <h2 class="text-xl font-semibold">Sisa Gaji</h2>
            <p>${{ number_format($this->excessiveSalary, 0, ',', '.') }}</p>
        </div>
        <div class="w-1/5 bg-white rounded-lg p-4 shadow">
            <h2 class="text-xl font-semibold">Estimasi Gaji</h2>
            <p>${{ number_format($this->estimatedSalary, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="bg-white p-5 w-full mt-5 rounded-lg">
        <div class="flex justify-between" x-data="{ showAddModal: false }"
            @attendance-saved.window="showAddModal = false">
            <h1 class="font-semibold text-2xl">
                Periode {{ Carbon::parse($weeklyAttandance->week_start)->locale('id')->translatedFormat('d F Y') }} - {{
                Carbon::parse($weeklyAttandance->week_end)->locale('id')->translatedFormat('d F Y') }}
            </h1>
            {{-- Create Modal --}}
            <x-pages.user.attandance.components.create-modal />
        </div>
        <!-- Edit Modal -->
        <x-pages.user.attandance.components.edit-modal />

        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 mt-5">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>On Duty</th>
                        <th>Off Duty</th>
                        <th>Revive</th>
                        <th>Treatment</th>
                        <th>Opr. Major</th>
                        <th>Opr. Minor</th>
                        <th>Autopsy</th>
                        <th>Burial</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dailyAttandance as $attendance)
                    <tr wire:key="{{ $attendance->id }}">
                        {{-- {{    dd($this->weeklyAttandance);}} --}}
                        <td>{{ Carbon::parse($attendance->date)->locale('id')->translatedFormat('d F Y') }}</td>
                        <td>{{ Carbon::parse($attendance->on_duty)->format('H:i') }}</td>
                        <td>{{ Carbon::parse($attendance->off_duty)->format('H:i') }}</td>
                        <td>{{ $attendance->revived }}</td>
                        <td>{{ $attendance->treatment }}</td>
                        <td>{{ $attendance->surgMaj }}</td>
                        <td>{{ $attendance->surgMin }}</td>
                        <td>{{ $attendance->autopsy }}</td>
                        <td>{{ $attendance->burial }}</td>
                        <td class="flex justify-center gap-2">
                            {{-- Edit Button --}}
                            <button wire:click="editAttendance({{ $attendance->id }})" class="btn btn-sm btn-primary">
                                <svg wire:loading.remove wire:target="editAttendance({{ $attendance->id }})"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                                <span wire:loading wire:target="editAttendance({{ $attendance->id }})"
                                    class="loading loading-spinner loading-sm"></span>
                            </button>
                            {{-- Delete Button --}}
                            <button wire:click="deleteAttendance({{ $attendance->id }})"
                                class="btn btn-sm bg-red-500 hover:bg-red-600 text-white">
                                <svg wire:loading.remove wire:target="deleteAttendance({{ $attendance->id }})"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span wire:loading wire:target="deleteAttendance({{ $attendance->id }})"
                                    class="loading loading-spinner loading-sm"></span>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
