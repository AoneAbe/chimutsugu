<?php
/**
 * Template Name: 人事部向けプログラムLP（汎用テンプレート）
 * Description: 経営層・人事部向けのランディングページテンプレート
 */

// カスタムフィールドの取得（Advanced Custom Fieldsを使用する場合）
// カスタムフィールドがない場合はデフォルト値を使用（営業職向けマインドブロック解消プログラム）

// ACFヘルパー関数（プラグインがない場合でも動作）
function safe_get_field($field_name, $default = '') {
    if (function_exists('get_field')) {
        $value = get_field($field_name);
        return $value ?: $default;
    }
    return $default;
}

// 1. ファーストビュー
$hero_title = safe_get_field('hero_title', '営業の「売れない」は、研修では解決しない。<br>マインドブロックを取り除けば、営業は変わる。');
$hero_subtitle = safe_get_field('hero_subtitle', 'スキルは十分なのに成果が出ない営業担当者。<br>その原因は「心理的ハードル」にあります。');
$hero_cta_text = safe_get_field('hero_cta_text', '無料相談を予約する');

// 2. 経営層・人事部の痛み（個別フィールド）
$pain_section_title = safe_get_field('pain_section_title', 'こんな課題、抱えていませんか?');
$pain_points = [];
for ($i = 1; $i <= 5; $i++) {
    $icon = safe_get_field("pain_point_{$i}_icon", '');
    $text = safe_get_field("pain_point_{$i}_text", '');
    if ($icon || $text) {
        $pain_points[] = ['icon' => $icon, 'text' => $text];
    }
}
// デフォルト値（フィールドが空の場合）
if (empty($pain_points)) {
    $pain_points = [
        ['icon' => '💰', 'text' => '営業研修に投資しても、成績が伸びない社員がいる'],
        ['icon' => '📉', 'text' => 'スキルはあるはずなのに、なぜか数字が上がらない'],
        ['icon' => '😰', 'text' => '自社サービスの価格に対して、営業自身が自信を持てていない'],
        ['icon' => '🤔', 'text' => '架電数・訪問数は増えても、成約率が低いまま'],
        ['icon' => '💸', 'text' => '採用・育成コストをかけたのに、早期退職してしまう'],
    ];
}

// 3. なぜ○○に着目するのか（個別フィールド）
$why_section_title = safe_get_field('why_section_title', 'なぜマインドブロックに着目するのか');
$why_section_subtitle = safe_get_field('why_section_subtitle', '多くの企業が見落としている真実');

$why_wrong_approaches = [];
for ($i = 1; $i <= 3; $i++) {
    $approach = safe_get_field("why_wrong_approach_{$i}", '');
    if ($approach) {
        $why_wrong_approaches[] = $approach;
    }
}
if (empty($why_wrong_approaches)) {
    $why_wrong_approaches = [
        'スキル研修を増やす → 成果が出ない',
        '叱咤激励で奮起させる → 一時的な効果のみ',
        '目標管理を厳しくする → プレッシャーで萎縮',
    ];
}

$why_right_approach = safe_get_field('why_right_approach', 'マインドブロックを解消する → 持続的な成長');
$why_root_cause_title = safe_get_field('why_root_cause_title', '根本原因');

$why_root_causes = [];
for ($i = 1; $i <= 3; $i++) {
    $cause = safe_get_field("why_root_cause_{$i}", '');
    if ($cause) {
        $why_root_causes[] = $cause;
    }
}
if (empty($why_root_causes)) {
    $why_root_causes = [
        '「自分には売れない」',
        '「この価格は高すぎる」',
        '「断られるのが怖い」',
    ];
}

$why_explanations = [];
for ($i = 1; $i <= 3; $i++) {
    $explanation = safe_get_field("why_explanation_{$i}", '');
    if ($explanation) {
        $why_explanations[] = $explanation;
    }
}
if (empty($why_explanations)) {
    $why_explanations = [
        'これらは無意識の思い込み(マインドブロック)',
        '本人も気づいていない心理的ハードル',
        'スキル研修では解決できない領域',
    ];
}

