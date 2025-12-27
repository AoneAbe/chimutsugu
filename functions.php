<?php
/**
 * Chimutsugu Coaching Theme Functions
 */

// テーマのセットアップ
function chimutsugu_setup() {
    // タイトルタグのサポート
    add_theme_support('title-tag');
    
    // アイキャッチ画像のサポート
    add_theme_support('post-thumbnails');
    
    // HTML5サポート
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // カスタムロゴのサポート
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'chimutsugu_setup');

// スタイルとスクリプトの読み込み
function chimutsugu_scripts() {
    // メインスタイルシート
    wp_enqueue_style('chimutsugu-style', get_stylesheet_uri(), array(), '1.0.0');

    // Google Fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // カレンダー予約スタイル（モーダル用）
    wp_enqueue_style(
        'calendar-booking-style',
        get_template_directory_uri() . '/css/calendar-booking.css',
        array(),
        '1.0.0'
    );

    // カレンダー設定JavaScript (先に読み込む)
    wp_enqueue_script(
        'calendar-config-js',
        get_template_directory_uri() . '/js/calender-config.js',
        array(),
        '1.0.1',
        true
    );

    // カレンダー予約JavaScript (calendar-config.jsの後に読み込む)
    wp_enqueue_script(
        'calendar-booking-js',
        get_template_directory_uri() . '/js/calendar-booking.js',
        array('calendar-config-js'),  // calendar-config-jsに依存
        '1.0.0',
        true
    );

    // AJAX用の設定を追加
    wp_localize_script('calendar-booking-js', 'WORDPRESS_CONFIG', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('booking_nonce'),
    ));

    // コーチ予約ページ専用アセット
    if (is_page_template('page-coach-booking.php')) {
        // コーチ予約ページ専用CSS
        wp_enqueue_style(
            'coach-booking-page-style',
            get_template_directory_uri() . '/css/coach-booking.css',
            array('chimutsugu-style'),
            '1.0.0'
        );

        // コーチ予約ページ専用JavaScript
        wp_enqueue_script(
            'coach-booking-page-js',
            get_template_directory_uri() . '/js/coach-booking-page.js',
            array('calendar-config-js'),
            '1.0.1',
            true
        );
    }

    // 出生ベアアンケートフォームページ専用アセット
    if (is_page_template('page-birth-bear-form.php')) {
        wp_enqueue_style(
            'birth-bear-form-style',
            get_template_directory_uri() . '/css/birth-bear-form.css',
            array('chimutsugu-style'),
            '1.0.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'chimutsugu_scripts');

// カスタムメニューの登録
function chimutsugu_menus() {
    register_nav_menus(array(
        'footer-menu' => 'フッターメニュー',
    ));
}
add_action('init', 'chimutsugu_menus');

// ウィジェットエリアの登録（必要に応じて）
function chimutsugu_widgets_init() {
    register_sidebar(array(
        'name'          => 'フッターウィジェット',
        'id'            => 'footer-widget',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'chimutsugu_widgets_init');

// Contact Form 7のスタイルを無効化（必要に応じて）
add_filter('wpcf7_load_css', '__return_false');

// 不要なWordPressの機能を無効化（パフォーマンス向上）
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');

// Google Calendar API設定を読み込み
require_once get_template_directory() . '/inc/google-calendar-config.php';

// 予約処理ハンドラーを読み込み
require_once get_template_directory() . '/inc/booking-handler.php';

// 診断システムの統合
require_once get_template_directory() . '/inc/diagnosis-handler.php';

// ACFカスタムフィールド定義を読み込み
if (class_exists('ACF')) {
    require_once get_template_directory() . '/inc/acf-fields.php';
}

// 診断ページテンプレートの認識
add_filter('theme_page_templates', 'chimutsugu_add_diagnosis_template');
function chimutsugu_add_diagnosis_template($templates) {
    $templates['page-team-diagnosis.php'] = '組織・チーム課題診断';
    return $templates;
}

/**
 * 予約用カスタムテーブルの作成
 */
function chimutsugu_create_booking_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'chimutsugu_bookings';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        company varchar(255) NOT NULL,
        name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        phone varchar(50) NOT NULL,
        employees varchar(50) DEFAULT NULL,
        plan varchar(255) DEFAULT NULL,
        message text DEFAULT NULL,
        preferred_datetime_1 datetime NOT NULL,
        preferred_datetime_2 datetime DEFAULT NULL,
        preferred_datetime_3 datetime DEFAULT NULL,
        status varchar(50) NOT NULL DEFAULT 'pending',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        synced_at datetime DEFAULT NULL,
        PRIMARY KEY  (id),
        KEY status (status),
        KEY created_at (created_at),
        KEY email (email)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// セッション開始（WordPressの初期化時）
add_action('init', 'chimutsugu_start_session', 1);

function chimutsugu_start_session() {
    if (!session_id()) {
        session_start();
    }
}

// 管理画面アクセス時にテーブルの存在をチェック
add_action('admin_init', 'chimutsugu_check_and_create_table');

function chimutsugu_check_and_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'chimutsugu_bookings';

    // テーブルが存在しない場合のみ作成
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        chimutsugu_create_booking_table();
    }
}

/**
 * 無料相談予約フォームの処理
 */
function chimutsugu_handle_booking_form() {
    error_log('Chimutsugu: フォーム処理関数が呼ばれました');
    error_log('Chimutsugu: POST data = ' . print_r($_POST, true));

    // nonce検証（セキュリティ）
    if (!isset($_POST['booking_nonce']) || !wp_verify_nonce($_POST['booking_nonce'], 'chimutsugu_booking')) {
        wp_die('セキュリティエラーが発生しました。ページを更新してもう一度お試しください。');
    }

    // フォームデータの取得とサニタイズ
    $company = sanitize_text_field($_POST['company']);
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $employees = sanitize_text_field($_POST['employees']);
    $plan = sanitize_text_field($_POST['plan']);
    $message = sanitize_textarea_field($_POST['message']);

    // 希望日時
    $pref_date_1 = sanitize_text_field($_POST['preferred-date-1']);
    $pref_time_1 = sanitize_text_field($_POST['preferred-time-1']);
    $pref_date_2 = sanitize_text_field($_POST['preferred-date-2']);
    $pref_time_2 = sanitize_text_field($_POST['preferred-time-2']);
    $pref_date_3 = sanitize_text_field($_POST['preferred-date-3']);
    $pref_time_3 = sanitize_text_field($_POST['preferred-time-3']);

    // バリデーション
    if (empty($company) || empty($name) || empty($email) || empty($phone) || empty($pref_date_1) || empty($pref_time_1)) {
        wp_die('必須項目を入力してください。<br><a href="' . home_url('/') . '">戻る</a>');
    }

    if (!is_email($email)) {
        wp_die('有効なメールアドレスを入力してください。<br><a href="' . home_url('/') . '">戻る</a>');
    }

    // 日付が3日後以降かチェック
    $min_date = date('Y-m-d', strtotime('+3 days'));
    if ($pref_date_1 < $min_date) {
        wp_die('予約は3日後以降から可能です。<br><a href="' . home_url('/') . '">戻る</a>');
    }

    // セッションにデータを保存
    $_SESSION['booking_data'] = [
        'company' => $company,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'employees' => $employees,
        'plan' => $plan,
        'message' => $message,
        'pref_date_1' => $pref_date_1,
        'pref_time_1' => $pref_time_1,
        'pref_date_2' => $pref_date_2,
        'pref_time_2' => $pref_time_2,
        'pref_date_3' => $pref_date_3,
        'pref_time_3' => $pref_time_3,
    ];

    // デバッグログ（一時的）
    error_log('Chimutsugu Booking: Session saved. Session ID: ' . session_id());
    error_log('Chimutsugu Booking: Data saved - Company: ' . $company . ', Name: ' . $name);

    // 確認ページにリダイレクト
    wp_redirect(home_url('/booking-confirm/'));
    exit;
}
// admin-post.phpを使ってフォームを処理（ログインユーザー用）
add_action('admin_post_chimutsugu_booking', 'chimutsugu_handle_booking_form');
// admin-post.phpを使ってフォームを処理（非ログインユーザー用）
add_action('admin_post_nopriv_chimutsugu_booking', 'chimutsugu_handle_booking_form');

/**
 * 管理画面メニューの追加
 */
function chimutsugu_add_admin_menu() {
    add_menu_page(
        '予約管理', // ページタイトル
        'Chimutsugu予約', // メニュータイトル
        'manage_options', // 権限
        'chimutsugu-bookings', // スラッグ
        'chimutsugu_bookings_page', // コールバック関数
        'dashicons-calendar-alt', // アイコン
        26 // 位置
    );
}
add_action('admin_menu', 'chimutsugu_add_admin_menu');

/**
 * 予約一覧ページの表示
 */
function chimutsugu_bookings_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'chimutsugu_bookings';

    // ステータス更新処理
    if (isset($_POST['update_status']) && isset($_POST['booking_id']) && isset($_POST['status'])) {
        check_admin_referer('chimutsugu_update_status');
        $booking_id = intval($_POST['booking_id']);
        $status = sanitize_text_field($_POST['status']);

        $wpdb->update(
            $table_name,
            array('status' => $status),
            array('id' => $booking_id),
            array('%s'),
            array('%d')
        );

        echo '<div class="updated"><p>ステータスを更新しました。</p></div>';
    }

    // 予約データの取得
    $bookings = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC", ARRAY_A);

    // APIキーの取得・生成
    $api_key = get_option('chimutsugu_api_key', '');
    if (empty($api_key)) {
        $api_key = bin2hex(random_bytes(32));
        update_option('chimutsugu_api_key', $api_key);
    }

    // API エンドポイントURL（独自エンドポイント）
    $api_endpoint = get_template_directory_uri() . '/api-bookings.php';

    ?>
    <div class="wrap">
        <h1>Chimutsugu 無料相談予約一覧</h1>

        <!-- Google Apps Script 連携設定 -->
        <div style="background: #fff; border: 1px solid #ccd0d4; border-radius: 4px; padding: 20px; margin: 20px 0;">
            <h2 style="margin-top: 0; font-size: 18px; color: #23282d;">📊 Google Apps Script 連携設定</h2>
            <p style="margin-bottom: 15px; color: #646970;">スプレッドシートに予約データを同期する場合、以下の情報をGASスクリプトに設定してください。</p>

            <table class="form-table" style="margin-top: 0;">
                <tr>
                    <th style="width: 200px; padding: 10px 0;">API エンドポイント:</th>
                    <td>
                        <input type="text" value="<?php echo esc_attr($api_endpoint); ?>" readonly
                               style="width: 100%; max-width: 600px; font-family: monospace; background: #f0f0f1; padding: 8px;"
                               onclick="this.select();" />
                    </td>
                </tr>
                <tr>
                    <th style="padding: 10px 0;">API キー:</th>
                    <td>
                        <input type="text" value="<?php echo esc_attr($api_key); ?>" readonly
                               style="width: 100%; max-width: 600px; font-family: monospace; background: #f0f0f1; padding: 8px; color: #d63638;"
                               onclick="this.select();" />
                        <p style="margin: 5px 0 0 0; color: #d63638; font-size: 13px;">⚠️ このAPIキーは外部に公開しないでください</p>
                    </td>
                </tr>
            </table>

            <details style="margin-top: 15px;">
                <summary style="cursor: pointer; color: #2271b1; font-weight: 600;">GASスクリプトの設定方法を表示</summary>
                <div style="background: #f6f7f7; padding: 15px; margin-top: 10px; border-radius: 4px;">
                    <p style="margin: 0 0 10px 0; font-weight: 600;">gas-sample-script.js の設定箇所：</p>
                    <pre style="background: #23282d; color: #f0f0f1; padding: 15px; border-radius: 4px; overflow-x: auto; font-size: 13px; line-height: 1.5;">const WORDPRESS_API_URL = '<?php echo esc_js($api_endpoint); ?>';
const API_KEY = '<?php echo esc_js($api_key); ?>';
const SHEET_NAME = '予約データ';</pre>
                </div>
            </details>
        </div>

        <?php if (empty($bookings)) : ?>
            <p>予約データがありません。</p>
        <?php else : ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 150px;">会社名</th>
                        <th style="width: 120px;">担当者名</th>
                        <th style="width: 180px;">メール</th>
                        <th style="width: 120px;">電話番号</th>
                        <th style="width: 180px;">第1希望日時</th>
                        <th style="width: 100px;">ステータス</th>
                        <th style="width: 150px;">申込日時</th>
                        <th style="width: 100px;">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking) : ?>
                        <tr>
                            <td><?php echo esc_html($booking['id']); ?></td>
                            <td><?php echo esc_html($booking['company']); ?></td>
                            <td><?php echo esc_html($booking['name']); ?></td>
                            <td><?php echo esc_html($booking['email']); ?></td>
                            <td><?php echo esc_html($booking['phone']); ?></td>
                            <td><?php echo esc_html($booking['preferred_datetime_1']); ?></td>
                            <td>
                                <?php
                                $status_labels = [
                                    'pending' => '未処理',
                                    'confirmed' => '確認済み',
                                    'synced' => 'スプレッドシート転記済み'
                                ];
                                echo esc_html($status_labels[$booking['status']] ?? $booking['status']);
                                ?>
                            </td>
                            <td><?php echo esc_html($booking['created_at']); ?></td>
                            <td>
                                <button type="button" class="button" onclick="showBookingDetail(<?php echo $booking['id']; ?>)">
                                    詳細
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- 詳細モーダル -->
    <div id="booking-detail-modal" style="display: none; position: fixed; z-index: 999999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
        <div style="background-color: white; margin: 5% auto; padding: 30px; width: 80%; max-width: 800px; border-radius: 8px; max-height: 80vh; overflow-y: auto;">
            <span onclick="closeBookingDetail()" style="float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            <div id="booking-detail-content"></div>
        </div>
    </div>

    <script>
    function showBookingDetail(bookingId) {
        const bookings = <?php echo json_encode($bookings); ?>;
        const booking = bookings.find(b => b.id == bookingId);

        if (!booking) return;

        const planLabels = {
            'individual': '個別課題対応プログラム',
            '1on1': '管理職用1on1強化プログラム',
            'group': '管理職向けグループプログラム',
            'undecided': 'まだ決めていない・相談したい'
        };

        let html = '<h2>予約詳細 (ID: ' + booking.id + ')</h2>';
        html += '<table class="form-table">';
        html += '<tr><th>会社名</th><td>' + escapeHtml(booking.company) + '</td></tr>';
        html += '<tr><th>担当者名</th><td>' + escapeHtml(booking.name) + '</td></tr>';
        html += '<tr><th>メールアドレス</th><td>' + escapeHtml(booking.email) + '</td></tr>';
        html += '<tr><th>電話番号</th><td>' + escapeHtml(booking.phone) + '</td></tr>';
        html += '<tr><th>従業員数</th><td>' + escapeHtml(booking.employees || '未記入') + '</td></tr>';
        html += '<tr><th>希望プラン</th><td>' + escapeHtml(planLabels[booking.plan] || booking.plan || '未記入') + '</td></tr>';
        html += '<tr><th>第1希望日時</th><td>' + escapeHtml(booking.preferred_datetime_1) + '</td></tr>';
        if (booking.preferred_datetime_2) {
            html += '<tr><th>第2希望日時</th><td>' + escapeHtml(booking.preferred_datetime_2) + '</td></tr>';
        }
        if (booking.preferred_datetime_3) {
            html += '<tr><th>第3希望日時</th><td>' + escapeHtml(booking.preferred_datetime_3) + '</td></tr>';
        }
        html += '<tr><th>課題・相談内容</th><td><pre style="white-space: pre-wrap;">' + escapeHtml(booking.message || '未記入') + '</pre></td></tr>';
        html += '<tr><th>ステータス</th><td>' + escapeHtml(booking.status) + '</td></tr>';
        html += '<tr><th>申込日時</th><td>' + escapeHtml(booking.created_at) + '</td></tr>';
        if (booking.synced_at) {
            html += '<tr><th>スプレッドシート転記日時</th><td>' + escapeHtml(booking.synced_at) + '</td></tr>';
        }
        html += '</table>';

        // ステータス更新フォーム
        html += '<hr style="margin: 20px 0;">';
        html += '<h3>ステータス変更</h3>';
        html += '<form method="post" action="">';
        html += '<?php wp_nonce_field("chimutsugu_update_status"); ?>';
        html += '<input type="hidden" name="booking_id" value="' + booking.id + '">';
        html += '<select name="status">';
        html += '<option value="pending" ' + (booking.status === 'pending' ? 'selected' : '') + '>未処理</option>';
        html += '<option value="confirmed" ' + (booking.status === 'confirmed' ? 'selected' : '') + '>確認済み</option>';
        html += '<option value="synced" ' + (booking.status === 'synced' ? 'selected' : '') + '>スプレッドシート転記済み</option>';
        html += '</select>';
        html += ' <input type="submit" name="update_status" class="button button-primary" value="更新">';
        html += '</form>';

        document.getElementById('booking-detail-content').innerHTML = html;
        document.getElementById('booking-detail-modal').style.display = 'block';
    }

    function closeBookingDetail() {
        document.getElementById('booking-detail-modal').style.display = 'none';
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, m => map[m]);
    }

    // モーダル外クリックで閉じる
    window.onclick = function(event) {
        const modal = document.getElementById('booking-detail-modal');
        if (event.target == modal) {
            closeBookingDetail();
        }
    }
    </script>

    <style>
    .form-table th {
        width: 200px;
        font-weight: bold;
        background: #f5f5f5;
        padding: 10px;
    }
    .form-table td {
        padding: 10px;
    }
    </style>
    <?php
}

