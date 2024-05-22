<?php

namespace App\Livewire\Forms;

use App\Models\Review;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RateCompanyForm extends Form
{
    public $company;
    public $product_service_rating = 0;
    public $punctuality = 0;
    public $communication = 0;
    public $value_for_money = 0;
    public $customer_support = 0;

    #[Validate('required', message: 'The product/service description is required')]
    public $product_service_description = '';
    public $comments = '';

    public function save()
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
