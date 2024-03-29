<?php

namespace App\Services;

use Google_Client;
use Google_Service_Gmail;

class GmailScrapperService
{
    public $client = null;
    public $refreshToken = null;

    private $limitations = [
        "upwork" => [
            [
                "sender_filter" => "@upwork.com",
                "subject_filter" => "You have unread messages about the job Specific Community Web application development",
                "type" => "unread_message"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Offer: ",
                "type" => "new_offer"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Your freelancer's contract has started",
                "type" => "started_offer"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Meeting with ",
                "type" => "meeting"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => " accepted your milestone change request",
                "type" => "accepted_offer_request"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Invitation to Interview for: ",
                "type" => "invited_profile"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Your freelancer feedback has changed for: ",
                "type" => "changed_feedback"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Your contract has ended",
                "type" => "ended_offer"
            ],
            [
                "sender_filter" => "donotreply@upwork.com",
                "subject_filter" => "Your contract is on hold",
                "type" => "stoped_offer"
            ],


        ]
    ];

    public function __construct($refreshToken)
    {
        $client = new Google_Client();
        $client->setAuthConfig(base_path('google-client-secret.json'));
        $client->addScope(Google_Service_Gmail::GMAIL_READONLY);
        $client->setAccessType('offline');
        $client->refreshToken($refreshToken);

        var_dump($refreshToken);

        $this->client = $client;
        $this->refreshToken = $refreshToken;
    }

    public function updateAccessIfNeed()
    {
        $accessToken = $this->client->getAccessToken();

        if (!$accessToken) {
            throw new \Exception("Invalid refresh token");
        }

        if ($accessToken['expires_in'] <= 1800) {
            $this->client->fetchAccessTokenWithRefreshToken($this->refreshToken);
        }
    }

    private function decodeBody($body)
    {
        $rawData = $body;
        $sanitizedData = strtr($rawData, '-_', '+/');
        $decodedMessage = base64_decode($sanitizedData);
        if (!$decodedMessage) {
            $decodedMessage = FALSE;
        }
        return $decodedMessage;
    }

    private function letterBody($payload)
    {
        $body = $payload->getBody();
        $body = $this->decodeBody($body['data']);

        if (!$body) {
            $parts = $payload->getParts();

            foreach ($parts as $part) {
                if ($part['body'] && $part['body']->data) {
                    $body = $this->decodeBody($part['body']->data);
                    break;
                }

                if ($part['parts'] && !$body) {
                    foreach ($part['parts'] as $p) {
                        if ($p['mimeType'] === 'text/html' && $p['body']) {
                            $body = $this->decodeBody($p['body']->data);
                            break;
                        }
                    }
                }
                if ($body) {
                    break;
                }
            }
        }

        if (!$body) {
            $body = "";
        }

        return $body;
    }

    public function getLastLetters()
    {
        $this->updateAccessIfNeed();

        $gmailService = new Google_Service_Gmail($this->client);

        //$lastTime = strtotime('-60 minute');
        $lastTime = strtotime('-7200 minute');
        $query = 'after:' . $lastTime . " is:unread";

        $listParams = [
            'q' => $query,
            'maxResults' => 10,
            'includeSpamTrash' => true
        ];

        $messages = $gmailService->users_messages->listUsersMessages('me', $listParams);

        $res = [];

        var_dump("Total messages: ", count($messages->getMessages()));

        foreach ($messages->getMessages() as $message) {
            $messageId = $message->getId();

            $message = $gmailService->users_messages->get('me', $messageId, ['format' => 'full']);
            $payload = $message->getPayload();
            $headers = $payload->getHeaders();

            $subject = '';
            $from = '';

            foreach ($headers as $header) {
                if ($header['name'] === 'Subject') {
                    $subject = $header['value'];
                }
                if ($header['name'] === 'From') {
                    $from = $header['value'];
                }
            }

            $letterType = null;
            $letterPlatform = null;

            foreach ($this->limitations as $platform => $limits) {
                foreach ($limits as $limit) {
                    if (str_contains($subject, $limit["subject_filter"]) && str_contains($from, $limit["sender_filter"])) {
                        $letterType = $limit["type"];
                        $letterPlatform = $platform;
                        break;
                    }
                }
            }

            if ($letterType === null) {
                continue;
            }

            $body = $this->letterBody($payload);

            $res[] = [
                "from" => $from,
                "subject" => $subject,
                "letterType" => $letterType,
                "letterPlatform" => $letterPlatform,
                "body" => $body,
            ];
        }

        return array_map(fn($info) => ["from" => $info["from"],
            "subject" => $info["subject"],
            "letterType" => $info["letterType"],
            "letterPlatform" => $info["letterPlatform"]
        ], $res);
    }

    public static function checkAccessRefreshToken($refreshToken)
    {
        try {
            $client = new Google_Client();
            $client->setAuthConfig(base_path('google-client-secret.json'));
            $client->addScope(Google_Service_Gmail::GMAIL_READONLY);
            $client->setAccessType('offline');
            $client->refreshToken($refreshToken);

            $gmailService = new Google_Service_Gmail($client);

            $oneHourAgo = strtotime('-60 minute');
            $query = 'after:' . $oneHourAgo . " is:unread";

            $listParams = [
                'q' => $query,
                'maxResults' => 10,
                'includeSpamTrash' => true
            ];

            $gmailService->users_messages->listUsersMessages('me', $listParams);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
