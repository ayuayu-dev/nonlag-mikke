# のんらぐみっけ！ 🎮📶🐈

> 賃貸物件のネット配線設備（光コンセント・壁LAN等）を写真付きで投稿・確認できるマップアプリ

---

## 📖 サービス概要

**「引っ越し先の部屋、本当に光回線を引ける？共用LANで重くない？」を解決する配線設備・口コミ共有サービスです。**

オンラインゲーム（格闘ゲームやFPSなど）を快適にプレイしたい人向けに、マンション・アパートごとの「室内のネット接続口の写真」や「回線のリアルな口コミ」を地図や物件名からチェックすることができます。

ユーザーに室内のネット接続口（光コンセント・壁のLANポート・電話線ジャック等）の写真を投稿してもらい、運営スタッフが確認のうえ配線方式を最終判定・承認することで、専門知識がなくても投稿でき、情報の信頼性も高いマップを目指しています。

### 開発の目的
実務を意識したモダンWebアプリケーション（Laravel 12 × Vue 3 / Inertia.js）の開発実践、地図ピンや位置情報データのパフォーマンスチューニング、およびAWSクラウドインフラへの本番デプロイ・運用を見据えたポートフォリオとして開発を行っています。

### イメージキャラクターデザイン案

<img src="docs/images/character.png" alt="のんらぐみっけ！ イメージキャラクターデザイン案" width="240">

#### デザインコンセプト
- **モチーフ**: 猫の「ラグドール」× 通信の「ラグ（Lag）」
- **コンセプト**:
  - オンラインゲームの大敵である通信遅延（ラグ）のない「ノンラグ（Non-Lag）」な住環境を一緒に探してくれるナビゲーター。
  - 穏やかで人懐っこい猫種「ラグドール」をモチーフに、青い瞳とふんわりとした毛並みで、回線選びに悩むゲーマーに安心感と親しみやすさを届けるシンボルとしてデザインしました。
- **名前**: 検討中

---

## 📸 現在の開発画面（プロトタイプ）

MySQLに登録したテストデータ（桜木町駅周辺の座標・承認済み39件）を、Leafletを使って地図上にピン表示するところまで実装済みです。ピンをクリックすると物件名・住所のポップアップが表示されます。

<img src="docs/images/map-prototype-demo.gif" alt="桜木町駅周辺の配線マップ（開発中プロトタイプ）" width="320">

---

## 🛠 使用技術スタック

### Backend
- **PHP** 8.5
- **Laravel** 12
- **Laravel Breeze** (認証基盤)

### Frontend
- **Vue 3**
- **TypeScript**
- **Inertia.js**
- **Vite**
- **Tailwind CSS**
- **Leaflet** (地図描画・ピン表示ライブラリ)

### Database
- **MySQL** 8.4 LTS

### External APIs (予定)
- **OpenStreetMap (Nominatim)** (ジオコーディング・緯度経度変換)

### Development & Tools
- **Docker / Docker Compose**
- **Nginx** / **PHP-FPM**
- **Mailpit** (ローカルメールテスト)

### Infrastructure (予定)
- **AWS**
  - EC2 (アプリケーションサーバー)
  - RDS (MySQL)
  - S3 (画像ストレージ)
  - CloudFront (CDN配信)

---

## 🗄️ データベース設計

以下の4テーブル構成でマイグレーション・Eloquentモデル・テスト用Seederまで実装済みです。

- `users`：口コミ投稿ユーザー（マイグレーション / モデル / Seeder 実装済）
- `admins`：運営スタッフ・審査担当者（マイグレーション / モデル / Seeder 実装済）
- `reviews`：配線設備の口コミ・写真投稿（マイグレーション / モデル / Seeder 実装済）
- `buildings`：賃貸物件・建物マスタ（マイグレーション / モデル / Seeder / `scopeNearby` 実装済）

### `users` テーブル（口コミ投稿ユーザー）

ニックネームは持たせず、メールアドレスとパスワードによるシンプル認証を採用しています。問い合わせ時の本人確認用に `user_code` を発行し、退会後も過去の口コミを残せるよう `deleted_at`（論理削除）を採用しています。

