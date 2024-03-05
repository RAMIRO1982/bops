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
        $input['city'] = isset($input['city'], $input['city']['id']) ? $input['city']['id'] : '';
        $input['needs'] = isset($input['needs'], $input['needs']['id']) ? $input['needs']['id'] : '';

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'city' => ['required', 'integer', 'exists:cities,id'],
            'company' => ['required', 'string', 'max:255'],
            'industry' => Rule::requiredIf(empty(request('company_id'))),
            'segments' => Rule::requiredIf(empty(request('company_id'))),
            'needs' => ['required', 'integer', 'exists:needs,id'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $companyId = $input['company_id'];
        if (is_null($input['company_id'])) {
            $company = Company::create(['name' => $input['company']]);

            foreach (explode(',', $input['segments'][0]) as $segment) {
                $company->segments()->attach($segment);
            }
            $companyId = $company->id;
        }

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'city_id' => $input['city'],
            'company_id' => $companyId,
            'need_id' => $input['needs'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
