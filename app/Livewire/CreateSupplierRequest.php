<?php

namespace App\Livewire;

use App\Livewire\Forms\CreateSupplierRequestForm;
use App\Models\Industry;
use App\Models\Segment;
use App\Models\Service;
use App\Models\SupplierRequest;
use App\Notifications\SentSupplierRequest;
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

        $supplierRequest = SupplierRequest::create([
            'user_id' => \Auth::id(),
            'segment_id' => $this->form->segment_id,
            'phone' => $this->form->phone,
            'description' => $this->form->description,
        ]);

        $this->successMessage = 'Su solicitud ha sido enviada con éxito.';
        $this->form->reset();

        \Auth::user()->notify(new SentSupplierRequest($supplierRequest));
    }

    public function render()
    {
        return view('livewire.create-supplier-request', [
            'industries' => Industry::with('segments')
                ->has('segments.companies')
                ->orderBy('name')
                ->get()
        ]);
    }
}