| カラム名 | 和名 | データ型 | 制約・備考 |
| :--- | :--- | :--- | :--- |
| `id` | ユーザーID | `bigint unsigned` | 主キー（PK・内部結合用・非公開） |
| `user_code` | ユーザーコード | `varchar(16)` | **UNIQUE**（例：`U-8F3K92`・問い合わせ時の本人確認用） |
| `email` | メールアドレス | `varchar(255)` | **UNIQUE**（ログインID・連絡用） |
| `password` | パスワード | `varchar(255)` | ログインパスワード |
| `remember_token` | ログイン維持トークン | `varchar(100)` | NULL可（ログイン状態保持用） |
| `created_at` | 登録日時 | `timestamp` | 作成日時 |
| `updated_at` | 更新日時 | `timestamp` | 更新日時 |
| `deleted_at` | 削除日時 | `timestamp` | NULL可（論理削除用 / `SoftDeletes`） |

### `admins` テーブル（運営スタッフ・審査担当者）

一般ユーザーとテーブルを分離し、氏名ではなく `staff_code` で管理しています。権限（`role`）は可読性重視で文字列型とし、退職後も承認履歴を残せるよう `deleted_at`（論理削除）を採用しています。

| カラム名 | 和名 | データ型 | 制約・備考 |
| :--- | :--- | :--- | :--- |
| `id` | スタッフID | `bigint unsigned` | 主キー（PK・内部結合用・非公開） |
| `staff_code` | スタッフコード | `varchar(16)` | **UNIQUE**（例：`A-8F3K92`・審査履歴や識別用） |
| `email` | メールアドレス | `varchar(255)` | **UNIQUE**（管理画面ログインID） |
| `password` | パスワード | `varchar(255)` | 管理画面ログインパスワード |
| `role` | 管理者権限 | `varchar(32)` | `super_admin`:最高管理者 / `reviewer`:審査スタッフ（デフォルト:`reviewer`） |
| `created_at` | 登録日時 | `timestamp` | 作成日時 |
| `updated_at` | 更新日時 | `timestamp` | 更新日時 |
| `deleted_at` | 削除日時 | `timestamp` | NULL可（論理削除用 / `SoftDeletes`） |

### `reviews` テーブル（配線設備の口コミ・写真投稿）

ユーザーに室内のネット接続口（光コンセント・壁のLANポート・電話線ジャック等）の写真を投稿してもらい、運営スタッフが確認のうえ `wiring_type` を最終判定・承認する構成です。将来の地図検索での絞り込みに備え、`wiring_type` にインデックスを貼り、履歴保持のため `deleted_at`（論理削除）を採用しています。

| カラム名 | 和名 | データ型 | 制約・備考 |
| :--- | :--- | :--- | :--- |
| `id` | レビューID | `bigint unsigned` | 主キー（PK） |
| `user_id` | 投稿ユーザーID | `bigint unsigned` | FK → `users.id` |
| `building_id` | 建物ID | `bigint unsigned` | FK → `buildings.id` |
| `wiring_photo_path` | 壁の設備写真パス | `varchar(255)` | **必須**（S3等の保存先パス） |
| `wiring_type` | 配線方式・壁の設備 | `varchar(32)` | **INDEX**（投稿者が任意入力・未選択は `unknown` → スタッフが写真確認のうえ最終判定・更新） |
| `provider_name` | 利用中の回線名 | `varchar(100)` | NULL可（任意：NURO光、フレッツ光など） |
| `comment` | 口コミ・体感コメント | `text` | NULL可（任意：使用感や管理会社の対応など） |
| `status` | 審査ステータス | `varchar(32)` | `pending`:審査待ち / `approved`:公開中 / `rejected`:却下 |
| `reviewed_by` | 審査スタッフID | `bigint unsigned` | NULL可（FK → `admins.id`） |
| `reviewed_at` | 審査日時 | `timestamp` | NULL可（承認・却下された日時） |
| `created_at` | 投稿日時 | `timestamp` | 作成日時 |
| `updated_at` | 更新日時 | `timestamp` | 更新日時 |
| `deleted_at` | 削除日時 | `timestamp` | NULL可（論理削除用 / `SoftDeletes`） |

### `buildings` テーブル（賃貸物件・建物マスタ）

ジオコーディング（Leaflet × OpenStreetMap Nominatim）による地図ピン表示・周辺検索の要となる `latitude` / `longitude` と、物件の重複・誤登録を防ぐスタッフ承認フローを備えた構成です。郵便番号や最寄り駅カラム、プライバシー保護のため部屋番号は含めず、履歴保持のため `deleted_at`（論理削除）を採用しています。

