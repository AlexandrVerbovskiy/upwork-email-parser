<?php


use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractClosedUpworkParserTest extends TestCase
{
    private function contract_closed_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/contract-closed.html');
        return UpworkLetterParserService::contractClosed($html);
    }

    public function test_that_contract_closed_scrapper_return_correct_feedback_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/ab/feedbacks/f/contract/32310382?frkscc=7rpnEGEAlt5v",
            $this->contract_closed_scrap()["feedbackLink"]
        );
    }

    public function test_that_contract_closed_scrapper_return_correct_price_info(): void
    {
        $need = [
            "Amount Paid" => "$780.00",
            "Amount Agreed" => "$180.00",
        ];

        $this->assertEquals(
            $need,
            $this->contract_closed_scrap()["priceInfo"]
        );
    }

    public function test_that_contract_closed_scrapper_return_correct_offer(): void
    {
        $this->assertEquals(
            "Integrate vendor for Stripe payment",
            $this->contract_closed_scrap()["offer"]
        );
    }

    public function test_that_contract_closed_scrapper_return_correct_end_date(): void
    {
        $this->assertEquals(
            "Dec 29, 2023",
            $this->contract_closed_scrap()["endDate"]
        );
    }
}
