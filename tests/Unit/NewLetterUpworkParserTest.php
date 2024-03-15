<?php

namespace Tests\Unit;

use App\Services\UpworkLetterParserService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewLetterUpworkParserTest extends TestCase
{
    private function newLetterScrap(): array
    {
        $html = Storage::get('letter-examples/upwork/new-message.html');
        return UpworkLetterParserService::newMessageParse($html);
    }

    public function test_that_new_letter_scrapper_return_correct_link(): void
    {
        $res = $this->newLetterScrap();
        $this->assertEquals("https://www.upwork.com/ab/messages/rooms/room_b0f87a256ae4dda6360cf08d6ac4954c?companyReference=1682470276130750464&frkscc=hDJYV1F68mhU", $res["link"]);
    }

    public function test_that_new_letter_scrapper_return_correct_message(): void
    {
        $res = $this->newLetterScrap();
        $this->assertEquals("Sounds good", $res["message"]);
    }

    public function test_that_new_letter_scrapper_return_correct_sender(): void
    {
        $res = $this->newLetterScrap();
        $this->assertEquals("Shikra M.", $res["sender"]);
    }
}
