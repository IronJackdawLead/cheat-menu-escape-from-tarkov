<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 't5mx-f51cef';
    private const SCORES = ["core" => 3, "utils" => 7, "misc" => 1];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// dj8f-f6bd
