<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="仕事に悩める人を減らす。Chimutsuguはチームの課題を対話で解決するコーチングサービスです。">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-W7VVMRZJ');</script>
    <!-- End Google Tag Manager -->

    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W7VVMRZJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- ===============================================
     ファーストビュー
================================================ -->
<section class="hero">
    <div class="container">
        <h1>仕事に悩める人を、減らす。</h1>
        <p class="hero-subtitle">チームの課題を、対話で解決するコーチングサービス</p>
        <a href="#contact" class="btn btn-primary" data-gtm-event="cta_click" data-gtm-location="hero" data-gtm-text="無料相談を予約する">無料相談を予約する</a>
    </div>
</section>

<!-- ===============================================
     Chimutsuguの3つの思想（バリュースライダー）
     ※ファーストビューの直後、プランセクションの前に配置
================================================ -->
<section id="value-slider">
    <div class="container">
        <h2>Chimutsuguの3つの思想</h2>
        <p class="section-subtitle">仕事で悩む人をゼロに。すべての人が自分らしく働ける社会を目指して</p>
        
        <div class="value-slider-container">
            <!-- スライド1 -->
            <div class="value-slide active">
                <div class="value-number">01</div>
                <h3 class="value-title">強みは、誰にでもある</h3>
                <p class="value-description">
                    どんな人にも必ず強みと弱みがある。弱みを矯正するのではなく、強みを見つけ、伸ばし、活かすことで、仕事のパフォーマンスと充実感は劇的に変わる。私たちは一人ひとりの可能性を信じ、引き出すことに全力を注ぐ。
                </p>
            </div>
            
            <!-- スライド2 -->
            <div class="value-slide">
                <div class="value-number">02</div>
                <h3 class="value-title">チームが変われば、組織が変わる</h3>
                <p class="value-description">
                    個人の成長だけでは限界がある。チーム全体で目標を共有し、コミュニケーションを活性化させることで、組織全体のボトムアップが実現する。私たちはチームという「最小単位の組織」に働きかけ、持続的な変化を生み出す。
                </p>
            </div>
            
            <!-- スライド3 -->
            <div class="value-slide">
                <div class="value-number">03</div>
                <h3 class="value-title">継続が、人を変える</h3>
                <p class="value-description">
                    一度のセッションでは、本質的な変化は生まれない。マインドセットの醸成、メンタルの整備、行動の定着には時間がかかる。私たちは半年から1年という伴走期間を通じて、クライアントと共に歩み続ける。
                </p>
            </div>
        </div>
        
        <!-- ドットインジケーター -->
        <div class="slider-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </div>
</section>

<!-- ===============================================
     課題提起セクション
================================================ -->
<section id="challenges">
    <div class="container">
        <h2>チームのこんな課題、放置していませんか？</h2>
        <p class="section-subtitle">多くの企業が抱える組織課題。放置すると、離職や生産性低下につながります。</p>

        <div class="grid-3">
            <!-- 課題カード1: コミュニケーション -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/communication.png" alt="コミュニケーション">
                </div>
                <h3 class="challenge-title">コミュニケーション</h3>
                <ul class="challenge-list">
                    <li>意思疎通がうまくいかない</li>
                    <li>指示が正確に伝わっていない</li>
                    <li>不明点をそのまま進めてしまう</li>
                </ul>
            </div>

            <!-- 課題カード2: 離職・定着 -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/replace.png" alt="離職・定着">
                </div>
                <h3 class="challenge-title">離職・定着</h3>
                <ul class="challenge-list">
                    <li>優秀な人材が辞めていく</li>
                    <li>採用コストが増大している</li>
                    <li>チームの雰囲気が悪い</li>
                </ul>
            </div>

            <!-- 課題カード3: 生産性 -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/performance.png" alt="生産性">
                </div>
                <h3 class="challenge-title">生産性</h3>
                <ul class="challenge-list">
                    <li>業務効率が上がらない</li>
                    <li>会議が多く仕事が進まない</li>
                    <li>時間管理ができていない</li>
                </ul>
            </div>

            <!-- 課題カード4: マネジメント -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/manage.png" alt="マネジメント">
                </div>
                <h3 class="challenge-title">マネジメント</h3>
                <ul class="challenge-list">
                    <li>マネージャーがプレイヤーのまま</li>
                    <li>メンバーの育成ができていない</li>
                    <li>フィードバックの仕方がわからない</li>
                </ul>
            </div>

            <!-- 課題カード5: モチベーション -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/motivation.png" alt="モチベーション">
                </div>
                <h3 class="challenge-title">モチベーション</h3>
                <ul class="challenge-list">
                    <li>メンバーのやる気が低い</li>
                    <li>目標に対する熱意が感じられない</li>
                    <li>受け身の姿勢が多い</li>
                </ul>
            </div>

            <!-- 課題カード6: チーム目標 -->
            <div class="challenge-card">
                <div class="challenge-icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/imgs/team.png" alt="チーム目標">
                </div>
                <h3 class="challenge-title">チーム目標</h3>
                <ul class="challenge-list">
                    <li>目標が不明確</li>
                    <li>方向性がバラバラ</li>
                    <li>成果が見えにくい</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     メリット・ベネフィット部分（Aパターン：左右分割カード型）
