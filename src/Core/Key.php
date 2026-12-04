<?php

declare(strict_types=1);

namespace App\Core;

class Key
{
    public function generateKey(int $length = 100): string
    {
        $randomizer = new \Random\Randomizer();

        $randomizerCharacters = '1234567890'
            . 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        return $randomizer->getBytesFromString($randomizerCharacters, $length);
    }
}
