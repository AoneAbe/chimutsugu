<?php
/**
 * 予約処理ハンドラー
 * WordPressのAJAXエンドポイントで予約を処理
 */

// Google Calendar APIクライアントの設定
require_once __DIR__ . '/google-calendar-config.php';

/**
 * AJAX予約送信ハンドラー
 */
function handle_booking_submission() {
    // nonceチェック(セキュリティ)
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'booking_nonce')) {
        wp_send_json_error(['message' => '不正なリクエストです']);
        return;
    }

    // データ取得
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $company = sanitize_text_field($_POST['company']);
    $message = sanitize_textarea_field($_POST['message']);
    $datetime = sanitize_text_field($_POST['datetime']);
    $coach = sanitize_text_field($_POST['coach']);

    // バリデーション
    if (empty($name) || empty($email) || empty($phone) || empty($datetime)) {
        wp_send_json_error(['message' => '必須項目を入力してください']);
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => '有効なメールアドレスを入力してください']);
        return;
    }

    // Googleカレンダーにイベントを作成
    $calendar_id = GOOGLE_CALENDAR_IDS[$coach] ?? DEFAULT_CALENDAR_ID;
    $event_created = create_google_calendar_event([
        'calendar_id' => $calendar_id,
        'summary' => "無料相談: {$company} - {$name}",
        'description' => "会社名: {$company}\n担当者: {$name}\nメール: {$email}\n電話: {$phone}\n\n相談内容:\n{$message}",
        'start_datetime' => $datetime,
        'duration' => BOOKING_SLOT_DURATION,
        'attendees' => [$email],
    ]);

    if (!$event_created) {
        wp_send_json_error(['message' => 'カレンダーへの登録に失敗しました']);
        return;
    }

    // データベースに予約情報を保存
    $booking_data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'company' => $company,
        'message' => $message,
        'datetime' => $datetime,
        'coach' => $coach,
        'status' => 'confirmed',
        'created_at' => current_time('mysql'),
    ];

    save_booking_to_database($booking_data);

    // 確認メール送信
    send_booking_confirmation_email($booking_data);

    // 管理者へ通知メール
    send_admin_notification_email($booking_data);

    wp_send_json_success([
        'message' => '予約が完了しました。確認メールをお送りしました。'
    ]);
}

add_action('wp_ajax_submit_booking', 'handle_booking_submission');
add_action('wp_ajax_nopriv_submit_booking', 'handle_booking_submission');

/**
 * Googleカレンダーにイベントを作成
 *
 * 注意: この関数を動作させるには、Google Calendar APIクライアントライブラリが必要です
 * Composer経由でインストール: composer require google/apiclient
 */
function create_google_calendar_event($event_data) {
    // ここでは簡易版の実装
    // 実際の本番環境では、Google APIクライアントライブラリを使用してください

    /*
    // 実装例（Google APIクライアント使用時）:
    try {
        $client = new Google_Client();
        $client->setAuthConfig('path/to/credentials.json');
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $service = new Google_Service_Calendar($client);

        $event = new Google_Service_Calendar_Event([
            'summary' => $event_data['summary'],
            'description' => $event_data['description'],
            'start' => [
                'dateTime' => $event_data['start_datetime'],
                'timeZone' => CALENDAR_TIMEZONE,
            ],
            'end' => [
                'dateTime' => date('c', strtotime($event_data['start_datetime']) + ($event_data['duration'] * 60)),
                'timeZone' => CALENDAR_TIMEZONE,
            ],
            'attendees' => array_map(function($email) {
                return ['email' => $email];
            }, $event_data['attendees']),
            'reminders' => [
                'useDefault' => false,
                'overrides' => [
                    ['method' => 'email', 'minutes' => 24 * 60],
                    ['method' => 'popup', 'minutes' => 60],
                ],
            ],
        ]);

        $created_event = $service->events->insert($event_data['calendar_id'], $event);
        return true;

    } catch (Exception $e) {
        error_log('Calendar API Error: ' . $e->getMessage());
        return false;
    }
    */

    // デモ用: 常にtrueを返す
    // 本番環境では上記のコードを使用してください
    return true;
}

/**
 * データベースに予約情報を保存
 */
