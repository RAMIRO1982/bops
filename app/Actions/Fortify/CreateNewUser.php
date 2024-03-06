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
        $input['needs'] = isset($input['needs'], $input['needs']['id']) ? $input['needs']['id'] : '';

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'city' => ['required', 'integer', 'exists:cities,id'],
            'company' => ['required', 'integer', 'exists:companies,id'],
            'industry' => Rule::requiredIf(empty(request('company'))),
            'segments' => Rule::requiredIf(empty(request('company'))),
            'needs' => ['required', 'integer', 'exists:needs,id'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        if (is_null($input['company'])) {
            $company = Company::create(['name' => $input['company']]);
            $input['company'] = $company->id;

            foreach (explode(',', $input['segments'][0]) as $segment) {
                $company->segments()->attach($segment);
            }
        }

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'city_id' => $input['city'],
            'company_id' => $input['company'],
            'need_id' => $input['needs'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
