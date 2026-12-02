<?php

class Pokecard_API
{
    public function get_pokemon($pokemon_name)
    {
        $url = 'https://pokeapi.co/api/v2/pokemon/' . rawurlencode($pokemon_name);

        $response = wp_remote_get($url);

        if (is_wp_error($response)) {
            return $response;
        }

        $status_code = wp_remote_retrieve_response_code($response);

        if ($status_code !== 200) {
            return new WP_Error(
                'pokecard_api_error',
                'PokéAPI heeft geen geldige reactie gegeven.'
            );
        }

        $body = wp_remote_retrieve_body($response);

        $data = json_decode($body, true);

        if (!is_array($data)) {
            return new WP_Error(
                'pokecard_invalid_data',
                'De ontvangen API-gegevens zijn ongeldig.'
            );
        }

        return $data;
    }
}