================================================ -->
<section id="benefits-overview">
    <div class="container">
        <h2>対話が変える、チームの未来</h2>
        <p class="section-subtitle">各課題に対して、Chimutsuguのコーチングがどのように解決し、どんな成果を生み出すか</p>

        <div class="benefits-grid">
            <!-- ベネフィットカード1: コミュニケーション -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/communication.png" alt="コミュニケーション">
                    </div>
                    <h3 class="benefit-challenge">コミュニケーション</h3>
                    <p class="benefit-problem">意思疎通の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>1on1強化プログラム</li>
                        <li>GROWモデル実践</li>
                        <li>傾聴力・質問力トレーニング</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">意思疎通がスムーズに、業務の齟齬が減少</span>
                    </div>
                </div>
            </div>

            <!-- ベネフィットカード2: 離職・定着 -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/replace.png" alt="離職・定着">
                    </div>
                    <h3 class="benefit-challenge">離職・定着</h3>
                    <p class="benefit-problem">人材流出の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>心理的安全性の構築</li>
                        <li>承認文化の醸成</li>
                        <li>メンタルヘルスケア</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">離職率30%削減、定着率向上</span>
                    </div>
                </div>
            </div>

            <!-- ベネフィットカード3: 生産性 -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/performance.png" alt="生産性">
                    </div>
                    <h3 class="benefit-challenge">生産性</h3>
                    <p class="benefit-problem">業務効率の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>目標設定支援（GROW）</li>
                        <li>効果的な会議運営</li>
                        <li>タイムマネジメント</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">会議時間30%削減、生産性25%向上</span>
                    </div>
                </div>
            </div>

            <!-- ベネフィットカード4: マネジメント -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/manage.png" alt="マネジメント">
                    </div>
                    <h3 class="benefit-challenge">マネジメント</h3>
                    <p class="benefit-problem">育成力の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>SBI法フィードバック</li>
                        <li>コーチング型への転換</li>
                        <li>管理職同士の学び合い</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">部下の自律的成長、マネジメント力向上</span>
                    </div>
                </div>
            </div>

            <!-- ベネフィットカード5: モチベーション -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/motivation.png" alt="モチベーション">
                    </div>
                    <h3 class="benefit-challenge">モチベーション</h3>
                    <p class="benefit-problem">やる気の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>強みの発見と活用</li>
                        <li>ポジティブフィードバック</li>
                        <li>マインドブロック解消</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">主体性向上、目標達成率改善</span>
                    </div>
                </div>
            </div>

            <!-- ベネフィットカード6: チーム目標 -->
            <div class="benefit-card">
                <div class="benefit-left">
                    <div class="benefit-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/team.png" alt="チーム目標">
                    </div>
                    <h3 class="benefit-challenge">チーム目標</h3>
                    <p class="benefit-problem">方向性の課題</p>
                </div>
                <div class="benefit-divider"></div>
                <div class="benefit-right">
                    <h4 class="benefit-solution-title">解決アプローチ</h4>
                    <ul class="benefit-solution-list">
                        <li>グループセッション</li>
                        <li>チームビルディング</li>
                        <li>成果の可視化</li>
                    </ul>
                    <div class="benefit-result">
                        <span class="result-arrow">→</span>
                        <span class="result-text">目標の明確化、チームの一体感向上</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center" style="margin-top: 50px;">
            <p style="font-size: 18px; color: var(--color-dark); font-weight: 600; margin-bottom: 20px;">
                あなたのチームの課題も、対話で解決できます。
            </p>
            <a href="#contact" class="btn btn-primary" data-gtm-event="cta_click" data-gtm-location="benefits" data-gtm-text="まずは無料相談から">まずは無料相談から</a>
        </div>
    </div>
</section>

<!-- ===============================================
     コーチングとは（画面いっぱいセクション）
