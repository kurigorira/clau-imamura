# tachibana-bay.com セキュリティ診断レポート

調査日：2026-11-30／方法：外部から公開ページ・公開URLへ通常アクセスして確認（攻撃・ログイン試行は行っていません）

## サイト構成
- WordPress 6.8.13（テーマ：Lightning）、PHP 8.2、Apache
- プラグイン 15 個：add-to-any, contact-form-7, contact-form-7-add-confirm, download-manager (3.3.53), dzs-zoomsounds, jetpack, liquid-blocks, shortcodes-ultimate, snow-monkey-blocks, stackable-ultimate-gutenberg-blocks, ultimate-faqs, vk-all-in-one-expansion-unit, vk-blocks, wc-shortcodes, whats-new-genarator

## 良い点（対策済み）
| 項目 | 状態 |
|---|---|
| HTTP → HTTPS リダイレクト | ✅ 301 で HTTPS へ転送 |
| xmlrpc.php | ✅ 403 でブロック |
| wp-login.php | ✅ 外部から 403（IP 制限等と思われる） |
| uploads のディレクトリ一覧 | ✅ 403 |

## 問題点（優先度順）

### 🔴 高：ログインに使うユーザー名が誰でも取得できる
`/wp-json/wp/v2/users` で 4 件のユーザー名（スラッグ）が公開されています。また `/?author=1` で管理者ユーザー名がURLに表示されます。
パスワード総当たり攻撃の半分のヒントを与えている状態です。
→ **対策**：`wordpress-hardening/tachibana-hardening.php` を `wp-content/mu-plugins/` に設置。

### 🔴 高：プラグインの数が多い／古いプラグインの可能性
プラグイン経由の脆弱性が WordPress 侵害原因の大半です。特に以下は要確認：
- **dzs-zoomsounds**：過去に重大な脆弱性（未認証ファイルアップロード等）が報告されたプラグインです。トップページの CM 動画再生用と思われるので、WordPress 標準の動画ブロックに置き換えて**削除を推奨**。
- **download-manager**：過去に複数の脆弱性報告あり。最新版に更新、不要なら削除。
- **wc-shortcodes / shortcodes-ultimate / liquid-blocks / snow-monkey-blocks / stackable / vk-blocks**：ブロック系プラグインが重複しています。使っていないものは削除。
→ **対策**：管理画面で全プラグイン・テーマ・本体を最新に更新し、自動更新を有効化。不要なものは「停止」ではなく「削除」。

### 🟠 中：セキュリティヘッダーが一つもない
HSTS、Content-Security-Policy、X-Frame-Options、X-Content-Type-Options、Referrer-Policy、Permissions-Policy がすべて未設定です。
→ **対策**：`wordpress-hardening/htaccess-additions.conf` を `.htaccess` に追記。

### 🟠 中：バージョン情報の露出
`readme.html`（WordPress 本体）とプラグインの `readme.txt` が公開されており、HTML にも `generator` タグで WordPress と Download Manager のバージョンが出ています。`X-Powered-By: PHP/8.2.36` ヘッダーも出ています。
→ **対策**：上記 `.htaccess` と mu-plugin で非表示化。

### 🟡 低：サイト内リンクの約 100 か所が `http://`
トップページ内のリンクの多くが `http://tachibana-bay.com/...` になっています（リダイレクトされるので実害は小さいが、一瞬暗号化されない通信が発生）。
→ **対策**：プラグイン「Better Search Replace」等で DB 内の `http://tachibana-bay.com` を `https://tachibana-bay.com` に一括置換（**事前にバックアップ必須**）。

### 🟡 低：お知らせ記事の URL が異常に長い
`r405月眼科　担当医-2-2-2-2-…` のように、記事を複製し続けた結果 URL が非常に長くなっています。
→ **対策**：投稿時に「パーマリンク（スラッグ）」を `2026-12-ophthalmology` のような短い英数字に変更。

## その他の推奨事項
- 管理者アカウントに **2 段階認証**（Wordfence Login Security 等）を設定
- 使っていないユーザー（退職者など）を削除し、権限を最小化
- 定期バックアップ（UpdraftPlus 等）を外部ストレージに保存
- お問い合わせフォーム（Contact Form 7）に reCAPTCHA または Turnstile を設定
- 医療機関として、フォーム経由の個人情報の取り扱いをプライバシーポリシーに明記