// 4. 社内対応の限界（個別フィールド）
$limitation_section_title = safe_get_field('limitation_section_title', '社内対応の限界');
$limitation_items = [];
for ($i = 1; $i <= 4; $i++) {
    $title = safe_get_field("limitation_{$i}_title", '');
    $description = safe_get_field("limitation_{$i}_description", '');
    if ($title || $description) {
        $limitation_items[] = ['title' => $title, 'description' => $description];
    }
}
if (empty($limitation_items)) {
    $limitation_items = [
        ['title' => '「聞きにくい」雰囲気', 'description' => '即戦力として期待されているため、基本的なことを聞けない。試用期間中で遠慮してしまう。'],
        ['title' => '「本音」が言えない', 'description' => '評価される立場のため、不安や不満を言えない。「前の会社では〜」と比較すると嫌がられる不安。'],
        ['title' => '上司・人事も忙しい', 'description' => '丁寧にケアする時間が取れない現実。形式的な面談だけになってしまう。'],
        ['title' => '「馴染めない」が見えにくい', 'description' => '表面的には問題なさそうに見える。限界を迎えて突然退職を申し出る。'],
    ];
}

// 5. 第三者コーチだからできること（個別フィールド）
$third_party_benefits = [];
for ($i = 1; $i <= 4; $i++) {
    $number = safe_get_field("third_party_{$i}_number", '');
    $title = safe_get_field("third_party_{$i}_title", '');
    $description = safe_get_field("third_party_{$i}_description", '');
    if ($number || $title || $description) {
        $third_party_benefits[] = ['number' => $number, 'title' => $title, 'description' => $description];
    }
}
if (empty($third_party_benefits)) {
    $third_party_benefits = [
        ['number' => '1', 'title' => '営業特化のコーチング', 'description' => '営業職のマインドブロック解消に特化。金銭に関する心理的抵抗の解消。自社サービスへの自信の回復。'],
        ['number' => '2', 'title' => '短期集中プログラム', 'description' => '3回(1.5ヶ月)で完結。2週間に1回のペースで無理なく実施。忙しい営業担当者でも参加しやすい。'],
        ['number' => '3', 'title' => '完全個別対応', 'description' => '1on1セッション(60分/回)。個人の課題に合わせたアプローチ。守秘義務を徹底した安心できる環境。'],
        ['number' => '4', 'title' => '実践重視の設計', 'description' => 'セッション間で実践→振り返り。小さな成功体験の積み重ね。行動量と成約率の両面改善。'],
    ];
}

// 6. プログラムの流れ（個別フィールド）
$program_flow = [];
for ($i = 1; $i <= 3; $i++) {
    $session = safe_get_field("flow_{$i}_session", '');
    $title = safe_get_field("flow_{$i}_title", '');
    $duration = safe_get_field("flow_{$i}_duration", '');
    $description = safe_get_field("flow_{$i}_description", '');
    $interval = safe_get_field("flow_{$i}_interval", '');
    if ($session || $title) {
        $program_flow[] = [
            'session' => $session,
            'title' => $title,
            'duration' => $duration,
            'description' => $description,
            'interval' => $interval
        ];
    }
}
if (empty($program_flow)) {
    $program_flow = [
        ['session' => '第1回', 'title' => 'マインドブロックの可視化', 'duration' => '60分', 'description' => '現状のヒアリングと深堀り。思い込みの構造分析。小さな成功体験の発掘。', 'interval' => '実践期間(2週間)'],
        ['session' => '第2回', 'title' => '実践フィードバック', 'duration' => '60分', 'description' => '実践した変化の確認。新たな気づきの共有。具体的な行動計画の調整。', 'interval' => '実践期間(2週間)'],
        ['session' => '第3回', 'title' => '成果確認と継続提案', 'duration' => '60分', 'description' => '全体の振り返りと成果確認。今後の課題と成長の方向性。継続コーチングへの移行提案。', 'interval' => ''],
    ];
}

// 7. こんな方に最適（個別フィールド）
$target_section_title = safe_get_field('target_section_title', 'こんな方に最適');
$target_employees = [];
for ($i = 1; $i <= 5; $i++) {
    $employee = safe_get_field("target_employee_{$i}", '');
    if ($employee) {
        $target_employees[] = $employee;
    }
}
if (empty($target_employees)) {
    $target_employees = [
        '営業成績が伸び悩んでいる方',
        'スキルはあるが自信が持てない方',
        '自社サービスの価格に心理的抵抗がある方',
        '架電・訪問に心理的ハードルを感じる方',
        '営業職としての適性に悩んでいる方',
    ];
}

