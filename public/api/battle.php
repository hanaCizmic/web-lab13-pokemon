<?php
// GET api/battle.php?a=pikachu&b=snorlax
require __DIR__ . '/../../vendor/autoload.php';

use App\PokeClient;
use App\Pokemon;

header('Content-Type: application/json');

function fighter(string $key): array
{
    $name = strtolower(trim($_GET[$key] ?? ''));
    if (!preg_match('/^[a-z0-9-]+$/', $name)) {
        throw new InvalidArgumentException('Enter two Pokémon names.');
    }
    return Pokemon::summarize((new PokeClient())->get($name));
}

try {
    $a = fighter('a');
    $b = fighter('b');
    echo json_encode(['fighters' => [$a, $b], 'result' => Pokemon::winner($a, $b)]);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
