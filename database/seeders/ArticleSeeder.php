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

            $publishedAt = now()->subDays($data['days_ago'])->setTime(9, 0);

            // Article::$fillable is empty, so assign attributes directly.
            $article->user_id = $user?->id;
            $article->name = $data['name'];
            $article->description = $data['description'];
            $article->content = $data['content'];
            $article->category = $data['category'];
            $article->excerpt = $data['excerpt'];
            $article->seo_title = $data['seo_title'];
            $article->seo_description = $data['seo_description'];
            $article->views_count = $data['views_count'];
            $article->created_at = $publishedAt;
            $article->updated_at = $publishedAt->copy()->addHours(3);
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
                'category' => 'Essay',
                'content' => <<<'HTML'
<p>There is a moment in every draft when the first excitement runs out. The sentence that felt inevitable at midnight looks ordinary in the morning. This is not a sign that the work has failed. It is the point at which the work actually begins.</p>

<p>Good writing is less about inspiration than attention. The writers we return to are rarely the fastest. They are the ones who kept looking after the first idea ran out, who noticed the small wrongness in a paragraph and stayed with it until the paragraph told the truth.</p>

<h2>The first draft is a question</h2>

<p>A first draft is not an answer. It is a way of asking the page what you think. You write to find the shape of a thought, and the shape is usually different from the one you had in mind. That difference is not an inconvenience. It is the useful part.</p>

<p>This is why rewriting feels less like polishing and more like listening. You are not decorating a finished idea. You are finding out which idea you actually had.</p>

<h2>Attention is the work</h2>

<p>Attention is a discipline before it is a talent. It means reading your own sentences without flinching, noticing where the rhythm goes slack, and resisting the urge to explain what the image already said. It means cutting the sentence that only exists to reassure you.</p>

<p>The work is rarely dramatic. It is a comma moved, a paragraph lifted, a beginning that arrives three sentences too late. Done patiently, these small decisions add up to a voice.</p>

<h2>A practice, not a mood</h2>

<p>Waiting for the right mood is a way of postponing the work. A practice is simpler: show up, read closely, change one thing, return tomorrow. Some days will produce a page. Some days will produce a better question. Both count.</p>

<blockquote>The best draft is not the one that arrives fully formed. It is the one you were willing to revise until it sounded like someone telling the truth.</blockquote>

