<?php

namespace App\Laravel\Requests\Portal;

use App\Laravel\Models\PageSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionStoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => ['required', 'string', Rule::in(PageSection::types())],
        ];
    }
}
