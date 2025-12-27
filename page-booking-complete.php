<?php
/**
 * Template Name: 予約完了ページ
 * Description: 無料相談予約の完了ページ
 */

$form_complete = false;
$error_message = '';

// 確認ページからの送信チェック
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_submit'])) {

    // nonce検証
    if (!isset($_POST['confirm_nonce']) || !wp_verify_nonce($_POST['confirm_nonce'], 'chimutsugu_booking_confirm')) {
        $error_message = 'セキュリティエラーが発生しました。';
    } elseif (!isset($_SESSION['booking_data'])) {
        $error_message = 'セッションが切れました。最初からやり直してください。';
    } else {
        $data = $_SESSION['booking_data'];

        // プラン名の変換
        $plan_labels = [
            'individual' => '個別課題対応プログラム（営業・中途採用・メンタルヘルス）',
            '1on1' => '管理職用1on1強化プログラム',
            'group' => '管理職向けマネジメント力強化グループプログラム',
            'undecided' => 'まだ決めていない・相談したい'
        ];

        $plan_name = isset($plan_labels[$data['plan']]) ? $plan_labels[$data['plan']] : $data['plan'];

        // DBに予約データを保存
        global $wpdb;
        $table_name = $wpdb->prefix . 'chimutsugu_bookings';

        // 日時を datetime 形式に変換
        $datetime1 = $data['pref_date_1'] . ' ' . $data['pref_time_1'] . ':00';
        $datetime2 = (!empty($data['pref_date_2']) && !empty($data['pref_time_2']))
            ? $data['pref_date_2'] . ' ' . $data['pref_time_2'] . ':00'
            : null;
        $datetime3 = (!empty($data['pref_date_3']) && !empty($data['pref_time_3']))
            ? $data['pref_date_3'] . ' ' . $data['pref_time_3'] . ':00'
            : null;

        $insert_result = $wpdb->insert(
            $table_name,
            array(
                'company' => $data['company'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'employees' => $data['employees'],
                'plan' => $data['plan'],
                'message' => $data['message'],
                'preferred_datetime_1' => $datetime1,
                'preferred_datetime_2' => $datetime2,
                'preferred_datetime_3' => $datetime3,
                'status' => 'pending',
            ),
            array(
                '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s'
            )
        );

        if ($insert_result === false) {
            $error_message = 'データベースへの保存に失敗しました。お手数ですが、お電話にてお問い合わせください。';
        } else {
            $booking_id = $wpdb->insert_id;

            // メール送信
            $admin_email = get_option('admin_email');

        // 管理者宛メール
        $email_subject = '【Chimutsugu】無料相談のお申込み';
        $email_body = "無料相談のお申込みがありました。\n\n";
        $email_body .= "■ 会社情報\n";
        $email_body .= "会社名: {$data['company']}\n";
        $email_body .= "ご担当者名: {$data['name']}\n";
        $email_body .= "メールアドレス: {$data['email']}\n";
        $email_body .= "電話番号: {$data['phone']}\n";
        $email_body .= "従業員数: {$data['employees']}\n\n";

        $email_body .= "■ 希望プラン\n";
        $email_body .= $plan_name . "\n\n";

        $email_body .= "■ 希望日時\n";
        $email_body .= "第1希望: {$data['pref_date_1']} {$data['pref_time_1']}\n";
        if (!empty($data['pref_date_2']) && !empty($data['pref_time_2'])) {
            $email_body .= "第2希望: {$data['pref_date_2']} {$data['pref_time_2']}\n";
        }
        if (!empty($data['pref_date_3']) && !empty($data['pref_time_3'])) {
            $email_body .= "第3希望: {$data['pref_date_3']} {$data['pref_time_3']}\n";
        }
        $email_body .= "\n";

        $email_body .= "■ 課題・相談内容\n";
        $email_body .= !empty($data['message']) ? $data['message'] : '（未記入）';
        $email_body .= "\n\n";
        $email_body .= "---\n";
        $email_body .= "送信日時: " . current_time('Y年m月d日 H:i') . "\n";

        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: Chimutsugu <' . $admin_email . '>',
            'Reply-To: ' . $data['email']
        );

        wp_mail($admin_email, $email_subject, $email_body, $headers);

        // お客様への自動返信メール
        $customer_subject = '【Chimutsugu】無料相談お申込みありがとうございます';
        $customer_body = "{$data['name']} 様\n\n";
        $customer_body .= "この度はChimutsuguの無料相談にお申込みいただき、誠にありがとうございます。\n\n";
        $customer_body .= "以下の内容でお申込みを受け付けました。\n\n";
        $customer_body .= "■ ご希望日時\n";
        $customer_body .= "第1希望: {$data['pref_date_1']} {$data['pref_time_1']}\n";
        if (!empty($data['pref_date_2']) && !empty($data['pref_time_2'])) {
            $customer_body .= "第2希望: {$data['pref_date_2']} {$data['pref_time_2']}\n";
        }
        if (!empty($data['pref_date_3']) && !empty($data['pref_time_3'])) {
            $customer_body .= "第3希望: {$data['pref_date_3']} {$data['pref_time_3']}\n";
        }
        $customer_body .= "\n";
        $customer_body .= "担当者より3営業日以内にご連絡させていただきます。\n";
        $customer_body .= "しばらくお待ちくださいませ。\n\n";
        $customer_body .= "※このメールは自動送信されています。\n";
        $customer_body .= "※ご不明点がございましたら、このメールに返信する形でお問い合わせください。\n\n";
        $customer_body .= "---\n";
        $customer_body .= "Chimutsugu\n";
        $customer_body .= "Email: {$admin_email}\n";

        $customer_headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: Chimutsugu <' . $admin_email . '>'
        );

        wp_mail($data['email'], $customer_subject, $customer_body, $customer_headers);

            // セッションデータをクリア
            unset($_SESSION['booking_data']);

            $form_complete = true;
        }
    }
}

