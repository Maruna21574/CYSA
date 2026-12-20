<?php

namespace App\Http\Requests\Organization;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:1024', 'mimes:csv,txt', 'extensions:csv,txt'],
            'department_id' => [
                'nullable', 'integer',
                Rule::exists('departments', 'id')->where('organization_id', $this->user()->organization_id)->whereNull('deleted_at'),
            ],
            'send_invitation' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['file' => __('súbor'), 'department_id' => __('oddelenie')];
    }
}