| カラム名 | 和名 | データ型 | 制約・備考 |
| :--- | :--- | :--- | :--- |
| `id` | 建物ID | `bigint unsigned` | 主キー（PK） |
| `name` | 建物名 | `varchar(255)` | 例：`〇〇マンション` |
| `prefecture` | 都道府県 | `varchar(16)` | 例：`神奈川県`（プルダウン選択を想定） |
| `city` | 市区町村 | `varchar(64)` | 例：`横浜市南区` |
| `address_line` | 町名・番地 | `varchar(255)` | 例：`六ツ川1-2-3`（部屋番号は含めない） |
| `latitude` | 緯度 | `decimal(10, 7)` | NULL可（Leaflet地図ピン表示・周辺検索用） |
| `longitude` | 経度 | `decimal(10, 7)` | NULL可（Leaflet地図ピン表示・周辺検索用） |
| `status` | 公開ステータス | `varchar(32)` | `pending`:審査待ち / `approved`:公開中 / `hidden`:非公開 |
| `verified_by` | 建物承認スタッフID | `bigint unsigned` | NULL可（FK → `admins.id`） |
| `verified_at` | 建物承認日時 | `timestamp` | NULL可（承認された日時） |
| `created_at` | 登録日時 | `timestamp` | 作成日時 |
| `updated_at` | 更新日時 | `timestamp` | 更新日時 |
| `deleted_at` | 削除日時 | `timestamp` | NULL可（論理削除用 / `SoftDeletes`） |

---

## 🎯 実装状況・主な機能

### 基盤・テストデータ
- [x] 4テーブル（`users` / `admins` / `buildings` / `reviews`）のマイグレーション・Eloquentモデル作成
- [x] 桜木町駅周辺のテスト座標（42件）とサンプル口コミの Seeder 作成・投入
- [x] MySQL `ST_Distance_Sphere` による周辺検索スコープ（`scopeNearby`）の実装・動作確認

### 未認証（ゲスト）
- [ ] エントランス（検索トップ）画面
  - 駅名・市区町村などのキーワード検索（ジオコーディングで中心地の緯度・経度を取得）
  - ログイン不要での物件・配線設備マップ閲覧
- [ ] ユーザー新規登録（メール認証機能付き）
- [ ] ログイン / ログアウト

### 認証済み（ユーザー）
- [ ] ダッシュボード
- [ ] マイページ機能
  - ユーザーコード（問い合わせ用識別コード）の確認
  - 投稿済みレビュー履歴・審査ステータスの確認
  - メールアドレス / パスワード変更
  - アカウント削除
- [ ] 配線設備・口コミ投稿機能
  - 建物名・住所（都道府県・市区町村・町名番地／部屋番号は含めない）の入力
  - 室内のネット接続口（光コンセント・壁LANポート・電話線ジャック等）の写真アップロード（必須 / JPEG・PNG・WebP）
  - 配線方式の任意選択（未選択の場合は `unknown` として登録し、運営スタッフが判定）
  - 利用中の回線名・体感コメント（任意）の入力

### インタラクティブ地図（Leaflet）画面
- [x] DBに登録した建物座標のピン表示・ポップアップ表示（`/map` プロトタイプ）
- [ ] 検索地点周辺の建物ピン留め表示
- [ ] 配線方式に応じたピンの色分け表示（例：光コンセント / 壁LANポート / VDSL / CATV など）
- [ ] 配線方式による絞り込み検索（将来拡張）
- [ ] ピン選択時の物件詳細モーダル（設備写真・レビュー一覧表示）

### 管理者（運営スタッフ）
- [ ] 管理者ログイン / ログアウト
- [ ] レビュー審査・配線方式判定機能
  - 投稿された接続口写真を目視確認し、`wiring_type` を最終判定・承認（または却下）
- [ ] 建物データの承認・管理機能
  - 重複チェックや位置情報（緯度・経度）の確認・承認

---

## 📝 開発メモ・技術記事（Zenn）

設計時の技術検証や、実装で工夫した点をZennにまとめています。

- [Zenn](https://zenn.dev/ayuayu)

---

## 📌 開発状況

🚧 **現在開発中 (In Progress)**