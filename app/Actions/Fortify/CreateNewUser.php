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
            'company_name' => [
                Rule::requiredIf(empty(request('company_id'))),
                'string',
                'max:150'
            ],
            'needs' => ['required'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        if (is_null($input['company_id'])) {
            $company = Company::create(['name' => $input['company_name']]);

            if(!empty($input['segments'])) {
                foreach (explode(',', $input['segments']) as $segment) {
                    $company->segments()->attach($segment);
                }
            }
            $companyId = $company->id;
        }

        $user = User::create([
            'name' => $input['name'],
            'lastname' => $input['lastname'],
            'email' => $input['email'],
            'company_id' => $companyId ?? $input['company_id'],
            'need_id' => $input['needs'],
            'password' => $input['password'],
        ]);

        if(isset($company)) {
            $company->update(['user_id' => $user->id]);
        }

        return $user;
    }
}
