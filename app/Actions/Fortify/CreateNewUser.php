<?php

namespace App\Actions\Fortify;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'city' => ['required'],
            'company_name' => [
                Rule::requiredIf(empty(request('company_id'))),
                'string',
                'max:255'
            ],
            'industry_id' => Rule::requiredIf(empty(request('company_id'))),
            'segments' => Rule::requiredIf(empty(request('company_id'))),
            'needs' => ['required'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        if (is_null($input['company_id'])) {
            $company = Company::create(['name' => $input['company_name']]);

            foreach (explode(',', $input['segments']) as $segment) {
                $company->segments()->attach($segment);
            }
            $companyId = $company->id;
        }

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'city_id' => $input['city'],
            'company_id' => $companyId ?? $input['company_id'],
            'need_id' => $input['needs'],
            'password' => Hash::make($input['password']),
        ]);

        if(isset($company)) {
            $company->user()->associate($user);
        }

        return $user;
    }
}
