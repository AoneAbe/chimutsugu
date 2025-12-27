<?php
/**
 * ACF (Advanced Custom Fields) カスタムフィールド定義
 *
 * 管理画面で設定せず、コードでカスタムフィールドを登録します
 *
 * 使い方:
 * 1. 管理画面で既にフィールドを作成済みの場合
 *    → 「カスタムフィールド」→「ツール」→「エクスポート」→「Generate PHP」
 *    → 表示されたコードを下記にコピー&ペースト
 *
 * 2. 新規でフィールドを作る場合
 *    → acf_add_local_field_group() 関数を使って定義
 */

// ACFプラグインが有効でない場合は何もしない
if (!function_exists('acf_add_local_field_group')) {
    return;
}

/**
 * ========================================
 * ここに管理画面からエクスポートしたコード、
 * または新規のフィールド定義を追加してください
 * ========================================
 */

// 例: ページ設定フィールド
/*
acf_add_local_field_group(array(
    'key' => 'group_page_settings',
    'title' => 'ページ設定',
    'fields' => array(
        array(
            'key' => 'field_page_subtitle',
            'label' => 'サブタイトル',
            'name' => 'page_subtitle',
            'type' => 'text',
        ),
    ),
    'location' => array(
        array(
            array(
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'page',
            ),
        ),
    ),
));
*/
