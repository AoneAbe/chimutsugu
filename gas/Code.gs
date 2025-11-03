/**
 * Chimutsugu予約システム - Google Apps Script
 *
 * 機能:
 * 1. Googleカレンダーに予定を自動登録
 * 2. ユーザーと管理者にメール送信
 * 3. Googleスプレッドシートに予約情報を記録
 */

// ==========================================
// 設定セクション
// ==========================================

const CONFIG = {
  // カレンダーID (Googleカレンダーの設定から取得)
  CALENDAR_IDS: {
    'コーチA': 'chimutsugu@mntkk.biz',
    'コーチB': 'coach2@example.com',
    'コーチC': 'coach3@example.com'
  },

  // 管理者メールアドレス
  ADMIN_EMAIL: 'chimutsugu@mntkk.biz',

  // 会社情報
  COMPANY_NAME: 'Chimutsugu',
  COMPANY_PHONE: '000-0000-0000',
  COMPANY_EMAIL: 'info@chimutsugu.example.com',

  // スプレッドシートのシート名
  SHEET_NAME: '予約一覧',

  // セッション時間(分)
  SESSION_DURATION: 60
};

// ==========================================
// メイン処理: Webからのリクエストを受け取る
// ==========================================

// CORS対応: すべてのリクエストタイプに対応
function doGet(e) {
  return createJsonResponse({
    success: true,
    message: '予約システムAPIは正常に動作しています'
  });
}

function doPost(e) {
  try {
    // POSTデータを取得
    const data = JSON.parse(e.postData.contents);

    Logger.log('受信データ: ' + JSON.stringify(data));

    // バリデーション
    if (!validateData(data)) {
      return createJsonResponse({
        success: false,
        message: '必須項目が入力されていません'
      });
    }

    // 1. スプレッドシートに記録
    const rowNumber = saveToSpreadsheet(data);

    // 2. Googleカレンダーに予定を追加
    const eventId = addToCalendar(data);

    // 3. ユーザーに確認メールを送信
    sendUserConfirmationEmail(data);

    // 4. 管理者に通知メールを送信
    sendAdminNotificationEmail(data);

    return createJsonResponse({
      success: true,
      message: '予約が完了しました',
      eventId: eventId,
      rowNumber: rowNumber
    });

  } catch (error) {
    Logger.log('エラー: ' + error.toString());
    return createJsonResponse({
      success: false,
      message: 'エラーが発生しました: ' + error.toString()
    });
  }
}

// ==========================================
// バリデーション
// ==========================================

function validateData(data) {
  const required = ['name', 'email', 'datetime', 'coach', 'sessionTopic'];

  for (const field of required) {
    if (!data[field] || data[field] === '') {
      Logger.log('必須項目が不足: ' + field);
      return false;
    }
  }

  // メールアドレスの形式チェック
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(data.email)) {
    Logger.log('メールアドレスの形式が不正: ' + data.email);
    return false;
  }

  return true;
}

// ==========================================
// 1. スプレッドシートに保存
// ==========================================

function saveToSpreadsheet(data) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = ss.getSheetByName(CONFIG.SHEET_NAME);

  // シートが存在しない場合は作成
  if (!sheet) {
    sheet = ss.insertSheet(CONFIG.SHEET_NAME);

    // ヘッダー行を追加
    const headers = [
      '予約日時',
      '会社名',
      '担当者名',
      'メールアドレス',
      '電話番号',
      'コーチ',
      'セッション相談内容',
      '具体的な課題',
      '登録日時',
      'カレンダーイベントID',
      'ステータス'
    ];
    sheet.getRange(1, 1, 1, headers.length).setValues([headers]);

    // ヘッダー行のスタイル設定
    sheet.getRange(1, 1, 1, headers.length)
      .setFontWeight('bold')
      .setBackground('#4285f4')
      .setFontColor('#ffffff');

    // 列幅を自動調整
    sheet.autoResizeColumns(1, headers.length);
  }

  // データを追加
  const datetime = new Date(data.datetime);
  const now = new Date();

  const row = [
    Utilities.formatDate(datetime, 'Asia/Tokyo', 'yyyy/MM/dd HH:mm'),
    data.company || '',
    data.name,
    data.email,
    data.phone || '',
    data.coach,
    data.sessionTopic || '',
    data.message || '',
    Utilities.formatDate(now, 'Asia/Tokyo', 'yyyy/MM/dd HH:mm:ss'),
    '', // カレンダーイベントIDは後で更新
    '予約確定'
  ];

  const lastRow = sheet.getLastRow();
  sheet.getRange(lastRow + 1, 1, 1, row.length).setValues([row]);

  Logger.log('スプレッドシートに保存: 行' + (lastRow + 1));

  return lastRow + 1;
}

