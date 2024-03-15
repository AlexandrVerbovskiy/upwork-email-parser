<?php

namespace App\Console\Commands;

use App\Services\ScrapperService;

use App\Services\UpworkLetterParserService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class Test extends Command
{
    protected $signature = 'command:test';

    public function handle()
    {
        try {
            $html = Storage::get('letter-examples/upwork/new-offer.html');
            $res = UpworkLetterParserService::newOfferParse($html);
            var_dump($res);
        } catch (\Exception $e) {
            var_dump($e->getMessage());
        }
    }
}
