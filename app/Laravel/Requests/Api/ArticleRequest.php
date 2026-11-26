<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class ArticleRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'excerpts' => 'nullable|string|max:255',
            'description' => 'required|string|min:2',
            /* 'image' => 'required|mimes:jpeg,jpg,png|max:5000', */
        ];

        /* if(request()->has('article_id') && request()->input('article_id') > 0){
            $rules['image'] = "nullable|mimes:jpeg,jpg,png|max:5000";
        } */

        return $rules;
    }

    public function messages()
    {
        return [
            'required' => 'Field is required.',
            'title.required' => 'Article title is required.',
            'title.max' => 'Article title must not exceed 255 characters.',
            'description.required' => 'Article description is required.',
            /* 'image.mimes' => 'Invalid image format.',
            'max' => 'Maximum file size is 5MB.', */
        ];
    }
}
