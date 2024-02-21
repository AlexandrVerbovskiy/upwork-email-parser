<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\TrelloController;
use App\Models\ScrappingEmails;
use Dotenv\Util\Str;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\DomCrawler\Crawler;

class UpdateAccessToken extends Command
{
    protected $signature = 'command:update-access';


    public function handle()
    {
        $emails = ScrappingEmails::getList();

        foreach ($emails as $email){

        }
    }
}
