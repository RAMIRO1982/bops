<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Rule;
use Livewire\Form;

class CreateSupplierRequestForm extends Form
{
    #[Rule('required', message: 'La industria es requerida')]
    public $service_id = '';

    #[Rule('required', message: 'El segmento es requerido')]
    public $segment_id = '';

    #[Rule(['nullable'])]
    public $phone = '';

    #[Rule('required', message: 'La descripción es requerida')]
    public $description = '';
}
