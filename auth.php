<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 't5mx-f51cef';
    private const SCORES = ["core" => 1, "utils" => 8, "misc" => 3];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// dtzg-ac25
