/**
 * コーチ予約ページ - スライダーとカレンダー統合
 */

// コーチスライダー
class CoachSlider {
    constructor() {
        this.currentIndex = 0;
        this.wrapper = document.querySelector('.coaches-slider-wrapper');
        this.cards = document.querySelectorAll('.coach-card');
        this.dotsContainer = document.querySelector('.slider-dots');

        if (!this.wrapper || this.cards.length === 0) return;

        this.init();
    }

    init() {
        this.createDots();
        this.attachEvents();
        this.updateSlider();
    }

    createDots() {
        this.cards.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'slider-dot';
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => this.goToSlide(index));
            this.dotsContainer.appendChild(dot);
        });
    }

    attachEvents() {
        // タッチ/スワイプ対応
        let startX = 0;
        let isDragging = false;

        this.wrapper.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            isDragging = true;
        });

        this.wrapper.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            e.preventDefault();
        });

        this.wrapper.addEventListener('touchend', (e) => {
            if (!isDragging) return;
            const endX = e.changedTouches[0].clientX;
            const diff = startX - endX;

            if (Math.abs(diff) > 50) {
                if (diff > 0 && this.currentIndex < this.cards.length - 1) {
                    this.next();
                } else if (diff < 0 && this.currentIndex > 0) {
                    this.prev();
                }
            }
            isDragging = false;
        });

        // マウスドラッグ対応
        this.wrapper.addEventListener('mousedown', (e) => {
            startX = e.clientX;
            isDragging = true;
            this.wrapper.style.cursor = 'grabbing';
        });

        this.wrapper.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            e.preventDefault();
        });

        this.wrapper.addEventListener('mouseup', (e) => {
            if (!isDragging) return;
            const endX = e.clientX;
            const diff = startX - endX;

            if (Math.abs(diff) > 50) {
                if (diff > 0 && this.currentIndex < this.cards.length - 1) {
                    this.next();
                } else if (diff < 0 && this.currentIndex > 0) {
                    this.prev();
                }
            }
            isDragging = false;
            this.wrapper.style.cursor = 'grab';
        });

        this.wrapper.addEventListener('mouseleave', () => {
            isDragging = false;
            this.wrapper.style.cursor = 'grab';
        });

        // キーボード対応
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') this.prev();
            if (e.key === 'ArrowRight') this.next();
        });
    }

    goToSlide(index) {
        this.currentIndex = index;
        this.updateSlider();
    }

    next() {
        if (this.currentIndex < this.cards.length - 1) {
            this.currentIndex++;
            this.updateSlider();
        }
    }

    prev() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.updateSlider();
        }
    }

    updateSlider() {
        const offset = -this.currentIndex * 100;
        this.wrapper.style.transform = `translateX(${offset}%)`;

        // ドットの更新
        const dots = this.dotsContainer.querySelectorAll('.slider-dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === this.currentIndex);
        });
    }
}

// カレンダー予約システム（モーダルなし版）
class CalendarBookingPage {
    constructor(config) {
        this.apiKey = config.apiKey;
        this.calendarIds = config.calendarIds;
        this.currentDate = new Date();
        this.selectedDate = null;
        this.selectedTime = null;
        this.selectedCoach = config.defaultCoach || Object.keys(config.calendarIds)[0];
        this.events = [];

        this.init();
    }

    async init() {
        await this.loadGoogleAPI();
        this.renderCalendar();
        this.attachEventListeners();
    }

