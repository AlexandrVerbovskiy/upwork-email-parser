<?php

namespace App\Console\Commands;

use App\Services\GmailScrapperService;

use Illuminate\Console\Command;

class MailScrapper extends Command
{
    protected $signature = 'command:mail-scrapper';

    public function handle()
    {
        try {
            $refreshToken = '1//0cqmS3A5GQKdvCgYIARAAGAwSNwF-L9IriAtMiz7Ir06HTjZsH6T5noRsHuyE-qj29GBq3YpnZn_nWs6fqZPpyZNfoi2i4rrNqz8';
            $gmailScrapperServices = new GmailScrapperService($refreshToken);
            $letters = $gmailScrapperServices->getLastLetters();
            var_dump($letters);
        }catch(\Exception $e){
            var_dump($e->getMessage());
        }
    }
}
