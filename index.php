<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="仕事に悩める人を減らす。Chimutsuguはチームの課題を対話で解決するコーチングサービスです。">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- ===============================================
     ファーストビュー
================================================ -->
<section class="hero">
    <div class="container">
        <h1>仕事に悩める人を、減らす。</h1>
        <p class="hero-subtitle">チームの課題を、対話で解決するコーチングサービス</p>
        <a href="#contact" class="btn btn-primary">無料相談を予約する</a>
    </div>
</section>

<!-- ===============================================
     3つのプラン紹介
================================================ -->
<section id="plans">
    <div class="container">
        <h2>あなたのチームに合わせた3つのプラン</h2>
        
        <div class="grid-3">
            <!-- プラン1 -->
            <div class="card">
                <h3>プラン1: 離職率低減</h3>
                <p>離職が続いている、メンバーの定着率を上げたい企業へ</p>
                <ul class="card-list">
                    <li>心理的安全性の向上</li>
                    <li>1on1強化支援</li>
                    <li>チーム内コミュニケーション改善</li>
                    <li>期間: 6ヶ月〜1年</li>
                </ul>
                <!-- プレースホルダー画像 -->
                <div style="background: #E5E7EB; height: 200px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6B7280;">
                    画像エリア
                </div>
            </div>
            
            <!-- プラン2 -->
            <div class="card">
                <h3>プラン2: 生産性向上</h3>
                <p>業務効率が悪い、チームの成果を最大化したい企業へ</p>
                <ul class="card-list">
                    <li>目標設定サポート</li>
                    <li>タスク管理改善</li>
                    <li>効果的な会議運営</li>
                    <li>期間: 6ヶ月〜1年</li>
                </ul>
                <div style="background: #E5E7EB; height: 200px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6B7280;">
                    画像エリア
                </div>
            </div>
            
            <!-- プラン3 -->
            <div class="card">
                <h3>プラン3: マネジメント力向上</h3>
                <p>マネージャーの育成、リーダーシップを強化したい企業へ</p>
                <ul class="card-list">
                    <li>マネジメントスキル研修</li>
                    <li>個別コーチング</li>
                    <li>フィードバック力強化</li>
                    <li>期間: 6ヶ月〜1年</li>
                </ul>
                <div style="background: #E5E7EB; height: 200px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6B7280;">
                    画像エリア
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     サービスの流れ
================================================ -->
<section id="flow">
    <div class="container">
        <h2>導入から効果実感まで</h2>
        
        <div class="process-steps">
            <div class="step">
                <div class="step-badge">1</div>
                <h4>無料相談</h4>
                <p>組織の課題をヒアリング（60分）</p>
            </div>
            
            <div class="step">
                <div class="step-badge">2</div>
                <h4>カスタマイズ提案</h4>
                <p>最適なプランをご提案</p>
            </div>
            
            <div class="step">
                <div class="step-badge">3</div>
                <h4>セッション開始</h4>
                <p>グループ+個別で伴走</p>
            </div>
            
            <div class="step">
                <div class="step-badge">4</div>
                <h4>月次レポート</h4>
                <p>成果を可視化し、継続判断</p>
            </div>
        </div>
        
        <!-- フロー図プレースホルダー -->
        <div style="background: #E5E7EB; height: 300px; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #6B7280; margin-top: 40px;">
            サービスフロー図エリア
        </div>
    </div>
</section>

<!-- ===============================================
     コーチ紹介
