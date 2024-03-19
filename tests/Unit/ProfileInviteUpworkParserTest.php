<?php


use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileInviteUpworkParserTest extends TestCase
{
    private function profile_invite_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/profile-invite.html');
        return UpworkLetterParserService::profileInvite($html);
    }

    public function test_that_profile_invite_scrapper_return_correct_lead_description(): void
    {
        $this->assertEquals(
            "I need a platform where fans can submit stories, something along the lines of a more focused version of a fanfiction website for a personal project I'",
            $this->profile_invite_scrap()["leadDescription"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_lead_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/ab/proposals/interview/uid/1746302984058740736?company=mtc0nji3njgwotc2mte1nzeymq&ac_user=5decdc7d&frkscc=SufD4Z1xnV3i",
            $this->profile_invite_scrap()["leadLink"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_lead(): void
    {
        $this->assertEquals(
            "Fan Interactive Web Application",
            $this->profile_invite_scrap()["lead"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_freelancer(): void
    {
        $this->assertEquals(
            "Vasyl D.",
            $this->profile_invite_scrap()["freelancer"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_message(): void
    {
        $this->assertEquals(
            "Hello!I'd like to invite you to take a look at the job I've posted. Please submit a proposal if you're available and interested.Moneygreencalvin B. call me 210-386-6896 can would like to see some more of your work, wanna for sure know you can do the type of work im asking for",
            $this->profile_invite_scrap()["message"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_accept_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/ab/proposals/interview/uid/1746302984058740736?company=mtc0nji3njgwotc2mte1nzeymq&ac_user=5decdc7d&frkscc=zKdQJP3Eraml#acceptInterview",
            $this->profile_invite_scrap()["acceptLink"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_reject_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/ab/proposals/interview/uid/1746302984058740736?company=mtc0nji3njgwotc2mte1nzeymq&ac_user=5decdc7d&frkscc=aH4krf2U6C5u#declineInterview",
            $this->profile_invite_scrap()["rejectLink"]
        );
    }

    public function test_that_profile_invite_scrapper_return_correct_price_info(): void
    {
        $need = [
            "Payment Type" => "Fixed Price",
            "Estimated Budget" => "$1,500.00",
            "Estimated Time" => "1 to 3 months"
        ];

        $this->assertEquals(
            $need,
            $this->profile_invite_scrap()["priceInfo"]
        );
    }
}
