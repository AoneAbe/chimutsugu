<?php
/**
 * Template Name: プログラムLP（汎用テンプレート）
 * Description: 各プラン専用のランディングページテンプレート
 */

// カスタムフィールドの取得（Advanced Custom Fieldsを使用する場合）
// カスタムフィールドがない場合はデフォルト値を使用

// ACFヘルパー関数（プラグインがない場合でも動作）
function safe_get_field($field_name, $default = '') {
    if (function_exists('get_field')) {
        $value = get_field($field_name);
        return $value ?: $default;
    }
    return $default;
}

// ファーストビュー
$hero_title = safe_get_field('hero_title', '「売れない」は、スキルの問題じゃない。<br>マインドブロックを解消すれば、営業成績は変わる。');
$hero_subtitle = safe_get_field('hero_subtitle') ?: '3回のセッションで、金銭への心理的抵抗を取り除き、<br>自信を持って提案できる営業パーソンへ';
$hero_cta_text = safe_get_field('hero_cta_text') ?: '無料相談を予約する';

// 痛みの明確化セクション
$pain_section_title = safe_get_field('pain_section_title') ?: 'こんな悩み、ありませんか？';
$pain_points = safe_get_field('pain_points') ?: [
    ['icon' => '💰', 'text' => '自社サービスの価格が高いと感じてしまい、自信を持って提案できない'],
    ['icon' => '😰', 'text' => 'お客様に「高い」と言われるのが怖くて、値段の話題を避けてしまう'],
    ['icon' => '🤔', 'text' => '「自分には売れない」という思い込みが強く、行動にブレーキがかかる'],
    ['icon' => '📉', 'text' => '頑張っているのに成績が伸びず、何が原因かわからない'],
    ['icon' => '🙇', 'text' => '断られることへの恐怖心が強く、架電数が減っている'],
];
$root_cause = safe_get_field('root_cause') ?: 'これらは「スキル不足」ではなく、「マインドブロック」が原因です。<br>無意識の思い込みが、あなたの営業活動にブレーキをかけています。';

// プログラム概要（ステップ形式またはポイント形式）
$program_overview_type = safe_get_field('program_overview_type') ?: 'steps'; // 'steps' or 'points'
$program_overview_title = safe_get_field('program_overview_title') ?: 'マインドブロックを解消する3ステップ';
$program_overview_items = safe_get_field('program_overview_items') ?: [
    ['number' => '1', 'title' => 'ブロックの可視化', 'subtitle' => '第1回', 'description' => '自分でも気づいていない思い込みを明確化'],
    ['number' => '2', 'title' => '実践とフィードバック', 'subtitle' => '第2回', 'description' => '小さな成功体験を積み重ね、自己効力感を回復'],
    ['number' => '3', 'title' => '継続的成長の設計', 'subtitle' => '第3回', 'description' => '数値目標の設定と、継続的な成長計画'],
];

// 選ばれる理由
$reasons = safe_get_field('reasons') ?: [
    ['title' => '営業特化のコーチング経験', 'description' => '営業職のマインドブロック解消に特化した実績'],
    ['title' => '短期集中プログラム', 'description' => '3回(1.5ヶ月)で成果を実感できる設計'],
    ['title' => '行動量×成約率の両面改善', 'description' => 'マインドが変われば、架電数も成約率も向上'],
];

// 期待される成果
$expected_results = safe_get_field('expected_results') ?: [
    ['icon' => '✅', 'text' => '架電数 平均30%増加'],
    ['icon' => '✅', 'text' => '商談時の自信スコア 40%向上'],
    ['icon' => '✅', 'text' => '成約率 平均15%改善'],
    ['icon' => '✅', 'text' => '自己効力感の回復'],
];

// 料金・実施要項
$program_details = [
    'period' => safe_get_field('period') ?: '3回セッション(2週間に1回ペース)',
    'duration' => safe_get_field('duration') ?: '60分/回',
    'format' => safe_get_field('format') ?: '1on1(完全個別対応)',
    'price' => safe_get_field('price') ?: '30,000円/名(税込)',
];

