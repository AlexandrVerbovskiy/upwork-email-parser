<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SendRequestThroughProxy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:send-request-through-proxy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $proxy = DB::table('bbb_proxies')->where('failed', false)->first();

        if ($proxy->duration_done + 1 < $proxy->duration) {
            DB::table('bbb_proxies')
                ->where('id', $proxy->id)
                ->increment('duration_done', 1);
            return;
        }

        if (!$proxy) {
            $this->info('No available proxies.');
            return;
        }

        $userAgent = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36';

        $login = trim($proxy->login);
        $password = trim($proxy->password);
        $ipAddress = trim($proxy->ip_address);

        $auth = $login && $password ? "$login:$password" : '';
        $proxyUrl = "http://$auth@$ipAddress";

        try {
            $proxyOptions = [
                'proxy' => $proxyUrl,
            ];

            $response = Http::withOptions($proxyOptions)->withHeaders([
                'User-Agent' => $userAgent,
            ])->get('https://www.bbb.org/api/businessprofile/customerreviews?page=$page&sort=reviewDate%20desc,%20id%20desc&pageSize=15&bbbId=0241&businessId=236060953');

            if ($response->successful()) {
                DB::table('bbb_proxies')
                    ->where('id', $proxy->id)
                    ->update(['duration_done' => 0, 'count' => $proxy->count + 1]);

                $html = $response->body();

                $this->info($html);
            } else {
                DB::table('bbb_proxies')
                    ->where('id', $proxy->id)
                    ->update(['failed' => true, 'failed_message' => 'Request failed, proxy marked as failed.']);
            }
        } catch (\Exception $e) {
            DB::table('bbb_proxies')
                ->where('id', $proxy->id)
                ->update(['failed' => true, 'failed_message' => $e->getMessage()]);

            var_dump($e->getMessage());
        }
    }
}
