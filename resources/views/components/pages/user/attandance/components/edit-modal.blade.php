<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <div x-data="{ showEditModal: false }" @attendance-edit.window="showEditModal = true"
        @attendance-saved.window="showEditModal = false" x-show="showEditModal" class="modal modal-open">
        <div class="modal-box">
            <h3 class="font-bold text-lg">Edit Kehadiran</h3>
            <form wire:submit.prevent="updateAttendance" class="flex flex-col gap-5 mt-5">
                <div class="grid">
                    <label for="date">Tanggal</label>
                    <input wire:model.live.blur='date' type="date" placeholder="date"
                        class="input input-bordered w-full" />
                    @if ($errors->has("date"))
                    <span class="text-error text-sm">{{ $errors->first("date") }}</span>
                    @endif
                </div>
                <div class="flex gap-5">
                    <div class="grid w-1/2">
                        <label for="onduty">On Duty</label>
                        <input wire:model.live.blur='onduty' id="onduty" type="time" placeholder="On Duty"
                            class="input input-bordered w-full" />
                        @if ($errors->has("onduty"))
                        <span class="text-error text-sm">{{ $errors->first("onduty") }}</span>
                        @endif
                    </div>
                    <div class="grid w-1/2">
                        <label for="offduty">Off Duty</label>
                        <input wire:model.live.blur='offduty' id="offduty" type="time" placeholder="Off Duty"
                            class="input input-bordered w-full" />
                        @if ($errors->has("offduty"))
                        <span class="text-error text-sm">{{ $errors->first("offduty") }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-5">
                    <div class="grid w-1/2">
                        <label for="revive">Revive</label>
                        <input wire:model.live.blur='revive' id="revive" type="number" placeholder="Revive"
                            class="input input-bordered w-full" />
                        @if ($errors->has("revive"))
                        <span class="text-error text-sm">{{ $errors->first("revive") }}</span>
                        @endif
                    </div>
                    <div class="grid w-1/2">
                        <label for="treatment">Treatment</label>
                        <input wire:model.live.blur='treatment' id="treatment" type="number" placeholder="Treatment"
                            class="input input-bordered w-full" />
                        @if ($errors->has("treatment"))
                        <span class="text-error text-sm">{{ $errors->first("treatment") }}</span>
                        @endif
                    </div>
                </div>
                <div class="grid">
                    <label for="majopr">Opr. Major</label>
                    <input wire:model.live.blur='majopr' id="majopr" type="number" placeholder="Opr. Major"
                        class="input input-bordered w-full" />
                    @if ($errors->has("majopr"))
                    <span class="text-error text-sm">{{ $errors->first("majopr") }}</span>
                    @endif
                </div>
                <div class="grids">
                    <label for="minopr">Opr. Minor</label>
                    <input wire:model.live.blur='minopr' id="minopr" type="number" placeholder="Opr. Minor"
                        class="input input-bordered w-full" />
                    @if ($errors->has("minopr"))
                    <span class="text-error text-sm">{{ $errors->first("minopr") }}</span>
                    @endif
                </div>
                <div class="grids">
                    <label for="autopsy">Autopsy</label>
                    <input wire:model.live.blur='autopsy' id="autopsy" type="number" placeholder="Autopsy"
                        class="input input-bordered w-full" />
                    @if ($errors->has("autopsy"))
                    <span class="text-error text-sm">{{ $errors->first("autopsy") }}</span>
                    @endif
                </div>
                <div class="grids">
                    <label for="burial">Burial</label>
                    <input wire:model.live.blur='burial' id="burial" type="number" placeholder="Burial"
                        class="input input-bordered w-full" />
                    @if ($errors->has("burial"))
                    <span class="text-error text-sm">{{ $errors->first("burial") }}</span>
                    @endif
                </div>
                <div class="modal-action grid grid-cols-2 gap-4">
                    <button type="button" class="btn btn-secondary"
                        x-on:click="showEditModal = false;$wire.resetInput()">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
