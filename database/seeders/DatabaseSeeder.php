<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
use App\Laravel\Models\PageSection;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $demo = User::withTrashed()->firstOrNew(['username' => 'demo']);

        $demo->name = 'The Blogs Editorial';
        $demo->email = 'demo@example.com';
        $demo->password = 'password';
        $demo->email_verified_at = now();
        $demo->save();

        if ($demo->trashed()) {
            $demo->restore();
        }

        $demo->provisionPages();

        $articles = $this->seedArticles($demo);
        $pages = $demo->pages()
            ->whereIn('slug', ['home', 'articles', 'about', 'contact'])
            ->get()
            ->keyBy('slug');

        $this->seedSections($demo, $pages, $articles);
    }

    /**
     * @return list<Article>
     */
    private function seedArticles(User $demo): array
    {
        $articles = [];

        foreach ($this->articleDefinitions() as $index => $definition) {
            $article = Article::withTrashed()->updateOrCreate(
                [
                    'user_id' => $demo->id,
                    'slug' => Str::slug($definition['title']),
                ],
                [
                    'title' => $definition['title'],
                    'category' => $definition['category'],
                    'excerpts' => $definition['excerpts'],
                    'description' => implode('', $definition['body']),
                    'image_path' => null,
                ]
            );

            if ($article->trashed()) {
                $article->restore();
            }

            $publishedAt = now()->subDays($index * 2);

            $article->timestamps = false;
            $article->forceFill([
                'created_at' => $publishedAt,
                'updated_at' => $publishedAt,
            ])->saveQuietly();
            $article->timestamps = true;

            $articles[] = $article;
        }

        return $articles;
    }

    /**
     * @param  Collection<string, Page>  $pages
     * @param  list<Article>  $articles
     */
    private function seedSections(User $demo, Collection $pages, array $articles): void
    {
        $latest = $articles[0];
        $second = $articles[1] ?? $latest;

        $definitions = [
            'home' => [
                [
                    'type' => 'hero',
                    'content' => [
                        'variant' => 'home',
                        'article_id' => $latest->id,
                        'title' => null,
                        'category' => null,
                        'deck' => null,
                        'cta_label' => 'Read Story',
                        'url' => null,
                    ],
                    'image_path' => 'assets/images/home-image-3.jpg',
                    'image_alt' => 'A quiet reading corner with books and a cup of coffee',
                ],
                [
                    'type' => 'article_list',
                    'content' => [
                        'variant' => 'default',
                        'title' => 'Latest Articles',
                        'limit' => 6,
                        'cta_label' => 'View all articles',
                        'url' => null,
                    ],
                ],
            ],
            'articles' => [
                [
                    'type' => 'hero',
                    'content' => [
                        'variant' => 'articles',
                        'article_id' => $second->id,
                        'title' => 'Stories and Ideas',
                        'category' => null,
                        'deck' => 'A slower look at the people, places, and ideas shaping everyday life.',
                        'cta_label' => 'Browse Articles',
                        'url' => null,
                    ],
                ],
                [
                    'type' => 'article_list',
                    'content' => [
                        'variant' => 'default',
                        'title' => 'All Articles',
                        'limit' => 9,
                        'cta_label' => null,
                        'url' => null,
                    ],
                ],
            ],
            'about' => [
                [
                    'type' => 'hero',
                    'content' => [
                        'variant' => 'about',
                        'article_id' => null,
                        'title' => 'About The Blogs',
                        'category' => null,
                        'deck' => 'We publish considered stories about culture, work, health, and the quiet details that make a life.',
                        'cta_label' => 'Get in touch',
                        'url' => route('web.user.contact', ['username' => $demo->username]),
                    ],
                ],
            ],
            'contact' => [
                [
                    'type' => 'hero',
                    'content' => [
                        'variant' => 'contact',
                        'article_id' => null,
                        'title' => 'Get in Touch',
                        'category' => null,
                        'deck' => 'Story ideas, corrections, and reader letters are always welcome. We read every note.',
                        'cta_label' => 'Email the editors',
                        'url' => 'mailto:hello@theblogs.test',
                    ],
                ],
            ],
        ];

        foreach ($definitions as $slug => $sections) {
            $page = $pages->get($slug);

            if (! $page) {
                continue;
            }

            foreach ($sections as $index => $definition) {
                PageSection::updateOrCreate(
                    [
                        'page_id' => $page->id,
                        'position' => $index + 1,
                    ],
                    [
                        'type' => $definition['type'],
                        'content' => $definition['content'],
                        'is_visible' => true,
                        'image_path' => $definition['image_path'] ?? null,
                        'image_alt' => $definition['image_alt'] ?? null,
                    ]
                );
            }
        }
    }

    /**
     * @return list<array{title: string, category: string, excerpts: string, body: list<string>}>
     */
    private function articleDefinitions(): array
    {
        return [
            [
                'title' => 'The Quiet Rise of the Neighborhood Bookshop',
                'category' => 'Culture',
                'excerpts' => 'Independent bookshops are opening again, not as retail stores but as rooms for conversation, slowness, and the occasional very good cup of coffee.',
                'body' => [
                    '<p>On a Tuesday morning in a small town, the lights come on behind a hand-painted sign and someone sets a pot of coffee to brew. There is no queue at the door. There is no algorithm deciding what sits on the table. There are just shelves, a few chairs, and a bookseller who has read most of what is on them.</p>',
                    '<h2>A different kind of retail</h2>',
                    '<p>The neighborhood bookshop is not a new idea, but its recent return is not a nostalgia story. It is a response to a kind of shopping that has become frictionless to the point of forgetfulness. People still want a place to browse without being measured, to ask a question without a chat window, and to leave with something they did not know they were looking for.</p>',
                    '<blockquote><p>“We are not competing with the algorithm,” one bookseller says. “We are offering the opposite of it: a room where you can change your mind.”</p></blockquote>',
                    '<p>The economics remain difficult. Rents rise, margins are thin, and online discounts are relentless. Yet the shops that survive tend to share a few habits: a carefully edited table, a calendar of small events, and a willingness to order the odd book that only one person in town will want. The result is less a store than a living index of the neighborhood itself.</p>',
                ],
            ],
            [
                'title' => 'What a Week Without Notifications Taught Me',
                'category' => 'Lifestyle',
                'excerpts' => 'Turning off every badge, banner, and buzz was supposed to be a productivity experiment. It turned into a lesson about attention.',
                'body' => [
                    '<p>The first day was mostly withdrawal. I reached for my phone in the same way a person checks a pocket for keys, only to find a screen with nothing to tell me. By the afternoon I had opened and closed the same three apps without reading anything. The silence was not peaceful. It was loud.</p>',
                    '<h2>The noise was not the work</h2>',
                    '<p>What I noticed by the third day was that the notifications had been doing something subtler than interrupting me. They had been setting the agenda. Each buzz implied a small obligation: answer this, look at that, do not miss the other thing. Without them, the day felt strangely shapeless, and then, gradually, spacious.</p>',
                    '<p>I did not become dramatically more productive. I did read a whole chapter without stopping, take a walk without a podcast, and finish a conversation without glancing down. None of that is a metric, which may be the point. The experiment did not optimize my attention. It returned a little of it.</p>',
                    '<blockquote><p>“The opposite of distraction is not focus,” the writer Oliver Burkeman notes. “It is traction.”</p></blockquote>',
                    '<p>I have turned a few notifications back on since. The important ones, or the ones I have decided are important. The rest can wait in the quiet, where they belong.</p>',
                ],
            ],
            [
                'title' => 'The New Rules of Slow Travel',
                'category' => 'Travel & Place',
                'excerpts' => 'Fewer cities, longer stays, and one good neighborhood: a quieter way to see a place is gaining ground.',
                'body' => [
                    '<p>The itinerary used to be a checklist: three cities in five days, a photo at every landmark, a restaurant recommended by a stranger online. Slow travel proposes something less efficient and more memorable. Stay in one place long enough to find a favorite bakery, a quiet bench, and the hour when the light changes.</p>',
                    '<h2>Stay long enough to be bored</h2>',
                    '<p>Boredom, it turns out, is a useful travel skill. It is the point at which a place stops performing for you and starts simply being itself. You notice the woman who opens the flower stall every morning, the dog that sleeps in the same doorway, the way the neighborhood empties at lunch. These are not attractions. They are the texture of a life.</p>',
                    '<blockquote><p>“I stopped trying to see everything,” a traveler in Lisbon says. “And for the first time I felt like I had actually been somewhere.”</p></blockquote>',
                    '<p>Slow travel is not a moral achievement, and it is not available to everyone. But as a way of spending a week, it is remarkably generous. It asks for curiosity instead of stamina, and it leaves room for the accidental afternoon that becomes the story you tell afterward.</p>',
                ],
            ],
            [
                'title' => 'Why Small Gardens Are Having a Moment',
                'category' => 'Environment',
                'excerpts' => 'Balconies, windowsills, and shared courtyards are becoming the most interesting growing spaces in the city.',
                'body' => [
                    '<p>A row of herbs on a windowsill will not feed a city. But it can change the way a person looks at a window. Across dense neighborhoods, small gardens are spreading: a tomato plant on a balcony, a shared bed in a courtyard, a bucket of potatoes by a back door. The scale is modest. The shift in attention is not.</p>',
                    '<h2>The balcony harvest</h2>',
                    '<p>What grows well in small spaces is often what tastes best fresh: herbs, salad leaves, chilies, cherry tomatoes, and the kind of beans that reward a daily glance. The constraints are real—sun, water, weight, and neighbors—but they also make the garden legible. You learn what a plant needs because you see it every morning.</p>',
                    '<ul><li>Start with herbs that forgive neglect: rosemary, mint, and thyme.</li><li>Use the deepest pots you can reasonably lift, and make sure water can drain.</li><li>Grow one thing you actually like to eat, rather than ten things you feel guilty about.</li></ul>',
                    '<p>The wider benefit is quieter. A small garden makes heat, rain, and insects visible again. It turns a ledge into a habitat and a daily routine into a small act of care. In a city, that is not a trivial thing.</p>',
                ],
            ],
            [
                'title' => 'The Case for a Four-Day Workweek',
                'category' => 'Business',
                'excerpts' => 'The strongest argument for a shorter week is not productivity. It is the kind of attention a rested team can bring to the work.',
                'body' => [
                    '<p>The four-day workweek is usually argued in the language of output: fewer hours, same results, happier people. The trials are promising, but the debate often misses the more interesting change. A shorter week does not simply compress the same work. It forces a team to decide what the work actually is.</p>',
                    '<h2>Fewer hours, better questions</h2>',
                    '<p>When Friday disappears, meetings that existed to fill a slot begin to look expensive. Status updates that could be written become obvious. The question shifts from “How do we fit everything in?” to “What deserves the time we have?” That is a harder question, and a more useful one.</p>',
                    '<blockquote><p>“We did not get faster,” a operations lead says. “We got clearer about what we were doing.”</p></blockquote>',
                    '<p>None of this is automatic. A shorter week can become a frantic sprint if the same expectations remain. The organizations that benefit tend to protect the boundary, measure outcomes rather than presence, and accept that some things will take an extra day. The reward is not a perfect system. It is a little more room to think.</p>',
                ],
            ],
            [
                'title' => 'How to Build a Reading Habit That Lasts',
                'category' => 'Lifestyle',
                'excerpts' => 'Forget the reading challenges. The habit sticks when the book is already on the table and the phone is in the other room.',
                'body' => [
                    '<p>Most reading resolutions fail for an unglamorous reason: the book is not where the reader is. It sits on a shelf upstairs while the phone charges by the bed. The habit is not a matter of willpower. It is a matter of arrangement.</p>',
                    '<h2>Make it easy to begin</h2>',
                    '<p>The readers who keep going tend to leave a book in the path of their day. A few pages with morning coffee, a chapter on the train, ten minutes before the lights go out. The amount matters less than the return. A habit is built by coming back, not by reading impressively.</p>',
                    '<ul><li>Keep one book visible and within reach.</li><li>Put the phone in another room for the first ten minutes.</li><li>Allow yourself to abandon a book you do not want to return to.</li></ul>',
                    '<p>There is no prize for finishing every volume. The point is to keep a door open, so that on the days when you need a book, one is already waiting.</p>',
                ],
            ],
            [
                'title' => 'The Return of the Handwritten Letter',
                'category' => 'Culture',
                'excerpts' => 'In a year of fast messages, a slow letter arrives with a different kind of weight.',
                'body' => [
                    '<p>A letter arrives in a stack of bills and catalogues, and it is immediately obvious. The envelope is heavier than it looks. The handwriting is familiar in a way that a username never is. You wait until you can sit down to open it.</p>',
                    '<h2>The postmark as a pause</h2>',
                    '<p>Part of the pleasure is the delay. A message sent instantly asks for an instant reply; a letter acknowledges that time has passed and that the sender chose to spend some of it. The form itself is a kind of attention.</p>',
                    '<blockquote><p>“I write letters because I want to be slower than I am,” one correspondent says. “The paper makes me finish a thought.”</p></blockquote>',
                    '<p>The revival is small and mostly private. People write to grandparents, old friends, and the occasional stranger. They use good pens and imperfect stationery. The letters are not archived or optimized. They are read, kept for a while, and sometimes answered. That may be enough.</p>',
                ],
            ],
            [
                'title' => 'A Field Guide to Better Sleep',
                'category' => 'Health',
                'excerpts' => 'Sleep is not a performance to optimize. It is a room you have to walk into slowly.',
                'body' => [
                    '<p>Sleep advice has become another thing to fail at. Trackers score the night, apps suggest the ideal bedtime, and the pressure to sleep well makes sleeping harder. The useful advice is less ambitious: give the body a runway, and stop asking it to land on command.</p>',
                    '<h2>The evening runway</h2>',
                    '<p>The hour before bed is not a separate project. It is a transition. Dim the lights, lower the volume, and choose something that does not ask to be finished. A warm shower helps because the body cools afterward. A boring book helps for the same reason.</p>',
                    '<ul><li>Keep the wake-up time steady, even after a poor night.</li><li>Get daylight early, ideally outdoors.</li><li>Leave the phone outside the bedroom if you can.</li></ul>',
                    '<p>None of this guarantees a perfect night. Bodies are not machines, and sleep is not a score. The aim is simply to make the room easier to enter, and to let the rest be rest.</p>',
                ],
            ],
            [
                'title' => 'The Materials Making Fashion Less Wasteful',
                'category' => 'Fashion',
                'excerpts' => 'From mushroom leather to recycled wool, the most interesting work in fashion right now is happening in the fabric.',
                'body' => [
                    '<p>The most radical garment in a fashion show is often invisible from the runway. It is the fabric: a wool woven from offcuts, a lining made from recycled bottles, a dye process that uses less water. The industry’s environmental problems are enormous, and no single material solves them. But the material is where the experiments are happening.</p>',
                    '<h2>The fabric is the story</h2>',
                    '<p>New materials arrive with bold claims and long timelines. Mushroom leather, lab-grown fibers, and recycled blends all promise less waste, but they also raise questions about durability, scale, and what happens at the end of a garment’s life. The most convincing work tends to be less spectacular: better wool, repaired seams, and clothes designed to be altered.</p>',
                    '<blockquote><p>“The most sustainable garment is the one you already own,” a designer says. “The second most sustainable is the one you can mend.”</p></blockquote>',
                    '<p>That is a harder sell than a new fabric. It asks consumers to keep things, and brands to make keeping possible. The interesting work is happening in both directions at once.</p>',
                ],
            ],
            [
                'title' => 'Inside the Revival of Analog Photography',
                'category' => 'Technology',
                'excerpts' => 'Film is slow, expensive, and imperfect. That is exactly why a new generation is picking it up.',
                'body' => [
                    '<p>The camera is older than the photographer. It has a light meter that may be wrong and a shutter that sounds like a small door closing. There is no screen to check. The photograph will not exist until the roll is finished, developed, and scanned. That wait is the appeal.</p>',
                    '<h2>Waiting for the frame</h2>',
                    '<p>Digital photography made every image immediate and essentially free. Film restores a cost to the decision. With thirty-six frames on a roll, a photographer has to choose. The constraint does not make the pictures better by itself, but it changes the way the photographer pays attention.</p>',
                    '<blockquote><p>“I take fewer photographs,” one young photographer says. “But I remember taking them.”</p></blockquote>',
                    '<p>The revival is not a rejection of digital tools. Most film photographers scan and share their work online. It is a correction, a way of keeping one slow practice inside a fast life. The grain, the color shifts, and the occasional light leak are part of the bargain. So is the waiting.</p>',
                ],
            ],
            [
                'title' => 'The Art of Cooking for One',
                'category' => 'Food',
                'excerpts' => 'Cooking for yourself is not a scaled-down version of cooking for a family. It is its own pleasure.',
                'body' => [
                    '<p>The recipes are written for four. The packages are sized for a crowd. Cooking for one can feel like a chore of fractions, a constant negotiation with leftovers. But it is also a chance to eat exactly what you want, when you want it, without apology.</p>',
                    '<h2>A small, good dinner</h2>',
                    '<p>The best single-portion meals are not sad versions of larger ones. They are quick, seasonal, and built around one good ingredient: a piece of fish, a handful of greens, an egg, a ripe tomato. The cooking is simple because the eating is the point.</p>',
                    '<ul><li>Keep a few pantry anchors: good olive oil, tinned beans, rice, and a hard cheese.</li><li>Buy smaller quantities of fresh things, more often.</li><li>Cook once, but change the meal the second time: a grain bowl becomes a soup.</li></ul>',
                    '<p>There is a particular pleasure in setting a table for one. A real plate, a real glass, a chair by the window. The meal does not need an audience to count.</p>',
                ],
            ],
            [
                'title' => 'What Cities Can Learn From Their Quietest Streets',
                'category' => 'Design',
                'excerpts' => 'The best urban lessons are often found on the blocks that never make the postcard.',
                'body' => [
                    '<p>The famous street has the lights, the crowds, and the photographs. The quiet street has the things that make a city livable: a bench in the shade, a corner shop, a tree that has been there longer than the building beside it. Planners are paying attention again.</p>',
                    '<h2>The street as a room</h2>',
                    '<p>A good quiet street is not empty. It is calibrated. There is enough width for people to pass, enough shade to pause, and enough variety that a short walk feels like a series of small rooms. The details are ordinary—a low wall, a doorway, a window box—and they are also the reason people linger.</p>',
                    '<blockquote><p>“We spend so much time designing the destination,” an urbanist says. “The street between destinations is where life actually happens.”</p></blockquote>',
                    '<p>The lesson is not to make every street quiet. It is to notice what quiet streets already do well, and to protect it when the next development arrives. The best urban design is often a form of attention rather than addition.</p>',
                ],
            ],
        ];
    }
}
