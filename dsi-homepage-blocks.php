<?php
/**
 * Plugin Name: Homepage Blocks
 * Description: Gutenberg blocks for Dragon Society International homepage sections.
 * Version: 1.0.0
 * Author: Michael Patrick
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DSI_Homepage_Blocks {

    protected $blocks = [
        'hero',
        'authority',
        'pathways',
        'events',
        'courses',
        'products',
        'membership',
        'testimonials',
        'final-cta-footer',
    ];

    public function __construct() {
        add_action( 'init', [ $this, 'register_blocks' ] );
        add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
    }

    public function register_blocks() {
        foreach ( $this->blocks as $block ) {
            register_block_type( 'dsi/' . $block, [
                'render_callback' => [ $this, 'render_block' ],
            ] );
        }
    }

    /**
     * Server-side render callback for all DSI blocks.
     */
    public function render_block( $attributes, $content, $block ) {
        $name = str_replace( 'dsi/', '', $block->name );
        $template = plugin_dir_path( __FILE__ ) . 'templates/' . $name . '.php';

        ob_start();
        if ( file_exists( $template ) ) {
            include $template;
        } else {
            echo '<div class="dsi-section dsi-section--missing">DSI section template not found: ' . esc_html( $name ) . '</div>';
        }
        return ob_get_clean();
    }

    /**
     * Editor scripts/styles so the blocks appear properly in Gutenberg.
     */
    public function enqueue_editor_assets() {
        wp_enqueue_script(
            'dsi-homepage-blocks-editor',
            plugins_url( 'assets/editor.js', __FILE__ ),
            [ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-block-editor' ],
            '1.0.0',
            true
        );

        wp_enqueue_style(
            'dsi-homepage-blocks-editor',
            plugins_url( 'assets/editor.css', __FILE__ ),
            [ 'wp-edit-blocks' ],
            '1.0.0'
        );
    }

    /**
     * Front-end stylesheet only on pages that use at least one DSI block.
     */
    public function enqueue_frontend_assets() {
        if ( ! is_singular() ) {
            return;
        }

        global $post;
        if ( ! $post ) {
            return;
        }

        $has_dsi_block = false;
        foreach ( $this->blocks as $block ) {
            if ( has_block( 'dsi/' . $block, $post ) ) {
                $has_dsi_block = true;
                break;
            }
        }

        if ( ! $has_dsi_block ) {
            return;
        }

        wp_enqueue_style(
            'dsi-homepage-blocks-style',
            plugins_url( 'assets/style.css', __FILE__ ),
            [],
            '1.0.0'
        );
    }
}

new DSI_Homepage_Blocks();
