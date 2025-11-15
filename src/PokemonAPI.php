<?php
// Simplified HTTP client for the Pokédex project

class SimpleHttpClient
{
    public function request($method, $url, $options = [])
    {
        $contextOptions = [
            'http' => [
                'method' => $method,
                'header' => [
                    'User-Agent: Pokedex-App/1.0',
                    'Accept: application/json',
                ],
            ],
        ];

        if (isset($options['headers'])) {
            foreach ($options['headers'] as $key => $value) {
                $contextOptions['http']['header'][] = "$key: $value";
            }
        }

        $context = stream_context_create($contextOptions);
        $response = file_get_contents($url, false, $context);

        if ($response === false) {
            throw new Exception("Failed to fetch data from $url");
        }

        return new class($response) {
            private $body;

            public function __construct($body) {
                $this->body = $body;
            }

            public function getBody() {
                return $this->body;
            }
        };
    }
}

// Replace the Guzzle client with our simple implementation
class PokemonAPI
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->client = new SimpleHttpClient();
        $this->baseUrl = 'https://pokeapi.co/api/v2';
    }

    /**
     * Get a specific Pokémon by name or ID
     */
    public function getPokemon($identifier)
    {
        try {
            $response = $this->client->request('GET', $this->baseUrl . '/pokemon/' . strtolower($identifier));
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get a list of Pokémon with pagination
     */
    public function getPokemonList($limit = 20, $offset = 0)
    {
        try {
            $response = $this->client->request('GET', $this->baseUrl . '/pokemon?limit=' . $limit . '&offset=' . $offset);
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get Pokémon species information
     */
    public function getPokemonSpecies($identifier)
    {
        try {
            $response = $this->client->request('GET', $this->baseUrl . '/pokemon-species/' . strtolower($identifier));
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get Pokémon by ID (with full details)
     */
    public function getPokemonById($id)
    {
        return $this->getPokemon($id);
    }

    /**
     * Get Pokémon by name (with full details)
     */
    public function getPokemonByName($name)
    {
        return $this->getPokemon($name);
    }
}