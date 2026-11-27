<?php

namespace App\Laravel\Controllers\Web;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use App\Laravel\Requests\PageRequest;

class MainController extends Controller
{
    public function __construct()
    {
        $this->data['website_name'] = 'The Blogs';
    }

    public function index(PageRequest $request, ?string $username = null)
    {
        $user = $this->siteUser($username);
        $this->setSiteData($user);

        $article_topics = [
            'Technology',
            'Lifestyle',
            'Health',
            'Fashion',
            'Environment',
            'Culture',
        ];

        $this->data['page_title'] = 'Homepage';

        $page = $user ? $this->sitePage($user, 'home') : null;
        $sections = $page?->sections ?? collect();

        $this->data['sections'] = $sections;
        $this->data['section_articles'] = $this->sectionArticles($page, $user);

        $this->data['home_images'] = [
            'assets/images/home-image-1.jpg',
            'assets/images/home-image-2.jpg',
            'assets/images/home-image-3.jpg',
        ];

        $hero_date = fake()->dateTimeBetween('-1 year', 'now');

        $this->data['home_hero'] = [
            'category' => 'Travel & Place',
            'title' => fake()->sentence(8),
            'excerpt' => fake()->unique()->sentences(2, true),
            'author' => 'Lorem Ipsum',
            'date' => $hero_date->format('F d, Y'),
            'date_time' => $hero_date->format('Y-m-d'),
            'read_time' => fake()->numberBetween(1, 5).' min read.',
            'image' => 'assets/images/home-image-3.jpg',
        ];

        $this->data['articles'] = [];

        for ($i = 0; $i < 6; $i++) {

            $article_date = fake()->dateTimeBetween('-1 year', 'now');

            $this->data['articles'][] = [
                'category' => collect($article_topics)->random(),
                'title' => fake()->sentence(8),
                'excerpt' => fake()->sentences(2, true),
                'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                'date' => $article_date->format('F d, Y'),
                'date_time' => $article_date->format('Y-m-d'),
                'read_time' => fake()->numberBetween(1, 5).' min read.',
            ];
        }

        $featured_date = fake()->dateTimeBetween('-1 year', 'now');

        $this->data['featured_pick'] = [
            'category' => 'Travel & Place',
            'title' => fake()->sentence(8),
            'excerpt' => fake()->unique()->sentences(2, true),
            'author' => 'Lorem Ipsum',
            'date' => $hero_date->format('F d, Y'),
            'date_time' => $hero_date->format('Y-m-d'),
            'read_time' => fake()->numberBetween(1, 5).' min read.',
            'image' => 'assets/images/home-image-3.jpg',
        ];

        return view('web.home', $this->data);
    }

    public function about(PageRequest $request, ?string $username = null)
    {
        $user = $this->siteUser($username);
        $this->setSiteData($user);

        $this->data['page_title'] = 'About Us';
        $this->data['page'] = $page = $this->sitePage($user, 'about');
        $this->data['sections'] = $page?->sections ?? collect();
        $this->data['section_articles'] = $this->sectionArticles($page, $user);
        $this->data['employees'] = [];
        for ($i = 0; $i < 8; $i++) {
            $this->data['employees'][] = [
                'name' => fake()->name(),
                'job_title' => fake()->jobTitle(),
            ];
        }

        return view('web.about', $this->data);
    }

    public function contact(PageRequest $request, ?string $username = null)
    {
        $user = $this->siteUser($username);
        $this->setSiteData($user);

        $this->data['page_title'] = 'Contact Us';
        $this->data['page'] = $page = $this->sitePage($user, 'contact');
        $this->data['sections'] = $page?->sections ?? collect();
        $this->data['section_articles'] = $this->sectionArticles($page, $user);

        return view('web.contact', $this->data);
    }

