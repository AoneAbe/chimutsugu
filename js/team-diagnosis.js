// ========================================
// 組織・チーム課題診断 - JavaScript
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    
    let diagnosisScores = {
        a: 0,
        b: 0,
        c: 0
    };
    
    let diagnosisData = {};

    // 診断ボタンのクリックイベント
    document.getElementById('calculate-diagnosis').addEventListener('click', function() {
        
        // バリデーション：全ての質問に回答しているかチェック
        const form = document.getElementById('team-diagnosis-form');
        const questions = ['q1', 'q2', 'q3', 'q4', 'q5', 'q6', 'q7', 'q8', 'q9', 'q10'];
        let allAnswered = true;
        let firstUnanswered = null;
        
        questions.forEach(function(q) {
            const answered = form.querySelector(`input[name="${q}"]:checked`);
            if (!answered) {
                allAnswered = false;
                if (!firstUnanswered) {
                    firstUnanswered = form.querySelector(`input[name="${q}"]`);
                }
            }
        });
        
        if (!allAnswered) {
            alert('すべての質問に回答してください');
            if (firstUnanswered) {
                firstUnanswered.closest('.question-card').scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
            return;
        }
        
        // スコア計算
        diagnosisScores = { a: 0, b: 0, c: 0 };
        diagnosisData = {};
        
        questions.forEach(function(q) {
            const selected = form.querySelector(`input[name="${q}"]:checked`);
            if (selected) {
                const scores = JSON.parse(selected.value);
                diagnosisScores.a += scores.a;
                diagnosisScores.b += scores.b;
                diagnosisScores.c += scores.c;
                
                // 回答データを保存
                diagnosisData[q] = {
                    answer: selected.parentElement.textContent.trim(),
                    scores: scores
                };
            }
        });
        
        // 結果表示
        displayResults();
        
        // 結果セクションにスクロール
        document.getElementById('diagnosis-result-section').style.display = 'block';
        document.getElementById('diagnosis-result-section').scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    });
    
    // 結果表示関数
    function displayResults() {
        // スコア表示
        const maxScore = 30; // 最大スコア（10問×3点）
        
        document.getElementById('score-a').textContent = diagnosisScores.a;
        document.getElementById('score-b').textContent = diagnosisScores.b;
        document.getElementById('score-c').textContent = diagnosisScores.c;
        
        // プログレスバーのアニメーション
        setTimeout(function() {
            document.getElementById('score-a-bar').style.width = (diagnosisScores.a / maxScore * 100) + '%';
            document.getElementById('score-b-bar').style.width = (diagnosisScores.b / maxScore * 100) + '%';
            document.getElementById('score-c-bar').style.width = (diagnosisScores.c / maxScore * 100) + '%';
        }, 100);
        
        // 推奨プランの決定
        let recommendedPlan = 'A';
        let maxScoreValue = diagnosisScores.a;
        
        if (diagnosisScores.b > maxScoreValue) {
            recommendedPlan = 'B';
            maxScoreValue = diagnosisScores.b;
        }
        if (diagnosisScores.c > maxScoreValue) {
            recommendedPlan = 'C';
            maxScoreValue = diagnosisScores.c;
        }
        
        // 推奨プラン表示
        displayRecommendedPlan(recommendedPlan);
    }
    
    // 推奨プラン表示関数
    function displayRecommendedPlan(plan) {
        const planDetails = {
            'A': {
                title: 'プランA: 離職率低減',
                badge: '離職率低減プラン',
                description: 'あなたの組織には、離職を防ぎ、メンバーの定着率を向上させるための支援が最も効果的です。心理的安全性の向上、1on1の強化、チーム内コミュニケーションの改善を通じて、働きやすい環境を構築します。',
                features: [
                    '心理的安全性の向上',
                    '1on1強化支援',
                    'チーム内コミュニケーション改善',
                    '中途採用者定着支援',
                    'メンタルヘルスケア'
                ]
            },
            'B': {
                title: 'プランB: 生産性向上',
                badge: '生産性向上プラン',
                description: 'あなたの組織には、チーム全体の生産性を最大化し、目標達成を実現するための支援が最も効果的です。明確な目標設定、効果的なタスク管理、効率的な会議運営を通じて、成果を出せるチームを作ります。',
                features: [
                    '目標設定サポート',
                    'タスク管理改善',
                    '効果的な会議運営',
                    'チーム成果の最大化',
                    '営業マインドブロック解消'
                ]
            },
            'C': {
                title: 'プランC: マネジメント力向上',
                badge: 'マネジメント力向上プラン',
                description: 'あなたの組織には、管理職のマネジメントスキルを強化し、リーダーシップを発揮できる体制を構築する支援が最も効果的です。体系的な研修と実践を通じて、部下を育てられる管理職を育成します。',
                features: [
                    'マネジメントスキル研修',
                    '個別コーチング',
                    'フィードバック力強化',
                    '1on1実践トレーニング',
                    '管理職同士のネットワーク構築'
                ]
            }
        };
        
        const details = planDetails[plan];
        
        const html = `
            <div class="plan-badge">${details.badge}</div>
            <h3>${details.title}</h3>
            <p>${details.description}</p>
            <ul>
                ${details.features.map(feature => `<li>${feature}</li>`).join('')}
            </ul>
            <a href="#contact" class="btn btn-primary btn-large">無料相談を予約する</a>
        `;
        
        document.getElementById('recommended-plan-display').innerHTML = html;
    }
    
    // 診断結果保存フォームの送信
    document.getElementById('save-diagnosis-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        // スコアと推奨プランを追加
        formData.append('plan_a_score', diagnosisScores.a);
        formData.append('plan_b_score', diagnosisScores.b);
        formData.append('plan_c_score', diagnosisScores.c);
        
        // 推奨プランを決定
        let recommendedPlan = 'A';
        let maxScore = diagnosisScores.a;
        if (diagnosisScores.b > maxScore) {
            recommendedPlan = 'B';
            maxScore = diagnosisScores.b;
        }
        if (diagnosisScores.c > maxScore) {
            recommendedPlan = 'C';
        }
        formData.append('recommended_plan', recommendedPlan);
        
        // 診断データをJSON形式で追加
        formData.append('diagnosis_data', JSON.stringify(diagnosisData));
        
        // セキュリティ用のnonce
        formData.append('action', 'save_diagnosis_result');
        formData.append('nonce', wpDiagnosisData.nonce);
        
        // AJAX送信
        fetch(wpDiagnosisData.ajaxurl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('診断結果を保存しました。詳細レポートをメールでお送りします。');
                // 無料相談ページへリダイレクト
                window.location.href = '/contact/';
            } else {
                alert('エラーが発生しました: ' + data.data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('通信エラーが発生しました');
        });
    });
    
    // スキップボタン
    document.getElementById('skip-save').addEventListener('click', function() {
        if (confirm('診断結果を保存せずに進みますか？')) {
            window.location.href = '/contact/';
        }
    });
});