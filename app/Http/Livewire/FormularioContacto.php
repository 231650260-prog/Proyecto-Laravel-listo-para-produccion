<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\View\View;

class FormularioContacto extends Component
{
    public string $nombre = '', $email = '', $mensaje = '';
public bool $enviado = false;

protected array $rules = [
    'nombre'  => 'required|min:3',
    'email'   => 'required|email',
    'mensaje' => 'required|min:10',
];

public function updated($field): void {
    $this->validateOnly($field);

}
    }
