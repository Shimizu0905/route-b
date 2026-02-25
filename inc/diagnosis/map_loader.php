<?php
// map_loader.php
require_once __DIR__ . '/display_maps.php';

function get_diagnosis_map(string $industry): array
{
    $display_map = get_display_maps($industry);

    if (!is_array($display_map) || empty($display_map)) {
        throw new RuntimeException("Diagnosis map not found or empty: {$industry}");
    }

    // normalize 用 fields を生成
    $fields = [];
    foreach ($display_map as $group => $values) {
        foreach ($values as $key => $label) {
            $fields[$key] = ['type' => 'string']; // 必要に応じて int に変更
        }
    }

    return [
        'display' => $display_map, // 表示用
        'fields'  => $fields       // normalize 用
    ];
}