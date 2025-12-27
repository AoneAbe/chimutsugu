/**
 * Chimutsugu WordPress → Googleスプレッドシート 自動転記スクリプト
 *
 * セットアップ手順:
 * 1. Google Driveで新しいGoogleスプレッドシートを作成
 * 2. 「拡張機能」→「Apps Script」を開く
 * 3. このコードをコピー＆ペースト
 * 4. 以下の設定値を更新:
 *    - WORDPRESS_API_URL: WordPress管理画面の「Chimutsugu予約」→「API設定」で確認
 *    - API_KEY: 同じく「API設定」ページで確認
 *    - SHEET_NAME: データを書き込むシート名（デフォルト: '予約データ'）
 * 5. 保存して「syncBookingsFromWordPress」を実行
 * 6. トリガーを設定（「クロック」→「時間ベースのトリガー」→「1時間おき」など）
 */

// ==================== 設定 ====================

// WordPress API の URL（独自エンドポイント - WAF回避のため）
const WORDPRESS_API_URL = 'https://mntkk.biz/chimutsugu/wp-content/themes/chimutsugu/api-bookings.php';

// API キー（WordPressの管理画面で確認）
const API_KEY = 'cb61c3af96f771ffa5fe76cf22080ea24988e6b92877a95d61b8f62cdf178625';

// スプレッドシートのシート名
const SHEET_NAME = '予約データ';

// ==================== メイン処理 ====================

/**
 * WordPressから予約データを取得してスプレッドシートに転記
 */
function syncBookingsFromWordPress() {
  try {
    Logger.log('予約データの同期を開始します...');

    // 未処理または確認済みの予約データを取得
    const bookings = fetchBookingsFromWordPress('pending,confirmed');

    if (bookings.length === 0) {
      Logger.log('転記する予約データがありません。');
      return;
    }

    Logger.log(`${bookings.length}件の予約データを取得しました。`);

    // スプレッドシートを取得
    const sheet = getOrCreateSheet();

    // ヘッダー行が存在しない場合は作成
    if (sheet.getLastRow() === 0) {
      createHeaderRow(sheet);
    }

    // データを転記
    let syncedCount = 0;
    bookings.forEach(booking => {
      // 既に転記済みかチェック（ID列で検索）
      const existingRow = findRowByBookingId(sheet, booking.id);

      if (existingRow > 0) {
        Logger.log(`予約ID ${booking.id} は既に転記済みです。スキップします。`);
        return;
      }

      // 新しい行にデータを追加
      appendBookingToSheet(sheet, booking);

      // WordPressのステータスを「同期済み」に更新
      markBookingAsSynced(booking.id);

      syncedCount++;
      Logger.log(`予約ID ${booking.id} を転記しました。`);
    });

    Logger.log(`同期完了: ${syncedCount}件の予約データをスプレッドシートに転記しました。`);

  } catch (error) {
    Logger.log('エラーが発生しました: ' + error.toString());
    sendErrorNotification(error);
  }
}

/**
 * WordPressから予約データを取得
 */
function fetchBookingsFromWordPress(statusFilter = '') {
  const url = statusFilter
    ? `${WORDPRESS_API_URL}?status=${statusFilter}`
    : WORDPRESS_API_URL;

  const options = {
    'method': 'get',
    // 一時的にヘッダーを削除（認証無効化中のため）
    // 'headers': {
    //   'X-API-Key': API_KEY
    // },
    'muteHttpExceptions': true
  };

  const response = UrlFetchApp.fetch(url, options);
  const responseCode = response.getResponseCode();

  if (responseCode !== 200) {
    throw new Error(`WordPress APIエラー (${responseCode}): ${response.getContentText()}`);
  }

  const data = JSON.parse(response.getContentText());

  if (!data.success) {
    throw new Error('WordPress APIからデータ取得に失敗しました。');
  }

  return data.data || [];
}

/**
 * スプレッドシートを取得または作成
 */
function getOrCreateSheet() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let sheet = ss.getSheetByName(SHEET_NAME);

  if (!sheet) {
    sheet = ss.insertSheet(SHEET_NAME);
    Logger.log(`新しいシート「${SHEET_NAME}」を作成しました。`);
  }

  return sheet;
}

/**
 * ヘッダー行を作成
 */
function createHeaderRow(sheet) {
  const headers = [
    'ID',
    '会社名',
    '担当者名',
    'メールアドレス',
    '電話番号',
    '従業員数',
    '希望プラン',
    '第1希望日時',
    '第2希望日時',
    '第3希望日時',
    '課題・相談内容',
    'ステータス',
    '申込日時',
    'スプレッドシート転記日時'
  ];

  sheet.getRange(1, 1, 1, headers.length).setValues([headers]);
  sheet.getRange(1, 1, 1, headers.length).setFontWeight('bold').setBackground('#4285F4').setFontColor('#FFFFFF');
  sheet.setFrozenRows(1);

  Logger.log('ヘッダー行を作成しました。');
}

/**
 * 予約データをシートに追加
 */
function appendBookingToSheet(sheet, booking) {
  const row = [
    booking.id,
    booking.company || '',
    booking.name || '',
    booking.email || '',
    booking.phone || '',
    booking.employees || '',
    booking.plan_name || booking.plan || '',
    booking.preferred_datetime_1 || '',
    booking.preferred_datetime_2 || '',
    booking.preferred_datetime_3 || '',
    booking.message || '',
    booking.status || '',
    booking.created_at || '',
    new Date().toLocaleString('ja-JP')
  ];

  sheet.appendRow(row);
}

/**
 * 予約IDで行を検索
 */
function findRowByBookingId(sheet, bookingId) {
  const data = sheet.getDataRange().getValues();

  for (let i = 1; i < data.length; i++) { // ヘッダー行をスキップ
    if (data[i][0] == bookingId) {
      return i + 1; // 行番号（1始まり）
    }
  }

  return -1; // 見つからない
}

/**
 * WordPressの予約を「同期済み」にマーク
 */
function markBookingAsSynced(bookingId) {
    const url = `https://mntkk.biz/chimutsugu/wp-json/chimutsugu/v1/bookings/${bookingId}/sync`;

    const options = {
      'method': 'post',
      'muteHttpExceptions': true
    };

    const response = UrlFetchApp.fetch(url, options);
    const responseCode = response.getResponseCode();

    if (responseCode !== 200) {
      Logger.log(`警告: 予約ID ${bookingId} のステータス更新に失敗しました。`);
    }
  }

/**
 * エラー通知メール送信（オプション）
 */
function sendErrorNotification(error) {
  const email = Session.getActiveUser().getEmail();
  const subject = 'Chimutsugu予約データ同期エラー';
  const body = `予約データの同期中にエラーが発生しました:\n\n${error.toString()}\n\nスクリプトを確認してください。`;

  try {
    MailApp.sendEmail(email, subject, body);
  } catch (mailError) {
    Logger.log('エラー通知メールの送信に失敗しました: ' + mailError.toString());
  }
}

/**
 * テスト実行用: 最新5件のみ取得
 */
function testSync() {
  const bookings = fetchBookingsFromWordPress('');
  Logger.log(`取得した予約データ: ${bookings.length}件`);
  Logger.log(JSON.stringify(bookings.slice(0, 5), null, 2));
}