    // Google API読み込み
    loadGoogleAPI() {
        return new Promise((resolve, reject) => {
            if (window.gapi) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = 'https://apis.google.com/js/api.js';
            script.onload = () => {
                gapi.load('client', async () => {
                    await gapi.client.init({
                        apiKey: this.apiKey,
                        discoveryDocs: ['https://www.googleapis.com/discovery/v1/apis/calendar/v3/rest'],
                    });
                    resolve();
                });
            };
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    // カレンダー描画
    renderCalendar() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();

        // カレンダーヘッダー
        document.getElementById('calendar-month-year').textContent =
            `${year}年${month + 1}月`;

        // カレンダーグリッド
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const calendarGrid = document.getElementById('calendar-grid');

        calendarGrid.innerHTML = '';

        // 曜日ヘッダー
        const weekdays = ['日', '月', '火', '水', '木', '金', '土'];
        weekdays.forEach(day => {
            const dayHeader = document.createElement('div');
            dayHeader.className = 'calendar-weekday';
            dayHeader.textContent = day;
            calendarGrid.appendChild(dayHeader);
        });

        // 空白セル
        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'calendar-day empty';
            calendarGrid.appendChild(emptyCell);
        }

        // 日付セル
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        for (let day = 1; day <= daysInMonth; day++) {
            const dayCell = document.createElement('div');
            dayCell.className = 'calendar-day';
            dayCell.textContent = day;

            const cellDate = new Date(year, month, day);
            cellDate.setHours(0, 0, 0, 0);

            // 過去の日付は無効化
            if (cellDate < today) {
                dayCell.classList.add('disabled');
            } else {
                dayCell.addEventListener('click', () => this.selectDate(cellDate));
            }

            calendarGrid.appendChild(dayCell);
        }
    }

    // 日付選択
    async selectDate(date) {
        this.selectedDate = date;

        // 選択状態のスタイル更新
        document.querySelectorAll('.calendar-day').forEach(el => {
            el.classList.remove('selected');
        });
        event.target.classList.add('selected');

        // 空き時間を取得して表示
        await this.loadAvailableSlots(date);
    }

    // 空き時間取得
    async loadAvailableSlots(date) {
        const calendarId = this.calendarIds[this.selectedCoach];

        if (!calendarId) {
            console.error('カレンダーIDが見つかりません:', this.selectedCoach);
            this.showError('カレンダー情報の取得に失敗しました。');
            return;
        }

        // その日の開始・終了時刻
        const timeMin = new Date(date);
        timeMin.setHours(9, 0, 0, 0);

        const timeMax = new Date(date);
        timeMax.setHours(18, 0, 0, 0);

        try {
            const response = await gapi.client.calendar.events.list({
                calendarId: calendarId,
                timeMin: timeMin.toISOString(),
                timeMax: timeMax.toISOString(),
                singleEvents: true,
                orderBy: 'startTime',
            });

            const events = response.result.items || [];
            this.renderTimeSlots(date, events);

        } catch (error) {
            console.error('カレンダーイベント取得エラー:', error);
            this.showError('予定の取得に失敗しました。');
        }
    }

    // 時間スロット描画
    renderTimeSlots(date, events) {
        const slotsContainer = document.getElementById('time-slots');
        slotsContainer.innerHTML = '<h4>空き時間を選択</h4>';

        // 9:00〜18:00の1時間スロット
        const slots = [];
        for (let hour = 9; hour < 18; hour++) {
            const slotStart = new Date(date);
            slotStart.setHours(hour, 0, 0, 0);

            const slotEnd = new Date(date);
            slotEnd.setHours(hour + 1, 0, 0, 0);

            // 既存イベントと重複チェック
            const isAvailable = !events.some(event => {
                const eventStart = new Date(event.start.dateTime || event.start.date);
                const eventEnd = new Date(event.end.dateTime || event.end.date);
                return slotStart < eventEnd && slotEnd > eventStart;
            });

            slots.push({
                time: `${hour}:00`,
                available: isAvailable,
                datetime: slotStart
            });
        }

        // スロット表示
        const slotsGrid = document.createElement('div');
        slotsGrid.className = 'time-slots-grid';

        slots.forEach(slot => {
            const slotButton = document.createElement('button');
            slotButton.className = 'time-slot-btn';
            slotButton.textContent = slot.time;

            if (slot.available) {
                slotButton.addEventListener('click', () => this.selectTimeSlot(slot));
            } else {
                slotButton.disabled = true;
                slotButton.classList.add('unavailable');
            }

            slotsGrid.appendChild(slotButton);
        });

        slotsContainer.appendChild(slotsGrid);
    }

    // 時間スロット選択
    selectTimeSlot(slot) {
        this.selectedTime = slot.datetime;

        // 選択状態更新
        document.querySelectorAll('.time-slot-btn').forEach(btn => {
            btn.classList.remove('selected');
        });
        event.target.classList.add('selected');

        // 予約フォームを表示
        this.showBookingForm();
    }

    // 予約フォーム表示
    showBookingForm() {
        const formSection = document.getElementById('booking-form-section');
        formSection.style.display = 'block';
        formSection.scrollIntoView({ behavior: 'smooth' });

        // 選択内容を表示
        const selectedInfo = document.getElementById('selected-booking-info');
        const dateStr = this.selectedDate.toLocaleDateString('ja-JP');
        const timeStr = this.selectedTime.toLocaleTimeString('ja-JP', {
            hour: '2-digit',
            minute: '2-digit'
        });

        selectedInfo.innerHTML = `
            <p><strong>予約内容:</strong></p>
            <p>日時: ${dateStr} ${timeStr}〜</p>
        `;
    }

    // イベントリスナー設定
    attachEventListeners() {
        // 月移動ボタン
        document.getElementById('prev-month').addEventListener('click', () => {
            this.currentDate.setMonth(this.currentDate.getMonth() - 1);
            this.renderCalendar();
        });

        document.getElementById('next-month').addEventListener('click', () => {
            this.currentDate.setMonth(this.currentDate.getMonth() + 1);
            this.renderCalendar();
        });

        // 予約フォーム送信
        document.getElementById('booking-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitBooking();
        });
    }