$target_industries = [];
for ($i = 1; $i <= 4; $i++) {
    $industry = safe_get_field("target_industry_{$i}", '');
    if ($industry) {
        $target_industries[] = $industry;
    }
}
if (empty($target_industries)) {
    $target_industries = [
        'IT/SaaS企業',
        '不動産・金融業界',
        'BtoB営業組織',
        '高単価商材を扱う企業',
    ];
}

// 8. 人事部門/管理職のメリット（個別フィールド）
$hr_benefits_title = safe_get_field('hr_benefits_title', '管理職・人事部門のメリット');
$hr_benefits = [];
for ($i = 1; $i <= 4; $i++) {
    $number = safe_get_field("hr_benefit_{$i}_number", '');
    $title = safe_get_field("hr_benefit_{$i}_title", '');
    $description = safe_get_field("hr_benefit_{$i}_description", '');
    if ($number || $title || $description) {
        $hr_benefits[] = ['number' => $number, 'title' => $title, 'description' => $description];
    }
}
if (empty($hr_benefits)) {
    $hr_benefits = [
        ['number' => '1', 'title' => '営業マネージャーの負担軽減', 'description' => '「伸び悩み社員」の課題を専門家が解決。数字だけでなく、心理面からのアプローチで根本解決。マネージャーは戦略立案に集中できる。'],
        ['number' => '2', 'title' => '離職防止効果', 'description' => '営業成績不振による自己評価低下を防止。「自分には向いていない」という誤解を解消。採用・育成コストの無駄を削減。'],
        ['number' => '3', 'title' => '組織全体への波及', 'description' => '1人の変化がチーム全体のモチベーションに影響。成功事例が他の営業担当者の刺激に。ポジティブな営業文化の醸成。'],
        ['number' => '4', 'title' => '柔軟な導入が可能', 'description' => '1名から実施可能。まずは1名で効果を確認後、展開を検討。低リスクで始められる。'],
    ];
}

// 9. プログラム詳細
$program_details = [
    'period' => safe_get_field('period', '3回セッション(1.5ヶ月)'),
    'frequency' => safe_get_field('frequency', '2週間に1回'),
    'duration' => safe_get_field('duration', '60分/回'),
    'format' => safe_get_field('format', '1on1(完全個別対応)'),
    'method' => safe_get_field('method', 'オンライン/対面 選択可'),
    'price' => safe_get_field('price', '30,000円/名(税込)'),
    'min_participants' => safe_get_field('min_participants', '1名から実施可能'),
    'continuation' => safe_get_field('continuation', '3ヶ月目以降、月額サブスクで継続サポート可能'),
];

// 10. FAQ（個別フィールド）
$faq_items = [];
for ($i = 1; $i <= 3; $i++) {
    $question = safe_get_field("faq_{$i}_question", '');
    $answer = safe_get_field("faq_{$i}_answer", '');
    if ($question || $answer) {
        $faq_items[] = ['question' => $question, 'answer' => $answer];
    }
}
if (empty($faq_items)) {
    $faq_items = [
        ['question' => '営業研修との違いは何ですか?', 'answer' => '営業研修は「スキル・知識」を教えるものですが、本プログラムは「心理的ハードル(マインドブロック)」を取り除くことに特化しています。スキルは十分にあるのに成果が出ない営業担当者に効果的です。'],
        ['question' => '効果はどのくらいで実感できますか?', 'answer' => '個人差はありますが、多くの方が第1回セッション後から変化を実感されています。「価格を堂々と伝えられるようになった」「架電への抵抗感が減った」など、早い段階で心理的な変化が現れます。'],
        ['question' => '本人が「マインドブロックがある」と自覚していなくても効果はありますか?', 'answer' => 'はい、効果があります。むしろ、本人が自覚していないマインドブロックこそ、根深い課題です。コーチとの対話を通じて「自分でも気づいていなかった思い込み」が明確になり、それが解消されることで大きな変化が生まれます。'],
    ];
}
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo esc_attr(safe_get_field('meta_description', 'Chimutsuguの人事部向けプログラム。営業職のマインドブロック解消、中途採用者定着支援、メンタルヘルスケアで組織課題を解決します。')); ?>">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-W7VVMRZJ');</script>
    <!-- End Google Tag Manager -->

    <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/hr-program-lp.css">
