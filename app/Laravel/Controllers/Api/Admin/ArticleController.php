<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\Api\Admin\ArticleRequest;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Services\ImageUploader;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ArticleTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    use ResponseGenerator;

    protected $data;

    protected $guard;

    protected $response;

    protected $response_code;

    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
        $this->guard = 'admin_api';
    }

    public function index(PageRequest $request)
    {
        $per_page = $request->input('per_page', 10);

        $query = Article::with('user');

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $articles = $query->latest()->paginate($per_page);

        $this->response['status'] = true;
        $this->response['status_code'] = 'ARTICLE_LIST';
        $this->response['msg'] = 'Article list.';
        $this->response = array_merge($this->response, $this->response_pagination($articles));
        $this->response['data'] = $this->transformer->transform($articles, new ArticleTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $article = Article::withTrashed()->with('user')->find($id);

        if (! $article) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'ARTICLE_NOT_FOUND';
            $this->response['msg'] = 'Article not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'ARTICLE_DETAIL';
        $this->response['msg'] = 'Article details.';
        $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function store(ArticleRequest $request)
    {
        DB::beginTransaction();

        try {
            $article = new Article;
            $article->user_id = $request->input('user_id');
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content');
            $article->excerpt = $request->input('excerpt');
            $article->seo_title = $request->input('seo_title');
            $article->seo_description = $request->input('seo_description');
            $article->category = $request->input('category');

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');

                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }

            $article->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ARTICLE_CREATED';
            $this->response['msg'] = 'Article was successfully created.';
            $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
            $this->response_code = 201;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function update(ArticleRequest $request, $id = null)
    {
        $article = Article::findOrFail($id);

        DB::beginTransaction();

        try {
            $article->user_id = $request->input('user_id');
            $article->name = $request->input('name');
            $article->description = $request->input('description');
            $article->content = $request->input('content', $article->content);
            $article->excerpt = $request->input('excerpt', $article->excerpt);
            $article->seo_title = $request->input('seo_title', $article->seo_title);
            $article->seo_description = $request->input('seo_description', $article->seo_description);
            $article->category = $request->input('category', $article->category);

            if ($request->hasFile('image')) {
                $image = ImageUploader::uploadAutoResize($request->file('image'), 'uploads/articles/images');

                $article->path = $image['path'];
                $article->directory = $image['directory'];
                $article->filename = $image['filename'];
                $article->source = $image['source'];
            }

            $article->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ARTICLE_UPDATED';
            $this->response['msg'] = 'Article was successfully updated.';
            $this->response['data'] = $this->transformer->transform($article->load('user'), new ArticleTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function destroy(PageRequest $request, $id = null)
    {
        $article = Article::findOrFail($id);

        DB::beginTransaction();

        try {
            $article->delete();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ARTICLE_ARCHIVED';
            $this->response['msg'] = 'Article was successfully archived.';
            $this->response['data'] = $this->transformer->transform($article, new ArticleTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function restore(PageRequest $request, $id = null)
    {
        $article = Article::withTrashed()->findOrFail($id);

        DB::beginTransaction();

        try {
            $article->restore();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'ARTICLE_RESTORED';
            $this->response['msg'] = 'Article was successfully restored.';
            $this->response['data'] = $this->transformer->transform($article->load('user'), new ArticleTransformer, 'item');
            $this->response_code = 200;
        } catch (\Exception $e) {
            DB::rollback();

            Log::info('ERROR: ', [$e]);

            $this->response['status'] = false;
            $this->response['status_code'] = 'SERVER_ERROR';
            $this->response['msg'] = "Server Error: Code #{$e->getMessage()}";
            $this->response_code = 500;

            goto callback;
        }

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }
}
