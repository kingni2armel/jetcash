<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:180'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?(?:[ ().-]*\d){6,15}[ ().-]*$/'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        $errors = __('site.form.errors');

        return [
            'email.email' => $errors['email_format'],
            'message.min' => $errors['message'],
            'name.*' => $errors['name'],
            'email.*' => $errors['email'],
            'phone.*' => $errors['phone'],
            'subject.*' => $errors['subject'],
            'message.*' => $errors['message'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route(app()->getLocale().'.contact').'#formulaire';
    }
}
