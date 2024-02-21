<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\TrelloController;
use Dotenv\Util\Str;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\DomCrawler\Crawler;

class MailScrapper extends Command
{

    protected $signature = 'command:mail';

    private $limitations = [
        "upwork" => [
            [
                "sender_filter"=>"@upwork.com",
                "subject_filter"=>"You have unread messages about the job Specific Community Web application development",
                "type"=>"unread_message"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Offer: ",
                "type"=>"new_offer"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Your freelancer's contract has started",
                "type"=>"started_offer"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Meeting with ",
                "type"=>"meeting"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>" accepted your milestone change request",
                "type"=>"accepted_offer_request"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Invitation to Interview for: ",
                "type"=>"invited_profile"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Your freelancer feedback has changed for: ",
                "type"=>"changed_feedback"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Your contract has ended",
                "type"=>"ended_offer"
            ],
            [
                "sender_filter"=>"donotreply@upwork.com",
                "subject_filter"=>"Your contract is on hold",
                "type"=>"stoped_offer"
            ],


        ],
    ];

    public function handle()
    {
        $limitations = $this->limitations;
        $script_url = env("MAIN_GOOGLE_SCRIPT_LINK");

        $send_data = [
            "timeout" => 60,
            "verify" => false,
            "Content-Type" => "application/json",
            RequestOptions::JSON => [
                "limitations" => $limitations,
                "timeFilter" => 60 * 60000
            ]
        ];

        $client = new Client();
        $res = $client->post($script_url, $send_data);
        $res = json_decode($res->getBody()->getContents(), true);

        if (array_key_exists("error", $res)) {
            $filename = random_bytes(10);
            $time = now()->setTimezone('Europe/Kiev')->format('Y-m-d H:i:s');
            Storage::put("messages-fails/not-parsing-error/" . $filename . "_" . $time . ".txt", $time . ": " . $res["error"]);
        }

        dd($res);
    }
}
