<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;
use App\Models\StashLog;
use App\Models\StashStock;
use App\Models\Item;

new class extends Component
{
    use WithPagination,WithoutUrlPagination;

    public $itemsPerPage;
    public $items;
    public $query;

    public $itemId;
    public $quantity;
    public $description;

    protected function rules(){
        return [
            "itemId" => "required|exists:items,id",
            "quantity" => "required|integer|min:1",
            "description" => "nullable|string"
        ];
    }

    protected function messages(){
        return [
            "itemId.required" => "Item harus dipilih",
            "itemId.exists" => "Item tidak valid",
            "quantity.required" => "Jumlah harus diisi",
            "quantity.integer" => "Jumlah harus berupa angka",
            "description.string" => "Keterangan harus berupa teks"
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount()
    {
        $this->itemsPerPage = 10;
    }

    public function render()
    {
    $depositLogs = StashLog::with(['item', 'user'])
        ->where('type', 'withdraw')
        ->when($this->query, function ($query) {
            $query->where(function ($subQuery) {
                $subQuery->whereHas('item', function ($q) {
                    $q->where('name', 'like', '%' . $this->query . '%');
                })
                ->orWhere('description', 'like', '%' . $this->query . '%')
                ->orWhereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->query . '%');
                });
            });
        })
        ->latest()
        ->paginate($this->itemsPerPage);
        $this->items = Item::with('stock')->get();
        return view('components.pages.user.stash',["depositLogs" => $depositLogs])->layout('layouts.user_layout',["title" => "Stash"]);
    }

    public function storeWithdraw(){
        $this->validate();
        $stashStock = StashStock::where('item_id', $this->itemId)->first();
        if(!$stashStock || $stashStock->total_stock < $this->quantity){
            $this->addError('quantity', 'Stash stock tidak mencukupi untuk withdraw');
            return;
        }
        $stashStock->total_stock -= $this->quantity;
        $stashStock->save();
        $log = new StashLog();
        $log->item_id = $this->itemId;
        $log->quantity = $this->quantity;
        $log->description = $this->description;
        $log->type = "withdraw";
        $log->user_id = auth()->id();
        $log->save();

        $this->reset(['itemId', 'quantity', 'description']);
    }

};
?>

<div class="flex justify-between gap-5">
    <div class="w-2/3 bg-white p-5 rounded-xl gap-5 items-start">
        <div x-data="{ modalInputOpen: false }" @close-modal.window="modalInputOpen = false"
            class="flex justify-between mb-5">
            <h1 class="font-semibold text-3xl">Withdraw Logs</h1>
            <button class="btn btn-primary" x-on:click="modalInputOpen = true">Tambah</button>
            <div x-show="modalInputOpen" x-cloak x-transition
                class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <div class="bg-white p-5 rounded-lg w-1/3" x-on:click.stop>
                    <h2 class="text-xl font-semibold mb-4">Tambah Withdraw</h2>
                    <form wire:submit.prevent="storeWithdraw">
                        <div class="mb-4">
                            <label for="itemId" class="block text-sm font-medium text-gray-700">Pilih Item</label>
                            <select wire:model.live='itemId' id="itemId" name="itemId" class="select w-full">
                                <option>Pilih Item</option>
                                @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('itemId'))
                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('itemId') }}</p>
                            @endif
                        </div>
                        <div class="mb-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input wire:model.live.blur='quantity' type="number" id="quantity" name="quantity"
                                class="input input-bordered w-full">
                            @if ($errors->has('quantity'))
                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('quantity') }}</p>
                            @endif
                        </div>
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Keterangan</label>
                            <textarea wire:model.live.blur='description' id="description" name="description"
                                class="input input-bordered w-full h-20"></textarea>
                            @if ($errors->has('description'))
                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('description') }}</p>
                            @endif
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="btn btn-secondary"
                                x-on:click="modalInputOpen = false">Cancel</button>

                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:target="storeDeposit">
                                <span wire:loading.remove wire:target="storeDeposit">Submit</span>
                                <span wire:loading wire:target="storeDeposit">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="my-5" x-data="{ showWarning: true }" x-on:close-modal.window="showWarning = false">
            <div class="bg-zinc-100 select-none p-5 flex justify-between items-center rounded-t-lg cursor-pointer border border-zinc-300" x-on:click="showWarning = !showWarning">
                <p class="text-red-400 font-bold text-1xl">Harap Diperhatikan!</p>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m9 12.75 3 3m0 0 3-3m-3 3v-7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="shadow p-5 border border-zinc-300 rounded-b-lg" x-show="showWarning" x-cloak x-transition>
                <p>Petugas medis yang mengambil stock di stash wajib input data withdraw sesuai dengan barang dan jumlah
                    yang diambil</p>
                <ul class="list-disc px-5">
                    <li>Surgeon Card : 1pcs/warga baru (Tag Chief di Oplas Report)</li>
                    <li>First Aid : 50pcs/one time</li>
                    <li>Powerbank : 3pcs/day</li>
                    <li>HP : 1pcs/day</li>
                    <li>Radio : 1pcs/day</li>
                    <li>Makan-Minum : 5pcs/one time</li>
                    <li>Lainnya : Sesuai kebutuhan</li>
                </ul>
            </div>
        </div>

        <div class="flex justify-between mb-5">
            <input wire:model.live.debounce.300ms="query" type="text" class="input input-md w-1/4"
                placeholder="Search item...">

            <div class="flex justify-end items-center gap-2 w-3/4">
                <select name="itemPerPage" class="select w-1/4" wire:model.live="itemsPerPage">
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <p class="ml-2 text-zinc-500">entries per page</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 w-full mb-5">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jumlah</th>
                        <th>Date Time</th>
                        <th>Keterangan</th>
                        <th>Withdrawer</th>
                    </tr>
                </thead>
                <tbody>
                    @if($depositLogs->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center py-5">Withdraw logs kosong.</td>
                    </tr>
                    @else
                    @foreach ($depositLogs as $log)
                    <tr>
                        <td>{{ $log->item->name }}</td>
                        <td>{{ $log->quantity }}</td>
                        <td>{{ $log->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $log->description ?? "-" }}</td>
                        <td>{{ $log->user->name }}</td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        {{ $depositLogs->links() }}
    </div>

    <div class="bg-white w-1/3 p-5 rounded-xl items-start max-h-150 min-h-150">
        <div class="flex justify-between mb-5">
            <h1 class="font-semibold text-3xl">Stash</h1>
        </div>
        <div
            class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 w-full max-h-125 overflow-y-auto">
            <table class="table table-pin-rows">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($items->isEmpty())
                    <tr>
                        <td colspan="2" class="text-center py-5">Stash kosong.</td>
                    </tr>
                    @else
                    @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->stock->total_stock ?? 0 }}</td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
