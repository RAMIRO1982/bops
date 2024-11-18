<?php

namespace App\Actions\Fortify;

use App\Models\Company;
use App\Models\User;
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
            'name' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'company_name' => ['required', 'string', 'max:150'],
            'community_id' => ['required', 'exists:communities,id'],
            'user_type' => ['required', Rule::in(['buyer', 'seller'])],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        if (! is_numeric($input['company_id']) || ! Company::find($input['company_id'])) {
            $company = Company::create(['name' => $input['company_name']]);
            $companyId = $company->id;
        } else {
            $company = Company::find($input['company_id']);
        }

        $user = User::create([
            'name' => $input['name'],
            'lastname' => $input['lastname'],
            'email' => $input['email'],
            'company_id' => $companyId ?? $input['company_id'],
            'type' => $input['user_type'],
            'password' => $input['password'],
            'community_id' => $input['community_id'],
        ]);

        if (isset($company) && is_null($company->user_id)) {

            $company->update(['user_id' => $user->id]);
        }

        return $user;
    }
}
