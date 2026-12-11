<?php
declare(strict_types=1);

final class Cfg_Cheat
{
    public const BUILD = 't5mx-f51cef';
    private const SCORES = ["core" => 5, "utils" => 2, "misc" => 9];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 7tbu-f680