function save_booking_to_database($booking_data) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'bookings';

    // テーブルが存在しない場合は作成
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20) NOT NULL,
        company varchar(200) NOT NULL,
        message text,
        datetime datetime NOT NULL,
        coach varchar(50) NOT NULL,
        status varchar(20) NOT NULL DEFAULT 'pending',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // データ挿入
    $wpdb->insert($table_name, $booking_data);
}

/**
 * 確認メールを送信
 */
function send_booking_confirmation_email($booking_data) {
    $to = $booking_data['email'];
    $subject = '【Chimutsugu】無料相談のご予約を承りました';

    $datetime = date('Y年m月d日 H:i', strtotime($booking_data['datetime']));

    $message = <<<EOT
{$booking_data['name']} 様

この度はChimutsuguの無料相談にお申し込みいただき、誠にありがとうございます。
以下の内容でご予約を承りました。

━━━━━━━━━━━━━━━━━━━━━━━━
【予約内容】
━━━━━━━━━━━━━━━━━━━━━━━━
会社名: {$booking_data['company']}
ご担当者: {$booking_data['name']}
日時: {$datetime}

【ご相談内容】
{$booking_data['message']}

━━━━━━━━━━━━━━━━━━━━━━━━

当日は、オンライン会議ツール（Zoom等)で実施いたします。
会議URLは、前日までに別途メールにてお送りいたします。

ご不明な点がございましたら、お気軽にお問い合わせください。

それでは、当日お会いできることを楽しみにしております。

━━━━━━━━━━━━━━━━━━━━━━━━
Chimutsugu - 仕事に悩める人を、減らす。
Email: chimutsugu@mntkk.biz
━━━━━━━━━━━━━━━━━━━━━━━━
EOT;

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($to, $subject, $message, $headers);
}

/**
 * 管理者へ通知メール
 */
function send_admin_notification_email($booking_data) {
    $admin_email = get_option('admin_email');
    $subject = '【Chimutsugu】新規予約が入りました';

    $datetime = date('Y年m月d日 H:i', strtotime($booking_data['datetime']));

    $message = <<<EOT
新しい予約が入りました。

会社名: {$booking_data['company']}
担当者: {$booking_data['name']}
メール: {$booking_data['email']}
電話: {$booking_data['phone']}
日時: {$datetime}
コーチ: {$booking_data['coach']}

相談内容:
{$booking_data['message']}

---
WordPress管理画面から詳細を確認できます。
EOT;

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($admin_email, $subject, $message, $headers);
}

/**
 * 新しいLP用のフォーム送信ハンドラー（admin-post.php経由）
 */
