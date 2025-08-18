<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{

    public $username;
    public $password;
    public $title = 'Login';

    protected $rules = [
        'username' => ['required', 'string'],
        'password' => ['required', 'string', 'min:6'],
    ];

    public function login()
    {
        $this->validate();

        // Perform login logic here
        if (Auth::attempt(['username' => $this->username, 'password' => $this->password])) {
            session()->flash('message', 'Login berhasil!');
            return redirect()->route('home');
        } else {
            session()->flash('error', 'Login gagal. Silakan periksa kredensial Anda.');
            $this->reset(['username', 'password']);
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
