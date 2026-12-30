<?php
namespace App;

/** Pure functions, easy to test. */
class Pokemon
{
    public static function summarize(array $raw): array
    {
        if (!isset($raw['name'], $raw['stats'])) {
            throw new \InvalidArgumentException('Pokémon not found.');
        }
        return [
            'name'  => ucfirst($raw['name']),
            'image' => $raw['sprites']['front_default'] ?? '',
            'power' => array_sum(array_column($raw['stats'], 'base_stat')),
        ];
    }

    public static function winner(array $a, array $b): string
    {
        return match ($a['power'] <=> $b['power']) {
            1       => $a['name'] . ' wins!',
            -1      => $b['name'] . ' wins!',
            default => "It's a draw!",
        };
    }
}
