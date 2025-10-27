<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // 認可不要ならtrue
    }

    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
        ];
    }
}
