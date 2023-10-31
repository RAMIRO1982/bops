<?php

namespace App\Livewire;

use App\Livewire\Forms\CreateSupplierRequestForm;
use App\Models\Segment;
use App\Models\Service;
use Livewire\Component;

class CreateSupplierRequest extends Component
{
    public $successMessage = '';
    public $segments = [];

    public CreateSupplierRequestForm $form;

    public function changeSegments(): void
    {
        $this->segments = Segment::where('service_id', $this->form->service_id)->orderBy('name')->get();
        $this->form->segment_id = '';
    }

    public function save(): void
    {
        $this->validate();

        \Auth::user()->supplierRequests()->attach($this->form->segment_id, [
            'phone' => $this->form->phone,
            'description' => $this->form->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->successMessage = 'Su solicitud ha sido enviada con éxito.';
        $this->form->reset();
    }

    public function render()
    {
        return view('livewire.create-supplier-request', [
            'services' => Service::with('segments')
                ->has('segments.companies')
                ->orderBy('name')
                ->get()
        ]);
    }
}
