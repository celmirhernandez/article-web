<?php

namespace App\Laravel\Controllers\BackOffice;

use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;

class ContactMessageController extends MainController
{
    public function index(PageRequest $request)
    {
        $this->data['page_title'] = 'Contact messages';
        $this->data['messages'] = ContactMessage::query()
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('backoffice.contact-messages.index', $this->data);
    }

    public function read(PageRequest $request, $id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->is_read = true;
        $message->save();

        session()->flash('notification-status', 'success');
        session()->flash('notification-msg', 'Message was marked as read.');

        return redirect()->route('backoffice.contact-messages.index');
    }
}
