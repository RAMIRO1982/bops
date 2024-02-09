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
        $input['city_id'] = isset($input['city_id'], $input['city_id']['id']) ? $input['city_id']['id'] : '';

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'company' => ['required', 'string', 'max:255'],
            'industry_id' => Rule::requiredIf(empty(request('company_id'))),
            'segments' => Rule::requiredIf(empty(request('company_id'))),
            'need_id' => ['required', 'integer', 'exists:needs,id'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $companyId = $input['company_id'];
        if (is_null($input['company_id'])) {
            $company = Company::create(['name' => $input['company']]);
            foreach ($input['segments'] as $segment) {
                $company->segments()->attach($segment);
            }
            $companyId = $company->id;
        }

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'city_id' => $input['city_id'],
            'company_id' => $companyId,
            'need_id' => $input['need_id'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
