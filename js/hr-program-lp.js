/**
 * 人事部向けプログラムLP JavaScript
 * FAQ、フォームバリデーション、スムーススクロールなど
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('[HR Program LP] JavaScript initialized');

    // ==================================================
    // FAQアコーディオン
    // ==================================================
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

    // ==================================================
    // スムーススクロール
    // ==================================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // '#' のみの場合は処理しない
            if (href === '#') {
                return;
            }

            e.preventDefault();
            const target = document.querySelector(href);

            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ==================================================
    // フォームバリデーション
    // ==================================================
    const bookingForm = document.getElementById('hr-program-booking-form');

    if (bookingForm) {
        console.log('[HR Program LP] Booking form found');

        // 送信ボタンのクリックログ
        const submitBtn = bookingForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.addEventListener('click', function(e) {
                console.log('[HR Program LP] Submit button clicked');
            });
        }

        bookingForm.addEventListener('submit', function(e) {
            console.log('[HR Program LP] Form submit event triggered');

            // 日時の入力チェック
            const date1 = document.getElementById('preferred-date-1').value;
            const time1 = document.getElementById('preferred-time-1').value;
            const date2 = document.getElementById('preferred-date-2').value;
            const time2 = document.getElementById('preferred-time-2').value;
            const date3 = document.getElementById('preferred-date-3').value;
            const time3 = document.getElementById('preferred-time-3').value;

            // 第2希望の日付のみ入力されている場合
            if (date2 && !time2) {
                e.preventDefault();
                alert('第2希望の日付を選択した場合は、時間も選択してください。');
                return false;
            }

            // 第3希望の日付のみ入力されている場合
            if (date3 && !time3) {
                e.preventDefault();
                alert('第3希望の日付を選択した場合は、時間も選択してください。');
                return false;
            }

            // 第2希望の時間のみ入力されている場合
            if (time2 && !date2) {
                e.preventDefault();
                alert('第2希望の時間を選択した場合は、日付も選択してください。');
                return false;
            }

            // 第3希望の時間のみ入力されている場合
            if (time3 && !date3) {
                e.preventDefault();
                alert('第3希望の時間を選択した場合は、日付も選択してください。');
                return false;
            }

            console.log('[HR Program LP] Validation passed, submitting form');

            // 二重送信防止
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = '送信中...';
            }

            // フォームは通常通り送信される
        });
    } else {
        console.log('[HR Program LP] Booking form not found');
    }

    // ==================================================
    // 日付入力の最小値を3日後に設定
    // ==================================================
    const dateInputs = document.querySelectorAll('input[type="date"]');
    const today = new Date();
    today.setDate(today.getDate() + 3); // 3日後
    const minDate = today.toISOString().split('T')[0];

    dateInputs.forEach(input => {
        input.setAttribute('min', minDate);
    });

    // ==================================================
    // スクロールアニメーション（オプション）
    // ==================================================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // アニメーション対象の要素
    const animateElements = document.querySelectorAll('.pain-point-card, .limitation-card, .third-party-card, .hr-benefit-card, .flow-item');
    animateElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });

    // ==================================================
    // GTMイベント送信（データレイヤーへのプッシュ）
    // ==================================================
    const gtmButtons = document.querySelectorAll('[data-gtm-event]');

    gtmButtons.forEach(button => {
        button.addEventListener('click', function() {
            const event = this.getAttribute('data-gtm-event');
            const location = this.getAttribute('data-gtm-location');
            const text = this.getAttribute('data-gtm-text');

            if (typeof window.dataLayer !== 'undefined') {
                window.dataLayer.push({
                    'event': event,
                    'event_category': 'HR Program LP Interaction',
                    'event_location': location,
                    'event_text': text
                });
                console.log('[HR Program LP] GTM event pushed:', event, location, text);
            }
        });
    });
});