// ==========================================
// 2. Googleカレンダーに予定を追加
// ==========================================

function addToCalendar(data) {
  const calendarId = CONFIG.CALENDAR_IDS[data.coach];

  if (!calendarId) {
    throw new Error('指定されたコーチのカレンダーIDが見つかりません: ' + data.coach);
  }

  const calendar = CalendarApp.getCalendarById(calendarId);

  if (!calendar) {
    throw new Error('カレンダーにアクセスできません: ' + calendarId);
  }

  // 予定の開始・終了時刻
  const startTime = new Date(data.datetime);
  const endTime = new Date(startTime.getTime() + CONFIG.SESSION_DURATION * 60 * 1000);

  // 予定のタイトルと説明
  const companyPart = data.company ? `${data.company} - ` : '';
  const title = `【無料相談】${companyPart}${data.name}様`;
  const description = `
■ 会社名
${data.company || '(未記入)'}

■ ご担当者
${data.name}

■ メールアドレス
${data.email}

■ 電話番号
${data.phone || '(未記入)'}

■ セッション相談内容
${data.sessionTopic || '(未記入)'}

■ 具体的な課題・メッセージ
${data.message || '(未記入)'}

---
※ この予定は予約システムから自動で作成されました
  `.trim();

  // カレンダーイベントを作成
  const event = calendar.createEvent(title, startTime, endTime, {
    description: description,
    guests: data.email,
    sendInvites: false // 招待メールは送らない(独自のメールを送るため)
  });

  Logger.log('カレンダーに予定を追加: ' + event.getId());

  // スプレッドシートのイベントIDを更新
  updateEventIdInSheet(data, event.getId());

  return event.getId();
}

// スプレッドシートのイベントID列を更新
function updateEventIdInSheet(data, eventId) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const sheet = ss.getSheetByName(CONFIG.SHEET_NAME);
  const lastRow = sheet.getLastRow();

  // 最終行(今追加した行)のイベントID列(10列目)を更新
  sheet.getRange(lastRow, 10).setValue(eventId);
}

// ==========================================
// 3. ユーザーに確認メールを送信
// ==========================================

function sendUserConfirmationEmail(data) {
  const datetime = new Date(data.datetime);
  const dateStr = Utilities.formatDate(datetime, 'Asia/Tokyo', 'yyyy年MM月dd日(E) HH:mm');

  const subject = `【${CONFIG.COMPANY_NAME}】無料相談のご予約を承りました`;

  const body = `
${data.name} 様

この度は${CONFIG.COMPANY_NAME}の無料相談にお申し込みいただき、誠にありがとうございます。
以下の内容でご予約を承りました。

━━━━━━━━━━━━━━━━━━━━━━━━
【予約内容】
━━━━━━━━━━━━━━━━━━━━━━━━
会社名: ${data.company || '(未記入)'}
ご担当者: ${data.name}
日時: ${dateStr}〜
担当コーチ: ${data.coach}

【セッション相談内容】
${data.sessionTopic || '(未記入)'}

【具体的な課題・メッセージ】
${data.message || '(未記入)'}

━━━━━━━━━━━━━━━━━━━━━━━━

■ 当日について
オンライン会議ツール(Zoom等)で実施いたします。
会議URLは、前日までに別途メールにてお送りいたします。

■ 変更・キャンセルについて
ご都合が悪くなった場合は、お早めにご連絡ください。

ご不明な点がございましたら、お気軽にお問い合わせください。

それでは、当日お会いできることを楽しみにしております。

━━━━━━━━━━━━━━━━━━━━━━━━
${CONFIG.COMPANY_NAME} - 仕事に悩める人を、減らす。
Email: ${CONFIG.COMPANY_EMAIL}
Tel: ${CONFIG.COMPANY_PHONE}
━━━━━━━━━━━━━━━━━━━━━━━━
  `.trim();

  GmailApp.sendEmail(data.email, subject, body);

  Logger.log('ユーザーに確認メールを送信: ' + data.email);
}

// ==========================================
// 4. 管理者に通知メールを送信
// ==========================================

