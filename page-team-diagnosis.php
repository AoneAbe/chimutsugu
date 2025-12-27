<?php
/**
 * Template Name: 組織・チーム課題診断
 * Description: 10問の診断で最適なコーチングプランを提案
 */

get_header();
?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/team-diagnosis.css">

<div class="diagnosis-wrapper">
    <!-- ヘッダーセクション -->
    <section class="diagnosis-header">
        <div class="container">
            <h1 class="diagnosis-title">組織・チーム課題診断</h1>
            <p class="diagnosis-subtitle">
                10問の質問で、あなたの組織に最適なコーチングプランを診断します<br>
                所要時間：約3分
            </p>
        </div>
    </section>

    <!-- 診断フォームセクション -->
    <section class="diagnosis-form-section">
        <div class="container">
            <form id="team-diagnosis-form">
                
                <!-- 質問1 -->
                <div class="question-card">
                    <h3 class="question-title">Q1. 現在、組織で最も懸念している課題は何ですか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q1" value='{"a":3,"b":1,"c":1}' required>
                            <span>離職率が高い、または採用してもすぐに辞めてしまう</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q1" value='{"a":0,"b":3,"c":1}'>
                            <span>チーム全体の生産性が低く、目標達成が難しい</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q1" value='{"a":1,"b":1,"c":3}'>
                            <span>管理職のマネジメント能力にばらつきがある</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q1" value='{"a":0,"b":0,"c":0}'>
                            <span>特に大きな課題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問2 -->
                <div class="question-card">
                    <h3 class="question-title">Q2. 社内のコミュニケーションについて、当てはまるものは？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q2" value='{"a":2,"b":0,"c":3}' required>
                            <span>1on1を実施しているが、形骸化している</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q2" value='{"a":3,"b":1,"c":1}'>
                            <span>部下が本音を話してくれない、心理的安全性が低い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q2" value='{"a":0,"b":3,"c":1}'>
                            <span>会議が多いが、意思決定や成果につながっていない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q2" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問3 -->
                <div class="question-card">
                    <h3 class="question-title">Q3. 中途採用者の定着について、どのような状況ですか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q3" value='{"a":3,"b":0,"c":1}' required>
                            <span>入社3ヶ月以内に辞めることが多い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q3" value='{"a":2,"b":2,"c":1}'>
                            <span>なじむのに時間がかかり、即戦力化が遅い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q3" value='{"a":2,"b":1,"c":2}'>
                            <span>組織文化の理解や暗黙のルールの伝達が難しい</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q3" value='{"a":0,"b":0,"c":0}'>
                            <span>中途採用はしていない、または問題ない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問4 -->
                <div class="question-card">
                    <h3 class="question-title">Q4. メンタルヘルスやストレスについて、組織の状況は？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q4" value='{"a":3,"b":1,"c":0}' required>
                            <span>ストレスチェックで高ストレス者が多い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q4" value='{"a":3,"b":1,"c":0}'>
                            <span>休職者や欠勤が目立つようになってきた</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q4" value='{"a":2,"b":0,"c":3}'>
                            <span>管理職自身がストレスや孤立感を抱えている</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q4" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問5 -->
                <div class="question-card">
                    <h3 class="question-title">Q5. 営業やパフォーマンスについて、課題を感じていますか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q5" value='{"a":1,"b":3,"c":1}' required>
                            <span>営業がマインドブロックを抱えて数字が伸びない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q5" value='{"a":0,"b":3,"c":2}'>
                            <span>目標設定が曖昧で、何を目指せば良いか分からない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q5" value='{"a":1,"b":3,"c":1}'>
                            <span>個人の成果は出ているが、チームとしての成果が出ない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q5" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問6 -->
                <div class="question-card">
                    <h3 class="question-title">Q6. 管理職のスキルや育成について、どう感じていますか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q6" value='{"a":1,"b":1,"c":3}' required>
                            <span>管理職がフィードバックや部下育成に悩んでいる</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q6" value='{"a":0,"b":1,"c":3}'>
                            <span>マネジメントを体系的に学んだことがなく、自己流</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q6" value='{"a":2,"b":0,"c":3}'>
                            <span>管理職同士のつながりがなく、孤立している</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q6" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問7 -->
                <div class="question-card">
                    <h3 class="question-title">Q7. チームの目標達成や成果について、現状は？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q7" value='{"a":0,"b":3,"c":1}' required>
                            <span>目標を立てても達成できないことが多い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q7" value='{"a":1,"b":2,"c":2}'>
                            <span>部下が主体的に動かず、指示待ちになっている</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q7" value='{"a":1,"b":3,"c":1}'>
                            <span>成果が個人に依存し、チーム全体で成果を出せない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q7" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問8 -->
                <div class="question-card">
                    <h3 class="question-title">Q8. 組織の人間関係やチームワークについて、どうですか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q8" value='{"a":1,"b":2,"c":2}' required>
                            <span>部署間の連携がうまくいかない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q8" value='{"a":3,"b":1,"c":1}'>
                            <span>チーム内の人間関係がギスギスしている</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q8" value='{"a":2,"b":1,"c":2}'>
                            <span>若手とベテランの間に溝がある</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q8" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問9 -->
                <div class="question-card">
                    <h3 class="question-title">Q9. 部下の成長や育成について、課題はありますか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q9" value='{"a":2,"b":1,"c":2}' required>
                            <span>部下が成長実感を持てていない</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q9" value='{"a":1,"b":2,"c":2}'>
                            <span>育成の時間が取れず、OJTも不十分</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q9" value='{"a":2,"b":1,"c":2}'>
                            <span>部下のキャリアビジョンが見えず、モチベーションが低い</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q9" value='{"a":0,"b":0,"c":0}'>
                            <span>特に問題は感じていない</span>
                        </label>
                    </div>
                </div>

                <!-- 質問10 -->
                <div class="question-card">
                    <h3 class="question-title">Q10. 今後、組織として最も力を入れたいことは何ですか？</h3>
                    <div class="options-group">
                        <label class="option-label">
                            <input type="radio" name="q10" value='{"a":3,"b":0,"c":0}' required>
                            <span>離職を防ぎ、定着率を上げたい</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q10" value='{"a":0,"b":3,"c":0}'>
                            <span>チーム全体の生産性を向上させたい</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q10" value='{"a":0,"b":0,"c":3}'>
                            <span>管理職の育成とマネジメント力を強化したい</span>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q10" value='{"a":0,"b":0,"c":0}'>
                            <span>まだ具体的には決まっていない</span>
                        </label>
                    </div>
                </div>

                <!-- 診断ボタン -->
                <div class="diagnosis-button-wrapper">
                    <button type="button" id="calculate-diagnosis" class="btn btn-primary btn-large">
                        診断結果を見る
                    </button>
                </div>

            </form>
        </div>
    </section>

    <!-- 診断結果セクション（初期は非表示） -->
    <section id="diagnosis-result-section" class="diagnosis-result-section" style="display: none;">
        <div class="container">
            <h2 class="result-title">診断結果</h2>
            
            <!-- スコア表示 -->
            <div class="score-display">
                <div class="score-card">
                    <h4>プランA: 離職率低減</h4>
                    <div class="score-bar">
                        <div class="score-fill" id="score-a-bar"></div>
                    </div>
                    <p class="score-number"><span id="score-a">0</span>点</p>
                </div>
                
                <div class="score-card">
                    <h4>プランB: 生産性向上</h4>
                    <div class="score-bar">
                        <div class="score-fill" id="score-b-bar"></div>
                    </div>
                    <p class="score-number"><span id="score-b">0</span>点</p>
                </div>
                
                <div class="score-card">
                    <h4>プランC: マネジメント力向上</h4>
                    <div class="score-bar">
                        <div class="score-fill" id="score-c-bar"></div>
                    </div>
                    <p class="score-number"><span id="score-c">0</span>点</p>
                </div>
            </div>

            <!-- 推奨プラン表示 -->
            <div id="recommended-plan-display" class="recommended-plan">
                <!-- JavaScriptで動的に生成 -->
            </div>

            <!-- 会社情報入力フォーム -->
            <div class="company-info-form">
                <h3>診断結果を保存して、詳細レポートを受け取る（任意）</h3>
                <p class="form-note">ご入力いただいた情報は、より詳細な診断結果のご提供と無料相談のご案内に使用させていただきます。</p>
                
                <form id="save-diagnosis-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">会社名 <span class="required">*</span></label>
                            <input type="text" name="company_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">ご担当者名 <span class="required">*</span></label>
                            <input type="text" name="respondent_name" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">メールアドレス <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">電話番号</label>
                            <input type="tel" name="phone" class="form-input">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">従業員数</label>
                            <select name="employee_count" class="form-select">
                                <option value="">選択してください</option>
                                <option value="1-10">1〜10名</option>
                                <option value="11-30">11〜30名</option>
                                <option value="31-50">31〜50名</option>
                                <option value="51-100">51〜100名</option>
                                <option value="101-300">101〜300名</option>
                                <option value="301+">301名以上</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">業種</label>
                            <input type="text" name="industry" class="form-input" placeholder="例：IT・ソフトウェア">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">診断結果を保存して詳細レポートを受け取る</button>
                        <button type="button" id="skip-save" class="btn btn-outline">スキップして無料相談へ進む</button>
                    </div>
                </form>
            </div>

        </div>
    </section>
</div>

<script src="<?php echo get_template_directory_uri(); ?>/js/team-diagnosis.js"></script>

<?php get_footer(); ?>