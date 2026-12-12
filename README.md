# IRON BASE — WordPress オリジナルテーマ

自社サイト「IRON BASE」用に、デザインからコーディング・WordPress 化まで制作したオリジナルテーマです。

## 主な実装

- **テンプレート構成**: トップ（`front-page.php`）／下層固定ページ（about・service・contact）／投稿・アーカイブ・カテゴリー・日付・タクソノミー
- **カスタム投稿タイプのテンプレート**: `works`（制作実績）・`voice`（お客様の声）の一覧と詳細（投稿タイプの登録はプラグイン側）
- **お問い合わせ**: Contact Form 7 を使った入力 → 確認 → 完了の3画面構成（`page-contact.php` / `page-confirm.php` / `page-complete.php`）
- **アニメーション**: GSAP + ScrollTrigger によるスクロール演出、Swiper によるスライダー
- **構造化データ**: 記事・実績ページに schema.org のマークアップ

## CSS の設計

- Sass（`assets/sass/`）を FLOCSS をベースに構成（`foundation` / `global` / `object/component` / `object/project`）
- 変数・ブレークポイント・mixin は `global/` に集約
- トップページ刷新時は、既存 CSS を上書きで調整せず、**トップ専用の CSS を新規に分離**しました
  - `assets/css/iron-shell.css` … ヘッダー・ドロワー・フッター・ボタン（全ページ共通）
  - `assets/css/iron-front.css` … トップページ専用
  - `assets/css/iron-pages.css` … 下層ページの調整
  - 読み込みの出し分けは `functions.php` の `iron_base_assets()` を参照

## 補足

- 画像素材（`assets/image/`）とテーマのスクリーンショットは同梱していません。
- 使用ライブラリ: GSAP 3.12.5 / Swiper / Font Awesome 6.5.1 / jQuery 3.6.1 / Google Fonts（Archivo・Zen Kaku Gothic New・Noto Sans JP）