function sendAdminNotificationEmail(data) {
  const datetime = new Date(data.datetime);
  const dateStr = Utilities.formatDate(datetime, 'Asia/Tokyo', 'yyyy年MM月dd日(E) HH:mm');

  const subject = `【${CONFIG.COMPANY_NAME}】新規予約が入りました`;

  const body = `
新しい予約が入りました。

━━━━━━━━━━━━━━━━━━━━━━━━
【予約情報】
━━━━━━━━━━━━━━━━━━━━━━━━
会社名: ${data.company || '(未記入)'}
担当者: ${data.name}
メール: ${data.email}
電話: ${data.phone || '(未記入)'}
日時: ${dateStr}〜
コーチ: ${data.coach}

【セッション相談内容】
${data.sessionTopic || '(未記入)'}

【具体的な課題・メッセージ】
${data.message || '(未記入)'}

━━━━━━━━━━━━━━━━━━━━━━━━

※ Googleカレンダーに予定が追加されています
※ スプレッドシートにも記録されています

確認URL: ${SpreadsheetApp.getActiveSpreadsheet().getUrl()}
  `.trim();

  GmailApp.sendEmail(CONFIG.ADMIN_EMAIL, subject, body);

  Logger.log('管理者に通知メールを送信: ' + CONFIG.ADMIN_EMAIL);
}

// ==========================================
// レスポンス作成（JSONP対応でCORS回避）
// ==========================================

function createJsonResponse(data) {
  const callback = 'callback'; // JSONPのコールバック関数名
  const json = JSON.stringify(data);

  return ContentService
    .createTextOutput(json)
    .setMimeType(ContentService.MimeType.JSON);
}

// ==========================================
// テスト用関数
// ==========================================

function testBooking() {
  Logger.log('=== 予約システムのテストを開始します ===');

  const testData = {
    name: 'テスト太郎',
    email: 'chimutsugu@mntkk.biz', // 実際に受信できるメールアドレスに変更してください
    phone: '090-1234-5678',
    company: 'テスト株式会社',
    datetime: new Date(2025, 10, 25, 14, 0).toISOString(), // 2025年11月25日 14:00
    coach: '阿部コーチ',
    sessionTopic: '離職率低減',
    message: 'チームの離職率が高くて困っています。'
  };

  Logger.log('テストデータ: ' + JSON.stringify(testData, null, 2));

  try {
    // 1. バリデーションテスト
    Logger.log('1. バリデーションチェック...');
    if (!validateData(testData)) {
      Logger.log('❌ バリデーション失敗');
      return;
    }
    Logger.log('✅ バリデーション成功');

    // 2. スプレッドシート保存テスト
    Logger.log('2. スプレッドシートに保存...');
    const rowNumber = saveToSpreadsheet(testData);
    Logger.log('✅ スプレッドシート保存成功: 行' + rowNumber);

    // 3. カレンダー追加テスト
    Logger.log('3. Googleカレンダーに予定を追加...');
    const eventId = addToCalendar(testData);
    Logger.log('✅ カレンダー追加成功: ' + eventId);

    // 4. ユーザーメール送信テスト
    Logger.log('4. ユーザーに確認メールを送信...');
    sendUserConfirmationEmail(testData);
    Logger.log('✅ ユーザーメール送信成功');

    // 5. 管理者メール送信テスト
    Logger.log('5. 管理者に通知メールを送信...');
    sendAdminNotificationEmail(testData);
    Logger.log('✅ 管理者メール送信成功');

    Logger.log('');
    Logger.log('=== ✅ 全てのテストが成功しました! ===');
    Logger.log('スプレッドシートとGoogleカレンダーを確認してください。');

  } catch (error) {
    Logger.log('❌ エラーが発生しました: ' + error.toString());
    Logger.log('エラー詳細: ' + error.stack);
  }
}

// Webからのリクエストをシミュレートしてテスト
function testDoPost() {
  Logger.log('=== doPost関数のテストを開始します ===');

  const testData = {
    name: 'テスト花子',
    email: 'chimutsugu@mntkk.biz',
    phone: '080-9876-5432',
    company: 'サンプル企業',
    datetime: new Date(2025, 10, 26, 15, 0).toISOString(),
    coach: '阿部コーチ',
    sessionTopic: '生産性向上',
    message: '生産性を向上させたいです。'
  };

  // POSTリクエストをシミュレート
  const e = {
    postData: {
      contents: JSON.stringify(testData)
    }
  };

  try {
    const result = doPost(e);
    const response = JSON.parse(result.getContent());

    Logger.log('レスポンス: ' + JSON.stringify(response, null, 2));

    if (response.success) {
      Logger.log('✅ doPost関数のテスト成功!');
    } else {
      Logger.log('❌ doPost関数のテスト失敗: ' + response.message);
    }

  } catch (error) {
    Logger.log('❌ エラーが発生しました: ' + error.toString());
  }
}