// セッションデータがない場合、または直接アクセスの場合はトップページにリダイレクト
if (!$form_complete && empty($error_message)) {
    wp_redirect(home_url('/'));
    exit;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="予約が完了しました">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php if ($form_complete) : ?>

<!-- ===============================================
     完了メッセージ
================================================ -->
<section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); padding: 40px 20px;">
    <div class="container" style="max-width: 700px; text-align: center;">

        <!-- チェックマークアイコン -->
        <div style="margin-bottom: 30px;">
            <div style="width: 100px; height: 100px; margin: 0 auto; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: scaleIn 0.5s ease;">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
        </div>

        <style>
            @keyframes scaleIn {
                from {
                    transform: scale(0);
                    opacity: 0;
                }
                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }
        </style>

        <div style="background: white; padding: 50px 40px; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">

            <h1 style="font-size: 32px; color: var(--color-primary); margin-bottom: 20px;">
                予約が完了しました！
            </h1>

            <p style="font-size: 16px; line-height: 1.8; color: #4b5563; margin-bottom: 30px;">
                この度はChimutsuguの無料相談にお申込みいただき、<br>
                誠にありがとうございます。
            </p>

            <div style="background: #f0fdf4; border: 2px solid #10b981; border-radius: 12px; padding: 24px; margin-bottom: 30px; text-align: left;">
                <h3 style="font-size: 18px; color: #059669; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    確認メールを送信しました
                </h3>
                <p style="font-size: 14px; color: #065f46; line-height: 1.6; margin: 0;">
                    ご入力いただいたメールアドレス宛に、予約内容の確認メールを送信いたしました。<br>
                    メールが届かない場合は、迷惑メールフォルダをご確認ください。
                </p>
            </div>

            <div style="background: #eff6ff; border-left: 4px solid var(--color-primary); padding: 20px; margin-bottom: 30px; text-align: left;">
                <p style="font-size: 15px; color: #1e40af; line-height: 1.7; margin: 0;">
                    <strong>担当者より3営業日以内にご連絡させていただきます。</strong><br>
                    しばらくお待ちくださいませ。
                </p>
            </div>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary" style="display: inline-block; padding: 16px 48px; border-radius: 8px; text-decoration: none; font-size: 16px; margin-top: 20px;">
                トップページに戻る
            </a>

        </div>

    </div>
</section>

<?php else : ?>

<!-- ===============================================
     エラーメッセージ
================================================ -->
<section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div class="container" style="max-width: 600px; text-align: center;">
        <div style="background: white; padding: 50px 40px; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">

            <h1 style="font-size: 28px; color: #dc2626; margin-bottom: 20px;">
                エラーが発生しました
            </h1>

            <p style="font-size: 16px; line-height: 1.8; color: #4b5563; margin-bottom: 30px;">
                <?php echo esc_html($error_message); ?>
            </p>

            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary" style="display: inline-block; padding: 16px 48px; border-radius: 8px; text-decoration: none; font-size: 16px;">
                トップページに戻る
            </a>

        </div>
    </div>
</section>

<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