/**
 * REST API エンドポイントの登録（GAS用）
 */
function chimutsugu_register_rest_api() {
    // 予約データ取得エンドポイント
    register_rest_route('chimutsugu/v1', '/bookings', array(
        'methods' => 'GET',
        'callback' => 'chimutsugu_get_bookings_api',
        'permission_callback' => '__return_true'  // 一時的に認証無効化（テスト用）
    ));

    // 予約ステータス更新エンドポイント
    register_rest_route('chimutsugu/v1', '/bookings/(?P<id>\d+)/sync', array(
        'methods' => 'POST',
        'callback' => 'chimutsugu_mark_booking_synced',
        'permission_callback' => '__return_true'  // 一時的に認証無効化（テスト用）
    ));
}
add_action('rest_api_init', 'chimutsugu_register_rest_api');

/**
 * REST API認証を完全にバイパス（テスト用）
 * TODO: テスト完了後、このフィルターは削除してください
 */
add_filter('rest_authentication_errors', function($result) {
    // chimutsugu APIエンドポイントの場合は認証をスキップ
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/wp-json/chimutsugu/v1/') !== false) {
        // nullを返すと認証チェックをスキップする
        return null;
    }
    return $result;
}, 1);  // 優先順位を最高にする

/**
 * API権限チェック（APIキー認証）
 */
