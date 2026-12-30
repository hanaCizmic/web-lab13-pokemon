<?php
namespace App;

/** The only class that talks to PokéAPI. */
class PokeClient
{
    public function get(string $name): array
    {
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents('https://pokeapi.co/api/v2/pokemon/' . $name, false, $context);
        if ($body === false) {
            throw new \RuntimeException('PokéAPI cannot be reached.');
        }
        return json_decode($body, true) ?? [];   // unknown name -> plain text "Not Found" -> []
    }
}
