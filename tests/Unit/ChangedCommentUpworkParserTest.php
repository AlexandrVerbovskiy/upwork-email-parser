<?php

namespace Tests\Unit;

use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChangedCommentUpworkParserTest extends TestCase
{
    private function changed_comment_scrap(): array
    {
        $html = Storage::get('letter-examples/upwork/changed-comment.html');
        return UpworkLetterParserService::changedComment($html);
    }

    public function test_that_changed_comment_scrapper_return_correct_link(): void
    {
        $this->assertEquals(
            "https://www.upwork.com/nx/wm/workroom/32310382/overview?frkscc=XO7E1ggaCQhK",
            $this->changed_comment_scrap()["link"]
        );
    }

    public function test_that_changed_comment_scrapper_return_correct_message(): void
    {
        $this->assertEquals(
            "Victor T. of Ben Ouattara changed the feedback scores and comments for your contract Integrate vendor for Stripe payment.",
            $this->changed_comment_scrap()["message"]
        );
    }

    public function test_that_changed_comment_scrapper_return_correct_sender(): void
    {
        $this->assertEquals(
            "Victor T.",
            $this->changed_comment_scrap()["sender"]
        );
    }

    public function test_that_changed_comment_scrapper_return_correct_offer(): void
    {
        $this->assertEquals(
            "Integrate vendor for Stripe payment",
            $this->changed_comment_scrap()["offer"]
        );
    }
}