    public function articles(PageRequest $request, ?string $username = null)
    {
        $user = $this->siteUser($username);
        $this->setSiteData($user);

        $article_topics = [
            'Technology',
            'Lifestyle',
            'Health',
            'Fashion',
            'Environment',
            'Culture',
        ];

        $this->data['page_title'] = 'Articles';
        $this->data['page'] = $page = $this->sitePage($user, 'articles');
        $this->data['sections'] = $page?->sections ?? collect();
        $this->data['section_articles'] = $this->sectionArticles($page, $user);
        $this->data['carousel_articles'] = [];
        $this->data['body_articles'] = [];
        $this->data['sidebar_articles'] = [];

        for ($i = 0; $i < 4; $i++) {
            $sub_articles = [];
            for ($j = 0; $j < 4; $j++) {
                $sub_articles[] = [
                    'title' => fake()->unique()->words(2, true),
                    'excerpt' => fake()->unique()->sentences(3, true),
                    'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                    'category' => collect($article_topics)->random(),
                    'read_time' => fake()->numberBetween(1, 5).' min read.',
                ];
            }

            $this->data['carousel_articles'][] = [
                'title' => fake()->unique()->words(2, true),
                'excerpt' => fake()->unique()->sentences(3, true),
                'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                'category' => 'featured',
                'sub_articles' => $sub_articles,
                'read_time' => fake()->numberBetween(1, 5).' min read.',
            ];
        }

        for ($i = 0; $i < 12; $i++) {
            $this->data['body_articles'][] = [
                'title' => fake()->unique()->words(2, true),
                'excerpt' => fake()->unique()->sentences(3, true),
                'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                'category' => collect($article_topics)->random(),
                'read_time' => fake()->numberBetween(1, 5).' min read.',
            ];
        }

        for ($i = 0; $i < 4; $i++) {
            $this->data['sidebar_articles'][] = [
                'title' => fake()->unique()->words(2, true),
                'excerpt' => fake()->unique()->sentences(1, true),
                'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                'category' => collect($article_topics)->random(),
                'read_time' => fake()->numberBetween(1, 5).' min read.',
            ];
        }

        return view('web.articles', $this->data);
    }

    public function article(PageRequest $request, ?string $username = null, ?string $slug = null)
    {
        $user = $this->siteUser($username);
        $this->setSiteData($user);

        $article_topics = [
            'Technology',
            'Lifestyle',
            'Health',
            'Fashion',
            'Environment',
            'Culture',
        ];
        $this->data['page_title'] = 'Some Article';
        $this->data['sidebar_articles'] = [];
        $this->data['articles_url'] = $user
            ? route('web.user.articles', ['username' => $user->username])
            : route('web.articles');

        if ($user && $slug) {
            $article = Article::ownedBy($user->id)->where('slug', $slug)->firstOrFail();

            $this->data['page_title'] = $article->title;
            $this->data['article'] = [
                'title' => $article->title,
                'image' => $article->image_path,
                'category' => $article->category ?: 'Article',
                'date' => $article->created_at?->format('F d, Y'),
                'excerpt' => $article->excerpts,
                'description' => $article->description,
            ];

            $this->data['sidebar_articles'] = Article::ownedBy($user->id)
                ->whereKeyNot($article->getKey())
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Article $sidebarArticle) => [
                    'title' => $sidebarArticle->title,
                    'excerpt' => $sidebarArticle->excerpts,
                    'image' => $sidebarArticle->image_path,
                    'category' => $sidebarArticle->category ?: 'Article',
                    'read_time' => max(1, (int) ceil(str_word_count(strip_tags((string) $sidebarArticle->description)) / 200)).' min read.',
                    'url' => route('web.user.article', [
                        'username' => $user->username,
                        'slug' => $sidebarArticle->slug,
                    ]),
                ]);
        } else {
            $this->data['article'] = [
                'title' => fake()->unique()->words(2, true),
                'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                'category' => collect($article_topics)->random(),
                'date' => fake()->dateTimeBetween('-1 years', 'now')->format('F d, Y'),
                'excerpt' => fake()->sentences(2, true),
            ];

            for ($i = 0; $i < 8; $i++) {
                $this->data['sidebar_articles'][] = [
                    'title' => fake()->unique()->words(2, true),
                    'excerpt' => fake()->unique()->sentences(1, true),
                    'image' => 'assets/images/article_images/'.fake()->numberBetween(1, 11).'.jpg',
                    'category' => collect($article_topics)->random(),
                    'read_time' => fake()->numberBetween(1, 5).' min read.',
                ];
            }
        }

        return view('web.article', $this->data);
    }

    protected function sectionArticles(?Page $page, ?User $user)
    {
        $ids = $page?->sections->pluck('content.article_id')->filter()->unique() ?? collect();

        return Article::ownedBy($user?->id)
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');
    }

    protected function siteUser(?string $username): ?User
    {
        return $username ? User::where('username', $username)->firstOrFail() : null;
    }

    protected function setSiteData(?User $user): void
    {
        $this->data['site_username'] = $user?->username;
        $this->data['site_user_id'] = $user?->id;
        $this->data['website_name'] = $user?->name ?? 'The Blogs';
    }

    protected function sitePage(?User $user, string $slug): ?Page
    {
        return Page::ownedBy($user?->id)
            ->with(['sections' => fn ($query) => $query->visible()->ordered()])
            ->where('slug', $slug)
            ->first();
    }
}
