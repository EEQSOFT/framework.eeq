<?php

declare(strict_types=1);

use App\Core\Data;

function prepareUtf8Text(string $text): string {
    return Data::prepareUtf8Text($text);
}

function prepareUrlText(string $text): string {
    return Data::prepareUrlText($text);
}

function prepareHtmlText(string $text): string {
    return Data::prepareHtmlText($text);
}

function prepareDescText(string $text, int $length = 155): string {
    return Data::prepareDescText($text, $length);
}