================================================ -->
<section id="coaches">
    <div class="container">
        <h2>経験豊富なコーチが2人体制でサポート</h2>
        
        <div class="grid-3">
            <!-- コーチ1 -->
            <div class="coach-card">
                <div class="coach-img" style="background: #E5E7EB;">
                    <!-- 画像がない場合のプレースホルダー -->
                </div>
                <h3 class="coach-name">コーチ名1</h3>
                <div class="coach-tags">
                    <span class="tag">リーダーシップ</span>
                    <span class="tag">1on1</span>
                    <span class="tag">組織開発</span>
                </div>
                <p class="text-small text-gray">大手企業で10年以上の人事経験。マネジメント層のコーチングを得意とする。</p>
            </div>
            
            <!-- コーチ2 -->
            <div class="coach-card">
                <div class="coach-img" style="background: #E5E7EB;"></div>
                <h3 class="coach-name">コーチ名2</h3>
                <div class="coach-tags">
                    <span class="tag">チームビルディング</span>
                    <span class="tag">生産性向上</span>
                </div>
                <p class="text-small text-gray">スタートアップから上場企業まで幅広い組織のコーチング実績。若手育成が得意。</p>
            </div>
            
            <!-- コーチ3 -->
            <div class="coach-card">
                <div class="coach-img" style="background: #E5E7EB;"></div>
                <h3 class="coach-name">コーチ名3</h3>
                <div class="coach-tags">
                    <span class="tag">心理的安全性</span>
                    <span class="tag">離職防止</span>
                </div>
                <p class="text-small text-gray">産業カウンセラー資格保有。メンタルヘルスとキャリア支援の専門家。</p>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     料金プラン
================================================ -->
<section id="pricing">
    <div class="container">
        <h2>料金プラン</h2>
        
        <div class="pricing-table">
            <table>
                <thead>
                    <tr>
                        <th>プラン</th>
                        <th>期間</th>
                        <th>料金目安</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>プラン1: 離職率低減</strong></td>
                        <td>6ヶ月〜1年</td>
                        <td>お問い合わせください</td>
                    </tr>
                    <tr>
                        <td><strong>プラン2: 生産性向上</strong></td>
                        <td>6ヶ月〜1年</td>
                        <td>お問い合わせください</td>
                    </tr>
                    <tr>
                        <td><strong>プラン3: マネジメント力向上</strong></td>
                        <td>6ヶ月〜1年</td>
                        <td>お問い合わせください</td>
                    </tr>
                    <tr>
                        <td><strong>オプション: 継続サポート</strong></td>
                        <td>月額</td>
                        <td>月額 XX,000円/名〜</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="text-center mt-large">
            <p class="text-gray">※ チーム規模やプラン内容により料金は異なります</p>
            <a href="#contact" class="btn btn-primary" style="margin-top: 20px;">まずは無料相談から</a>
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
                    <span>Q. どのくらいの期間が必要ですか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 基本は6ヶ月〜1年を推奨していますが、3ヶ月のお試しプランも可能です。組織の状況に合わせて柔軟に対応いたします。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. 料金はどのくらいですか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. チーム規模やプラン内容により異なります。まずは無料相談でヒアリングさせていただき、お見積もりをご提示いたします。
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
                    A. チーム単位（5名〜）での導入を推奨していますが、少人数でもご相談ください。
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
                    <span>Q. 効果測定はどのように行いますか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 月次レポートで定性・定量の両面から変化を可視化します。エンゲージメントスコア、離職率、目標達成率などの指標を用います。
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Q. 途中で解約はできますか？</span>
                    <span>▼</span>
                </div>
                <div class="faq-answer">
                    A. 契約期間満了後は自由に継続・終了を選択できます。詳細は契約時にご説明いたします。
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
        <h2>まずは無料相談から（60分）</h2>
        <p class="text-center text-gray" style="margin-bottom: 40px;">
            組織の課題をお聞かせください。最適なプランをご提案します。
        </p>

        <!-- カレンダー予約ボタン -->
        <div class="text-center" style="margin-bottom: 40px;">
            <button class="btn btn-primary open-booking-calendar" style="font-size: 18px; padding: 16px 48px;">
                📅 カレンダーから予約する
            </button>
            <p class="text-small text-gray" style="margin-top: 12px;">または下記フォームからお問い合わせください</p>
        </div>

        <div class="contact-form-wrapper">
            <form method="post" action="">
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
                        <option value="plan1">プラン1: 離職率低減</option>
                        <option value="plan2">プラン2: 生産性向上</option>
                        <option value="plan3">プラン3: マネジメント力向上</option>
                        <option value="undecided">まだ決めていない</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="message">
                        現在の課題・相談内容
                    </label>
                    <textarea id="message" name="message" class="form-textarea" placeholder="具体的な課題や相談内容をお聞かせください"></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="preferred-date">
                        希望日時（第1希望）
                    </label>
                    <input type="text" id="preferred-date" name="preferred-date" class="form-input" placeholder="例: 2025年11月15日 14:00">
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="privacy" required style="margin-right: 8px;">
                        <span class="text-small">
                            <a href="#" style="text-decoration: underline;">個人情報保護方針</a>に同意する <span class="required">*</span>
                        </span>
                    </label>
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">
                        無料相談を予約する
                    </button>
                </div>
            </form>
            
            <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid var(--color-light-gray); text-align: center;">
                <p class="text-small text-gray">お急ぎの方はお電話でも受け付けております</p>
                <p style="font-weight: 600; margin-top: 8px;">TEL: 000-0000-0000</p>
                <p class="text-small text-gray">（平日 9:00-18:00）</p>
            </div>
        </div>
    </div>
