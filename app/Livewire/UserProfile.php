<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;

class UserProfile extends Component
{
    public $users; 
    public $user;
    public $isEditing = false;
    public $name;
    public $email;

    public function mount()
    {
        // En el método `mount`, puedes inicializar tus datos.
        // Aquí cargamos todos los usuarios.
        $this->users = User::all();
    }

    public function render()
    {
        return view('livewire.user-profile');
    }
}
