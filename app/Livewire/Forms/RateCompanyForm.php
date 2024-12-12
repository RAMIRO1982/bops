<?php

namespace App\Livewire\Forms;

use App\Models\Review;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RateCompanyForm extends Form
{
    public $company;

    #[Validate(['required', 'integer', 'min:0', 'max:5'])]
    public $product_service_rating = 0;

    #[Validate(['required', 'integer', 'min:0', 'max:5'])]
    public $punctuality = 0;

    #[Validate(['required', 'integer', 'min:0', 'max:5'])]
    public $communication = 0;

    #[Validate(['required', 'integer', 'min:0', 'max:5'])]
    public $value_for_money = 0;

    #[Validate(['required', 'integer', 'min:0', 'max:5'])]
    public $customer_support = 0;

    #[Validate('required', 'max:255', message: 'The product/service description is required')]
    public $product_service_description = '';

    #[Validate('max:1000')]
    public $comments = '';

    public function save(): void
    {
        $this->validate();

        Review::create([
            'company_id' => $this->company->id,
            'user_id' => auth()->id(),
            'product_service_rating' => $this->product_service_rating,
            'punctuality' => $this->punctuality,
            'communication' => $this->communication,
            'value_for_money' => $this->value_for_money,
            'customer_support' => $this->customer_support,
            'product_service_description' => $this->product_service_description,
            'comments' => $this->comments,
        ]);
    }
}
