<?php

namespace App\Console\Commands;

use App\Services\ScrapperService;

use Illuminate\Console\Command;

class MailScrapper extends Command
{
    protected $signature = 'command:mail-scrapper {email}';

    public function handle()
    {
        $email = $this->argument('email');

        try {
            $letters = ScrapperService::scrapByEmail($email);
            var_dump($letters[0]);
        } catch (\Exception $e) {
            var_dump($e->getMessage());
        }
    }
}
