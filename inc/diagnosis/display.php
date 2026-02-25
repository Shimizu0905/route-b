<?php
/**
 * /inc/diagnosis/display.php
 */
function diagnosis_build_display(array $raw, string $industry): array
{
    // display_maps.php から業界ごとのマップを取得
    $map = get_display_maps($industry);
    $display = [];

    foreach ($raw as $key => $value) {
        if (empty($value)) {
            $display[$key] = '未設定';
            continue;
        }

        // マップ内のキー名と raw のキー名のズレを調整（バックオフィス用）
        $mapKey = $key;
        if ($industry === 'backoffice') {
            if ($key === 'work_style')      $mapKey = 'style';
            if ($key === 'service_type')    $mapKey = 'service';
            if ($key === 'contract_period') $mapKey = 'period';
        }

        // 各グループ（category, area, priority_point等）を全て検索
        $found = false;
        foreach ($map as $groupKey => $groupValues) {
            if (isset($groupValues[$value])) {
                $display[$key] = $groupValues[$value];
                $found = true;
                break;
            }
        }

        // どのグループにも見つからなければそのまま
        if (!$found) {
            $display[$key] = $value;
        }
    }

    return $display;
}