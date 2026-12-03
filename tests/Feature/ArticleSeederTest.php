<?php

use App\Laravel\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds four realistic, idempotent articles', function () {
    $this->seed(ArticleSeeder::class);
    $this->seed(ArticleSeeder::class);

    $articles = Article::query()->orderBy('created_at')->get();

    expect($articles)->toHaveCount(4)
        ->and($articles->pluck('category')->all())->toBe(['Craft', 'Essay', 'Studio Notes', 'Essay'])
        ->and($articles->pluck('created_at')->map->toDateString()->unique())->toHaveCount(4)
        ->and($articles->pluck('excerpt')->unique())->toHaveCount(4);

    foreach ($articles as $article) {
        expect($article->content)->toContain('<h2>')
            ->and($article->content)->toContain('<p>')
            ->and($article->seo_description)->not->toBeEmpty();
    }
});