================================================ -->
<section id="what-is-coaching">
    <div class="coaching-container">
        <div class="coaching-content">
            <!-- 左側：画像 -->
            <div class="coaching-image">
                <img src="<?php echo get_template_directory_uri(); ?>/imgs/coaching.png" alt="コーチング">
            </div>

            <!-- 右側：説明 -->
            <div class="coaching-description">
                <!-- 上部：説明文 -->
                <div class="coaching-intro">
                    <h2>コーチングとは</h2>
                    <p class="coaching-lead">
                        答えは、あなたの中にある。<br>
                        対話を通じて、その答えを引き出すのがコーチングです。
                    </p>

                    <div class="coaching-text">
                        <p>
                            コーチングとは、対話を重ねることで相手の内側にある答えや可能性を引き出し、目標達成や自己成長を支援する手法です。
                        </p>
                        <p>
                            ティーチングが「教える」ことで知識を与えるのに対し、コーチングは「問いかける」ことで相手自身に気づきを促します。正解を教えるのではなく、相手が自ら考え、答えを見つけ、行動するプロセスを伴走します。
                        </p>
                    </div>
                </div>

                <!-- 下部：2カラム -->
                <div class="coaching-details-grid">
                    <div class="coaching-benefits">
                        <h3>コーチングで得られること</h3>
                        <ul class="coaching-benefits-list">
                            <li>
                                <span class="benefit-icon">💡</span>
                                <div class="benefit-content">
                                    <strong>自己認識の深まり</strong>
                                    <span>自分の強み、価値観、課題が明確になる</span>
                                </div>
                            </li>
                            <li>
                                <span class="benefit-icon">🎯</span>
                                <div class="benefit-content">
                                    <strong>目標の明確化</strong>
                                    <span>本当に実現したいことが見えてくる</span>
                                </div>
                            </li>
                            <li>
                                <span class="benefit-icon">🚀</span>
                                <div class="benefit-content">
                                    <strong>行動の促進</strong>
                                    <span>自ら考え、自ら動く力が身につく</span>
                                </div>
                            </li>
                            <li>
                                <span class="benefit-icon">🌱</span>
                                <div class="benefit-content">
                                    <strong>継続的な成長</strong>
                                    <span>学び続け、成長し続ける習慣が定着する</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="coaching-approach">
                        <h3>コーチングの3つの原則</h3>
                        <div class="approach-grid">
                            <div class="approach-item">
                                <div class="approach-number">01</div>
                                <h4>答えはその人の中にある</h4>
                                <p>正解を教えるのではなく、相手が持つ答えを引き出す</p>
                            </div>
                            <div class="approach-item">
                                <div class="approach-number">02</div>
                                <h4>対話を通じて気づきを促す</h4>
                                <p>質問と傾聴によって、新たな視点や発見をもたらす</p>
                            </div>
                            <div class="approach-item">
                                <div class="approach-number">03</div>
                                <h4>行動と成長を支援する</h4>
                                <p>目標達成に向けた継続的な伴走と支援を行う</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     Chimutsuguとは（背景画像 + 中央カード型）
================================================ -->
<section id="why-chimutsugu">
    <div class="chimutsugu-background">
        <div class="background-overlay"></div>
        <div class="chimutsugu-container">
            <div class="chimutsugu-card">
                <!-- ヘッダー -->
                <div class="chimutsugu-header">
                    <h2>なぜChimutsuguなのか</h2>
                    <p class="chimutsugu-mission">
                        仕事で悩む人をゼロに。<br>
                        すべての人が自分らしく働ける社会へ。
                    </p>
                </div>

                <!-- 名前の由来 -->
                <div class="chimutsugu-meaning">
                    <h3>Chimutsuguの由来</h3>
                    <p class="meaning-subtitle">「チームを紡ぎ、知を継ぐ」</p>

                    <div class="meaning-grid">
                        <!-- 由来1 -->
                        <div class="meaning-item">
                            <div class="meaning-icon">🧵</div>
                            <h4>チームを紡ぐ</h4>
                            <p>一人ひとりの強みを紡ぎ合わせて、チームの力に変える</p>
                        </div>

                        <!-- 由来2 -->
                        <div class="meaning-item">
                            <div class="meaning-icon">📚</div>
                            <h4>知を継ぐ</h4>
                            <p>学びと成長を継続的に組織へ継承していく</p>
                        </div>

                        <!-- 由来3 -->
                        <div class="meaning-item">
                            <div class="meaning-icon">📈</div>
                            <h4>積み重ねる</h4>
                            <p>小さな変化の積み重ねが大きな変革を生む</p>
                        </div>
                    </div>
                </div>

                <!-- Chimutsuguの強み -->
                <div class="chimutsugu-strengths">
                    <h3>Chimutsuguが選ばれる理由</h3>

                    <div class="strengths-list">
                        <div class="strength-item">
                            <div class="strength-number">01</div>
                            <div class="strength-content">
                                <h4>チームに特化したアプローチ</h4>
                                <p>個人だけでなく、チーム全体に働きかけることで、組織全体のボトムアップを実現します。</p>
                            </div>
                        </div>

                        <div class="strength-item">
                            <div class="strength-number">02</div>
                            <div class="strength-content">
                                <h4>継続的な伴走支援</h4>
                                <p>半年〜1年の長期伴走で、一時的な変化ではなく、本質的な組織変革を支援します。</p>
                            </div>
                        </div>

                        <div class="strength-item">
                            <div class="strength-number">03</div>
                            <div class="strength-content">
                                <h4>強みを活かすコーチング</h4>
                                <p>弱みを矯正するのではなく、一人ひとりの強みを見つけ、伸ばし、活かすことに全力を注ぎます。</p>
                            </div>
                        </div>

                        <div class="strength-item">
                            <div class="strength-number">04</div>
                            <div class="strength-content">
                                <h4>成果の可視化</h4>
                                <p>エンゲージメントスコア、離職率、目標達成率など、定量・定性両面から効果を測定します。</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="chimutsugu-cta">
                    <p class="cta-text">あなたのチームも、対話で変えられます。</p>
                    <a href="#contact" class="btn btn-primary btn-large" data-gtm-event="cta_click" data-gtm-location="why_chimutsugu" data-gtm-text="無料相談を予約する">無料相談を予約する</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     プラン紹介