function chimutsugu_api_permission_check($request) {
    // 一時的に認証を無効化（テスト用）
    // TODO: テスト完了後、必ず認証を有効化してください
    return true;

    // 以下は本来の認証コード（現在コメントアウト）
    /*
    $api_key = $request->get_header('X-API-Key');
    $stored_api_key = get_option('chimutsugu_api_key', '');

    // 初回アクセス時、APIキーが設定されていない場合は自動生成
    if (empty($stored_api_key)) {
        $stored_api_key = bin2hex(random_bytes(32));
        update_option('chimutsugu_api_key', $stored_api_key);
    }

    return $api_key === $stored_api_key;
    */
}

/**
 * 予約データ取得API
 */
function chimutsugu_get_bookings_api($request) {
    error_log('chimutsugu_get_bookings_api が呼ばれました');

    global $wpdb;
    $table_name = $wpdb->prefix . 'chimutsugu_bookings';

    // クエリパラメータ
    $status = $request->get_param('status');
    $limit = $request->get_param('limit') ? intval($request->get_param('limit')) : 100;

    // SQL構築
    $sql = "SELECT * FROM $table_name WHERE 1=1";

    if ($status) {
        $sql .= $wpdb->prepare(" AND status = %s", $status);
    }

    $sql .= " ORDER BY created_at DESC LIMIT " . $limit;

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

    return new WP_REST_Response(array(
        'success' => true,
        'data' => $bookings,
        'count' => count($bookings)
    ), 200);
}