// ターゲット向けセクション（「こんな方におすすめ」または「推奨タイミング」）
$target_section_type = safe_get_field('target_section_type') ?: 'audience'; // 'audience' or 'timing'
$target_section_title = safe_get_field('target_section_title') ?: 'こんな方におすすめ';
$target_audience = safe_get_field('target_audience') ?: [
    '営業成績が伸び悩んでいる方',
    '金銭に対する心理的抵抗がある方',
    '自社サービスに自信が持てない方',
];
$recommended_timing = safe_get_field('recommended_timing') ?: '入社後1ヶ月以内のスタートが最も効果的';

// FAQ
$faq_items = safe_get_field('faq_items') ?: [
    ['question' => '営業経験が浅くても効果はありますか?', 'answer' => 'はい、効果があります。むしろ、営業経験が浅い段階でマインドブロックを解消することで、早期にパフォーマンスを発揮できるようになります。経験の長さよりも、マインドセットの改善が重要です。'],
    ['question' => 'どのくらいで成果が出ますか?', 'answer' => '個人差はありますが、多くの方が第2回セッション以降から変化を実感されます。架電数は1ヶ月以内に増加傾向が見られ、成約率は2〜3ヶ月で改善が見られることが多いです。'],
    ['question' => '上司や同僚に知られずに受けられますか?', 'answer' => 'はい、完全にプライベートなセッションとして受けることができます。守秘義務を徹底しており、セッション内容が第三者に漏れることは一切ありません。'],
    ['question' => 'オンラインでも効果はありますか?', 'answer' => 'はい、オンラインでも対面と同等の効果があります。むしろ、リラックスできる環境で受けられることで、より深い気づきが得られる場合もあります。全国どこからでも受講可能です。'],
];
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo esc_attr(safe_get_field('meta_description') ?: 'Chimutsuguの営業職向けマインドブロック解消プログラム。3回のセッションで営業成績を向上させます。'); ?>">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-W7VVMRZJ');</script>
    <!-- End Google Tag Manager -->

    <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/program-lp.css">