================================================ -->
<section id="plans">
    <div class="container">
        <h2>あなたのチームに合わせたプログラム</h2>
        <p class="section-subtitle">課題に応じて最適なプランをご提案します</p>

        <div class="plans-grid">

                    <!-- プラン3: カスタマイズプログラム -->
            <div class="plan-card">
                <h3 class="plan-title">個別課題対応プログラム</h3>
                <p class="plan-description">従業員の個別課題に特化した1on1プログラム（完全個別対応）</p>

                <div class="plan-target">
                    <strong>対象：</strong>特定の課題を抱える従業員
                </div>

                <div class="plan-options">
                    <div class="option-item">
                        <h5>営業職向けマインドブロック解消プログラム</h5>
                        <p class="option-description">営業活動における心理的ハードルを解消し、成績向上を実現</p>
                        <div class="option-details">
                            <span class="option-period">全3回（2週間に1回）</span>
                            <span class="option-price">30,000円/名</span>
                        </div>
                    </div>
                    <div class="option-item">
                        <h5>中途採用者定着支援プログラム</h5>
                        <p class="option-description">入社3ヶ月以内の方を対象に、早期定着と組織適応をサポート</p>
                        <div class="option-details">
                            <span class="option-period">全3回（2週間に1回）</span>
                            <span class="option-price">20,000円/名</span>
                        </div>
                    </div>
                    <div class="option-item">
                        <h5>メンタルヘルスケアプログラム</h5>
                        <p class="option-description">ストレスチェックで選抜された方へ、ストレス緩和と離職防止</p>
                        <div class="option-details">
                            <span class="option-period">全6回（2週間に1回）</span>
                            <span class="option-price">50,000円/名</span>
                        </div>
                    </div>
                </div>

                <div class="plan-features">
                    <h4>プログラムの特徴</h4>
                    <ul>
                        <li>完全個別対応の1on1セッション（60分/回）</li>
                        <li>守秘義務を徹底した安心できる環境</li>
                        <li>第三者コーチだからこそ話せる本音</li>
                        <li>課題の根本原因にアプローチ</li>
                    </ul>
                </div>

                <div class="plan-note">
                    <p>※ 詳細はお問い合わせください。組織の状況に合わせて最適なプランをご提案します。</p>
                </div>
            </div>

            <!-- プラン1: 管理職用1on1強化プログラム -->
            <div class="plan-card featured">
                <div class="plan-badge">人気</div>
                <h3 class="plan-title">管理職用1on1強化プログラム</h3>
                <p class="plan-description">形骸化した1on1を再構築し、部下との効果的なコミュニケーションを実現</p>

                <div class="plan-target">
                    <strong>対象：</strong>管理職・チームリーダー
                </div>

                <div class="plan-details">
                    <div class="plan-detail-item">
                        <span class="detail-label">期間</span>
                        <span class="detail-value">2ヶ月（全4回）</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">頻度</span>
                        <span class="detail-value">2週間に1回</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">形式</span>
                        <span class="detail-value">1on1セッション</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">料金</span>
                        <span class="detail-value">50,000円/名</span>
                    </div>
                </div>

                <div class="plan-features">
                    <h4>プログラム内容</h4>
                    <ul>
                        <li>管理職自身がコーチングを「受ける体験」</li>
                        <li>GROWモデルの理論と実践</li>
                        <li>質問力・傾聴力の強化</li>
                        <li>部下からのフィードバック活用</li>
                    </ul>
                </div>

                <div class="plan-results">
                    <h4>期待できる成果</h4>
                    <ul>
                        <li>1on1の質的向上</li>
                        <li>部下との信頼関係構築</li>
                        <li>エンゲージメントスコア向上</li>
                        <li>チームパフォーマンス向上</li>
                    </ul>
                </div>
            </div>

            <!-- プラン2: 管理職向けグループプログラム -->
            <div class="plan-card">
                <h3 class="plan-title">管理職向けマネジメント力強化グループプログラム</h3>
                <p class="plan-description">管理職同士が学び合い、孤立感を解消しながらマネジメントスキルを向上させる体験型プログラム</p>

                <div class="plan-target">
                    <strong>対象：</strong>複数部署の管理職（5〜10名のグループ）
                </div>

                <div class="plan-details">
                    <div class="plan-detail-item">
                        <span class="detail-label">期間</span>
                        <span class="detail-value">全4回（90〜120分/回）</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">形式</span>
                        <span class="detail-value">グループセッション</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">実施方法</span>
                        <span class="detail-value">企業訪問型</span>
                    </div>
                    <div class="plan-detail-item">
                        <span class="detail-label">料金</span>
                        <span class="detail-value">300,000円〜500,000円</span>
                    </div>
                </div>

                <div class="plan-pricing-note">
                    <p>※5名まで300,000円、6〜10名400,000円、11名以上は要相談</p>
                </div>

                <div class="plan-features">
                    <h4>プログラム内容</h4>
                    <ul>
                        <li>効果的なフィードバック技術（SBI法）の習得</li>
                        <li>グループダイナミクスを活用した相互学習</li>
                        <li>実践→振り返り→改善のサイクル</li>
                        <li>ロールプレイによる実践練習</li>
                        <li>グループチャットでの継続サポート</li>
                    </ul>
                </div>

                <div class="plan-results">
                    <h4>期待できる成果</h4>
                    <ul>
                        <li>管理職の孤立感解消と横のつながり構築</li>
                        <li>部下へのフィードバックスキル向上</li>
                        <li>部署を超えた協力体制の構築</li>
                        <li>心理的安全性の高い組織文化の醸成</li>
                    </ul>
                </div>
            </div>


        </div>

        <div class="plans-footer">
            <p class="footer-note">すべてのプランに継続サポートオプションあり</p>
            <a href="#contact" class="btn btn-primary" data-gtm-event="cta_click" data-gtm-location="plans" data-gtm-text="プランについて相談する">プランについて相談する</a>
        </div>
    </div>
