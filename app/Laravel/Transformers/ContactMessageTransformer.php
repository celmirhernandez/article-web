<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\ContactMessage;
use App\Laravel\Traits\ResponseGenerator;
use League\Fractal\TransformerAbstract;

class ContactMessageTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(ContactMessage $message)
    {
        return [
            'id' => $message->id ?: 0,
            'name' => $message->name ?: '',
            'email' => $message->email ?: '',
            'phone' => $message->phone ?: '',
            'message' => $message->message ?: '',
            'is_read' => (bool) $message->is_read,
            'date_created' => $this->date_response($message->created_at),
        ];
    }
}
