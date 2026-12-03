<?php

namespace App\Laravel\Controllers\Api;

use App\Laravel\Models\ContactMessage;
use App\Laravel\Requests\Api\ContactMessageRequest;
use App\Laravel\Traits\ResponseGenerator;
use App\Laravel\Transformers\ContactMessageTransformer;
use App\Laravel\Transformers\TransformerManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactMessageController extends Controller
{
    use ResponseGenerator;

    protected $data;

    protected $response;

    protected $response_code;

    protected $transformer;

    public function __construct()
    {
        parent::__construct();
        $this->transformer = new TransformerManager;
    }

    public function store(ContactMessageRequest $request)
    {
        DB::beginTransaction();

        try {
            $message = ContactMessage::create($request->validated());

            DB::commit();

            $this->response['status'] = true;
            $this->response['status_code'] = 'CONTACT_MESSAGE_CREATED';
            $this->response['msg'] = 'Contact message was successfully sent.';
            $this->response['data'] = $this->transformer->transform($message, new ContactMessageTransformer, 'item');
            $this->response_code = 201;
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
