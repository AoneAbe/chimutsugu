<?php
/**
 * 診断結果保存処理
 * functions.phpから読み込まれる想定
 */

// テーブル作成（プラグイン有効化時やテーマ有効化時に実行）
function chimutsugu_create_diagnosis_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'team_diagnosis_results';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        company_name varchar(255) NOT NULL COMMENT '会社名',
        respondent_name varchar(255) NOT NULL COMMENT '回答者名',
        email varchar(255) NOT NULL COMMENT 'メールアドレス',
        phone varchar(50) DEFAULT NULL COMMENT '電話番号',
        employee_count varchar(50) DEFAULT NULL COMMENT '従業員数',
        industry varchar(100) DEFAULT NULL COMMENT '業種',
        plan_a_score int(11) NOT NULL DEFAULT 0 COMMENT 'プランA（離職率低減）スコア',
        plan_b_score int(11) NOT NULL DEFAULT 0 COMMENT 'プランB（生産性向上）スコア',
        plan_c_score int(11) NOT NULL DEFAULT 0 COMMENT 'プランC（マネジメント力向上）スコア',
        recommended_plan varchar(10) NOT NULL COMMENT '推奨プラン（A/B/C）',
        diagnosis_data text NOT NULL COMMENT '診断の全回答データ（JSON形式）',
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '診断実施日時',
        ip_address varchar(50) DEFAULT NULL COMMENT 'IPアドレス',
        user_agent text DEFAULT NULL COMMENT 'ブラウザ情報',
        PRIMARY KEY  (id),
        KEY idx_email (email),
        KEY idx_created_at (created_at),
        KEY idx_recommended_plan (recommended_plan)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// テーマ有効化時にテーブル作成
add_action('after_switch_theme', 'chimutsugu_create_diagnosis_table');

// JavaScriptにAJAX URLとnonceを渡す
function chimutsugu_enqueue_diagnosis_scripts() {
    if (is_page_template('page-team-diagnosis.php')) {
        wp_localize_script('jquery', 'wpDiagnosisData', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('diagnosis_nonce')
        ));
    }
}
add_action('wp_enqueue_scripts', 'chimutsugu_enqueue_diagnosis_scripts');

// AJAX処理：診断結果の保存（ログイン不要）
add_action('wp_ajax_save_diagnosis_result', 'chimutsugu_save_diagnosis_result');
add_action('wp_ajax_nopriv_save_diagnosis_result', 'chimutsugu_save_diagnosis_result');

