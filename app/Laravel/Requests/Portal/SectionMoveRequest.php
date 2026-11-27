<?php

namespace App\Laravel\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionMoveRequest extends FormRequest
{
    public function rules()
    {
        return [
            'direction' => ['required', Rule::in(['up', 'down'])],
        ];
    }
}