</head>
<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W7VVMRZJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="hr-program-lp-wrapper">

    <!-- ===============================================
         1. ファーストビュー
    ================================================ -->
    <section class="hr-lp-hero">
        <div class="hr-lp-container">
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
         2. 経営層・人事部の痛み
    ================================================ -->
    <section class="hr-lp-pain-points">
        <div class="hr-lp-container">
            <h2 class="section-title"><?php echo esc_html($pain_section_title); ?></h2>

            <div class="pain-points-grid">
                <?php foreach ($pain_points as $point): ?>
                <div class="pain-point-card">
                    <span class="pain-icon"><?php echo esc_html($point['icon']); ?></span>
                    <p class="pain-text"><?php echo esc_html($point['text']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         3. なぜ○○に着目するのか（根本原因）
    ================================================ -->
    <section class="hr-lp-why-section">
        <div class="hr-lp-container">
            <h2 class="section-title"><?php echo esc_html($why_section_title); ?></h2>
            <p class="section-subtitle"><?php echo esc_html($why_section_subtitle); ?></p>

            <div class="why-content-box">
                <div class="wrong-approaches">
                    <h3 class="approach-label wrong">❌ よくある間違ったアプローチ</h3>
                    <ul class="approach-list">
                        <?php foreach ($why_wrong_approaches as $item): ?>
                        <li><?php echo esc_html($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="right-approach">
                    <h3 class="approach-label right">✅ 正しいアプローチ</h3>
                    <p class="approach-text"><?php echo esc_html($why_right_approach); ?></p>
                </div>
            </div>

            <div class="root-cause-box">
                <h3 class="root-cause-title"><?php echo esc_html($why_root_cause_title); ?></h3>
                <div class="root-cause-items">
                    <?php foreach ($why_root_causes as $item): ?>
                    <p class="root-cause-item"><?php echo esc_html($item); ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="root-cause-explanation">
                    <?php foreach ($why_explanations as $explain): ?>
                    <p class="explanation-item">→ <?php echo esc_html($explain); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================================
         4. ○○の限界（社内対応の限界）
    ================================================ -->
    <?php if (!empty($limitation_items)): ?>
    <section class="hr-lp-limitation">
        <div class="hr-lp-container">
            <h2 class="section-title"><?php echo esc_html($limitation_section_title); ?></h2>

            <div class="limitation-grid">
                <?php foreach ($limitation_items as $index => $item): ?>
                <div class="limitation-card">
                    <div class="limitation-number">問題<?php echo ($index + 1); ?></div>
                    <h3 class="limitation-title"><?php echo esc_html($item['title']); ?></h3>
                    <p class="limitation-description"><?php echo esc_html($item['description']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ===============================================
         5. 第三者コーチだからできること
    ================================================ -->
    <section class="hr-lp-third-party">
        <div class="hr-lp-container">
            <h2 class="section-title">第三者コーチだからできること</h2>

            <div class="third-party-grid">
                <?php foreach ($third_party_benefits as $benefit): ?>
                <div class="third-party-card">
                    <div class="benefit-number"><?php echo esc_html($benefit['number']); ?></div>
                    <h3 class="benefit-title"><?php echo esc_html($benefit['title']); ?></h3>
                    <p class="benefit-description"><?php echo nl2br(esc_html($benefit['description'])); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         6. プログラムの流れ
    ================================================ -->
    <section class="hr-lp-program-flow">
        <div class="hr-lp-container">
            <h2 class="section-title">プログラムの流れ</h2>

            <div class="flow-timeline">
                <?php foreach ($program_flow as $index => $flow): ?>
                <div class="flow-item">
                    <div class="flow-session"><?php echo esc_html($flow['session']); ?></div>
                    <div class="flow-content">
                        <h3 class="flow-title"><?php echo esc_html($flow['title']); ?></h3>
                        <p class="flow-duration">(<?php echo esc_html($flow['duration']); ?>)</p>
                        <p class="flow-description"><?php echo nl2br(esc_html($flow['description'])); ?></p>
                    </div>
                    <?php if (!empty($flow['interval'])): ?>
                    <div class="flow-interval">
                        <span class="interval-arrow">↓</span>
                        <p class="interval-text"><?php echo esc_html($flow['interval']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         7. こんな方に最適
    ================================================ -->
    <section class="hr-lp-target">
        <div class="hr-lp-container">
            <h2 class="section-title"><?php echo esc_html($target_section_title); ?></h2>

            <div class="target-grid">
                <div class="target-box">
                    <h3 class="target-subtitle">対象となる従業員</h3>
                    <ul class="target-list">
                        <?php foreach ($target_employees as $employee): ?>
                        <li><?php echo esc_html($employee); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <?php if (!empty($target_industries)): ?>
                <div class="target-box">
                    <h3 class="target-subtitle">推奨業界・企業タイプ</h3>
                    <ul class="target-list">
                        <?php foreach ($target_industries as $industry): ?>
                        <li><?php echo esc_html($industry); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         8. 人事部門/管理職のメリット
    ================================================ -->
    <section class="hr-lp-hr-benefits">
        <div class="hr-lp-container">
            <h2 class="section-title"><?php echo esc_html($hr_benefits_title); ?></h2>

            <div class="hr-benefits-grid">
                <?php foreach ($hr_benefits as $benefit): ?>
                <div class="hr-benefit-card">
                    <div class="benefit-badge"><?php echo esc_html($benefit['number']); ?></div>
                    <h3 class="benefit-card-title"><?php echo esc_html($benefit['title']); ?></h3>
                    <p class="benefit-card-description"><?php echo nl2br(esc_html($benefit['description'])); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="cta-wrapper">
                <a href="#contact" class="btn btn-primary btn-large" data-gtm-event="cta_click" data-gtm-location="hr_benefits" data-gtm-text="まずは無料相談から">
                    まずは無料相談から
                </a>
            </div>
        </div>
    </section>

    <!-- ===============================================
         9. プログラム詳細
    ================================================ -->
    <section class="hr-lp-program-details">
        <div class="hr-lp-container">
            <h2 class="section-title">プログラム詳細</h2>

            <div class="details-box">
                <h3 class="details-subtitle">実施要項</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <span class="detail-label">期間</span>
                        <span class="detail-value"><?php echo esc_html($program_details['period']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">頻度</span>
                        <span class="detail-value"><?php echo esc_html($program_details['frequency']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">時間</span>
                        <span class="detail-value"><?php echo esc_html($program_details['duration']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">形式</span>
                        <span class="detail-value"><?php echo esc_html($program_details['format']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">方法</span>
                        <span class="detail-value"><?php echo esc_html($program_details['method']); ?></span>
                    </div>
                    <div class="detail-item highlight">
                        <span class="detail-label">料金</span>
                        <span class="detail-value price"><?php echo esc_html($program_details['price']); ?></span>
                    </div>
                </div>

                <div class="additional-info">
                    <p><strong>最小実施人数:</strong> <?php echo esc_html($program_details['min_participants']); ?></p>
                    <p><strong>継続オプション:</strong> <?php echo esc_html($program_details['continuation']); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================================
         10. よくある質問
    ================================================ -->
    <section class="hr-lp-faq">
        <div class="hr-lp-container">
            <h2 class="section-title">よくあるご質問</h2>

            <div class="faq-container">
                <?php foreach ($faq_items as $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Q. <?php echo esc_html($faq['question']); ?></span>
                        <span class="faq-toggle">▼</span>
                    </div>
                    <div class="faq-answer">
                        <p>A. <?php echo nl2br(esc_html($faq['answer'])); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===============================================
         11. 予約フォーム
    ================================================ -->
    <section id="contact" class="hr-lp-contact">
        <div class="hr-lp-container">
            <h2 class="section-title">無料相談を予約する</h2>
            <p class="section-subtitle">まずはお気軽にご相談ください。貴社の課題に合わせた最適なプランをご提案します。</p>

            <div class="contact-form-wrapper">
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="hr-program-booking-form">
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
                        <button type="submit" name="booking_submit" class="btn btn-primary btn-large" data-gtm-event="form_submit" data-gtm-location="hr_program_lp_form" data-gtm-text="無料相談を予約する" style="width: 100%; max-width: 400px;">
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
    <footer class="hr-lp-footer">
        <div class="hr-lp-container">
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

<script src="<?php echo get_template_directory_uri(); ?>/js/hr-program-lp.js"></script>

<?php wp_footer(); ?>
</body>
</html>
