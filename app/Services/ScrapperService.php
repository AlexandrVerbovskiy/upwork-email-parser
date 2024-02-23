<?php

namespace App\Services;

use App\Models\ScrappingEmails;

class ScrapperService
{
    public static function scrapByEmail($email)
    {
        $info = ScrappingEmails::getByEmail($email);

        if (!$info) {
            throw new \Exception("User wasn't found!");
        }

        $gmailScrapperServices = new GmailScrapperService($info->refresh_token);
        return $gmailScrapperServices->getLastLetters();
    }
}