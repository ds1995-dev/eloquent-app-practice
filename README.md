# eloquent-app-practice

## 概要
COACHTECH 教材 9-4「Eloquent ORM」
Eloquentモデルを使ったブログシステムの投稿一覧機能を作成

## 使用技術
- PHP 8.5.6
- Laravel 10.50.2
- Laravel Sail
- Eloquent ORM
- MySQL

## 学んだこと
- Eloquent ORMを使ったCRUDの作成
- マスアサインメントの安全な実装
- Soft Delete機能の実装

## 動作確認
1. git clone https://github.com/ds1995-dev/eloquent-app-practice.git
2. cd eloquent-app-practice
3. composer install
4. cp .env.example .env
5. ./vendor/bin/sail up -d
6. ./vendor/bin/sail artisan key:generate
7. ./vendor/bin/sail artisan migrate --seed
