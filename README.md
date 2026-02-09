# PiGLy（体重管理アプリ）

## 📌 アプリ概要
PiGLyは日々の体重・食事・運動を記録し、
目標体重までの差分を可視化する体重管理アプリです。

---

## 🚀 主な機能
- ユーザー登録 / ログイン / ログアウト（Laravel Fortify）
- 体重ログ追加・編集・削除
- 期間検索
- 目標体重設定
- ページネーション
- バリデーション
- モーダル入力UI

---


Laravel環境構築

1. docker-compose exec php bash
2. composer install
3. 「.env.example」ファイルを 「.env」ファイルに命名を変更。または、新しく.envファイルを作成
4. .envに以下の環境変数を追加
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
5. マイグレーションの実行
php artisan migrate
6.シーディングの実行
php artisan db:seed

---

## 🛠 使用技術
- Laravel 8
- PHP:8.1-fpm
- MySQL:8.0.26

---

## 🗄 テーブル設計

### users
| column | type |
|-------|-------|
| id | bigint |
| name | varchar |
| email | varchar |
| password | varchar |

### weight_target
| column | type |
|-------|-------|
| id | bigint |
| user_id | bigint (FK) |
| target_weight | decimal(4,1) |

### weight_logs
| column | type |
|-------|-------|
| id | bigint |
| user_id | bigint (FK) |
| date | date |
| weight | decimal(4,1) |
| calories | int |
| exercise_time | time |
| exercise_content | text |

---

# 📊 ER図

```mermaid
erDiagram

users {
  bigint id PK
  varchar name
  varchar email
  varchar password
}

weight_target {
  bigint id PK
  bigint user_id FK
  decimal target_weight
}

weight_logs {
  bigint id PK
  bigint user_id FK
  date date
  decimal weight
  int calories
  time exercise_time
  text exercise_content
}

users ||--o| weight_target : has
users ||--o{ weight_logs : has

##URL

・管理画面: http://localhost:81/weight_logs
・会員登録: http://localhost:81/register
・phpMyAdmin: http://localhost:8080/