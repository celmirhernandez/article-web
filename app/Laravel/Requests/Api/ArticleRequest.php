<?php namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class ArticleRequest extends ApiRequestManager{
    public function rules(){
        $rules = [
            'name' => "required|between:2,80|regex:/^[A-Za-z0-9'-. \s]+$/",
            'description' => "required|min:2",
            'content' => "nullable|string",
            'excerpt' => "nullable|string|max:255",
            'seo_title' => "nullable|string|max:255",
            'seo_description' => "nullable|string|max:255",
            'category' => "nullable|string|max:255",
            'image' => "required|mimes:jpeg,jpg,png|max:5000",
        ];

        if(request()->has('article_id') && request()->input('article_id') > 0){
            $rules['image'] = "nullable|mimes:jpeg,jpg,png|max:5000";
        }

        return $rules;
    }

    public function messages(){
        return [
            'required'	=> "Field is required.",
            'name.regex' => "Invalid article title.",
            'name.between' => "Article title should be between 2 to 80 characters only.",
            'image.mimes' => "Invalid image format.",
            'image.max' => "Maximum file size is 5MB.",
            'excerpt.max' => "Excerpt may not be greater than 255 characters.",
            'seo_title.max' => "SEO title may not be greater than 255 characters.",
            'seo_description.max' => "SEO description may not be greater than 255 characters.",
            'category.max' => "Category may not be greater than 255 characters.",
        ];
    }
}
