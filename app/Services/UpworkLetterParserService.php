<?php

namespace App\Services;

use Symfony\Component\DomCrawler\Crawler;

class UpworkLetterParserService
{
    private static function getLetterContentTable($letterHtml)
    {
        $crawler = new Crawler($letterHtml);
        return $crawler->filter('table[class*="card-box"][class*="first"] table[class*="card-box"]>tbody>tr>td>table');
    }

    public static function newMessageParse($letterHtml)
    {
        $contentTable = self::getLetterContentTable($letterHtml);
        $contentTableRows = $contentTable->children("tbody>tr");

        $infoTr = $contentTableRows->eq(2);

        $messageDiv = $infoTr->children("td>div")->first();
        $message = $messageDiv?->text();

        $senderInfoTable = $infoTr->children("td>table>tbody>tr>td>table");
        $senderNameTd = $senderInfoTable->children("tbody>tr>td")->eq(1);
        $senderNameDiv = $senderNameTd->children("div")->first();
        $senderName = $senderNameDiv->text();

        $replyLinkTr = $contentTableRows->eq(3);
        $replyLink = $replyLinkTr->filter("a")->first();
        $replyLinkAttr = $replyLink?->attr("href");

        return ["sender" => $senderName, "message" => $message, "link" => $replyLinkAttr];
    }

    private static function offerDetail($offerDetailsTable, $rowIndex)
    {
        $tr = $offerDetailsTable->filter("[role='rowgroup']")->eq($rowIndex);
        $td = $tr->filter("[role='cell']")->eq(1);
        return $td->text();
    }

    public static function newOfferParse($letterHtml)
    {
        $contentTable = self::getLetterContentTable($letterHtml);
        $contentTableRows = $contentTable->children("tbody>tr");

        $offerMessageTr = $contentTableRows->eq(1);
        $offerMessage = $offerMessageTr->text();

        $offerDetailsTr = $contentTableRows->eq(2);
        $offerDetailsTable = $offerDetailsTr->filter("div[role='table']")->first();
        $client = self::offerDetail($offerDetailsTable, 0);
        $freelancer = self::offerDetail($offerDetailsTable, 1);
        $jobPosting = self::offerDetail($offerDetailsTable, 2);
        $contractTitle = self::offerDetail($offerDetailsTable, 3);

        $offerExpireTr = $contentTableRows->eq(-2);
        $acceptLink = $offerExpireTr->filter("a")->first();
        $acceptLinkAttr = $acceptLink?->attr("href");
        $offerExpireText = $offerExpireTr->text();
        $offerExpireDate = null;

        $offerMilestoneTr = $contentTableRows->eq(3);
        $offerMilestone = null;

        if ($offerMilestoneTr != $offerExpireTr) {
            $offerMilestone = $offerMilestoneTr->text();
        }

        if (preg_match('/This offer will expire on (.*?)\./', $offerExpireText, $matches)) {
            $offerExpireDate = $matches[1];
        }

        return [
            "client" => $client,
            "freelancer" => $freelancer,
            "jobPosting" => $jobPosting,
            "contractTitle" => $contractTitle,
            "milestone" => $offerMilestone,
            "expire" => $offerExpireDate,
            "link" => $acceptLinkAttr,
            "message" => $offerMessage
        ];
    }
}
