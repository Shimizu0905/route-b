<?php
/**
 * /inc/diagnosis/mail.php
 */
function diagnosis_send_mail(array $params): void
{
    $industry = $params['industry'];
    $display  = $params['display'];
    $posts    = $params['posts'];

    // 業種スラッグを日本語ラベルに変換（件名用）
    $industry_label_map = [
        'construction' => '建設',
        'plumbing'     => '管工業',
        'consulting'   => 'コンサルティング',
        'hvac'         => '空調',
        'aircon'       => '空調',
        'backoffice'   => 'バックオフィス',
        'back-office'  => 'バックオフィス',
        'marketing' => 'マーケティング',
    ];

    $industry_label = $industry_label_map[$industry] ?? $industry;

    $to = 'hello.kahoikeda@gmail.com'; 
    $subject = "【診断通知】{$industry_label}の診断が実行されました";

    // 本文の組み立て
    $body = "━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "■ 診断・マッチング情報\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

    // 表示したい順番とラベルの定義（Normalizeのキー名と一致させる）
    $label_map = [
        'category'         => 'カテゴリー',
        'area'             => '地域',
        'priority_point'   => '重視ポイント',
        'business_details' => '事業内容',
        'work_style'       => '対応スタイル',
        'service_type'     => 'サービス形態',
        'budget'           => '予算感',
        'contract_period'  => '契約期間',
        'deadline'         => '納期・期限',
        'issue'            => '解決したい課題',
    ];

    foreach ($label_map as $key => $label) {
        // その業界に存在しない項目はスキップ
        if (!isset($display[$key])) continue;
        
        $val = $display[$key];
        $body .= "{$label}：{$val}\n";
    }

    $body .= "\n━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $body .= "■ 提案した企業（上位5件）\n";
    $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

    if (!empty($posts)) {
        foreach ($posts as $post) {
            $body .= "・{$post->post_title} (スコア: {$post->match_score})\n";
            $body .= "  URL: " . get_permalink($post->ID) . "\n\n";
        }
    } else {
        $body .= "該当する企業は見つかりませんでした。\n";
    }

    $body .= "送信元URL: " . home_url();

    wp_mail($to, $subject, $body);
}