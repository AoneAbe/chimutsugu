<?php
/**
 * Google Calendar API設定ファイル
 *
 * 使い方:
 * 1. Google Cloud Consoleでプロジェクトを作成
 * 2. Google Calendar APIを有効化
 * 3. APIキーを作成（または認証情報を設定）
 * 4. 以下の定数に値を設定
 */

// Google Calendar API キー
// Google Cloud Console > 認証情報 > APIキー で取得
define('GOOGLE_CALENDAR_API_KEY', 'YOUR_API_KEY_HERE');

// カレンダーID（通常はGmailアドレス）
// 複数のコーチがいる場合は配列で定義
define('GOOGLE_CALENDAR_IDS', [
    'coach1' => 'coach1@example.com',
    'coach2' => 'coach2@example.com',
    'coach3' => 'coach3@example.com',
]);

// デフォルトのカレンダーID
define('DEFAULT_CALENDAR_ID', 'coach1@example.com');

// タイムゾーン
define('CALENDAR_TIMEZONE', 'Asia/Tokyo');

// 予約可能な時間スロット（分単位）
define('BOOKING_SLOT_DURATION', 60); // 60分セッション

// 予約可能な日数（今日から何日先まで）
define('BOOKING_DAYS_AHEAD', 30);

// 営業時間設定
define('BUSINESS_HOURS', [
    'start' => '09:00',
    'end' => '18:00',
]);

// 営業日（0=日曜, 1=月曜, ..., 6=土曜）
define('BUSINESS_DAYS', [1, 2, 3, 4, 5]); // 月〜金