function chimutsugu_save_diagnosis_result() {
    // nonce検証
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'diagnosis_nonce')) {
        wp_send_json_error(array('message' => 'セキュリティチェックに失敗しました'));
        return;
    }

    // データ取得
    $company_name = sanitize_text_field($_POST['company_name'] ?? '');
    $respondent_name = sanitize_text_field($_POST['respondent_name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $employee_count = sanitize_text_field($_POST['employee_count'] ?? '');
    $industry = sanitize_text_field($_POST['industry'] ?? '');
    $plan_a_score = intval($_POST['plan_a_score'] ?? 0);
    $plan_b_score = intval($_POST['plan_b_score'] ?? 0);
    $plan_c_score = intval($_POST['plan_c_score'] ?? 0);
    $recommended_plan = sanitize_text_field($_POST['recommended_plan'] ?? '');
    $diagnosis_data = sanitize_text_field($_POST['diagnosis_data'] ?? '');

    // バリデーション
    if (empty($company_name) || empty($respondent_name) || empty($email)) {
        wp_send_json_error(array('message' => '必須項目を入力してください'));
        return;
    }

    if (!is_email($email)) {
        wp_send_json_error(array('message' => '有効なメールアドレスを入力してください'));
        return;
    }

    // IPアドレスとUser Agent取得
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    // データベース保存
    global $wpdb;
    $table_name = $wpdb->prefix . 'team_diagnosis_results';

    $result = $wpdb->insert(
        $table_name,
        array(
            'company_name' => $company_name,
            'respondent_name' => $respondent_name,
            'email' => $email,
            'phone' => $phone,
            'employee_count' => $employee_count,
            'industry' => $industry,
            'plan_a_score' => $plan_a_score,
            'plan_b_score' => $plan_b_score,
            'plan_c_score' => $plan_c_score,
            'recommended_plan' => $recommended_plan,
            'diagnosis_data' => $diagnosis_data,
            'ip_address' => $ip_address,
            'user_agent' => $user_agent,
        ),
        array(
            '%s', '%s', '%s', '%s', '%s', '%s',
            '%d', '%d', '%d', '%s', '%s', '%s', '%s'
        )
    );

    if ($result === false) {
        wp_send_json_error(array('message' => 'データベースエラーが発生しました'));
        return;
    }

    // 成功時：メール通知などの処理をここに追加可能
    // send_diagnosis_result_email($email, $recommended_plan);

    wp_send_json_success(array(
        'message' => '診断結果を保存しました',
        'diagnosis_id' => $wpdb->insert_id
    ));
}

// 管理画面に診断結果一覧ページを追加
function chimutsugu_add_diagnosis_admin_menu() {
    add_menu_page(
        '診断結果一覧',
        '診断結果',
        'manage_options',
        'team-diagnosis-results',
        'chimutsugu_diagnosis_results_page',
        'dashicons-chart-line',
        30
    );
}
add_action('admin_menu', 'chimutsugu_add_diagnosis_admin_menu');

// 診断結果一覧ページの表示
function chimutsugu_diagnosis_results_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'team_diagnosis_results';

    // ページング設定
    $per_page = 20;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($current_page - 1) * $per_page;

    // データ取得
    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        )
    );

    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    $total_pages = ceil($total / $per_page);

    ?>
    <div class="wrap">
        <h1>組織・チーム課題診断 結果一覧</h1>
        
        <div class="tablenav top">
            <div class="alignleft actions">
                <p>全 <?php echo $total; ?> 件</p>
            </div>
        </div>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>会社名</th>
                    <th>担当者名</th>
                    <th>メール</th>
                    <th>従業員数</th>
                    <th>推奨プラン</th>
                    <th>スコア(A/B/C)</th>
                    <th>診断日時</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results): ?>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?php echo esc_html($row->id); ?></td>
                            <td><?php echo esc_html($row->company_name); ?></td>
                            <td><?php echo esc_html($row->respondent_name); ?></td>
                            <td><?php echo esc_html($row->email); ?></td>
                            <td><?php echo esc_html($row->employee_count); ?></td>
                            <td>
                                <span class="badge badge-plan-<?php echo strtolower($row->recommended_plan); ?>">
                                    プラン<?php echo esc_html($row->recommended_plan); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo esc_html($row->plan_a_score); ?> / 
                                <?php echo esc_html($row->plan_b_score); ?> / 
                                <?php echo esc_html($row->plan_c_score); ?>
                            </td>
                            <td><?php echo esc_html($row->created_at); ?></td>
                            <td>
                                <a href="?page=team-diagnosis-results&action=view&id=<?php echo $row->id; ?>">
                                    詳細
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">診断結果がありません</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1): ?>
            <div class="tablenav bottom">
                <div class="tablenav-pages">
                    <?php
                    echo paginate_links(array(
                        'base' => add_query_arg('paged', '%#%'),
                        'format' => '',
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;',
                        'total' => $total_pages,
                        'current' => $current_page
                    ));
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <style>
        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-plan-a {
            background: #DCFCE7;
            color: #166534;
        }
        .badge-plan-b {
            background: #DBEAFE;
            color: #1E40AF;
        }
        .badge-plan-c {
            background: #FEF3C7;
            color: #92400E;
        }
    </style>
    <?php
}