</section>

<!-- ===============================================
     予約カレンダーモーダル
================================================ -->
<div id="booking-modal" class="booking-modal" style="display: none;">
    <div class="modal-content">
        <span class="close-modal">&times;</span>

        <h2 style="margin-bottom: 30px; text-align: center;">無料相談を予約する</h2>

        <!-- コーチ選択 -->
        <div class="form-group" style="margin-bottom: 30px;">
            <label class="form-label" for="coach-select">コーチを選択</label>
            <select id="coach-select" class="form-select">
                <option value="coach1">コーチ名1 - リーダーシップ・1on1</option>
                <option value="coach2">コーチ名2 - チームビルディング</option>
                <option value="coach3">コーチ名3 - 心理的安全性・離職防止</option>
            </select>
        </div>

        <!-- カレンダーセクション -->
        <div class="calendar-section">
            <div class="calendar-header">
                <button id="prev-month" class="calendar-nav-btn">&lt;</button>
                <h3 id="calendar-month-year"></h3>
                <button id="next-month" class="calendar-nav-btn">&gt;</button>
            </div>
            <div id="calendar-grid" class="calendar-grid"></div>
        </div>

        <!-- 時間スロット選択 -->
        <div id="time-slots" class="time-slots-section" style="margin-top: 30px;"></div>

        <!-- 予約フォーム -->
        <div id="booking-form-section" style="display: none; margin-top: 30px; padding-top: 30px; border-top: 2px solid #E5E7EB;">
            <div id="selected-booking-info" style="margin-bottom: 20px; padding: 15px; background: #F3F4F6; border-radius: 8px;"></div>

            <h3 style="margin-bottom: 20px;">お客様情報入力</h3>

            <form id="booking-form">
                <div class="form-group">
                    <label class="form-label" for="booking-company">
                        会社名 <span class="required">*</span>
                    </label>
                    <input type="text" id="booking-company" name="company" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="booking-name">
                        ご担当者名 <span class="required">*</span>
                    </label>
                    <input type="text" id="booking-name" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="booking-email">
                        メールアドレス <span class="required">*</span>
                    </label>
                    <input type="email" id="booking-email" name="email" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="booking-phone">
                        電話番号 <span class="required">*</span>
                    </label>
                    <input type="tel" id="booking-phone" name="phone" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="booking-message">
                        相談内容・ご要望
                    </label>
                    <textarea id="booking-message" name="message" class="form-textarea" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="privacy" required style="margin-right: 8px;">
                        <span class="text-small">
                            個人情報保護方針に同意する <span class="required">*</span>
                        </span>
                    </label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary" style="width: 100%; max-width: 400px;">
                        予約を確定する
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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
            <a href="#coaches" style="margin: 0 15px;">コーチ紹介</a>
            <a href="#pricing" style="margin: 0 15px;">料金</a>
            <a href="#faq" style="margin: 0 15px;">FAQ</a>
            <a href="#contact" style="margin: 0 15px;">お問い合わせ</a>
        </div>
        
        <div style="font-size: 12px; opacity: 0.8;">
            <a href="#">プライバシーポリシー</a> | 
            <a href="#">特定商取引法に基づく表記</a>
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
});
</script>

<?php wp_footer(); ?>
</body>
</html>