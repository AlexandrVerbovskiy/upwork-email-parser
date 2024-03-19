<?php

namespace Tests\Unit;

use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractStartedUpworkParserTest extends TestCase
{
    private function contract_started_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/contract-started.html');
        return UpworkLetterParserService::contractStarted($html);
    }

    public function test_that_contract_started_scrapper_return_correct_offer(): void
    {
        $this->assertEquals(
            "Build admin panel - full stack development",
            $this->contract_started_scrap()["offer"]
        );
    }

    public function test_that_contract_started_scrapper_return_correct_freelancer(): void
    {
        $this->assertEquals(
            "Vitalii K.",
            $this->contract_started_scrap()["freelancer"]
        );
    }

    public function test_that_contract_started_scrapper_return_correct_start_date(): void
    {
        $this->assertEquals(
            "Feb 7, 2024",
            $this->contract_started_scrap()["startDate"]
        );
    }

    public function test_that_contract_started_scrapper_return_correct_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/nx/wm/workroom/36277286/overview?frkscc=e5Ph02WzORFh",
            $this->contract_started_scrap()["link"]
        );
    }

    public function test_that_contract_started_scrapper_return_correct_message(): void
    {
        $this->assertEquals(
            "Congratulations! Your freelancer Vitalii K. has a contract for Build admin panel - full stack development that started on Feb 7, 2024.",
            $this->contract_started_scrap()["message"]
        );
    }
}
