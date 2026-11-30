# たちばなベイクリニック ホームページ改善

https://tachibana-bay.com/ の見た目とセキュリティの改善案です。

| パス | 内容 |
|---|---|
| `site/index.html`, `site/assets/style.css` | リデザインしたトップページ（静的HTML／JavaScript・外部フォント不使用） |
| `site/.htaccess` | 静的サイト用のセキュリティヘッダー（厳格なCSP・HSTS 等） |
| `wordpress-hardening/tachibana-hardening.php` | 既存WordPress用 mu-plugin（ユーザー名列挙の防止、バージョン非表示 等） |
| `wordpress-hardening/htaccess-additions.conf` | 既存WordPressの `.htaccess` に追記するルール |
| `SECURITY_REPORT.md` | 現サイトのセキュリティ診断結果と対策 |

## デザインの方針
- 「ベイ（湾）」をイメージした深いティール色＋温かいオレンジのアクセント
- 診療時間・電話番号をファーストビューに配置（スマホでは電話ボタンでワンタップ発信）
- スマホ対応・ダークモード対応・キーボード操作／スクリーンリーダー配慮
- 検索エンジン向け構造化データ（MedicalClinic）を追加

## 導入方法
1. **まず WordPress のバックアップを取得**
2. `tachibana-hardening.php` を `wp-content/mu-plugins/` にアップロード
3. `htaccess-additions.conf` の内容を `.htaccess` の `# BEGIN WordPress` より上に追記し、サイトが正常表示されるか確認
4. デザインは、WordPress のテーマ（Lightning）の「追加CSS」に `style.css` の色・余白を移植するか、制作会社へ本デザインを参考資料として渡してください
