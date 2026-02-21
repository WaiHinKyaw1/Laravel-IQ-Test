<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $teamId = $this->serviceTeam->id ?? null;
        return [
            'name' => ['required', 'string'],
            'man_power' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Team name is required',
            'name.unique' => 'This team name already exists',
            'man_power.required' => 'Man power is required',
            'man_power.min' => 'Team must have at least 1 member',
            'man_power.max' => 'Team cannot exceed 100 members',
        ];
    }
}
