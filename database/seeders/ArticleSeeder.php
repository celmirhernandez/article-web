<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed the sample articles.
     */
    public function run(): void
    {
        $user = User::query()
            ->where('email', env('USER_EMAIL', 'user@example.com'))
            ->first();

        foreach ($this->articles() as $data) {
            // shortcut: match by name, so renaming a seeded article creates a duplicate on re-seed; add a slug/unique key if articles get renamed.
            $article = Article::withTrashed()
                ->where('name', $data['name'])
                ->first() ?? new Article;

            // Article::$fillable is empty, so assign attributes directly.
            $article->user_id = $user?->id;
            $article->name = $data['name'];
            $article->description = $data['description'];
            $article->content = $data['content'];
            $article->excerpt = $data['excerpt'];
            $article->seo_title = $data['seo_title'];
            $article->seo_description = $data['seo_description'];
            $article->views_count = $data['views_count'];
            $article->deleted_at = null;
            $article->save();
        }
    }

    private function articles(): array
    {
        return [
            [
                'name' => 'The Quiet Discipline of Good Writing',
                'description' => 'Why the best drafts come from patience, not speed.',
                'content' => "Good writing is less about inspiration than attention. The writers we return to are rarely the fastest; they are the ones who kept looking after the first idea ran out.\n\nA first draft is a question. A second draft is an answer you can live with. Give each one the time it asks for.",
                'excerpt' => 'Good writing is less about inspiration than attention.',
                'seo_title' => 'The Quiet Discipline of Good Writing — The Blogs',
                'seo_description' => 'Why the best drafts come from patience, not speed.',
                'views_count' => 128,
            ],
            [
                'name' => 'Notes from a Small Studio',
                'description' => 'What we learned by keeping the team small on purpose.',
                'content' => "We started with a shared notebook and a rule: publish only what we would read twice. Keeping the team small has kept that rule honest.\n\nFewer people means fewer meetings, closer editing, and a publishing schedule that leaves room for life. It also means every piece carries a visible fingerprint, which is exactly the point.",
                'excerpt' => 'What we learned by keeping the team small on purpose.',
                'seo_title' => 'Notes from a Small Studio — The Blogs',
                'seo_description' => 'What we learned by keeping the team small on purpose.',
                'views_count' => 74,
            ],
            [
                'name' => 'An Argument for Slower Reading',
                'description' => 'The case for finishing fewer things, more completely.',
                'content' => "Reading slowly is not a luxury; it is a way of respecting the work. A sentence read twice gives more than two sentences read once.\n\nThis is not an argument against abundance. It is an argument for choosing what deserves your attention and then giving it fully.",
                'excerpt' => 'The case for finishing fewer things, more completely.',
                'seo_title' => 'An Argument for Slower Reading — The Blogs',
                'seo_description' => 'The case for finishing fewer things, more completely.',
                'views_count' => 56,
            ],
            [
                'name' => 'How a Story Finds Its Shape',
                'description' => 'Editing is where the story decides what it wants to be.',
                'content' => "Stories rarely arrive in order. They arrive as fragments, notes, and half-heard conversations, and the editor's job is to find the shape already hiding inside them.\n\nThat work is mostly subtraction. Cut the throat-clearing, keep the surprises, and let the ending arrive earlier than feels comfortable.",
                'excerpt' => 'Editing is where the story decides what it wants to be.',
                'seo_title' => 'How a Story Finds Its Shape — The Blogs',
                'seo_description' => 'Editing is where the story decides what it wants to be.',
                'views_count' => 41,
            ],
        ];
    }
}
