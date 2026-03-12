<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RentalsUnitedService
{
    protected $restUrl;
    protected $xmlUrl;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->restUrl = rtrim(env('RU_API_BASE'), '/');
        $this->xmlUrl = env('RU_URL');
        $this->username = env('RU_USER_NAME');
        $this->password = env('RU_PASSWORD');
    }

    /**
     * ✅ Authenticate & get Bearer token (cached for 55 minutes)
     */
    public function authenticate()
{
    return Cache::remember('ru_rest_master_token', 3600, function () {
        $response = Http::asForm()->post('https://webapi.rentalsunited.com/whitepms/oauth2/token', [
            'grant_type' => 'password',
            'username'   => $this->username,
            'password'   => $this->password,
        ]);

        if ($response->failed()) {
            throw new \Exception('REST Auth failed: '.$response->body());
        }

        return $response->json()['access_token'];
    });
}


/* protected function client()
    {
        return Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->withBasicAuth($this->username, $this->password);
    } */

         /* $out_put = $this->client()->post("{$this->restUrl}/messaging/threads")->json();
     dd($out_put); */

    /**
     * ✅ Get all threads (REST API)
     */
   /*  public function getThreads($channel = null)
{
    
    $token = $this->authenticate();

    $response = Http::withToken($token)
        ->post("{$this->restUrl}/messaging/threads"); 
    $threads = $response->json();
    dd([
        'status' => $response->status(),
        'threads' => $threads
    ]);
    if ($channel) {
        $threads = array_filter($threads, fn($t) => $t['communicationChannel'] === $channel);
    }
    return $threads;
} */

    /* public function getThreads($reservationId)
{
    $token = $this->authenticate();

    $response = Http::withToken($token)
        ->get("{$this->restUrl}/messaging/threads", [
            'parentType' => 'RUReservation',
            'parentId'   => $reservationId
        ]);

        dd($response);

    if ($response->failed()) {
        throw new \Exception('Failed to fetch threads: '.$response->body());
    }

    return $response->json();
}
 */

public function getThreads($reservationId)
{
    $token = $this->authenticate();

    $url = "{$this->restUrl}/messaging/threads";

    $response = Http::withToken($token)->get($url, [
        'parentType' => 'RUReservation',
        'parentId'   => $reservationId
    ]);

    return [
        'url'    => (string) $response->effectiveUri(),
        'status' => $response->status(),
        'body'   => $response->json(),
    ];
}



    /**
     * ✅ Get messages of a thread
     */
    public function getMessages($threadId)
    {
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->get("{$this->restUrl}/messaging/threads/{$threadId}/messages");

        return $response->json();
    }

    /**
     * ✅ Send message in a thread
     */
    public function sendMessage($threadId, $message)
    {
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->post("{$this->restUrl}/messaging/threads/{$threadId}/messages", [
                'content' => $message
            ]);

        return $response->json();
    }
}