</section>

<!-- ===============================================
     サービスの流れ
================================================ -->
<section id="flow">
    <div class="container">
        <h2>導入から効果実感まで</h2>
        <p class="section-subtitle">組織の課題に合わせた最適なプログラムで、確実に成果を出します</p>

        <div class="process-steps">
            <div class="step">
                <div class="step-badge">1</div>
                <h4>無料相談（60分）</h4>
                <p>組織の課題、チームの状況、目指すゴールをヒアリングします</p>
            </div>

            <div class="step">
                <div class="step-badge">2</div>
                <h4>プラン提案・契約</h4>
                <p>課題に応じた最適なプログラムとコーチをご提案、スケジュール調整を行います</p>
            </div>

            <div class="step">
                <div class="step-badge">3</div>
                <h4>プログラム実施</h4>
                <p>定期セッション（1on1またはグループ）で継続的に伴走支援します</p>
            </div>

            <div class="step">
                <div class="step-badge">4</div>
                <h4>効果測定・報告</h4>
                <p>定期レポートで成果を可視化、継続サポートもご提案します</p>
            </div>
        </div>
        
        <!-- フロー図プレースホルダー
        <div style="background: #E5E7EB; height: 300px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #6B7280; margin-top: 40px;">
            サービスフロー図エリア
        </div> -->
    </div>
</section>

<!-- ===============================================
     コーチ紹介
