<?php

namespace App\Services;

use Symfony\Component\DomCrawler\Crawler;

class UpworkLetterParserService
{
    private static function generateTbodyVariants($str, $index, $currentVariant, &$variants)
    {
        if ($index == strlen($str)) {
            $variants[] = $currentVariant;
            return;
        }

        // Перевіряємо, чи поточний символ - "tbody"
        if (substr($str, $index, 5) == "tbody") {
            self::generateTbodyVariants($str, $index + 5, $currentVariant, $variants);
        }

        self::generateTbodyVariants($str, $index + 5, $currentVariant . "tbody>", $variants);
    }

    private static function getAllTbodyVariants($str)
    {
        $variants = [];
        self::generateTbodyVariants($str, 0, "", $variants);
        return implode(",", $variants);
    }

    private static function getLetterContentTableRows($letterHtml, $dopSelector = null, $children = false)
    {
        if($dopSelector === null){
            $dopSelector = self::getAllTbodyVariants('table[class*="card-box"]>tbody>tr>td>table>tbody>tr');
            dd($dopSelector);
        }

        $baseSelectorPart = 'table[class*="card-box"][class*="first"]';
        $crawler = new Crawler($letterHtml);
        $resFilter = $crawler->filter($baseSelectorPart);

        if ($children) {
            return $resFilter->children($dopSelector);
        }

        return $resFilter->filter($dopSelector);
    }

    public static function newMessageParse($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);

        $infoTr = $contentTableRows->eq(2);

        $messageDiv = $infoTr->children("td>div")->first();
        dd($messageDiv->outerHtml());

        $message = $messageDiv->text();

        $senderInfoTable = $infoTr->children("td>table>tbody>tr>td>table, td>table>tr>td>table");

        $senderNameTd = $senderInfoTable->children("tbody>tr>td, tr>td")->eq(1);

        $senderNameDiv = $senderNameTd->children("div")->first();
        $senderName = $senderNameDiv->text();

        $replyLinkTr = $contentTableRows->eq(3);
        $replyLink = $replyLinkTr->filter("a")->first();
        $replyLinkAttr = $replyLink->attr("href");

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
        $contentTableRows = self::getLetterContentTableRows($letterHtml);

        $offerMessageTr = $contentTableRows->eq(1);
        $offerMessage = $offerMessageTr->text();

        $offerDetailsTr = $contentTableRows->eq(2);
        $offerDetailsTable = $offerDetailsTr->filter("div[role='table']")->first();
        $client = self::offerDetail($offerDetailsTable, 0);
        $freelancer = self::offerDetail($offerDetailsTable, 1);
        $jobPosting = self::offerDetail($offerDetailsTable, 2);
        $contractTitle = self::offerDetail($offerDetailsTable, 3);

        $offerExpireTr = $contentTableRows->eq($contentTableRows->count() - 2);

        $acceptLink = $offerExpireTr->filter("a")->first();
        $acceptLinkAttr = $acceptLink->attr("href");
        $offerExpireText = $offerExpireTr->text();
        $offerExpireDate = null;

        $offerMilestoneTr = $contentTableRows->eq(3);
        $offerMilestone = null;

        if ($offerMilestoneTr->outerHtml() != $offerExpireTr->outerHtml()) {
            $offerMilestone = $offerMilestoneTr->text();
        }

        if (preg_match('/This offer will expire on (.*?)\./', $offerExpireText, $matches)) {
            $offerExpireDate = $matches[1];
        }

