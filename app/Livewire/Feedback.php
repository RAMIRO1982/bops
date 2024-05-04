<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Feedback extends Component
{
    public $showModal = false;

    #[Rule('required')]
    public $subject;

    #[Rule('required|email')]
    public $email;

    #[Rule('required')]
    public $description;

    public function save(): void
    {
        $this->validate();

        \App\Models\Feedback::create([
            'email' => $this->email,
            'subject' => $this->subject,
            'description' => $this->description,
        ]);

        $this->email = '';
        $this->subject = '';
        $this->description = '';
        $this->showModal = false;
        $this->dispatch('notify', content: __('Your feedback has been sent successfully.'), type: 'success');
    }

    #[On('show-feedback-modal')]
    public function showModal(): void
    {
        $this->showModal = true;
    }

    #[On('hide-feedback-modal')]
    public function hideModal(): void
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.feedback');
    }
}