/**
 * 予約のスプレッドシート同期完了マーク
 */
function chimutsugu_mark_booking_synced($request) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'chimutsugu_bookings';

    $booking_id = intval($request['id']);

    $result = $wpdb->update(
        $table_name,
        array(
            'status' => 'synced',
            'synced_at' => current_time('mysql')
        ),
        array('id' => $booking_id),
        array('%s', '%s'),
        array('%d')
    );

    if ($result === false) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Failed to update booking status'
        ), 500);
    }

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'Booking marked as synced'
    ), 200);
}

/**
 * 管理画面にAPIキー表示
 */
function chimutsugu_add_api_settings_page() {
    add_submenu_page(
        'chimutsugu-bookings',
        'API設定',
        'API設定',
        'manage_options',
        'chimutsugu-api-settings',
        'chimutsugu_api_settings_page'
    );
}
add_action('admin_menu', 'chimutsugu_add_api_settings_page');

function chimutsugu_api_settings_page() {
    $api_key = get_option('chimutsugu_api_key', '');

    if (empty($api_key)) {
        $api_key = bin2hex(random_bytes(32));
        update_option('chimutsugu_api_key', $api_key);
    }

    $api_url = rest_url('chimutsugu/v1/bookings');

    ?>
    <div class="wrap">
        <h1>Chimutsugu API設定</h1>

        <div class="card" style="max-width: 800px;">
            <h2>Google Apps Script用 API情報</h2>

            <table class="form-table">
                <tr>
                    <th scope="row">API エンドポイント</th>
                    <td>
                        <code style="background: #f5f5f5; padding: 8px; display: block; word-break: break-all;">
                            <?php echo esc_html($api_url); ?>
                        </code>
                    </td>
                </tr>
                <tr>
                    <th scope="row">API キー</th>
                    <td>
                        <code style="background: #f5f5f5; padding: 8px; display: block; word-break: break-all;">
                            <?php echo esc_html($api_key); ?>
                        </code>
                        <p class="description">このAPIキーをGoogle Apps Scriptに設定してください。</p>
                    </td>
                </tr>
            </table>

            <h3>使用例</h3>
            <p><strong>1. 未処理の予約データを取得:</strong></p>
            <pre style="background: #f5f5f5; padding: 15px; overflow-x: auto;">
GET <?php echo esc_html($api_url); ?>?status=pending
Headers:
  X-API-Key: <?php echo esc_html($api_key); ?>
</pre>

            <p><strong>2. 予約を同期済みにマーク:</strong></p>
            <pre style="background: #f5f5f5; padding: 15px; overflow-x: auto;">
POST <?php echo esc_html(rest_url('chimutsugu/v1/bookings/{id}/sync')); ?>
Headers:
  X-API-Key: <?php echo esc_html($api_key); ?>
</pre>

            <h3>クエリパラメータ</h3>
            <ul>
                <li><code>status</code> - フィルタ: pending / confirmed / synced</li>
                <li><code>limit</code> - 取得件数（デフォルト: 100）</li>
            </ul>
        </div>
    </div>
    <?php
}
?>
