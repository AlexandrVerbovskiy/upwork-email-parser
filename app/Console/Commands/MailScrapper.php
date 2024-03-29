<?php

namespace App\Console\Commands;

use App\Services\ScrapperService;

use App\Services\UpworkLetterParserService;
use Illuminate\Console\Command;

class MailScrapper extends Command
{
    protected $signature = 'command:mail-scrapper {email}';

    public function handle()
    {
        $email = $this->argument('email');

        try {
            $letters = ScrapperService::scrapByEmail($email);
            $testLetter = $letters[0];
            $res = UpworkLetterParserService::autoParser($testLetter["letterType"], $testLetter["body"]);
            var_dump($res);

        } catch (\Exception $e) {
            var_dump($e->getMessage());
        }
    }
}
