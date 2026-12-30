<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $staff = $this->route('staff');

        return [
            'staff_id' => ['required', 'string', 'max:50', Rule::unique('staff', 'staff_id')->ignore($staff)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('staff', 'email')->ignore($staff)],
            'phone' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'position' => ['required', 'string', 'max:255'],
            'join_date' => ['required', 'date'],
            'status' => ['required', 'string', 'in:Active,On leave,Inactive'],
        ];
    }
}
