<?php
/**
 * Template Name: 予約確認ページ
 * Description: 無料相談予約の確認ページ
 */

// デバッグログ
error_log('Chimutsugu Confirm Page: アクセスされました');
error_log('Chimutsugu Confirm Page: Session ID = ' . session_id());
error_log('Chimutsugu Confirm Page: Session exists = ' . (isset($_SESSION['booking_data']) ? 'YES' : 'NO'));

// セッションデータの確認
if (!isset($_SESSION['booking_data'])) {
    // デバッグ: セッションの内容を表示（一時的）
    error_log('Chimutsugu Confirm Page: セッションデータなし。全セッション内容: ' . print_r($_SESSION, true));

    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>デバッグ情報</title></head><body>';
    echo '<h1 style="color: red;">セッションデータがありません</h1>';
    echo '<div style="background: #f5f5f5; padding: 20px; margin: 20px; border-radius: 8px;">';
    echo '<h2>デバッグ情報:</h2>';
    echo '<p><strong>セッションID:</strong> ' . session_id() . '</p>';
    echo '<p><strong>セッションが存在するか:</strong> ' . (isset($_SESSION) ? 'YES' : 'NO') . '</p>';
    echo '<p><strong>セッション内容:</strong></p>';
    echo '<pre style="background: white; padding: 10px; overflow: auto;">';
    print_r($_SESSION);
    echo '</pre>';
    echo '<p><strong>$_POST内容:</strong></p>';
    echo '<pre style="background: white; padding: 10px; overflow: auto;">';
    print_r($_POST);
    echo '</pre>';
    echo '<p><strong>$_GET内容:</strong></p>';
    echo '<pre style="background: white; padding: 10px; overflow: auto;">';
    print_r($_GET);
    echo '</pre>';
    echo '</div>';
    echo '<p><a href="' . home_url('/') . '" style="background: #4285F4; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">トップページに戻る</a></p>';
    echo '</body></html>';
    exit;
}

$data = $_SESSION['booking_data'];

// プラン名の変換
$plan_labels = [
    'individual' => '個別課題対応プログラム（営業・中途採用・メンタルヘルス）',
    '1on1' => '管理職用1on1強化プログラム',
    'group' => '管理職向けマネジメント力強化グループプログラム',
    'undecided' => 'まだ決めていない・相談したい'
];

$plan_name = isset($plan_labels[$data['plan']]) ? $plan_labels[$data['plan']] : $data['plan'];

// 従業員数の変換
$employees_labels = [
    '1-10' => '10名以下',
    '11-50' => '11-50名',
    '51-100' => '51-100名',
    '101-300' => '101-300名',
    '301+' => '301名以上'
];

$employees_name = isset($employees_labels[$data['employees']]) ? $employees_labels[$data['employees']] : $data['employees'];

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="無料相談予約の確認">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- ===============================================
     ページヘッダー
================================================ -->
<section class="page-hero" style="padding: 60px 20px; background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%); text-align: center; color: white;">
    <div class="container">
        <h1 style="margin-bottom: 10px;">予約内容の確認</h1>
        <p>以下の内容で予約を確定してよろしいですか？</p>
    </div>
</section>

<!-- ===============================================
     確認内容
================================================ -->
<section style="padding: 60px 20px; background: var(--color-background);">
    <div class="container" style="max-width: 800px; margin: 0 auto;">

        <div class="confirmation-box" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 30px;">

            <h2 style="font-size: 22px; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid var(--color-primary);">
                ご入力内容
            </h2>

            <!-- 会社情報 -->
            <div class="confirm-section" style="margin-bottom: 30px;">
                <h3 style="font-size: 18px; color: var(--color-primary); margin-bottom: 15px;">■ 会社情報</h3>
                <table class="confirm-table" style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; width: 200px; color: #6b7280;">会社名</th>
                        <td style="padding: 12px 0;"><?php echo esc_html($data['company']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">ご担当者名</th>
                        <td style="padding: 12px 0;"><?php echo esc_html($data['name']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">メールアドレス</th>
                        <td style="padding: 12px 0;"><?php echo esc_html($data['email']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">電話番号</th>
                        <td style="padding: 12px 0;"><?php echo esc_html($data['phone']); ?></td>
                    </tr>
                    <?php if (!empty($data['employees'])) : ?>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">従業員数</th>
                        <td style="padding: 12px 0;"><?php echo esc_html($employees_name); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <!-- 希望プラン -->
            <?php if (!empty($data['plan'])) : ?>
            <div class="confirm-section" style="margin-bottom: 30px;">
                <h3 style="font-size: 18px; color: var(--color-primary); margin-bottom: 15px;">■ 希望プラン</h3>
                <p style="padding: 12px 0; background: #f9fafb; border-radius: 6px; padding: 12px 16px;">
                    <?php echo esc_html($plan_name); ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- 希望日時 -->
            <div class="confirm-section" style="margin-bottom: 30px;">
                <h3 style="font-size: 18px; color: var(--color-primary); margin-bottom: 15px;">■ 希望日時</h3>
                <table class="confirm-table" style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; width: 200px; color: #6b7280;">第1希望</th>
                        <td style="padding: 12px 0;">
                            <strong><?php echo esc_html($data['pref_date_1']); ?> <?php echo esc_html($data['pref_time_1']); ?></strong>
                        </td>
                    </tr>
                    <?php if (!empty($data['pref_date_2']) && !empty($data['pref_time_2'])) : ?>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">第2希望</th>
                        <td style="padding: 12px 0;">
                            <?php echo esc_html($data['pref_date_2']); ?> <?php echo esc_html($data['pref_time_2']); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($data['pref_date_3']) && !empty($data['pref_time_3'])) : ?>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <th style="padding: 12px 0; text-align: left; color: #6b7280;">第3希望</th>
                        <td style="padding: 12px 0;">
                            <?php echo esc_html($data['pref_date_3']); ?> <?php echo esc_html($data['pref_time_3']); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <!-- 課題・相談内容 -->
            <?php if (!empty($data['message'])) : ?>
            <div class="confirm-section" style="margin-bottom: 30px;">
                <h3 style="font-size: 18px; color: var(--color-primary); margin-bottom: 15px;">■ 課題・相談内容</h3>
                <div style="padding: 16px; background: #f9fafb; border-radius: 6px; white-space: pre-wrap;">
                    <?php echo esc_html($data['message']); ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- ボタン -->
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <form method="post" action="<?php echo esc_url(home_url('/')); ?>" style="margin: 0;">
                <input type="hidden" name="back_to_form" value="1">
                <button type="submit" class="btn" style="background: #6b7280; color: white; padding: 16px 40px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; min-width: 200px;">
                    ← 修正する
                </button>
            </form>

            <form method="post" action="<?php echo esc_url(home_url('/booking-complete/')); ?>" style="margin: 0;">
                <?php wp_nonce_field('chimutsugu_booking_confirm', 'confirm_nonce'); ?>
                <input type="hidden" name="confirm_submit" value="1">
                <button type="submit" class="btn btn-primary" style="padding: 16px 40px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; min-width: 200px;">
                    この内容で予約を確定する →
                </button>
            </form>
        </div>

    </div>
</section>

<?php wp_footer(); ?>
</body>
</html>
