<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'staff_id' => ['required', 'string', 'max:50', 'unique:staff,staff_id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:staff,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'position' => ['required', 'string', 'max:255'],
            'join_date' => ['required', 'date'],
            'status' => ['required', 'string', 'in:Active,On leave,Inactive'],
        ];
    }
}
