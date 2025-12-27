<?php
/**
 * Chimutsugu 予約データAPI（独自エンドポイント）
 * WordPressのREST API認証をバイパスするための独自API
 *
 * アクセスURL: https://mntkk.biz/chimutsugu/wp-content/themes/chimutsugu/api-bookings.php
 */

// WordPressを読み込む
require_once(__DIR__ . '/../../../../wp-load.php');

// CORSヘッダーを設定（Google Apps Scriptからのアクセスを許可）
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');
header('Content-Type: application/json; charset=utf-8');

// プリフライトリクエストへの対応
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// APIキー認証（オプション：後で有効化）
/*
$api_key = isset($_SERVER['HTTP_X_API_KEY']) ? $_SERVER['HTTP_X_API_KEY'] : '';
$stored_api_key = get_option('chimutsugu_api_key', '');

if ($api_key !== $stored_api_key) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'APIキーが無効です'
    ]);
    exit;
}
*/

global $wpdb;
$table_name = $wpdb->prefix . 'chimutsugu_bookings';

// リクエストメソッドによる処理分岐
$method = $_SERVER['REQUEST_METHOD'];
$path_info = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '';

if ($method === 'GET') {
    // 予約データ取得

    $status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;

    // SQL構築
    $sql = "SELECT * FROM $table_name WHERE 1=1";

    if (!empty($status)) {
        // カンマ区切りのステータスに対応
        $statuses = array_map('trim', explode(',', $status));
        $placeholders = implode(',', array_fill(0, count($statuses), '%s'));
        $sql .= $wpdb->prepare(" AND status IN ($placeholders)", $statuses);
    }

    $sql .= " ORDER BY created_at DESC LIMIT " . intval($limit);

    $bookings = $wpdb->get_results($sql, ARRAY_A);

    // プラン名の変換
    $plan_labels = [
        'individual' => '個別課題対応プログラム（営業・中途採用・メンタルヘルス）',
        '1on1' => '管理職用1on1強化プログラム',
        'group' => '管理職向けマネジメント力強化グループプログラム',
        'undecided' => 'まだ決めていない・相談したい'
    ];

    foreach ($bookings as &$booking) {
        $booking['plan_name'] = isset($plan_labels[$booking['plan']]) ? $plan_labels[$booking['plan']] : $booking['plan'];
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $bookings,
        'count' => count($bookings)
    ], JSON_UNESCAPED_UNICODE);

} elseif ($method === 'POST') {
    // 予約ステータス更新（同期完了マーク）

    // URLから予約IDを取得 (例: /123/sync)
    $booking_id = null;
    if (preg_match('/\/(\d+)\/sync/', $_SERVER['REQUEST_URI'], $matches)) {
        $booking_id = intval($matches[1]);
    } elseif (isset($_POST['booking_id'])) {
        $booking_id = intval($_POST['booking_id']);
    } elseif (isset($_GET['id'])) {
        $booking_id = intval($_GET['id']);
    }

    if (!$booking_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => '予約IDが指定されていません'
        ]);
        exit;
    }

    $result = $wpdb->update(
        $table_name,
        [
            'status' => 'synced',
            'synced_at' => current_time('mysql')
        ],
        ['id' => $booking_id],
        ['%s', '%s'],
        ['%d']
    );

    if ($result !== false) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'ステータスを更新しました',
            'booking_id' => $booking_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'ステータスの更新に失敗しました'
        ]);
    }

} else {
    // 未対応のメソッド
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'メソッドが許可されていません'
    ]);
}

exit;