================================================ -->
<section id="coaches">
    <div class="container">
        <h2>経験豊富なコーチが完全サポート</h2>
        <p class="section-subtitle">一人ひとりに寄り添い、チームの成長を支援します</p>

        <div class="coaches-grid">
            <!-- コーチ: 北林花月さん -->
            <div class="coach-card-detailed">
                <div class="coach-header">
                    <div class="coach-image-container">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/profile-kitabayashi.jpg" alt="北林花月" class="coach-photo">
                    </div>
                    <div class="coach-title-area">
                        <h3 class="coach-name">北林 花月</h3>
                        <p class="coach-credentials">国家資格キャリアコンサルタント / 行政書士</p>
                    </div>
                </div>

                <div class="coach-content">
                    <div class="coach-section">
                        <h4>経歴・実績</h4>
                        <p>大手人材紹介会社でキャリアアドバイザー・研修企画を担当。3,500名以上のキャリア面談を実施。現在は個人事業主として個人・法人のサポートを行っています。</p>
                    </div>

                    <div class="coach-section">
                        <h4>セッションスタイル</h4>
                        <p>まずはあなたの話を、あなたの言葉で聞かせてください。上手にお話しいただく必要はありません。話したい事を、話したい順番でお話しいただければ大丈夫です。</p>
                    </div>

                    <div class="coach-section coach-message">
                        <h4>メッセージ</h4>
                        <p>「誰かに言いたい」のに「誰にも言えない」ことに、しっかり最後まで向き合います。あなたの可能性を信じて対話を重ね、前向きに未来を見つめられるようお手伝いをします。</p>
                    </div>
                </div>
            </div>

            <!-- コーチ: 後藤知世さん -->
            <div class="coach-card-detailed">
                <div class="coach-header">
                    <div class="coach-image-container">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/profile-goto.png" alt="後藤知世" class="coach-photo">
                    </div>
                    <div class="coach-title-area">
                        <h3 class="coach-name">後藤 知世（とみぃ）</h3>
                        <p class="coach-credentials">コーチビジネス研究所認定コーチ</p>
                    </div>
                </div>

                <div class="coach-content">
                    <div class="coach-section">
                        <h4>経歴・実績</h4>
                        <p>キャリアアドバイザーとして1,000名以上の転職支援を実施。医療業界の事業立ち上げ支援コーチングも担当。一般社団法人日本コーチング協会で運営委員として活動。</p>
                    </div>

                    <div class="coach-section">
                        <h4>セッションスタイル</h4>
                        <p>丁寧に寄り添う対話と今ここにある気持ちを大切に、あなたらしい答えを見つける為の最大限の伴奏支援を心掛けています。安心してあなたの事を聞かせてください。</p>
                    </div>

                    <div class="coach-section coach-message">
                        <h4>メッセージ</h4>
                        <p>私は「対話」の持つ力はすごいものだと思っています。言葉に出来ない想いを一緒に形にしていき、行動に換えていくお手伝いをさせて頂きます。私はどんな時もあなたの味方です。</p>
                    </div>
                </div>
            </div>

            <!-- コーチ: 吉田みきさん -->
            <div class="coach-card-detailed">
                <div class="coach-header">
                    <div class="coach-image-container">
                        <img src="<?php echo get_template_directory_uri(); ?>/imgs/profile-yoshida.png" alt="吉田みき" class="coach-photo">
                    </div>
                    <div class="coach-title-area">
                        <h3 class="coach-name">吉田 みき</h3>
                        <p class="coach-credentials">国家資格キャリアコンサルタント / アドラー流コーチ</p>
                    </div>
                </div>

                <div class="coach-content">
                    <div class="coach-section">
                        <h4>経歴・実績</h4>
                        <p>中小企業で人事経験10年（マネジメント経験8年）。各種人事制度や人財育成、採用を設計から実務まで担当。ATD認定コンサルティングスキル・ニーズ評価資格保有。</p>
                    </div>

                    <div class="coach-section">
                        <h4>セッションスタイル</h4>
                        <p>言葉にならない内側にあるいろんな感情や思いを汲み取り、受けとめます。そして、しっくりくる言葉にし、行動に変えていくサポートをします。</p>
                    </div>

                    <div class="coach-section coach-message">
                        <h4>メッセージ</h4>
                        <p>時間も心のゆとりもない中で感じる孤独感、よくわかります。誰かに話を聴いてもらうだけで、心のゆとりが生まれます。あなたが本来もつ力を発揮できる状態にしていきましょう。</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     よくある質問（FAQ）
