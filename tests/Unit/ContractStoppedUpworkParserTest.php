<?php


use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractStoppedUpworkParserTest extends TestCase
{
    private function contract_stopped_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/contract-stopped.html');
        return UpworkLetterParserService::contractStopped($html);
    }

    public function test_that_contract_stopped_scrapper_return_correct_offer(): void
    {
        $this->assertEquals(
            "Integrate vendor for Stripe payment",
            $this->contract_stopped_scrap()["offer"]
        );
    }

    public function test_that_contract_stopped_scrapper_return_correct_client(): void
    {
        $this->assertEquals(
            "Ben Ouattara",
            $this->contract_stopped_scrap()["client"]
        );
    }

    public function test_that_contract_stopped_scrapper_return_correct_message(): void
    {
        $this->assertEquals(
            "We have noticed some possible issues with your contract with Ben Ouattara (Integrate vendor for Stripe payment / ID # 32310382).",
            $this->contract_stopped_scrap()["message"]
        );
    }
}
