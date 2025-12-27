<?php
/**
 * Template Name: 出生ベアアンケートフォーム
 * Description: 赤ちゃんのテディベア制作用アンケートフォーム
 */

wp_head();
?>

<div class="birth-bear-form-container">
    <div class="form-wrapper">

        <!-- Step 1: 受注番号認証 -->
        <div id="step-auth" class="step-section active">
            <h1 class="form-title">出生ベア お仕立てデータ入力フォーム</h1>

            <div class="auth-info-box">
                <p>楽天市場でご注文された際の受注番号をご入力ください</p>
                <small>※受注番号は「206391」から始まる番号です（例：206391-12345678-0123456789）</small>
                <small>※楽天からの注文確認メールに記載されている受注番号をコピー&ペーストしてください</small>
            </div>

            <form id="auth-form" class="auth-form">
                <div class="form-group-auth">
                    <label for="serial_no" class="auth-label">楽天受注番号（必須）</label>
                    <input
                        type="text"
                        id="serial_no"
                        name="serial_no"
                        placeholder="206391-12345678-0123456789"
                        autocomplete="off"
                        class="serial-input"
                        required
                    >
                    <small class="input-hint">※206391から始まる受注番号をコピー&ペーストしてください</small>
                </div>
                <button type="submit" class="btn-auth-submit">次へ進む</button>
            </form>

            <div id="auth-error" class="error-message" style="display:none;"></div>
        </div>

        <!-- Step 2: ベア詳細入力フォーム（初期は非表示） -->
        <div id="step-form" class="step-section" style="display:none;">
            <h1 class="form-title">出生ベア お仕立てデータ入力フォーム</h1>

            <p class="form-notice">
                ※刺繍不要のデータがございましたら「刺繍不要」とご記入ください。
            </p>

            <form class="birth-bear-form" id="bear-detail-form">

                <!-- フォームコンテナ（複数追加可能） -->
                <div id="bears-container">
                    <!-- 1体目のフォーム -->
                    <div class="bear-form-item" data-bear-index="1">
                        <div class="bear-header">
                            <div class="serial-number">シリアルNo.: 5001</div>
                        </div>

                        <!-- お子様のデータ -->
                        <section class="form-section">
                            <h2 class="section-title">【お子様のデータ】</h2>

                            <div class="form-group">
                                <label class="form-label">1. お子様のお名前（フルネーム）</label>

                                <div class="input-row">
                                    <span class="input-label">■ 漢字：</span>
                                    <input type="text" name="bears[1][child_name_kanji]" class="form-input" placeholder="例：山田 太郎">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ カナ：</span>
                                    <input type="text" name="bears[1][child_name_kana]" class="form-input" placeholder="例：ヤマダ タロウ">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ ローマ字：</span>
                                    <input type="text" name="bears[1][child_name_romaji]" class="form-input" placeholder="例：Yamada Taro">
                                </div>

                                <p class="form-note">
                                    ※姓と名の間にスペースを入れて下さい。<br>
                                    ※ご苗字は保証書のみの記載となります。
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="form-label">2. 性別</label>
                                <div class="gender-options">
                                    <label class="radio-label">
                                        <input type="radio" name="bears[1][child_gender]" value="男性">
                                        <span>男性</span>
                                    </label>
                                    <label class="radio-label">
                                        <input type="radio" name="bears[1][child_gender]" value="女性">
                                        <span>女性</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">3. 生年月日</label>
                                <div class="date-inputs">
                                    <span class="input-label">■ 西暦</span>
                                    <input type="number" name="bears[1][birth_year]" class="form-input-small" placeholder="2024" min="1900" max="2100">
                                    <span>年</span>
                                    <input type="number" name="bears[1][birth_month]" class="form-input-small" placeholder="1" min="1" max="12">
                                    <span>月</span>
                                    <input type="number" name="bears[1][birth_day]" class="form-input-small" placeholder="1" min="1" max="31">
                                    <span>日</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">4. 出生時刻</label>
                                <p class="form-note">※24時間表記で入力ください。</p>
                                <div class="time-inputs">
                                    <span class="input-label">■</span>
                                    <input type="number" name="bears[1][birth_hour]" class="form-input-small" placeholder="00" min="0" max="23">
                                    <span>時</span>
                                    <input type="number" name="bears[1][birth_minute]" class="form-input-small" placeholder="00" min="0" max="59">
                                    <span>分</span>
                                </div>
                                <div class="checkbox-row">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="bears[1][time_12hour]" value="1">
                                        <span>12時間表記を希望する</span>
                                    </label>
                                    <p class="form-note-inline">こちらを選択すると上記時間を12時間表記（am/pmつき）に変更して刺繍します。</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">5. 出生時の身長と体重</label>
                                <div class="input-row">
                                    <span class="input-label">■ 身長：</span>
                                    <input type="text" name="bears[1][birth_height]" class="form-input-medium" placeholder="50.0">
                                    <span>cm</span>
                                </div>
                                <div class="input-row">
                                    <span class="input-label">■ 体重：</span>
                                    <input type="text" name="bears[1][birth_weight]" class="form-input-medium" placeholder="3000">
                                    <span>g</span>
                                </div>
                                <p class="form-note">※身長は小数点以下の記載がない場合「.0」で承ります</p>
                            </div>
                        </section>

                        <!-- ご両親のデータ -->
                        <section class="form-section">
                            <h2 class="section-title">【ご両親のデータ】</h2>
                            <p class="form-note">
                                ※お刺繍は基本「母＆父」の順になります。<br>
                                ※「父＆母」ご希望の方はお知らせください。
                            </p>

                            <div class="form-group">
                                <label class="form-label">1. お父様のお名前（名のみ）</label>

                                <div class="input-row">
                                    <span class="input-label">■ 漢字：</span>
                                    <input type="text" name="bears[1][father_name_kanji]" class="form-input" placeholder="例：太郎">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ カナ：</span>
                                    <input type="text" name="bears[1][father_name_kana]" class="form-input" placeholder="例：タロウ">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ ローマ字：</span>
                                    <input type="text" name="bears[1][father_name_romaji]" class="form-input" placeholder="例：Taro">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">2. お母様のお名前（名のみ）</label>

                                <div class="input-row">
                                    <span class="input-label">■ 漢字：</span>
                                    <input type="text" name="bears[1][mother_name_kanji]" class="form-input" placeholder="例：花子">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ カナ：</span>
                                    <input type="text" name="bears[1][mother_name_kana]" class="form-input" placeholder="例：ハナコ">
                                </div>

                                <div class="input-row">
                                    <span class="input-label">■ ローマ字：</span>
                                    <input type="text" name="bears[1][mother_name_romaji]" class="form-input" placeholder="例：Hanako">
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- 追加ボタン -->
                <div class="add-bear-section">
                    <button type="button" id="add-bear-btn" class="add-bear-button">
                        ＋ 2体目を追加
                    </button>
                    <p class="form-note" style="text-align: center; margin-top: 10px;">
                        ベアごとにリボンカラー等の仕様が異なる場合は、どのベアのお仕立てデータか分かるようにご記入下さい。
                    </p>
                </div>

                <!-- 楽天必須文言 -->
                <div class="rakuten-notice-box" style="background-color: #f9f9f9; border: 1px solid #ddd; padding: 20px; margin: 30px 0; border-radius: 5px;">
                    <p style="margin: 0 0 10px 0; line-height: 1.8; font-size: 14px;">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</p>
                    <p style="margin: 0 0 10px 0; line-height: 1.8; font-size: 14px;">■このフォームに入力された情報は、楽天グループ株式会社ではなく、当店が管理しています。</p>
                    <p style="margin: 0 0 10px 0; line-height: 1.8; font-size: 14px;">■このフォームに入力された情報に関するお問い合わせは<br>　直接当店にお願いいたします。楽天グループ株式会社では対応できません。</p>
                    <p style="margin: 0 0 10px 0; line-height: 1.8; font-size: 14px;">■このフォームで入力された情報につきましては、当店は、<br>　 出生ベア制作のためのお客様情報の収集 の目的でのみ利用します。</p>
                    <p style="margin: 0; line-height: 1.8; font-size: 14px;">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">送信する</button>
                </div>
            </form>
        </div>

        <!-- Step 3: 完了画面 -->
        <div id="step-complete" class="step-section" style="display:none;">
            <div class="complete-container">
                <div class="success-icon"></div>
                <h2 class="complete-title">送信完了</h2>
                <p class="complete-message">詳細情報を受け付けました。</p>
                <p class="complete-note">製作完了まで約3週間お待ちください。</p>
            </div>
        </div>

    </div>
