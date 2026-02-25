<?php
/**
 * フォームから送られてきたすべてのデータを取得する（汎用版）
 */
function diagnosis_normalize(array $post_data, string $industry) {
    // 業界に関わらず、フォームの主要な5項目を抽出
    return [
        'category'         => $post_data['category'] ?? '',
        'area'             => $post_data['area'] ?? '',
        'priority_point'   => $post_data['priority_point'] ?? '',
        'business_details' => $post_data['business_details'] ?? '',
        
        // --- バックオフィス用：HTMLのname属性に合わせる ---
        'work_style'       => $post_data['work_style'] ?? '',      // style から変更
        'service_type'     => $post_data['service_type'] ?? '',    // 新規追加
        'contract_period'  => $post_data['contract_period'] ?? '', // period から変更
        'issue'            => $post_data['issue'] ?? '',           // 新規追加
        
        'budget'           => $post_data['budget'] ?? '',
        'deadline'         => $post_data['deadline'] ?? '',
    ];
}