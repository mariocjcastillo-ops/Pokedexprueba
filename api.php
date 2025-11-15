<?php
require_once __DIR__ . '/src/PokemonAPI.php';

// Use the PokemonAPI class directly since we're not using namespaces in the simplified version

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$pokemonAPI = new PokemonAPI();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getPokemon':
        $identifier = $_GET['identifier'] ?? '';
        if (empty($identifier)) {
            echo json_encode(['error' => 'Identifier is required']);
            exit;
        }
        
        $pokemon = $pokemonAPI->getPokemon($identifier);
        if ($pokemon) {
            // Format the response for the frontend
            $formattedPokemon = [
                'id' => $pokemon['id'],
                'name' => ucfirst($pokemon['name']),
                'image' => $pokemon['sprites']['other']['official-artwork']['front_default'] ?? $pokemon['sprites']['front_default'],
                'height' => $pokemon['height'] / 10, // Convert from decimeters to meters
                'weight' => $pokemon['weight'] / 10, // Convert from hectograms to kilograms
                'types' => array_map(function($type) {
                    return ucfirst($type['type']['name']);
                }, $pokemon['types']),
                'abilities' => array_map(function($ability) {
                    return ucfirst(str_replace('-', ' ', $ability['ability']['name']));
                }, $pokemon['abilities']),
                'stats' => [
                    'hp' => $pokemon['stats'][0]['base_stat'],
                    'attack' => $pokemon['stats'][1]['base_stat'],
                    'defense' => $pokemon['stats'][2]['base_stat'],
                    'special-attack' => $pokemon['stats'][3]['base_stat'],
                    'special-defense' => $pokemon['stats'][4]['base_stat'],
                    'speed' => $pokemon['stats'][5]['base_stat'],
                ]
            ];
            echo json_encode($formattedPokemon);
        } else {
            echo json_encode(['error' => 'Pokemon not found']);
        }
        break;
        
    case 'getPokemonList':
        $limit = (int)($_GET['limit'] ?? 20);
        $offset = (int)($_GET['offset'] ?? 0);
        
        $pokemonList = $pokemonAPI->getPokemonList($limit, $offset);
        if ($pokemonList) {
            $results = [];
            foreach ($pokemonList['results'] as $pokemon) {
                $p = $pokemonAPI->getPokemon($pokemon['name']);
                if ($p) {
                    $results[] = [
                        'id' => $p['id'],
                        'name' => ucfirst($p['name']),
                        'image' => $p['sprites']['other']['official-artwork']['front_default'] ?? $p['sprites']['front_default']
                    ];
                }
            }
            
            echo json_encode([
                'count' => $pokemonList['count'],
                'results' => $results
            ]);
        } else {
            echo json_encode(['error' => 'Failed to fetch Pokemon list']);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
}