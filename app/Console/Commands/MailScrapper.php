<?php

namespace App\Console\Commands;

use Google_Client;
use Google_Service_Gmail;

use Illuminate\Console\Command;

class MailScrapper extends Command
{

    protected $signature = 'command:mail-scrapper';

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
        $client = new Google_Client();
        $client->setAuthConfig(base_path('google-client-secret.json'));
        $client->addScope(Google_Service_Gmail::GMAIL_READONLY);
        $client->setAccessType('offline');

        $refreshToken = '1//0clTaVDlh1aDjCgYIARAAGAwSNwF-L9Ir7NoO8bOhg9ECGemJCjIWXDB7cjxawvGaAd1BPYCbWN-NbV7KGzaYf6TKhd-xJ21ff64';
        $client->refreshToken($refreshToken);
        $accessToken = $client->getAccessToken();

        if ($accessToken['expires_in'] <= 60) {
            var_dump("updated");
            $client->fetchAccessTokenWithRefreshToken($refreshToken);
            $accessToken = $client->getAccessToken();
        }

        $gmailService = new Google_Service_Gmail($client);

        $oneHourAgo = date('Y-m-d\TH:i:s', strtotime('-1 hour'));

        $listParams = [
            'q' => "after:$oneHourAgo",
            'maxResults' => 10
        ];

        $messages = $gmailService->users_messages->listUsersMessages('me', $listParams);

        foreach ($messages->getMessages() as $message) {
            dd($message);
            $messageId = $message->getId();
        }
    }
}