function handle_program_lp_booking_submission() {
    // nonceチェック
    if (!isset($_POST['booking_nonce']) || !wp_verify_nonce($_POST['booking_nonce'], 'chimutsugu_booking')) {
        wp_die('不正なリクエストです', 'エラー', ['response' => 403]);
        return;
    }

    // データ取得とサニタイズ
    $company = sanitize_text_field($_POST['company'] ?? '');
    $name = sanitize_text_field($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $employees = sanitize_text_field($_POST['employees'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');
    $program_type = sanitize_text_field($_POST['program_type'] ?? 'プログラム予約');

    // 希望日時（複数）
    $date1 = sanitize_text_field($_POST['preferred-date-1'] ?? '');
    $time1 = sanitize_text_field($_POST['preferred-time-1'] ?? '');
    $date2 = sanitize_text_field($_POST['preferred-date-2'] ?? '');
    $time2 = sanitize_text_field($_POST['preferred-time-2'] ?? '');
    $date3 = sanitize_text_field($_POST['preferred-date-3'] ?? '');
    $time3 = sanitize_text_field($_POST['preferred-time-3'] ?? '');

    // バリデーション
    if (empty($company) || empty($name) || empty($email) || empty($phone) || empty($date1) || empty($time1)) {
        wp_die('必須項目を入力してください', 'エラー', ['response' => 400]);
        return;
    }

    if (!is_email($email)) {
        wp_die('有効なメールアドレスを入力してください', 'エラー', ['response' => 400]);
        return;
    }

    // 希望日時を整形
    $preferred_dates = [];
    if ($date1 && $time1) {
        $preferred_dates[] = ['date' => $date1, 'time' => $time1];
    }
    if ($date2 && $time2) {
        $preferred_dates[] = ['date' => $date2, 'time' => $time2];
    }
    if ($date3 && $time3) {
        $preferred_dates[] = ['date' => $date3, 'time' => $time3];
    }

    // データベースに保存
    $booking_data = [
        'company' => $company,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'employees' => $employees,
        'message' => $message,
        'program_type' => $program_type,
        'preferred_dates' => json_encode($preferred_dates, JSON_UNESCAPED_UNICODE),
        'created_at' => current_time('mysql'),
    ];

    save_program_booking_to_database($booking_data);

    // 確認メールを送信
    send_program_booking_confirmation_email($booking_data, $preferred_dates);

    // 管理者へ通知メール
    send_program_booking_admin_notification($booking_data, $preferred_dates);

    // 確認ページへリダイレクト（存在する場合）
    $confirmation_page = home_url('/booking-complete/');
    wp_redirect($confirmation_page);
    exit;
}

add_action('admin_post_chimutsugu_booking', 'handle_program_lp_booking_submission');
add_action('admin_post_nopriv_chimutsugu_booking', 'handle_program_lp_booking_submission');

/**
 * プログラム予約データをデータベースに保存
 */
function save_program_booking_to_database($booking_data) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'program_bookings';

    // テーブルが存在しない場合は作成
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        company varchar(200) NOT NULL,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20) NOT NULL,
        employees varchar(50),
        message text,
        program_type varchar(200),
        preferred_dates text,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // データ挿入
    $wpdb->insert($table_name, $booking_data);
}

/**
 * プログラム予約の確認メールを送信
 */
function send_program_booking_confirmation_email($booking_data, $preferred_dates) {
    $to = $booking_data['email'];
    $subject = '【Chimutsugu】無料相談のご予約を承りました';

    // 希望日時リスト作成
    $dates_list = '';
    foreach ($preferred_dates as $index => $pref) {
        $num = $index + 1;
        $formatted_date = date('Y年m月d日', strtotime($pref['date']));
        $dates_list .= "第{$num}希望: {$formatted_date} {$pref['time']}\n";
    }

    $message = <<<EOT
{$booking_data['name']} 様

この度はChimutsuguの無料相談にお申し込みいただき、誠にありがとうございます。
以下の内容でご予約を承りました。

━━━━━━━━━━━━━━━━━━━━━━━━
【予約内容】
━━━━━━━━━━━━━━━━━━━━━━━━
プログラム: {$booking_data['program_type']}
会社名: {$booking_data['company']}
ご担当者: {$booking_data['name']}
従業員数: {$booking_data['employees']}

【ご希望日時】
{$dates_list}

【ご相談内容】
{$booking_data['message']}

━━━━━━━━━━━━━━━━━━━━━━━━

担当者より2営業日以内に、正式な日程調整のご連絡をさせていただきます。
当日は、オンライン会議ツール（Zoom等）で実施いたします。

ご不明な点がございましたら、お気軽にお問い合わせください。

それでは、お会いできることを楽しみにしております。

━━━━━━━━━━━━━━━━━━━━━━━━
Chimutsugu - 仕事に悩める人を、減らす。
Email: chimutsugu@mntkk.biz
━━━━━━━━━━━━━━━━━━━━━━━━
EOT;

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($to, $subject, $message, $headers);
}

/**
 * プログラム予約の管理者通知メール
 */
function send_program_booking_admin_notification($booking_data, $preferred_dates) {
    $admin_email = get_option('admin_email');
    $subject = '【Chimutsugu】新規プログラム予約が入りました';

    // 希望日時リスト作成
    $dates_list = '';
    foreach ($preferred_dates as $index => $pref) {
        $num = $index + 1;
        $formatted_date = date('Y年m月d日', strtotime($pref['date']));
        $dates_list .= "第{$num}希望: {$formatted_date} {$pref['time']}\n";
    }

    $message = <<<EOT
新しいプログラム予約が入りました。

プログラム: {$booking_data['program_type']}
会社名: {$booking_data['company']}
担当者: {$booking_data['name']}
メール: {$booking_data['email']}
電話: {$booking_data['phone']}
従業員数: {$booking_data['employees']}

【希望日時】
{$dates_list}

【相談内容】
{$booking_data['message']}

---
2営業日以内にお客様へ日程調整のご連絡をお願いします。
EOT;

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($admin_email, $subject, $message, $headers);
}
