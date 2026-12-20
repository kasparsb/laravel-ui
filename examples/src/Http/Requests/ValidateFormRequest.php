<?php

namespace Kasparsb\Ui\Examples\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'body' => 'required',
            'agree_tos' => 'required',
            'favorite_number' => 'required',
            'birth_date' => 'required|date',
            'file' => 'required',
            'file2' => 'required',
            'season' => 'required',
            'oneoption' => 'required',
            'oneoptionfromsource' => 'required',
        ];
    }
}
