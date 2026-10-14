<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // $game = Game::get('code')->where('code', )

        return [
            'name' => ['required', 'string', 'min:3', 'max:30'],
            'game_code' => ['required', 'min:6', 'max:6', 'exists:games,code'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Il nome è obbligatorio.',
            'name.string' => 'Il nome deve essere una stringa.',
            'name.min' => 'Il nome deve contenere almeno :min caratteri.',
            'name.max' => 'Il nome non può superare i :max caratteri.',
            'game_code.required' => 'Il codice è obbligatorio.',
            'game_code.min' => 'Il codice deve contenere almeno :min caratteri.',
            'game_code.max' => 'Il codice non può superare i :max caratteri.',
            'game_code.exists' => 'Il codice inserito non esiste.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * Returns HTTP 400 as required by OpenAPI spec (POST /registration).
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Dati non validi',
            'errors' => $validator->errors(),
        ], 400));
    }
}
