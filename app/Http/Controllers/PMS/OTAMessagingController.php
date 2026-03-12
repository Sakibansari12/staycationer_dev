<?php

namespace App\Http\Controllers\PMS;

use App\Http\Controllers\Controller;
use App\Services\RentalsUnitedService;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class OTAMessagingController extends Controller
{
    protected $ruService;
    protected $xmlUrl;
    protected $username;
    protected $password;
    protected $apiBase;

    public function __construct(RentalsUnitedService $ruService)
    {
        $this->ruService = $ruService;

        // env se load karo
        $this->xmlUrl   = env('RU_URL');
        $this->username = env('RU_USER_NAME');
        $this->password = env('RU_PASSWORD');
        $this->apiBase  = env('RU_API_BASE');
    }

    // ✅ Inbox (list all threads)
    public function index()
    {
        try {
            $parentId = 141910906;

            $client = new Client();

            $response = $client->get("{$this->apiBase}/api/messaging/threads", [
                'query' => [
                    'parentType' => 'RUReservation',
                    'parentId'   => $parentId,
                ],
                'auth' => [$this->username, $this->password], 
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);

            $data = json_decode($response->getBody(), true);

        } catch (\Exception $e) {
            dd([
                'error' => true,
                'message' => $e->getMessage(),
                'details' => method_exists($e, 'getResponse') && $e->getResponse()
                    ? (string) $e->getResponse()->getBody()
                    : null
            ]);
        }
        //dd($data);
        return view('pms.messages.index', [
            'threads' => $data
        ]);
    }

    // ✅ Show all messages of a thread
    public function show($id)
    {
        $messages = $this->ruService->getMessages($id);

        if (!$messages || !is_array($messages)) {
            return back()->with('error', 'Failed to load messages.');
        }

        return view('pms.messages.show', [
            'messages' => $messages,
            'threadId' => $id
        ]);
    }

    // ✅ Send new message in a thread
    public function send(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $response = $this->ruService->sendMessage($id, $request->message);

        if (!isset($response['id'])) {
            return back()->with('error', 'Failed to send message.');
        }

        return back()->with('success', 'Message sent successfully!');
    }
}

