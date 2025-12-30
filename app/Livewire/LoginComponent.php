<?php

namespace App\Livewire;

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

#[Layout('layouts.app')]
class LoginComponent extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('homepage', absolute: false), navigate: true);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.login'); 
    }
}
