<?php

namespace App\Laravel\Controllers\Api\Admin;

use App\Laravel\Controllers\Api\Controller;
use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\PageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ContactMessageTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactMessageController extends Controller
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

        $messages = ContactMessage::query()->latest()->paginate($per_page);

        $this->response['status'] = true;
        $this->response['status_code'] = 'CONTACT_MESSAGE_LIST';
        $this->response['msg'] = 'Contact message list.';
        $this->response = array_merge($this->response, $this->response_pagination($messages));
        $this->response['data'] = $this->transformer->transform($messages, new ContactMessageTransformer, 'collection');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function show(PageRequest $request, $id = null)
    {
        $message = ContactMessage::find($id);

        if (! $message) {
            $this->response['status'] = false;
            $this->response['status_code'] = 'CONTACT_MESSAGE_NOT_FOUND';
            $this->response['msg'] = 'Contact message not found.';
            $this->response_code = 404;

            goto callback;
        }

        $this->response['status'] = true;
        $this->response['status_code'] = 'CONTACT_MESSAGE_DETAIL';
        $this->response['msg'] = 'Contact message details.';
        $this->response['data'] = $this->transformer->transform($message, new ContactMessageTransformer, 'item');
        $this->response_code = 200;

        callback:
        return response()->json($this->api_response($this->response), $this->response_code);
    }

    public function read(PageRequest $request, $id = null)
    {
        $message = ContactMessage::findOrFail($id);

        DB::beginTransaction();

        try {
            $message->is_read = true;
            $message->save();

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_MESSAGE_READ';
            $this->response['msg'] = 'Contact message was marked as read.';
            $this->response['data'] = $this->transformer->transform($message, new ContactMessageTransformer, 'item');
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
