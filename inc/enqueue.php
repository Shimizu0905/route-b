<?php
// /inc/diagnosis/enqueue.php

function enqueue_diagnosis_assets(): void
{
    if (!is_page('diagnosis')) {
        return;
    }

    wp_enqueue_script(
        'diagnosis-js',
        get_template_directory_uri() . '/assets/js/diagnosis.js',
        ['jquery'],
        '1.0.0',
        true
    );

    wp_localize_script(
        'diagnosis-js',
        'DIAGNOSIS_CONFIG',
        [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('diagnosis_nonce'),
        ]
    );
}
add_action('wp_enqueue_scripts', 'enqueue_diagnosis_assets');