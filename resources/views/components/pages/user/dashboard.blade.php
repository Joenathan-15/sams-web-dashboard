<?php

use Livewire\Component;

new class extends Component
{
    public function render()
    {
        return view('components.pages.user.dashboard')->layout('layouts.user_layout',["title" => "Dashboard"]);
    }
};
?>

<div>
    <h1>User Dashboard</h1>
</div>
