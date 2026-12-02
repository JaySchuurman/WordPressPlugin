<?php

class Pokecard_Display
{
    public function __construct()
    {
        // 1. Footer aanpassen
        add_action('wp_footer', [$this, 'add_footer_message']);

        // 2. Paginatitel aanpassen
        add_filter('document_title_parts', [$this, 'change_document_title']);

        // 3. JavaScript laden
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);

        // 4. Berichtinhoud aanpassen
        add_filter('the_content', [$this, 'add_pokemon_message']);

        // 5. Test de PokéAPI
        add_action('wp_footer', [$this, 'test_pokemon_api']);
    }

    // Footer aanpassen
    public function add_footer_message()
    {
        echo '<p style="text-align: center;">PokéCard Generator - Powered by PokéAPI</p>';
    }

    // Paginatitel aanpassen
    public function change_document_title($title)
    {
        $title['title'] = 'PokéCard Generator';
        return $title;
    }

    // JavaScript laden
    
public function enqueue_scripts()
{
    // CSS laden
    wp_enqueue_style(
        'pokecard-style',
        POKECARD_URL . 'assets/css/pokecard.css',
        [],
        POKECARD_VERSION
    );

    // JavaScript laden
    wp_enqueue_script(
        'pokecard-script',
        POKECARD_URL . 'assets/js/pokecard.js',
        [],
        POKECARD_VERSION,
        true
    );
}


    // Berichtinhoud aanpassen
    public function add_pokemon_message($content)
    {
        $content .= '<p>Gotta catch them all I guess...</p>';

        return $content;
    }


    
public function test_pokemon_api()
{
    $api = new Pokecard_API();

    $pokemon = $api->get_pokemon('mew');

    if (is_wp_error($pokemon)) {
        echo 'Something went wrong: ' . esc_html($pokemon->get_error_message());
        return;
    }

    // Pokémon information ophalen
    $name = $pokemon['name'];

    $image = $pokemon['sprites']['other']['official-artwork']['front_default']
        ?? $pokemon['sprites']['front_default'];

    // Pokémon types ophalen
    $types = array_map(function ($type) {
        return $type['type']['name'];
    }, $pokemon['types']);

    // Pokémon statistics ophalen
    $stats = [];

    foreach ($pokemon['stats'] as $stat) {
        $stats[$stat['stat']['name']] = $stat['base_stat'];
    }

    ?>

    <div class="pokecard" id="pokecard">

        <div class="pokecard-header" id="pokecard-header">
            <span><?php echo esc_html(ucfirst($name)); ?></span>
            <span class="pokecard-drag-icon">⠿</span>
        </div>

        <div class="pokecard-image">
            <?php if (!empty($image)) : ?>
                <img
                    src="<?php echo esc_url($image); ?>"
                    alt="<?php echo esc_attr($name); ?>"
                >
            <?php endif; ?>
        </div>

        <div class="pokecard-types">
            <?php foreach ($types as $type) : ?>
                <span class="pokecard-type">
                    <?php echo esc_html(ucfirst($type)); ?>
                </span>
            <?php endforeach; ?>
        </div>

        <div class="pokecard-stats">
            <div>
                <strong><?php echo esc_html($stats['hp']); ?></strong>
                <small>HP</small>
            </div>

            <div>
                <strong><?php echo esc_html($stats['attack']); ?></strong>
                <small>ATK</small>
            </div>

            <div>
                <strong><?php echo esc_html($stats['defense']); ?></strong>
                <small>DEF</small>
            </div>
        </div>

        <div class="pokecard-footer">
            Drag me around!
        </div>

    </div>

    <?php
}


}
