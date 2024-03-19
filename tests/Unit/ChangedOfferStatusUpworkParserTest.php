<?php


use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChangedOfferStatusUpworkParserTest extends TestCase
{
    private function changed_offer_status_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/changed-offer-status.html');
        return UpworkLetterParserService::changedOfferStatus($html);
    }

    public function test_that_changed_offer_status_scrapper_return_correct_offer(): void
    {
        $this->assertEquals(
            "Build Database/ Inventory Management System for Amazon",
            $this->changed_offer_status_scrap()["offer"]
        );
    }

    public function test_that_changed_offer_status_scrapper_return_correct_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/nx/wm/workroom/35746590/overview?frkscc=vXeD3un0IMHM",
            $this->changed_offer_status_scrap()["link"]
        );
    }

    public function test_that_changed_offer_status_scrapper_return_correct_client(): void
    {
        $this->assertEquals(
            "Mario M.",
            $this->changed_offer_status_scrap()["client"]
        );
    }

    public function test_that_changed_offer_status_scrapper_return_correct_message(): void
    {
        $this->assertEquals(
            "Mario M. accepted your milestone change request for the contract Build Database/ Inventory Management System for Amazon.",
            $this->changed_offer_status_scrap()["message"]
        );
    }
}
