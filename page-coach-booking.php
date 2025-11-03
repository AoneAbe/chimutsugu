<?php
/**
 * Template Name: コーチ予約ページ
 * Description: コーチ紹介とカレンダー予約のページ
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chimutsuguのコーチを選んで予約できます。経験豊富なコーチがあなたのチームをサポートします。">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- ===============================================
     ページヘッダー
================================================ -->
<section class="page-hero">
    <div class="container">
        <h1>コーチを選んで予約する</h1>
        <p class="page-subtitle">あなたに最適なコーチを見つけて、セッションを予約しましょう</p>
    </div>
</section>

<!-- ===============================================
     コーチ紹介スライダー
================================================ -->
<section id="coaches-section" class="coaches-slider-section">
    <div class="container-full">
        <h2 class="section-title">コーチ紹介</h2>

        <div class="coaches-slider">
            <div class="coaches-slider-wrapper">

                <!-- コーチ1 -->
                <div class="coach-card">
                    <div class="coach-card-content">
                        <div class="coach-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/coach1.jpg" alt="コーチA" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23E5E7EB%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2224%22 fill=%22%236B7280%22%3ECoach A%3C/text%3E%3C/svg%3E'">
                        </div>
                        <div class="coach-info">
                            <h3 class="coach-name">コーチA</h3>
                            <p class="coach-title">エグゼクティブコーチ / 組織開発コンサルタント</p>

                            <div class="coach-section">
                                <h4>経歴・実績</h4>
                                <ul>
                                    <li>大手IT企業でマネジメント経験15年</li>
                                    <li>100社以上の組織開発プロジェクトをリード</li>
                                    <li>国際コーチ連盟（ICF）認定プロフェッショナルコーチ</li>
                                    <li>著書：「チームを変える対話の技術」</li>
                                </ul>
                            </div>

                            <div class="coach-section">
                                <h4>セッションスタイル</h4>
                                <p>対話を通じて、チームの潜在的な課題を引き出し、実践的な解決策を共に創り出します。論理的なアプローチと温かい共感のバランスを大切にしています。</p>
                            </div>

                            <div class="coach-section">
                                <h4>メッセージ</h4>
                                <p>組織の課題は、人の課題です。一人ひとりが本来の力を発揮できる環境を作ることで、チーム全体のパフォーマンスが劇的に向上します。一緒に、あなたのチームの可能性を最大化しましょう。</p>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- コーチ2 (サンプル) -->
                <div class="coach-card">
                    <div class="coach-card-content">
                        <div class="coach-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/coach2.jpg" alt="コーチB" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23E5E7EB%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2224%22 fill=%22%236B7280%22%3ECoach B%3C/text%3E%3C/svg%3E'">
                        </div>
                        <div class="coach-info">
                            <h3 class="coach-name">コーチB</h3>
                            <p class="coach-title">リーダーシップコーチ / 人材開発スペシャリスト</p>

                            <div class="coach-section">
                                <h4>経歴・実績</h4>
                                <ul>
                                    <li>グローバル企業の人事部門で10年以上の経験</li>
                                    <li>500名以上のリーダー育成を支援</li>
                                    <li>米国CTI認定プロフェッショナル・コーアクティブ・コーチ</li>
                                    <li>TEDxスピーカー：「未来のリーダーシップ」</li>
                                </ul>
                            </div>

                            <div class="coach-section">
                                <h4>セッションスタイル</h4>
                                <p>一人ひとりの強みを見出し、それを最大限に活かすアプローチを得意としています。実践的なワークと振り返りを組み合わせ、持続的な成長をサポートします。</p>
                            </div>

                            <div class="coach-section">
                                <h4>メッセージ</h4>
                                <p>リーダーシップは、役職ではなく、一人ひとりの中にある力です。自分らしいリーダーシップを発見し、チームに貢献する喜びを一緒に見つけていきましょう。</p>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- コーチ3 (サンプル) -->
                <div class="coach-card">
                    <div class="coach-card-content">
                        <div class="coach-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/coach3.jpg" alt="コーチC" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23E5E7EB%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22sans-serif%22 font-size=%2224%22 fill=%22%236B7280%22%3ECoach C%3C/text%3E%3C/svg%3E'">
                        </div>
                        <div class="coach-info">
                            <h3 class="coach-name">コーチC</h3>
                            <p class="coach-title">チームビルディングコーチ / ファシリテーター</p>

                            <div class="coach-section">
                                <h4>経歴・実績</h4>
                                <ul>
                                    <li>アジャイル開発チームのコーチング経験12年</li>
                                    <li>スタートアップから大企業まで幅広い支援実績</li>
                                    <li>認定スクラムマスター（CSM）</li>
                                    <li>チームビルディング研修を200回以上実施</li>
                                </ul>
                            </div>

                            <div class="coach-section">
                                <h4>セッションスタイル</h4>
                                <p>チームの関係性とコミュニケーションパターンに注目し、心理的安全性の高い環境づくりをサポートします。実践的なツールと楽しい体験を通じて学びを深めます。</p>
                            </div>

                            <div class="coach-section">
                                <h4>メッセージ</h4>
                                <p>強いチームは、信頼と対話から生まれます。一人ひとりが安心して本音を話せる場を作ることで、チームの創造性と生産性は飛躍的に向上します。一緒に、最高のチームを作りましょう。</p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- スライダーナビゲーション -->
            <div class="slider-dots"></div>
        </div>
    </div>
</section>

<!-- ===============================================
     予約カレンダーセクション
================================================ -->
<section id="booking-section" class="booking-calendar-section">
    <div class="container">
        <h2 class="section-title">予約する</h2>
        <p class="section-description">ご希望の日時を選択してください</p>

        <!-- カレンダー -->
        <div class="calendar-container">
            <div class="calendar-header">
                <button id="prev-month" class="calendar-nav-btn">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <h3 id="calendar-month-year">2025年1月</h3>
                <button id="next-month" class="calendar-nav-btn">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>

            <div id="calendar-grid" class="calendar-grid">
                <!-- カレンダーはJavaScriptで生成 -->
            </div>
        </div>

        <!-- 時間スロット -->
        <div id="time-slots" class="time-slots-container">
            <p class="time-slots-placeholder">日付を選択してください</p>
        </div>

        <!-- 予約フォーム -->
        <div id="booking-form-section" class="booking-form-section" style="display: none;">
            <h3>予約情報を入力</h3>

            <div id="selected-booking-info" class="selected-booking-info"></div>

            <form id="booking-form" class="booking-form">
                <div class="form-group">
                    <label for="name">お名前 <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">メールアドレス <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">電話番号</label>
                    <input type="tel" id="phone" name="phone">
                </div>

                <div class="form-group">
                    <label for="company">会社名・組織名</label>
                    <input type="text" id="company" name="company">
                </div>

                <div class="form-group">
                    <label for="session-topic">セッションで相談したい内容 <span class="required">*</span></label>
                    <select id="session-topic" name="session-topic" required>
                        <option value="">選択してください</option>
                        <option value="離職率低減">離職率低減・メンバー定着</option>
                        <option value="生産性向上">チーム生産性向上・業務効率化</option>
                        <option value="マネジメント">マネジメント力・リーダーシップ強化</option>
                        <option value="1on1">1on1の質向上</option>
                        <option value="心理的安全性">心理的安全性の向上</option>
                        <option value="コミュニケーション">チーム内コミュニケーション改善</option>
                        <option value="目標設定">目標設定・評価制度</option>
                        <option value="その他">その他</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">具体的な課題やメッセージ</label>
                    <textarea id="message" name="message" rows="5" placeholder="現在の課題や期待することを自由にお書きください"></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-large">予約を確定する</button>
            </form>
        </div>
    </div>
</section>

<?php wp_footer(); ?>
</body>
</html>