</head>
<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W7VVMRZJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="program-lp-wrapper">

    <!-- ===============================================
         1. ファーストビュー（ターゲット特化型）
    ================================================ -->
    <section class="lp-hero">
        <div class="lp-container">
            <div class="hero-content">
                <h1 class="hero-title"><?php echo wp_kses_post($hero_title); ?></h1>
                <p class="hero-subtitle"><?php echo wp_kses_post($hero_subtitle); ?></p>
                <a href="#contact" class="btn btn-primary btn-large" data-gtm-event="cta_click" data-gtm-location="hero" data-gtm-text="<?php echo esc_attr($hero_cta_text); ?>">
                    <?php echo esc_html($hero_cta_text); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- ===============================================
         2. 痛みの明確化（課題の共感）
    ================================================ -->
    <section class="lp-pain-points">
        <div class="lp-container">
            <h2 class="section-title"><?php echo esc_html($pain_section_title); ?></h2>

            <div class="pain-points-grid">
                <?php foreach ($pain_points as $point): ?>
                <div class="pain-point-card">
                    <span class="pain-icon"><?php echo esc_html($point['icon']); ?></span>
                    <p class="pain-text"><?php echo esc_html($point['text']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="root-cause-box">
                <h3 class="root-cause-title">根本原因</h3>
                <p class="root-cause-text"><?php echo wp_kses_post($root_cause); ?></p>
            </div>
        </div>
    </section>

    <!-- ===============================================
         3. プログラム概要
    ================================================ -->
    <section class="lp-program-overview">
        <div class="lp-container">
            <h2 class="section-title"><?php echo esc_html($program_overview_title); ?></h2>

            <?php if ($program_overview_type === 'points'): ?>
                <!-- ポイント形式 -->
                <div class="program-points">
                    <p class="overview-description"><?php echo wp_kses_post(safe_get_field('overview_description') ?: '第三者コーチだからできる、本音のサポート'); ?></p>
                    <?php foreach ($program_overview_items as $item): ?>
                    <div class="point-card">
                        <div class="point-badge">POINT <?php echo esc_html($item['number']); ?></div>
                        <h3 class="point-title"><?php echo esc_html($item['title']); ?></h3>
                        <p class="point-description">→ <?php echo esc_html($item['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- ステップ形式（デフォルト） -->
                <div class="program-steps">
                    <?php foreach ($program_overview_items as $step): ?>
                    <div class="step-card">
                        <div class="step-badge">STEP <?php echo esc_html($step['number']); ?></div>
                        <h3 class="step-title"><?php echo esc_html($step['title']); ?></h3>
                        <?php if (!empty($step['subtitle'])): ?>
                            <p class="step-subtitle">(<?php echo esc_html($step['subtitle']); ?>)</p>
                        <?php endif; ?>
                        <p class="step-description"><?php echo esc_html($step['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ===============================================
         4. 選ばれる理由
    ================================================ -->
    <section class="lp-reasons">
        <div class="lp-container">
            <h2 class="section-title">選ばれる理由</h2>

            <div class="reasons-grid">
                <?php foreach ($reasons as $index => $reason): ?>
                <div class="reason-card">
                    <div class="reason-number"><?php echo sprintf('%02d', $index + 1); ?></div>
                    <h3 class="reason-title"><?php echo esc_html($reason['title']); ?></h3>
                    <p class="reason-description"><?php echo esc_html($reason['description']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         5. プログラム詳細（セッション構成）
    ================================================ -->
    <section class="lp-program-details">
        <div class="lp-container">
            <h2 class="section-title">プログラム詳細</h2>

            <div class="details-cards">
                <div class="detail-card">
                    <div class="detail-icon">📅</div>
                    <div class="detail-label">期間</div>
                    <div class="detail-value"><?php echo esc_html($program_details['period']); ?></div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon">⏰</div>
                    <div class="detail-label">時間</div>
                    <div class="detail-value"><?php echo esc_html($program_details['duration']); ?></div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon">👥</div>
                    <div class="detail-label">形式</div>
                    <div class="detail-value"><?php echo esc_html($program_details['format']); ?></div>
                </div>
                <div class="detail-card">
                    <div class="detail-icon">💰</div>
                    <div class="detail-label">料金</div>
                    <div class="detail-value highlight"><?php echo esc_html($program_details['price']); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================================
         6. 期待される成果・事例
    ================================================ -->
    <section class="lp-results">
        <div class="lp-container">
            <h2 class="section-title">期待される成果</h2>

            <div class="results-grid">
                <?php foreach ($expected_results as $result): ?>
                <div class="result-card">
                    <span class="result-icon"><?php echo esc_html($result['icon']); ?></span>
                    <p class="result-text"><?php echo esc_html($result['text']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         7. 料金・実施要項
    ================================================ -->
    <section class="lp-pricing">
        <div class="lp-container">
            <h2 class="section-title"><?php echo esc_html($target_section_title); ?></h2>

            <?php if ($target_section_type === 'timing'): ?>
                <!-- 推奨タイミング形式 -->
                <div class="timing-box">
                    <div class="timing-content">
                        <div class="timing-icon">⏰</div>
                        <h3 class="timing-title">推奨タイミング</h3>
                        <p class="timing-text"><?php echo esc_html($recommended_timing); ?></p>
                    </div>
                </div>
            <?php else: ?>
                <!-- こんな方におすすめ形式（デフォルト） -->
                <div class="target-audience-box">
                    <ul class="target-list">
                        <?php foreach ($target_audience as $target): ?>
                        <li><?php echo esc_html($target); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="cta-wrapper">
                <a href="#contact" class="btn btn-primary btn-large" data-gtm-event="cta_click" data-gtm-location="pricing" data-gtm-text="まずは無料相談から">
                    まずは無料相談から
                </a>
            </div>
        </div>
    </section>

    <!-- ===============================================
         8. よくある質問（プラン特化型）
    ================================================ -->
    <section class="lp-faq">
        <div class="lp-container">
            <h2 class="section-title">よくあるご質問</h2>

            <div class="faq-container">
                <?php foreach ($faq_items as $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Q. <?php echo esc_html($faq['question']); ?></span>
                        <span class="faq-toggle">▼</span>
                    </div>
                    <div class="faq-answer">
                        <p>A. <?php echo esc_html($faq['answer']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         9. 予約フォーム
    ================================================ -->
    <section id="contact" class="lp-contact">
        <div class="lp-container">
            <h2 class="section-title">無料相談を予約する</h2>
            <p class="section-subtitle">まずはお気軽にご相談ください。最適なプランをご提案します。</p>

            <div class="contact-form-wrapper">
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="program-booking-form">
                    <input type="hidden" name="action" value="chimutsugu_booking">
                    <input type="hidden" name="program_type" value="<?php echo esc_attr(get_the_title()); ?>">
                    <?php wp_nonce_field('chimutsugu_booking', 'booking_nonce'); ?>

                    <div class="form-group">
                        <label class="form-label" for="company">
                            会社名 <span class="required">*</span>
                        </label>
                        <input type="text" id="company" name="company" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="name">
                            ご担当者名 <span class="required">*</span>
                        </label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            メールアドレス <span class="required">*</span>
                        </label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">
                            電話番号 <span class="required">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="employees">
                            従業員数
                        </label>
                        <select id="employees" name="employees" class="form-select">
                            <option value="">選択してください</option>
                            <option value="1-10">10名以下</option>
                            <option value="11-50">11-50名</option>
                            <option value="51-100">51-100名</option>
                            <option value="101-300">101-300名</option>
                            <option value="301+">301名以上</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">
                            現在の課題・相談内容
                        </label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="具体的な課題や相談内容をお聞かせください"></textarea>
                    </div>

                    <!-- 希望日時（第1希望） -->
                    <div class="form-group">
                        <label class="form-label">
                            希望日時（第1希望） <span class="required">*</span>
                        </label>
                        <div class="datetime-selector">
                            <div class="date-input-wrapper">
                                <input type="date" id="preferred-date-1" name="preferred-date-1" class="form-input date-input" required>
                            </div>
                            <div class="time-input-wrapper">
                                <select id="preferred-time-1" name="preferred-time-1" class="form-select time-select" required>
                                    <option value="">時間を選択</option>
                                    <?php
                                    $times = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30',
                                              '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30',
                                              '17:00', '17:30', '18:00', '18:30', '19:00'];
                                    foreach ($times as $time) {
                                        echo '<option value="' . esc_attr($time) . '">' . esc_html($time) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 希望日時（第2希望） -->
                    <div class="form-group">
                        <label class="form-label">
                            希望日時（第2希望）
                        </label>
                        <div class="datetime-selector">
                            <div class="date-input-wrapper">
                                <input type="date" id="preferred-date-2" name="preferred-date-2" class="form-input date-input">
                            </div>
                            <div class="time-input-wrapper">
                                <select id="preferred-time-2" name="preferred-time-2" class="form-select time-select">
                                    <option value="">時間を選択</option>
                                    <?php foreach ($times as $time): ?>
                                        <option value="<?php echo esc_attr($time); ?>"><?php echo esc_html($time); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 希望日時（第3希望） -->
                    <div class="form-group">
                        <label class="form-label">
                            希望日時（第3希望）
                        </label>
                        <div class="datetime-selector">
                            <div class="date-input-wrapper">
                                <input type="date" id="preferred-date-3" name="preferred-date-3" class="form-input date-input">
                            </div>
                            <div class="time-input-wrapper">
                                <select id="preferred-time-3" name="preferred-time-3" class="form-select time-select">
                                    <option value="">時間を選択</option>
                                    <?php foreach ($times as $time): ?>
                                        <option value="<?php echo esc_attr($time); ?>"><?php echo esc_html($time); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="privacy" required style="margin-right: 8px;">
                            <span class="text-small">
                                <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration: underline;">個人情報保護方針</a>に同意する <span class="required">*</span>
                            </span>
                        </label>
                    </div>

                    <div class="text-center">
                        <button type="submit" name="booking_submit" class="btn btn-primary btn-large" data-gtm-event="form_submit" data-gtm-location="program_lp_form" data-gtm-text="無料相談を予約する" style="width: 100%; max-width: 400px;">
                            無料相談を予約する
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ===============================================
         フッター
    ================================================ -->
    <footer class="lp-footer">
        <div class="lp-container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3>Chimutsugu</h3>
                    <p>仕事に悩める人を、減らす。</p>
                </div>

                <div class="footer-links">
                    <a href="<?php echo esc_url(home_url('/')); ?>">トップページ</a>
                    <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a>
                </div>

                <p class="footer-copyright">&copy; <?php echo date('Y'); ?> Chimutsugu. All rights reserved.</p>
            </div>
        </div>
    </footer>

</div>

<script src="<?php echo get_template_directory_uri(); ?>/js/program-lp.js"></script>

<?php wp_footer(); ?>
</body>
</html>
