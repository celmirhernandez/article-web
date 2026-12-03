<?php

namespace Database\Seeders;

use App\Laravel\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Seed sample contact messages.
     */
    public function run(): void
    {
        foreach ($this->messages() as $data) {
            // shortcut: keyed on email+message, so editing a seeded message's text creates a duplicate on re-seed; add a stable key if messages need editing.
            ContactMessage::query()->firstOrCreate(
                ['email' => $data['email'], 'message' => $data['message']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'is_read' => $data['is_read'],
                ]
            );
        }
    }

    private function messages(): array
    {
        return [
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@example.com',
                'phone' => '+63 917 555 0142',
                'message' => 'Hi, I enjoyed the piece on slower reading. Do you accept guest contributions? I write about rural libraries and would love to share a story.',
                'is_read' => false,
            ],
            [
                'name' => 'Daniel Reyes',
                'email' => 'daniel.reyes@example.com',
                'phone' => null,
                'message' => 'The article about small studios resonated with our team. Would it be possible to reprint it in our monthly newsletter with credit?',
                'is_read' => false,
            ],
            [
                'name' => 'Aisha Rahman',
                'email' => 'aisha.rahman@example.com',
                'phone' => '+63 918 555 0199',
                'message' => 'I found a broken link in the footer of the contact page. Everything else looks great.',
                'is_read' => true,
            ],
            [
                'name' => 'Tomas Cruz',
                'email' => 'tomas.cruz@example.com',
                'phone' => null,
                'message' => 'Do you offer writing workshops for beginners? I would like to know the schedule and fees.',
                'is_read' => false,
            ],
            [
                'name' => 'Elena Villanueva',
                'email' => 'elena.villanueva@example.com',
                'phone' => '+63 920 555 0177',
                'message' => 'Thank you for the editing notes in your last post. They changed how I approach my second drafts.',
                'is_read' => true,
            ],
        ];
    }
}
