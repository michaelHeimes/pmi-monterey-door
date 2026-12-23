<?php

add_filter(
    'should_load_block_assets_on_demand',
    '__return_true'
); 

/**
* Automatically register all custom SCF blocks.
*/
function trailhead_register_blocks() {

    $blocks = glob(
        get_template_directory() . '/blocks/*/block.json'
    );

    foreach ($blocks as $block) {
        register_block_type(dirname($block));
    }

}

add_action('init', 'trailhead_register_blocks');