<p>Patience is not passive. It is the active choice to stay with a sentence until it earns its place. That choice, repeated, is what separates writing that is merely finished from writing that is worth returning to.</p>
HTML,
                'excerpt' => 'The writers we return to are rarely the fastest. They are the ones who kept looking after the first idea ran out.',
                'seo_title' => 'The Quiet Discipline of Good Writing — The Blogs',
                'seo_description' => 'Good writing is less about inspiration than attention. A practical case for patience, revision, and staying with the sentence.',
                'views_count' => 1284,
                'days_ago' => 2,
            ],
            [
                'name' => 'Notes from a Small Studio',
                'description' => 'What we learned by keeping the team small on purpose.',
                'category' => 'Studio Notes',
                'content' => <<<'HTML'
<p>We started with a shared notebook and a rule: publish only what we would read twice. The notebook was not a manifesto. It was a place to put sentences we were not ready to defend, links we could not stop thinking about, and the occasional photograph of a chair that seemed to explain something about a room.</p>

<p>Keeping the team small has kept that rule honest. Fewer people means fewer meetings, closer editing, and a publishing schedule that leaves room for life. It also means every piece carries a visible fingerprint, which is exactly the point.</p>

<h2>The shared notebook</h2>

<p>The notebook became our first editor. If an idea could survive a week in its pages, it was probably worth a draft. If it could not, we had lost nothing but a line in a margin. This sounds romantic. In practice, it was mostly a way to stop ourselves from publishing the first thing that felt clever.</p>

<p>We still keep it. The entries are shorter now, and more of them are questions. A question is a better seed than an opinion, because it leaves room for the piece to surprise the person writing it.</p>

<h2>The second-read rule</h2>

<p>The second-read rule is simple: before anything goes out, one person who did not write it reads it twice. The first read is for sense. The second is for the sentence that is only there because the writer liked the sound of it.</p>

<p>This is not a committee. It is a pause. The writer keeps the final call, but the pause makes the call deliberate.</p>

<h2>What smallness protects</h2>

<p>Small teams are not automatically better. They are simply easier to keep honest. There is nowhere to hide a bad piece behind a large calendar. There is also less distance between the person who has the idea and the person who has to edit it.</p>

<ul>
    <li>Publish less, but publish work you would read twice.</li>
    <li>Let one person read it cold before anyone defends it.</li>
    <li>Leave room in the schedule for the piece that refuses to be rushed.</li>
</ul>

<p>That is most of what we have learned. The rest is just the notebook, filling up again.</p>
HTML,
                'excerpt' => 'A shared notebook, a second-read rule, and a publishing schedule that leaves room for life.',
                'seo_title' => 'Notes from a Small Studio — The Blogs',
                'seo_description' => 'What a deliberately small editorial team learned about focus, editing, and publishing only work worth reading twice.',
                'views_count' => 876,
                'days_ago' => 9,
            ],
            [
                'name' => 'An Argument for Slower Reading',
                'description' => 'The case for finishing fewer things, more completely.',
                'category' => 'Essay',
                'content' => <<<'HTML'
<p>Reading slowly is not a luxury; it is a way of respecting the work. A sentence read twice gives more than two sentences read once. This is not an argument against abundance. It is an argument for choosing what deserves your attention and then giving it fully.</p>

<p>Most of us do not need more to read. We need a better way to decide what to keep. The feed is not the problem. The problem is the habit of treating every interesting thing as though it were equally urgent.</p>

<h2>The economics of attention</h2>

<p>Attention is not a moral virtue. It is a finite resource, and every piece of writing asks for a piece of it. A headline asks for a second. A paragraph asks for a minute. A book asks for a season. The trouble starts when we pay the price of a book for the return of a headline.</p>

<p>Slower reading begins with a smaller question: what is this piece asking me to do? Some writing wants to be skimmed. Some wants to be argued with. Some wants to be read aloud. Knowing the difference is half the work.</p>

<h2>A sentence read twice</h2>

<p>The second read is where the sentence becomes yours. The first read tells you what it says. The second tells you how it says it, and why that matters. You notice the turn at the comma, the word that is doing more than its share, the place where the writer trusts you enough to stop explaining.</p>

<p>This is also how you learn to write. You cannot absorb a voice by scrolling past it. You have to stay long enough for the rhythm to become audible.</p>

<h2>Abundance is not the enemy</h2>

<p>There is more good writing available now than at any point in history. That is a gift, not a failure of discipline. The answer is not to close the door. The answer is to choose more deliberately when you open it.</p>

<blockquote>Read as though the next hour is a place you will have to live in. You will choose differently.</blockquote>

<p>Finish fewer things, more completely. Let the good sentence do its work. Then go back and read it again.</p>
HTML,
                'excerpt' => 'A sentence read twice gives more than two sentences read once.',
                'seo_title' => 'An Argument for Slower Reading — The Blogs',
                'seo_description' => 'Slower reading is not a luxury. It is a way of choosing what deserves attention and giving it fully.',
                'views_count' => 642,
                'days_ago' => 21,
            ],
            [
                'name' => 'How a Story Finds Its Shape',
                'description' => 'Editing is where the story decides what it wants to be.',
                'category' => 'Craft',
                'content' => <<<'HTML'
<p>Stories rarely arrive in order. They arrive as fragments, notes, and half-heard conversations, and the editor's job is to find the shape already hiding inside them. The first draft is not a container for the story. It is the material from which the story can be built.</p>

<p>That work is mostly subtraction. Cut the throat-clearing, keep the surprises, and let the ending arrive earlier than feels comfortable. The story usually knows more than the writer does. Editing is how the writer catches up.</p>

<h2>Fragments are not a draft</h2>

<p>A fragment has energy because it is unburdened by explanation. A draft has to carry the reader from one moment to the next. The gap between the two is not a failure of talent. It is the actual work of composition.</p>

<p>Start by laying the fragments out where you can see them. Move them around before you smooth them. The order that makes emotional sense is often different from the order in which the events happened.</p>

<h2>Editing as subtraction</h2>

<p>The first thing to cut is usually the beginning. We clear our throats before we speak, and we do the same on the page. The real first line is often hiding in the second paragraph, waiting for us to get out of its way.</p>

<p>Then look for repetition. Not the deliberate kind, where an image returns with new meaning, but the anxious kind, where the writer explains the same feeling twice because they are not sure the reader got it. Trust the reader. Cut the second explanation.</p>

<h2>The ending arrives early</h2>

<p>Most endings are already present before the writer is ready to stop. The scene that feels like a resolution is often the real ending, followed by a few paragraphs of reluctance. Read the piece out loud and notice where your attention relaxes. That is usually the place.</p>

<ul>
    <li>Cut the first paragraph and see what the piece becomes.</li>
    <li>Mark every sentence that explains an emotion already shown.</li>
    <li>Read the last page first. If it still lands, keep it.</li>
</ul>

<p>Shape is not imposed from outside. It is discovered by removing everything that is not the story. The work is patient, unglamorous, and occasionally surprising. That is why it is worth doing.</p>
HTML,
                'excerpt' => 'Stories rarely arrive in order. The editor finds the shape already hiding in the fragments.',
                'seo_title' => 'How a Story Finds Its Shape — The Blogs',
                'seo_description' => 'A practical look at editing as subtraction: cut the throat-clearing, keep the surprises, and let the ending arrive early.',
                'views_count' => 418,
                'days_ago' => 35,
            ],
        ];
    }
}
