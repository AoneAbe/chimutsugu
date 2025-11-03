# カレンダー表示トラブルシューティング チェックリスト

## 📝 実施手順

### ステップ1: ブラウザのコンソールエラーを確認

1. **Chromeの場合**:
   - `F12`キーを押す、または右クリック→「検証」
   - 「Console」タブを開く

2. **確認する項目**:
   - 赤いエラーメッセージがないか確認
   - 特に以下のようなエラーがないかチェック:
     ```
     404 (Not Found) - ファイルが読み込めていない
     Uncaught ReferenceError - 変数が定義されていない
     Uncaught TypeError - 関数が見つからない
     ```

3. **スクリーンショットを撮る**:
   - エラーがあれば、その内容をメモまたはスクリーンショット

---

### ステップ2: ネットワークタブでファイル読み込みを確認

1. **ネットワークタブを開く**:
   - 開発者ツールで「Network」タブをクリック
   - ページをリロード(`F5`)

2. **以下のファイルが正しく読み込まれているか確認**:
   - `calendar-booking.css` → Status: 200 (成功)
   - `calendar-booking.js` → Status: 200 (成功)

3. **404エラーがある場合**:
   - ファイルパスが間違っている可能性
   - ファイルが存在するか確認が必要

---

### ステップ3: モーダルHTMLが存在するか確認

1. **ページのHTMLソースを表示**:
   - ページ上で右クリック→「ページのソースを表示」
   - または`Ctrl+U`

2. **検索する**:
   - `Ctrl+F`で「booking-modal」を検索
   - 以下のHTMLが見つかるか確認:
     ```html
     <div id="booking-modal" class="booking-modal" style="display: none;">
     ```

3. **見つからない場合**:
   - index.phpの変更が反映されていない
   - キャッシュをクリアする必要がある

---

### ステップ4: ボタンのクリックイベントを確認

1. **コンソールを開いた状態で**:
   - 「📅 カレンダーから予約する」ボタンをクリック
   - コンソールに新しいエラーが表示されないか確認

2. **モーダルが表示されるか確認**:
   - モーダル(ポップアップ)が開くか
   - 開くが空白の場合 → JavaScriptの初期化に問題
   - 全く開かない場合 → イベントリスナーが動作していない

---

### ステップ5: JavaScript設定値を確認

1. **コンソールで以下を実行**:
   ```javascript
   console.log(CALENDAR_CONFIG);
   ```

2. **期待される出力**:
   ```javascript
   {
     apiKey: "AIzaSy...",  // 空でないAPIキー
     calendarIds: {...},
     defaultCoach: "coach1",
     ajaxUrl: "...",
     nonce: "..."
   }
   ```

3. **問題がある場合**:
   - `undefined` → functions.phpの設定が読み込まれていない
   - `apiKey: ""` → APIキーが設定されていない

---

### ステップ6: カレンダー初期化を手動実行

1. **コンソールで以下を実行**:
   ```javascript
   console.log(typeof CalendarBooking);
   ```

2. **期待される出力**:
   - `"function"` → クラスが正しく読み込まれている
   - `"undefined"` → calendar-booking.jsが読み込まれていない、またはエラーで停止

3. **クラスが存在する場合、手動で初期化してみる**:
   ```javascript
   const modal = document.getElementById('booking-modal');
   if (modal) {
     console.log("モーダル要素が見つかりました");
     modal.style.display = 'flex';
   } else {
     console.log("モーダル要素が見つかりません");
   }
   ```

---

## 🎯 よくある原因と解決策

### 原因1: JavaScriptファイルが404エラー

**症状**: ネットワークタブで`calendar-booking.js`が404

**解決策**:
```bash
# ファイルが存在するか確認
ls -la /mnt/c/Users/lovea/Desktop/湊/0-1.湊事業部/1.自社HP/public_html/wp-content/themes/chimutsugu/js/calendar-booking.js
```

### 原因2: functions.phpのエラー

**症状**: ページ全体が真っ白、またはエラーメッセージ

**解決策**:
- WordPressのデバッグモードを有効化
- `wp-config.php`に以下を追加:
  ```php
  define('WP_DEBUG', true);
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', true);
  ```

### 原因3: CALENDAR_CONFIGが空

**症状**: コンソールで`CALENDAR_CONFIG`が`undefined`または値が空

**解決策**:
- `inc/google-calendar-config.php`が正しく読み込まれているか確認
- functions.phpの最後に以下が追加されているか確認:
  ```php
  require_once get_template_directory() . '/inc/google-calendar-config.php';
  ```

### 原因4: キャッシュの問題

**症状**: ファイルを更新したのに反映されない

**解決策**:
- ブラウザのキャッシュをクリア (`Ctrl+Shift+Delete`)
- WordPressのキャッシュプラグインをクリア
- スーパーリロード (`Ctrl+F5`)

### 原因5: モーダルHTMLが存在しない

**症状**: `booking-modal`要素が見つからない

**解決策**:
- index.phpが正しく保存されているか確認
- テーマが正しく有効化されているか確認

---

## 📊 チェック結果記入欄

実施した項目にチェックを入れてください:

- [ ] ステップ1: コンソールエラー確認 → エラー内容: _______________
- [ ] ステップ2: ファイル読み込み確認 → 結果: _______________
- [ ] ステップ3: モーダルHTML確認 → 結果: _______________
- [ ] ステップ4: クリックイベント確認 → 結果: _______________
- [ ] ステップ5: JavaScript設定値確認 → 結果: _______________
- [ ] ステップ6: 手動初期化テスト → 結果: _______________

---

## 💡 次のアクション

上記のチェックを実施したら、以下の情報を共有してください:

1. **コンソールのエラーメッセージ**(あれば)
2. **ネットワークタブのステータス**(`calendar-booking.js`と`calendar-booking.css`)
3. **CALENDAR_CONFIGの値**
4. **モーダルHTMLが存在するか**

これらの情報があれば、具体的な解決策を提示できます！