        return [
            "client" => $client,
            "freelancer" => $freelancer,
            "jobPosting" => $jobPosting,
            "contract" => $contractTitle,
            "milestone" => $offerMilestone,
            "expire" => $offerExpireDate,
            "link" => $acceptLinkAttr,
            "message" => $offerMessage
        ];
    }

    public static function contractStarted($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);

        $mainInfoTr = $contentTableRows->eq(3);
        $link = $mainInfoTr->filter("a")->first();
        $contractLink = $link->attr("href");

        $message = $mainInfoTr->text();
        $offerName = null;
        $startDate = null;
        $freelancer = null;

        if (preg_match('/Your freelancer (.*?) has a contract/', $message, $matches)) {
            $freelancer = $matches[1];
        }

        if (preg_match('/has a contract for (.*?) that started on/', $message, $matches)) {
            $offerName = $matches[1];
        }

        if (preg_match('/that started on (.*?)\./', $message, $matches)) {
            $startDate = $matches[1];
        }

        return [
            "offer" => $offerName,
            "freelancer" => $freelancer,
            "startDate" => $startDate,
            "link" => $contractLink,
            "message" => $message
        ];
    }

    public static function changedOfferStatus($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);

        $mainInfoTr = $contentTableRows->eq(2);
        $link = $mainInfoTr->filter("a")->first();
        $contractLink = $link->attr("href");
        $message = $mainInfoTr->text();
        $offerName = null;

        if (preg_match('/for the contract (.*?)\./', $message, $matches)) {
            $offerName = $matches[1];
        }

        $messageParts = explode(" ", $message);
        $clientName = $messageParts[0] . " " . $messageParts[1];

        return [
            "offer" => $offerName,
            "link" => $contractLink,
            "message" => $message,
            "client" => $clientName
        ];
    }

    public static function profileInvite($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);

        $mainInfoTr = $contentTableRows->eq(1);
        $message = $contentTableRows->eq(3)->text();

        $mainInfoTrText = $mainInfoTr->text();
        $freelancer = null;

        if (preg_match('/(.*?) has been invited/', $mainInfoTrText, $matches)) {
            $freelancer = $matches[1];
        }

        $leadInfoTr = $contentTableRows->eq(4);
        $leadInfoLink = $leadInfoTr->children("td>a")->first();

        $leadLinkHref = $leadInfoLink->attr("href");
        $lead = $leadInfoLink->text();

        $leadDescription = explode("… more", $leadInfoTr->children("td>table td")->text())[0];

        $leadPriceInfoTr = $contentTableRows->eq(5);

        $priceInfo = [];

        $leadPriceInfoTr->filter('[role="row"]')->each(function ($row) use (&$priceInfo) {
            if (!$row->filter('[role="cell"]')->count()) return;

            $key = $row->filter('[role="cell"]')->eq(0)->text();
            $val = $row->filter('[role="cell"]')->eq(1)->text();
            $priceInfo[$key] = $val;
        });

        $leadLinksTr = $contentTableRows->eq(7);

        $acceptLink = $leadLinksTr->filter("a")->eq(0);
        $acceptLinkHref = $acceptLink->attr("href");
        $rejectLink = $leadLinksTr->filter("a")->eq(1);
        $rejectLinkHref = $rejectLink->attr("href");

        return [
            "leadDescription" => $leadDescription,
            "leadLink" => $leadLinkHref,
            "lead" => $lead,
            "freelancer" => $freelancer,
            "message" => $message,
            "rejectLink" => $rejectLinkHref,
            "acceptLink" => $acceptLinkHref,
            "priceInfo" => $priceInfo
        ];
    }

    public static function changedComment($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);
        $messageRow = $contentTableRows->eq(2);

        $message = $messageRow->text();
        $messageParts = explode(" ", $message);
        $messageOwner = $messageParts[0] . " " . $messageParts[1];

        $contractLink = $messageRow->filter("a")->first();
        $contractLinkHref = $contractLink->attr("href");
        $contractName = $contractLink->text();

        return [
            "link" => $contractLinkHref,
            "message" => $message,
            "sender" => $messageOwner,
            "offer" => $contractName
        ];
    }

    public static function contractClosed($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml,
            "tbody>tr>td>table>tbody>tr>td>table>tbody>tr",
            true);
        $messageRow = $contentTableRows->eq(3);
        $message = $messageRow->text();

        $contractName = null;
        $endDate = null;

        if (preg_match('/your contract for (.*?) ended on /', $message, $matches)) {
            $contractName = $matches[1];
        }

        if (preg_match('/ ended on (.*?)\./', $message, $matches)) {
            $endDate = $matches[1];
        }

        $priceInfo = [];

        $leadPriceInfoTr = $contentTableRows->eq(4);
        $leadPriceInfoTr->filter('[role="row"]')->each(function ($row) use (&$priceInfo) {
            if (!$row->filter('[role="cell"]')->count()) return;

            $key = $row->filter('[role="cell"]')->eq(0)->text();
            $val = $row->filter('[role="cell"]')->eq(1)->text();
            $priceInfo[$key] = $val;
        });

        $feedbackBtnTr = $contentTableRows->eq(6);
        $feedbackLink = $feedbackBtnTr->filter("a")->first();
        $feedbackLinkHref = $feedbackLink->attr("href");

        return [
            "feedbackLink" => $feedbackLinkHref,
            "priceInfo" => $priceInfo,
            "offer" => $contractName,
            "endDate" => $endDate
        ];
    }

    public static function contractStopped($letterHtml)
    {
        $contentTableRows = self::getLetterContentTableRows($letterHtml);
        $messageRow = $contentTableRows->eq(3);
        $message = $messageRow->text();

        $client = null;
        $contract = null;

        if (preg_match('/with your contract with (.*?) \(/', $message, $matches)) {
            $client = $matches[1];
        }

        if (preg_match("/with your contract with $client \((.*?) \/ ID # /", $message, $matches)) {
            $contract = $matches[1];
        }

        return [
            "message" => $message,
            "offer" => $contract,
            "client" => $client
        ];
    }

    public static function autoParser($type, $letterHtml)
    {
        return match ($type) {
            "unread_message" => self::newMessageParse($letterHtml),
            "new_offer" => self::newOfferParse($letterHtml),
            "started_offer" => self::contractStarted($letterHtml),
            "accepted_offer_request" => self::changedOfferStatus($letterHtml),
            "invited_profile" => self::profileInvite($letterHtml),
            "changed_feedback" => self::changedComment($letterHtml),
            "ended_offer" => self::contractClosed($letterHtml),
            "stopped_offer" => self::contractStopped($letterHtml),
            default => [],
        };
    }
}
