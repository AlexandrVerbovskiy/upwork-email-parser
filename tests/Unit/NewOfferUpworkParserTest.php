<?php


use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewOfferUpworkParserTest extends TestCase
{
    private function new_offer_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/new-offer.html');
        return UpworkLetterParserService::newOfferParse($html);
    }

    public function test_that_new_offer_scrapper_return_correct_client(): void
    {
        $this->assertEquals(
            "Mark S. (Mark Stecker)",
            $this->new_offer_scrap()["client"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_freelancer(): void
    {
        $this->assertEquals(
            "Vitalii K. (Yellow Duck Coders)",
            $this->new_offer_scrap()["freelancer"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_job_posting(): void
    {
        $this->assertEquals(
            "Build admin panel - full stack development",
            $this->new_offer_scrap()["jobPosting"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_contract(): void
    {
        $this->assertEquals(
            "Build admin panel - full stack development",
            $this->new_offer_scrap()["contract"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_contract_milestone(): void
    {
        $this->assertEquals(
            "Milestone 1: \"Build admin panel - full stack development\"",
            $this->new_offer_scrap()["milestone"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_contract_expire(): void
    {
        $this->assertEquals(
            "Wednesday, Feb 14 2024",
            $this->new_offer_scrap()["expire"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_contract_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/nx/wm/offer/100805707?frkscc=HTDrDxljOhMB",
            $this->new_offer_scrap()["link"]
        );
    }

    public function test_that_new_letter_scrapper_return_correct_contract_message(): void
    {
        $this->assertEquals(
            "Contract action taken by Mark S. CONDITIONS Efforts Index Notes Technology realization PHP, Laravel, MySQL, SMTP, AWS Task manager Trello We have everything in place for this and will compile the task list ourselves One working day 8 hours The schedule is flexible. No specific time frames Working days Monday - Friday Ready to start working Available We can begin immediately upon contract initiation, provided we receive all necessary access and data from you. Messaging Monday - Friday Available for messaging from 9 am to 9 pm (GMT+3 time) Meetings Monday - Friday Available for a call from 9 am to 8 pm (GMT + 3 time) by prior agreement one day or earlier before the meeting PROJECT DESCRIPTION The purpose of this questionnaire is to collect information about customers, their tastes and preferences efficiently. As a result of the campaign, the owners will receive fresh data and will be able to update their records in the client database. The website will be as convenient as possible for users on the one hand, and on the other - should automate many processes, which will free up time for other important processes. ESTIMATION AND FUNCTIONALITY Dev In work Hours MILESTONE 3. ADMIN PANEL INITIALIZATION Template installation and first adjustment, including admin role setup (no other roles will be created) 5h USER AUTHORIZATION Sign-in functionality for the Platform Team authorization. 4h DASHBOARD Ability to view Questionnaire statistics (to get some basic reporting giving admin an idea of the funnel drop off). The data is presented in the form of a comparative table, which reflects statistics on such indicators: Number of sessions Unique users (unique email) Average time spent Table should display data separately for each of 3 steps and also the average in ‘Entire Process’ column. Functionality to display data for custom period selected by admin) 10h Ability to download all data of submissions in CSV file 5h GOOGLE ANALYTICS 4 CODE INTEGRATION FINAL MIGRATION Transferring the finished product to the client's server. 4h Total for Milestone 3: $1120 - 10% = $1008 28h Here's our preliminary development plan. Please note that our approach is both flexible and meticulously detail-oriented to ensure the highest quality.",
            $this->new_offer_scrap()["message"]
        );
    }
}
