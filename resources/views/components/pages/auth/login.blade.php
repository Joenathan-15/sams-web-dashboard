<?php


use Livewire\Component;
use App\Models\User;
new class extends Component
{
    public $username = "";
    public $password = "";
    public $remember = false;

    protected function rules(){
        return [
            'username' => 'required|',
            'password' => 'required'
        ];
    }

    protected function messages(){
        return [
            'username.required' => 'username wajib di isi',
            'password.required' => 'password wajib di isi'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function login(){
        $this->validate();
        $user = User::where('username', $this->username)->first();
        if($user && Hash::check($this->password, $user->password)){
            Auth::login($user, $this->remember);
            return redirect()->route('dashboard');
        } else {
            $this->addError('username', 'username atau password salah');
        }
    }

    public function render()
    {
        return view('components.pages.auth.login')->layout('layouts.auth');
    }
};
?>
<div class="flex">
    <div class="w-2/3 h-screen flex items-center justify-center">
        <form wire:submit.prevent="login" class="grid justify-center gap-5 w-full">
            <Img src="{{asset('assets/logo.png')}}" class="rounded-full object-fill max-w-80" alt="SAMS Icon" />
            <div class="gap-2 grid justify-center">
                <h1 class="text-2xl font-bold text-center">Nusa V</h1>
                <sub class="text-center text-stone-600">SAMS</sub>
            </div>
            <div class="grid @if($errors->has('username'))gap-1 @else gap-2 @endif">
                <label for="username" class="label text-black font-semibold">Username</label>
                <input wire:model.live.blur="username" type="text" id="username" class="input" />
                @if ($errors->has('username'))
                <span class="text-red-500 text-sm">{{ $errors->first('username') }}</span>
                @endif
            </div>
            <div class="grid gap-2">
                <label for="password" class="label text-black font-semibold">Password</label>
                <input wire:model.live.blur="password" type="password" id="password" class="input" />
                @if ($errors->has('password'))
                <span class="text-red-500 text-sm">{{ $errors->first('password') }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                <input wire:model="remember" type="checkbox" id="remember" class="checkbox" />
                <label for="remember" class="label text-sm text-stone-600">Remember me</label>
            </div>
            <button wire:loading.class='disable' wire:loading.class='opacity-70' class="btn bg-red-500 text-white hover:bg-red-600">Login</button>
        </form>
    </div>
    <img src="{{asset('assets/bg-auth.jpg')}}" alt="Background Image" class="w-2/3 h-screen object-cover">
</div>
