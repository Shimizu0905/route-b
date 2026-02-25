<?php
function diagnosis_score_companies(string $industry, array $raw): array
{
    $post_type = 'company_' . $industry; 
    $cat_key = '';

    // 1. 業界ごとのカテゴリキー設定
    switch ($industry) {
        case 'plumbing':     $cat_key = 'pipe_category'; break;
        case 'hvac':         $cat_key = 'hvac_category'; break;
        case 'construction': $cat_key = 'construction_category'; break;
        case 'consulting':   $cat_key = 'consulting_category'; break;
        case 'back-office':
        case 'backoffice':   
            $cat_key = 'backoffice_category';
            $industry = 'backoffice'; 
            $post_type = 'company_backoffice'; // 実際の投稿タイプスラッグに合わせて調整
            break;
        default:             $cat_key = 'category'; break;
        case 'marketing':
            $cat_key = 'marketing_category';
            break;
    }

    $query_args = [
        'post_type'      => $post_type,
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => [
            ['key' => $cat_key, 'value' => $raw['category'], 'compare' => 'LIKE'],
        ],
    ];

    // ★重要：クエリを実行する
    $query = new WP_Query($query_args);

    // ★重要：配列を初期化しておく（これがないと usort でエラーになる）
    $scored_posts = [];
    $fallback_posts = [];
    $is_fallback_mode = false;

    if ( $query->have_posts() ) {

        // 2. 業界別のスコアリング実行
        foreach ( $query->posts as $post ) {
            $score = 1; // カテゴリ一致で1点確定
            $is_area_match = false;

            switch ($industry) {
                case 'backoffice':
                    $fields = [
                        'work_style'        => $raw['work_style'] ?? '',
                        'service_type'      => $raw['service_type'] ?? '',
                        //'backoffice_budget' => $raw['budget'] ?? '',
                        'contract_period'   => $raw['contract_period'] ?? '',
                        //'issue'             => $raw['issue'] ?? '',
                    ];
                    foreach ($fields as $key => $val) {
                        if (empty($val)) continue;
                        $field_val = get_field($key, $post->ID);
                        if (!$field_val) continue;
                        $haystack = is_array($field_val) ? json_encode($field_val, JSON_UNESCAPED_UNICODE) : (string)$field_val;
                        if (strpos($haystack, $val) !== false) {
                            $score++;
                        }
                    }
                    $is_area_match = true; // バックオフィスは全国対応
                    break;

                case 'construction':
                case 'consulting':
                default:
                    $post_area = get_field('area', $post->ID);
                    if (!empty($raw['area'])) {
                        $area_h = is_array($post_area) ? implode(' ', $post_area) : (string)$post_area;
                        if (strpos($area_h, $raw['area']) !== false) {
                            $is_area_match = true;
                            $score++;
                        }
                    } else {
                        $is_area_match = true;
                    }
                    
                    // コンサルの事業内容加点
                    if ($industry === 'consulting' && !empty($raw['business_details'])) {
                        $post_biz = get_field('business_details', $post->ID);
                        $biz_h = is_array($post_biz) ? implode(' ', $post_biz) : (string)$post_biz;
                        if (strpos($biz_h, $raw['business_details']) !== false) { $score++; }
                    }
                    break;

                    case 'marketing':
                        $post_priority = get_field('marketing_priority_point', $post->ID);
                        if (!empty($raw['priority_point']) && $post_priority) {
                            $haystack = is_array($post_priority)
                                ? json_encode($post_priority, JSON_UNESCAPED_UNICODE)
                                : (string)$post_priority;
                            if (strpos($haystack, $raw['priority_point']) !== false) {
                                $score++;
                            }
                        }
                        $is_area_match = true;
                        break;
            }

            $post->match_score = $score;
            if ($is_area_match) {
                $scored_posts[] = $post;
            } else {
                $fallback_posts[] = $post;
            }
        }
    }

    // 3. 並び替え（配列が空でもエラーにならないようにチェック）
    $sort_func = function($a, $b) { 
        if ($b->match_score === $a->match_score) return rand(-1, 1);
        return $b->match_score <=> $a->match_score; 
    };

    if (!empty($scored_posts)) { usort($scored_posts, $sort_func); }
    if (!empty($fallback_posts)) { usort($fallback_posts, $sort_func); }

    // 4. 抽出と合体
    $final_posts = array_slice($scored_posts, 0, 5);

    if (count($final_posts) < 5 && !empty($fallback_posts)) {
        if (empty($scored_posts) && !empty($raw['area'])) {
            $is_fallback_mode = true;
        }
        $final_posts = array_merge($final_posts, array_slice($fallback_posts, 0, 5 - count($final_posts)));
    }

    return [
        'posts'       => $final_posts,
        'is_fallback' => $is_fallback_mode,
        'industry'    => $industry // テンプレート側で使うため追加
    ];
}