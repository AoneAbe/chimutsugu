/**
 * Google Calendar連携 予約カレンダー
 */

class CalendarBooking {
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
        for (let day = 1; day <= daysInMonth; day++) {
            const dayCell = document.createElement('div');
            dayCell.className = 'calendar-day';
            dayCell.textContent = day;

            const cellDate = new Date(year, month, day);

            // 過去の日付は無効化
            if (cellDate < today.setHours(0, 0, 0, 0)) {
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
            <p>コーチ: ${this.selectedCoach}</p>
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

        // コーチ選択
        const coachSelect = document.getElementById('coach-select');
        if (coachSelect) {
            coachSelect.addEventListener('change', (e) => {
                this.selectedCoach = e.target.value;
                if (this.selectedDate) {
                    this.loadAvailableSlots(this.selectedDate);
                }
            });
        }

        // 予約フォーム送信
        document.getElementById('calendar-booking-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitBooking();
        });
    }

    // 予約送信
    async submitBooking() {
        const formData = new FormData(document.getElementById('calendar-booking-form'));

        const bookingData = {
            name: formData.get('name'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            company: formData.get('company'),
            message: formData.get('message'),
            datetime: this.selectedTime.toISOString(),
            coach: this.selectedCoach
        };

        try {
            // Google Apps ScriptのWeb AppエンドポイントにPOST送信
            // 注意: GAS_ENDPOINT_URLは設定ファイルで定義する必要があります
            const gasEndpoint = CALENDAR_CONFIG.gasEndpointUrl;

            if (!gasEndpoint) {
                throw new Error('GASエンドポイントURLが設定されていません');
            }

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
        alert(message); // 実際にはもっと良いUIで表示
    }

    // 成功表示
    showSuccess(message) {
        alert(message);
    }

    // フォームリセット
    resetForm() {
        document.getElementById('calendar-booking-form').reset();
        document.getElementById('booking-form-section').style.display = 'none';
        this.selectedDate = null;
        this.selectedTime = null;
    }
}

// 初期化
document.addEventListener('DOMContentLoaded', function() {
    // モーダル開閉
    const modal = document.getElementById('booking-modal');
    const openButtons = document.querySelectorAll('.open-booking-calendar');
    const closeButton = document.querySelector('.close-modal');

    openButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            modal.style.display = 'flex';

            // カレンダー初期化（初回のみ）
            if (!window.calendarBooking) {
                window.calendarBooking = new CalendarBooking({
                    apiKey: CALENDAR_CONFIG.apiKey,
                    calendarIds: CALENDAR_CONFIG.calendarIds,
                    defaultCoach: CALENDAR_CONFIG.defaultCoach,
                });
            }
        });
    });

    if (closeButton) {
        closeButton.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    // モーダル外クリックで閉じる
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