================================================ -->
<section id="faq">
    <div class="container">
        <h2>よくあるご質問</h2>
        
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. どのプログラムを選べばよいかわかりません</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 無料相談にて組織の課題をヒアリングし、最適なプログラムをご提案いたします。管理職の育成が課題なら1on1強化プログラム、複数の管理職を同時に育成したい場合はグループプログラム、個別の課題（営業成績、中途採用者定着、メンタルヘルス）には個別課題対応プログラムがおすすめです。
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. プログラムの期間はどのくらいですか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. プログラムにより異なります。管理職用1on1強化は2ヶ月（全4回）、個別課題対応は1.5ヶ月〜3ヶ月（3〜6回）です。プログラム終了後は継続サポートをご利用いただけます。
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. 料金体系について教えてください</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 個別課題対応プログラムは20,000円〜50,000円/名、管理職用1on1強化は50,000円/名、グループプログラムは300,000円〜500,000円（5〜10名）です。継続サポートは月額10,000円/名〜となります。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. オンラインでも対応可能ですか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. はい、全国どこでもオンラインで対応可能です。対面、オンライン、ハイブリッドから選択いただけます。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. 何名から利用できますか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 個別課題対応プログラムは1名から、管理職用1on1強化も1名から対応可能です。グループプログラムは3〜10名を推奨していますが、人数についてはご相談ください。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. コーチはどのように選定されますか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 貴社の課題やチームの特性に応じて、最適なコーチをアサインいたします。初回相談時に詳しくご説明します。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. 継続サポートとは何ですか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 初期プログラム終了後、継続的なコーチングサポートを月額制でご利用いただけるオプションです。月1回のセッションとチャットサポートにより、長期的な成長と定着を支援します。
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. プログラム途中で解約はできますか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 基本プログラムは契約期間内での実施となります。継続サポートは契約期間満了後、自由に継続・終了を選択できます。詳細は契約時にご説明いたします。
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     お問い合わせ / 無料相談予約
================================================ -->
<section id="contact">
    <div class="container">
        <h2>まずは無料相談から</h2>
        <p class="text-center text-gray" style="margin-bottom: 40px;">
            組織の課題をお聞かせください。最適なプランをご提案します。
        </p>

        <!-- カレンダー予約ボタン -->
        <!-- <div class="text-center" style="margin-bottom: 40px;">
            <button class="btn btn-primary open-booking-calendar" style="font-size: 18px; padding: 16px 48px;">
                📅 カレンダーから予約する
            </button>
            <p class="text-small text-gray" style="margin-top: 12px;">または下記フォームからお問い合わせください</p>
        </div> -->

        <div class="contact-form-wrapper">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="booking-form">
                <input type="hidden" name="action" value="chimutsugu_booking">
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
                    <label class="form-label" for="plan">
                        希望プラン
                    </label>
                    <select id="plan" name="plan" class="form-select">
                        <option value="">選択してください</option>
                        <option value="individual">個別課題対応プログラム（営業・中途採用・メンタルヘルス）</option>
                        <option value="1on1">管理職用1on1強化プログラム</option>
                        <option value="group">管理職向けマネジメント力強化グループプログラム</option>
                        <option value="undecided">まだ決めていない・相談したい</option>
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
                                <option value="09:00">09:00</option>
                                <option value="09:30">09:30</option>
                                <option value="10:00">10:00</option>
                                <option value="10:30">10:30</option>
                                <option value="11:00">11:00</option>
                                <option value="11:30">11:30</option>
                                <option value="12:00">12:00</option>
                                <option value="12:30">12:30</option>
                                <option value="13:00">13:00</option>
                                <option value="13:30">13:30</option>
                                <option value="14:00">14:00</option>
                                <option value="14:30">14:30</option>
                                <option value="15:00">15:00</option>
                                <option value="15:30">15:30</option>
                                <option value="16:00">16:00</option>
                                <option value="16:30">16:30</option>
                                <option value="17:00">17:00</option>
                                <option value="17:30">17:30</option>
                                <option value="18:00">18:00</option>
                                <option value="18:30">18:30</option>
                                <option value="19:00">19:00</option>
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
                                <option value="09:00">09:00</option>
                                <option value="09:30">09:30</option>
                                <option value="10:00">10:00</option>
                                <option value="10:30">10:30</option>
                                <option value="11:00">11:00</option>
                                <option value="11:30">11:30</option>
                                <option value="12:00">12:00</option>
                                <option value="12:30">12:30</option>
                                <option value="13:00">13:00</option>
                                <option value="13:30">13:30</option>
                                <option value="14:00">14:00</option>
                                <option value="14:30">14:30</option>
                                <option value="15:00">15:00</option>
                                <option value="15:30">15:30</option>
                                <option value="16:00">16:00</option>
                                <option value="16:30">16:30</option>
                                <option value="17:00">17:00</option>
                                <option value="17:30">17:30</option>
                                <option value="18:00">18:00</option>
                                <option value="18:30">18:30</option>
                                <option value="19:00">19:00</option>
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
                                <option value="09:00">09:00</option>
                                <option value="09:30">09:30</option>
                                <option value="10:00">10:00</option>
                                <option value="10:30">10:30</option>
                                <option value="11:00">11:00</option>
                                <option value="11:30">11:30</option>
                                <option value="12:00">12:00</option>
                                <option value="12:30">12:30</option>
                                <option value="13:00">13:00</option>
                                <option value="13:30">13:30</option>
                                <option value="14:00">14:00</option>
                                <option value="14:30">14:30</option>
                                <option value="15:00">15:00</option>
                                <option value="15:30">15:30</option>
                                <option value="16:00">16:00</option>
                                <option value="16:30">16:30</option>
                                <option value="17:00">17:00</option>
                                <option value="17:30">17:30</option>
                                <option value="18:00">18:00</option>
                                <option value="18:30">18:30</option>
                                <option value="19:00">19:00</option>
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
                    <button type="submit" name="booking_submit" class="btn btn-primary" data-gtm-event="form_submit" data-gtm-location="contact_form" data-gtm-text="無料相談を予約する" style="width: 100%; max-width: 400px;">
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
<footer>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <h3 style="color: white; font-size: 24px; margin-bottom: 10px;">Chimutsugu</h3>
            <p style="font-size: 14px; opacity: 0.9;">仕事に悩める人を、減らす。</p>
        </div>
        
        <div style="margin-bottom: 20px;">
            <a href="#plans" style="margin: 0 15px;">プラン</a>
            <a href="#flow" style="margin: 0 15px;">導入の流れ</a>
            <a href="#coaches" style="margin: 0 15px;">コーチ紹介</a>
            <a href="#faq" style="margin: 0 15px;">FAQ</a>
            <a href="#contact" style="margin: 0 15px;">お問い合わせ</a>
        </div>
        
        <div style="font-size: 12px; opacity: 0.8;">
            <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a> |
            <a href="#"></a>
        </div>
        
        <p style="margin-top: 20px; font-size: 14px;">&copy; <?php echo date('Y'); ?> Chimutsugu. All rights reserved.</p>
    </div>