    // 予約送信
    async submitBooking() {
        const formData = new FormData(document.getElementById('booking-form'));

        const bookingData = {
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            company: formData.get('company'),
            sessionTopic: formData.get('session-topic'),
            message: formData.get('message'),
            datetime: this.selectedTime.toISOString(),
            coach: this.selectedCoach
        };

        try {
            // Google Apps ScriptのWeb AppエンドポイントにPOST送信
            const gasEndpoint = CALENDAR_CONFIG.gasEndpointUrl;

            if (!gasEndpoint || gasEndpoint === 'YOUR_GAS_WEB_APP_URL_HERE') {
                throw new Error('GASエンドポイントURLが設定されていません');
            }

            console.log('送信データ:', bookingData);
            console.log('GASエンドポイント:', gasEndpoint);

            const response = await fetch(gasEndpoint, {
                method: 'POST',
                mode: 'cors',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(bookingData)
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess('予約が完了しました!\n確認メールをお送りしました。\nGoogleカレンダーに予定が追加されています。');
                this.resetForm();
            } else {
                this.showError('予約に失敗しました: ' + (result.message || '不明なエラー'));
            }

        } catch (error) {
            console.error('予約送信エラー:', error);
            this.showError('予約に失敗しました。もう一度お試しください。\nエラー: ' + error.message);
        }
    }

    // エラー表示
    showError(message) {
        alert(message);
    }

    // 成功表示
    showSuccess(message) {
        alert(message);
    }

    // フォームリセット
    resetForm() {
        document.getElementById('booking-form').reset();
        document.getElementById('booking-form-section').style.display = 'none';
        this.selectedDate = null;
        this.selectedTime = null;

        // カレンダーの選択状態をリセット
        document.querySelectorAll('.calendar-day').forEach(el => {
            el.classList.remove('selected');
        });

        // 時間スロットをリセット
        document.getElementById('time-slots').innerHTML =
            '<p class="time-slots-placeholder">日付を選択してください</p>';
    }
}

// 初期化
document.addEventListener('DOMContentLoaded', function() {
    // スライダー初期化
    new CoachSlider();

    // カレンダー初期化
    if (typeof CALENDAR_CONFIG !== 'undefined') {
        window.calendarBooking = new CalendarBookingPage({
            apiKey: CALENDAR_CONFIG.apiKey,
            calendarIds: CALENDAR_CONFIG.calendarIds,
            defaultCoach: CALENDAR_CONFIG.defaultCoach,
        });
    } else {
        console.error('CALENDAR_CONFIGが定義されていません');
    }
});
