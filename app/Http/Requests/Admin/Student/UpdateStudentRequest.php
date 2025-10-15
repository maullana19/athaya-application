<?php

namespace App\Http\Requests\Admin\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name_student'   => 'required|string|max:255',
            'nisn' => [
                'required',
                'string',
                'max:10',
                Rule::unique('students', 'nisn')->ignore($this->student),
            ],
            'code_student' => 'required|string',
            'place_of_birth' => 'required|string|max:200',
            'date_of_birth'  => 'required|date',
            'gender'         => 'required|in:l,p',
            'religion'       => 'required|in:islam,christian,budha,hindu,konghucu,others',
            'address'        => 'required|string|max:255',
            'hobbies'        => 'required|string|max:255',
            'aspiration'     => 'required|string|max:255',
            'status'         => 'nullable|in:active,inactive',
            'user_id'        => 'nullable',
        ];
    }
}