</div>

<script>
(function() {
    'use strict';

    let currentSerialNo = null;
    let bearCount = 1;

    // ===== Step 1: 楽天受注番号認証 =====
    const authForm = document.getElementById('auth-form');
    const serialInput = document.getElementById('serial_no');

    // コピペ時の処理
    serialInput.addEventListener('paste', function(e) {
        setTimeout(() => {
            this.value = this.value.trim();
        }, 10);
    });

    authForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const serialNo = serialInput.value.trim();
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        // バリデーション
        if (!serialNo) {
            showError('楽天受注番号を入力してください');
            return;
        }

        // 受注番号の形式チェック（206391-日付8桁-専用番号10桁）
        const orderIdPattern = /^206391-\d{8}-\d{10}$/;
        if (!orderIdPattern.test(serialNo)) {
            showError('楽天受注番号は「206391」から始まる必要があります。注文確認メールをご確認ください。');
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
            return;
        }

        // ローディング表示
        submitBtn.textContent = '確認中...';
        submitBtn.disabled = true;

        // シミュレート: 非同期処理（実際のAPI呼び出しを模倣）
        setTimeout(() => {
            // 受注番号の形式が正しければ認証成功
            currentSerialNo = serialNo;
            switchStep('step-form');

            // フォーム機能を初期化
            initBearForm();
        }, 800); // 800ms のローディング演出
    });

    // ===== Step 2: ベアフォーム機能 =====
    function initBearForm() {
        const addBearBtn = document.getElementById('add-bear-btn');
        const bearsContainer = document.getElementById('bears-container');
        const bearForm = document.getElementById('bear-detail-form');

        // 2体目追加ボタン
        addBearBtn.addEventListener('click', function() {
            bearCount++;
            const serialNumber = 5000 + bearCount;

            // ボタンのテキストを更新
            addBearBtn.textContent = '＋ ' + (bearCount + 1) + '体目を追加';

            // 新しいフォームを作成
            const newBearForm = document.createElement('div');
            newBearForm.className = 'bear-form-item';
            newBearForm.setAttribute('data-bear-index', bearCount);

            newBearForm.innerHTML = generateBearFormHTML(bearCount, serialNumber);
            bearsContainer.appendChild(newBearForm);

            // 追加後にスムーズにスクロール
            newBearForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // フォーム送信処理
        bearForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.textContent = '送信中...';
            submitBtn.disabled = true;

            // フォームデータ収集（デモ）
            const formData = new FormData(this);
            console.log('送信データ:', Object.fromEntries(formData));
            console.log('楽天受注番号:', currentSerialNo);

            // シミュレート: 非同期送信
            setTimeout(() => {
                // 完了画面へ
                switchStep('step-complete');

                // データクリア
                currentSerialNo = null;

            }, 1000);
        });
    }

    // ベアフォームHTML生成関数
    function generateBearFormHTML(index, serialNumber) {
        return `
            <div class="bear-header">
                <div class="serial-number">シリアルNo.: ${serialNumber}</div>
                <button type="button" class="remove-bear-button" onclick="removeBear(this)">× 削除</button>
            </div>

            <section class="form-section">
                <h2 class="section-title">【お子様のデータ】</h2>

                <div class="form-group">
                    <label class="form-label">1. お子様のお名前（フルネーム）</label>
                    <div class="input-row">
                        <span class="input-label">■ 漢字：</span>
                        <input type="text" name="bears[${index}][child_name_kanji]" class="form-input" placeholder="例：山田 太郎">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ カナ：</span>
                        <input type="text" name="bears[${index}][child_name_kana]" class="form-input" placeholder="例：ヤマダ タロウ">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ ローマ字：</span>
                        <input type="text" name="bears[${index}][child_name_romaji]" class="form-input" placeholder="例：Yamada Taro">
                    </div>
                    <p class="form-note">
                        ※姓と名の間にスペースを入れて下さい。<br>
                        ※ご苗字は保証書のみの記載となります。
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">2. 性別</label>
                    <div class="gender-options">
                        <label class="radio-label">
                            <input type="radio" name="bears[${index}][child_gender]" value="男性">
                            <span>男性</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="bears[${index}][child_gender]" value="女性">
                            <span>女性</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">3. 生年月日</label>
                    <div class="date-inputs">
                        <span class="input-label">■ 西暦</span>
                        <input type="number" name="bears[${index}][birth_year]" class="form-input-small" placeholder="2024" min="1900" max="2100">
                        <span>年</span>
                        <input type="number" name="bears[${index}][birth_month]" class="form-input-small" placeholder="1" min="1" max="12">
                        <span>月</span>
                        <input type="number" name="bears[${index}][birth_day]" class="form-input-small" placeholder="1" min="1" max="31">
                        <span>日</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">4. 出生時刻</label>
                    <p class="form-note">※24時間表記で入力ください。</p>
                    <div class="time-inputs">
                        <span class="input-label">■</span>
                        <input type="number" name="bears[${index}][birth_hour]" class="form-input-small" placeholder="00" min="0" max="23">
                        <span>時</span>
                        <input type="number" name="bears[${index}][birth_minute]" class="form-input-small" placeholder="00" min="0" max="59">
                        <span>分</span>
                    </div>
                    <div class="checkbox-row">
                        <label class="checkbox-label">
                            <input type="checkbox" name="bears[${index}][time_12hour]" value="1">
                            <span>12時間表記を希望する</span>
                        </label>
                        <p class="form-note-inline">こちらを選択すると上記時間を12時間表記（am/pmつき）に変更して刺繍します。</p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">5. 出生時の身長と体重</label>
                    <div class="input-row">
                        <span class="input-label">■ 身長：</span>
                        <input type="text" name="bears[${index}][birth_height]" class="form-input-medium" placeholder="50.0">
                        <span>cm</span>
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ 体重：</span>
                        <input type="text" name="bears[${index}][birth_weight]" class="form-input-medium" placeholder="3000">
                        <span>g</span>
                    </div>
                    <p class="form-note">※身長は小数点以下の記載がない場合「.0」で承ります</p>
                </div>
            </section>

            <section class="form-section">
                <h2 class="section-title">【ご両親のデータ】</h2>
                <p class="form-note">
                    ※お刺繍は基本「母＆父」の順になります。<br>
                    ※「父＆母」ご希望の方はお知らせください。
                </p>

                <div class="form-group">
                    <label class="form-label">1. お父様のお名前（名のみ）</label>
                    <div class="input-row">
                        <span class="input-label">■ 漢字：</span>
                        <input type="text" name="bears[${index}][father_name_kanji]" class="form-input" placeholder="例：太郎">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ カナ：</span>
                        <input type="text" name="bears[${index}][father_name_kana]" class="form-input" placeholder="例：タロウ">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ ローマ字：</span>
                        <input type="text" name="bears[${index}][father_name_romaji]" class="form-input" placeholder="例：Taro">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">2. お母様のお名前（名のみ）</label>
                    <div class="input-row">
                        <span class="input-label">■ 漢字：</span>
                        <input type="text" name="bears[${index}][mother_name_kanji]" class="form-input" placeholder="例：花子">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ カナ：</span>
                        <input type="text" name="bears[${index}][mother_name_kana]" class="form-input" placeholder="例：ハナコ">
                    </div>
                    <div class="input-row">
                        <span class="input-label">■ ローマ字：</span>
                        <input type="text" name="bears[${index}][mother_name_romaji]" class="form-input" placeholder="例：Hanako">
                    </div>
                </div>
            </section>
        `;
    }

    // 削除機能（グローバルスコープ）
    window.removeBear = function(button) {
        const bearForm = button.closest('.bear-form-item');
        bearForm.remove();

        const remainingBears = document.querySelectorAll('.bear-form-item').length;
        bearCount = remainingBears;

        const addBearBtn = document.getElementById('add-bear-btn');
        if (bearCount === 1) {
            addBearBtn.textContent = '＋ 2体目を追加';
        } else {
            addBearBtn.textContent = '＋ ' + (bearCount + 1) + '体目を追加';
        }
    };

    // ===== ユーティリティ関数 =====
    function switchStep(stepId) {
        document.querySelectorAll('.step-section').forEach(el => {
            el.style.display = 'none';
        });
        document.getElementById(stepId).style.display = 'block';

        // スクロールトップ
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function showError(message) {
        const errorDiv = document.getElementById('auth-error');
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';

        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    }

})();
</script>

<?php wp_footer(); ?>
