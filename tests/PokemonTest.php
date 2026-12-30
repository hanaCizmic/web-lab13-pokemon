<?php
namespace Tests;

use App\Pokemon;
use PHPUnit\Framework\TestCase;

class PokemonTest extends TestCase
{
    public function test_summarize_adds_up_the_stats(): void
    {
        $raw = ['name' => 'pikachu', 'sprites' => ['front_default' => 'p.png'],
                'stats' => [['base_stat' => 35], ['base_stat' => 55]]];

        $this->assertSame(['name' => 'Pikachu', 'image' => 'p.png', 'power' => 90], Pokemon::summarize($raw));
    }

    public function test_summarize_rejects_an_unknown_pokemon(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Pokemon::summarize([]);
    }

    public function test_stronger_pokemon_wins_and_equal_is_a_draw(): void
    {
        $weak   = ['name' => 'Magikarp', 'power' => 200];
        $strong = ['name' => 'Mewtwo', 'power' => 680];

        $this->assertSame('Mewtwo wins!', Pokemon::winner($weak, $strong));
        $this->assertSame('Mewtwo wins!', Pokemon::winner($strong, $weak));
        $this->assertSame("It's a draw!", Pokemon::winner($weak, $weak));
    }
}