</footer>

<!-- FAQアコーディオン用JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');

        question.addEventListener('click', function() {
            // 他のFAQを閉じる
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });

            // クリックされたFAQをトグル
            item.classList.toggle('active');
        });
    });

    // スムーススクロール
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // 予約フォームのバリデーション強化
    const bookingForm = document.getElementById('booking-form');
    console.log('[Chimutsugu Debug] フォーム要素:', bookingForm);
    console.log('[Chimutsugu Debug] フォームのaction:', bookingForm ? bookingForm.action : 'フォームなし');
    console.log('[Chimutsugu Debug] フォームのmethod:', bookingForm ? bookingForm.method : 'フォームなし');

    if (bookingForm) {
        console.log('[Chimutsugu] メインフォームが見つかりました');

        // 送信ボタンをクリックした時のログ
        const submitBtn = bookingForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            console.log('[Chimutsugu Debug] 送信ボタンが見つかりました');
            submitBtn.addEventListener('click', function(e) {
                console.log('[Chimutsugu Debug] 送信ボタンがクリックされました');
            });
        }

        bookingForm.addEventListener('submit', function(e) {
            console.log('[Chimutsugu] フォーム送信イベント発火');
            console.log('[Chimutsugu Debug] イベント:', e);

            const date1 = document.getElementById('preferred-date-1').value;
            const time1 = document.getElementById('preferred-time-1').value;
            const date2 = document.getElementById('preferred-date-2').value;
            const time2 = document.getElementById('preferred-time-2').value;
            const date3 = document.getElementById('preferred-date-3').value;
            const time3 = document.getElementById('preferred-time-3').value;

            // 第2希望の日付のみ入力されている場合のチェック
            if (date2 && !time2) {
                e.preventDefault();
                alert('第2希望の日付を選択した場合は、時間も選択してください。');
                return false;
            }

            // 第3希望の日付のみ入力されている場合のチェック
            if (date3 && !time3) {
                e.preventDefault();
                alert('第3希望の日付を選択した場合は、時間も選択してください。');
                return false;
            }

            // 第2希望の時間のみ入力されている場合のチェック
            if (time2 && !date2) {
                e.preventDefault();
                alert('第2希望の時間を選択した場合は、日付も選択してください。');
                return false;
            }

            // 第3希望の時間のみ入力されている場合のチェック
            if (time3 && !date3) {
                e.preventDefault();
                alert('第3希望の時間を選択した場合は、日付も選択してください。');
                return false;
            }

            console.log('[Chimutsugu] バリデーション通過、フォーム送信します');

            // 送信中の二重送信を防止（送信は継続）
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = '送信中...';
            }

            // フォームは通常通り送信される（e.preventDefault()を呼ばない）
        });
    } else {
        console.log('[Chimutsugu] メインフォームが見つかりませんでした');
    }

    // 日付入力の最小値を3日後に設定
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date();
    today.setDate(today.getDate() + 3); // 3日後
    const minDate = today.toISOString().split('T')[0];
    dateInputs.forEach(input => {
        input.setAttribute('min', minDate);
    });
});
</script>

<!-- バリュースライダー用JavaScript -->
<script src="<?php echo get_template_directory_uri(); ?>/js/value-slider.js"></script>

<?php wp_footer(); ?>
</body>
</html>