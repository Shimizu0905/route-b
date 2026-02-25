<?php
/**
 * 全ページ用表示マップ＋normalize用 fields を統合
 */

function get_display_maps(string $page): array
{
    $map = [];

    switch ($page) {

        // --- 空調 ---
        case 'aircon':
            $map = [
                'category' => [
                    'aircon_construction' => '工事',
                    'aircon_rental' => 'レンタル',
                    'aircon_sale' => '販売',
                    'aircon_all' => '全部'
                ],
                'area' => [
                    'hokkaido' => '北海道', 'tohoku' => '東北', 'kanto' => '関東',
                    'cyubu' => '中部', 'kinki' => '近畿', 'cyugoku' => '中国',
                    'shikoku' => '四国', 'kyusyu-okinawa' => '九州・沖縄'
                ],
                'priority_point' => [
                    'priority_point_price' => '低価格',
                    'priority_point_quick' => '即対応',
                    'priority_point_largescale' => '規模大きい',
                    'priority_point_hightskills' => '高い技術力',
                    'priority_point_custommade' => 'オーダーメイド可',
                    'priority_point_longestablished' => '老舗'
                ],
                'budget' => [
                    'price_10' => '〜10万円（or 20万円〜）',
                    'price_50' => '〜50万円',
                    'price_100' => '〜100万円',
                    'price_over' => 'それ以上'
                ],
                'deadline' => [
                    'aircon_poll_period1' => '1ヶ月以内',
                    'aircon_poll_period3' => '3ヶ月以内',
                    'aircon_poll_period6' => '半年以内',
                    'aircon_poll_periodover' => 'それ以上'
                ],
            ];
            break;

        // --- コンサル ---
        case 'consulting':
            $map = [
                'category' => [
                    'consulting_sass' => 'SaaS',
                    'consulting_marketing' => 'マーケティング',
                    'consulting_sales' => '営業代行',
                    'consulting_adops' => '広告運用',
                    'consulting_developer' => '制作会社'
                ],
                'area' => [
                    'hokkaido' => '北海道', 'tohoku' => '東北', 'kanto' => '関東',
                    'cyubu' => '中部', 'kinki' => '近畿', 'cyugoku' => '中国',
                    'shikoku' => '四国', 'kyusyu-okinawa' => '九州・沖縄'
                ],
                'business_details' => [
                    'consulting_hrsupport' => '人材支援',
                    'consulting_salessupport' => '営業支援',
                    'consulting_realestatesupport' => '不動産',
                    'consulting_managementsupport' => '経営支援',
                    'consulting_successionsupport' => '事業継承支援',
                    'consulting_marketingsupport' => 'マーケティング',
                    'consulting_developersupport' => 'Web制作'
                ],
                'budget' => [
                    'consulting_price_5' => '〜5万円',
                    'consulting_price_20' => '〜20万円',
                    'consulting_price_50' => '〜50万円',
                    'consulting_price_over' => 'それ以上'
                ],
                'deadline' => [
                    'consulting_poll_period1' => '〜1ヶ月',
                    'consulting_poll_period6' => '〜6ヶ月',
                    'consulting_poll_period12' => '1年〜',
                    'consulting_poll_periodover' => 'それ以上'
                ],
            ];
            break;

        // --- 建設 ---
        case 'construction':
            $map = [
                'category' => [
                    'construction_architecture' => '建築',
                    'construction_civilengineering' => '土木',
                    'construction_facility' => '設備',
                    'construction_plastering' => '左官',
                    'construction_electricity' => '電気'
                ],
                'area' => [
                    'hokkaido' => '北海道', 'tohoku' => '東北', 'kanto' => '関東',
                    'cyubu' => '中部', 'kinki' => '近畿', 'cyugoku' => '中国',
                    'shikoku' => '四国', 'kyusyu-okinawa' => '九州・沖縄'
                ],
                'budget' => [
                    'construction_price_50' => '〜50万円',
                    'construction_price_100' => '〜100万円',
                    'construction_price_500' => '〜500万円',
                    'construction_price_over' => 'それ以上'
                ],
                'deadline' => [
                    'construction_period_1' => '1年以内',
                    'construction_period_3' => '3年以内',
                    'construction_period_6' => '半年以内',
                    'construction_period_over' => 'それ以上'
                ],
            ];
            break;

        // --- バックオフィス ---
        case 'backoffice':
            $map = [
                'category' => [
                    'backoffice_humanresources' => '人事',
                    'backoffice_generalaffairs' => '総務',
                    'backoffice_legalaffairs' => '法務',
                    'backoffice_sales' => '営業',
                    'backoffice_accounting' => '経理'
                ],
                'style' => [
                    'backoffice_online' => 'オンライン',
                    'backoffice_offline' => 'オフライン'
                ],
                'service' => [
                    'backoffice_dispatch' => '派遣',
                    'backoffice_introduce' => '紹介'
                ],
                'budget' => [
                    'backoffice_price3' => '月額3万円〜',
                    'backoffice_price15' => '月額15万円〜',
                    'backoffice_price40' => '月額40万円〜',
                    'backoffice_priceconsul' => '時給で相談'
                ],
                'period' => [
                    'backoffice_period1' => '1ヶ月以内',
                    'backoffice_period6' => '6ヶ月以内',
                    'backoffice_period12' => '12ヶ月以内',
                    'backoffice_periodover' => 'それ以上'
                ],
                'issue' => [
                    'backoffice_poll_shortage' => '人手不足',
                    'backoffice_poll_management' => '管理不足',
                    'backoffice_poll_automation' => '自動化'
                ],
            ];
            break;

        // --- 管工業 ---
        case 'plumbing':
            $map = [
                'category' => [
                    'pipe_gas' => 'ガス',
                    'pipe_water' => '水道',
                    'pipe_electricity' => '電気',
                    'pipe_air' => '空調設備',
                    'pipe_disaster' => '防災設備'
                ],
                'area' => [
                    'hokkaido' => '北海道', 'tohoku' => '東北', 'kanto' => '関東',
                    'cyubu' => '中部', 'kinki' => '近畿', 'cyugoku' => '中国',
                    'shikoku' => '四国', 'kyusyu-okinawa' => '九州・沖縄'
                ],
                'priority_point' => [
                    'priority_point_price' => '低価格',
                    'priority_point_quick' => '即対応',
                    'priority_point_largescale' => '規模大きい',
                    'priority_point_hightskills' => '高い技術力',
                    'priority_point_custommade' => 'オーダーメイド可',
                    'priority_point_longestablished' => '老舗'
                ],
                'budget' => [
                    'price_10' => '〜10万円（or 20万円〜）',
                    'price_50' => '〜50万円',
                    'price_100' => '〜100万円',
                    'price_over' => 'それ以上'
                ],
                'deadline' => [
                    'pipe_poll_period1' => '1ヶ月以内',
                    'pipe_poll_period3' => '3ヶ月以内',
                    'pipe_poll_period6' => '半年以内',
                    'pipe_poll_periodover' => 'それ以上'
                ],
            ];
            break;

            case 'marketing':
                $map = [
                    'category' => [
                        'marketing_sns'     => 'SNS',
                        'marketing_content' => 'コンテンツ',
                        'marketing_seo'     => 'SEO',
                        'marketing_ads'     => 'Web広告',
                        'marketing_offline' => 'オフライン',
                    ],
                    'priority_point' => [
                        'marketing_priority_point_quick'     => '即対応',
                        'marketing_priority_point_lowbudget' => '低予算',
                        'marketing_priority_point_expert'    => '専門性が高い',
                        'marketing_priority_point_results'   => '実績が多い',
                        'marketing_priority_point_operation' => '保守運営対応',
                    ],
                ];
                break;

        default:
            return [];
    }

    return $map;
}