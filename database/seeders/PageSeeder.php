<?php

namespace Database\Seeders;

use App\Laravel\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $this->seed_page('home', 'Home', 'Stories worth slowing down for.', [
            [
                'type' => 'hero',
                'content' => [
                    'variant' => 'standard',
                    'eyebrow' => 'The Journal',
                    'headline' => 'Stories worth slowing down for.',
                    'subheadline' => 'Essays, interviews, and quiet observations on the things that shape how we live.',
                    'meta' => 'Independent publishing since 2026',
                    'actions' => [
                        ['label' => 'Read the journal', 'url' => '/articles', 'style' => 'primary'],
                        ['label' => 'About us', 'url' => '/about', 'style' => 'outline'],
                    ],
                ],
            ],
            [
                'type' => 'article_list',
                'content' => [
                    'variant' => 'grid',
                    'eyebrow' => 'Latest',
                    'heading' => 'Fresh from the desk',
                    'limit' => 6,
                ],
            ],
            [
                'type' => 'rich_text',
                'content' => [
                    'variant' => 'editorial',
                    'eyebrow' => 'Our promise',
                    'heading' => 'Slow journalism, thoughtfully made.',
                    'body' => "We publish fewer stories, with more care. Each piece is an invitation to pause, look closer, and leave with a new question.\n\nNo infinite feeds. No noise. Just good writing.",
                ],
            ],
        ]);

        $this->seed_page('about', 'About', 'A small studio with a long memory.', [
            [
                'type' => 'hero',
                'content' => [
                    'variant' => 'editorial',
                    'eyebrow' => 'About',
                    'headline' => 'A small studio with a long memory.',
                    'subheadline' => 'We are writers, editors, and designers making room for ideas that deserve more than a scroll.',
                    'meta' => 'Based everywhere, publishing from one quiet corner of the web.',
                    'actions' => [],
                ],
            ],
            [
                'type' => 'rich_text',
                'content' => [
                    'variant' => 'standard',
                    'eyebrow' => 'Why we publish',
                    'heading' => 'Attention is the rarest resource.',
                    'body' => "The Blogs began as a shared notebook between friends who missed the feeling of a well-made magazine.\n\nToday we publish essays and conversations that take their time. We believe a story should earn the minutes it asks for, and that a page can be both beautiful and useful.",
                ],
            ],
            [
                'type' => 'rich_text',
                'content' => [
                    'variant' => 'editorial',
                    'eyebrow' => 'How we work',
                    'heading' => 'Small by design.',
                    'body' => 'We keep the team small, the editing close, and the publishing schedule humane. Every piece is read by at least two editors and designed with the story in mind.',
                ],
            ],
        ]);

        $this->seed_page('contact', 'Contact', "Let's talk.", [
            [
                'type' => 'hero',
                'content' => [
                    'variant' => 'compact',
                    'eyebrow' => 'Contact',
                    'headline' => "Let's talk.",
                    'subheadline' => 'Pitches, partnerships, or a thoughtful hello — we read everything that reaches us.',
                    'meta' => 'We usually reply within two working days.',
                    'actions' => [],
                ],
            ],
            [
                'type' => 'rich_text',
                'content' => [
                    'variant' => 'standard',
                    'eyebrow' => 'Editorial',
                    'heading' => 'Send us a note.',
                    'body' => "For editorial enquiries, write to us with a short introduction and the idea you have in mind. If you are pitching a finished piece, include a link or a few paragraphs rather than a full attachment.\n\nFor everything else — collaborations, corrections, or a kind word — the same address works.",
                ],
            ],
        ]);

        $this->seed_page('articles', 'The Journal', 'Every story, in one place.', [
            [
                'type' => 'hero',
                'content' => [
                    'variant' => 'compact',
                    'eyebrow' => 'The Journal',
                    'headline' => 'Every story, in one place.',
                    'subheadline' => 'Browse the full archive, newest first.',
                    'meta' => '',
                    'actions' => [],
                ],
            ],
        ]);
    }

    private function seed_page(string $slug, string $title, string $description, array $sections): void
    {
        $page = Page::updateOrCreate(
            ['slug' => $slug],
            [
                'title' => $title,
                'status' => 'published',
                'seo_title' => $title.' — The Blogs',
                'seo_description' => $description,
                'published_at' => now(),
            ]
        );

        if ($page->sections()->exists()) {
            return;
        }

        foreach ($sections as $position => $section) {
            $page->sections()->create([
                'type' => $section['type'],
                'content' => $section['content'],
                'position' => $position,
                'is_visible' => true,
            ]);
        }
    }
}
