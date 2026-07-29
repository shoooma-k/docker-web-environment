# Docker Web Development Environment

PHP・MySQL・MailpitをDocker Composeで起動する、学習用のWeb開発環境です。

## 構成

```text
App
├─ PHP 8.4
├─ PDO MySQL
└─ msmtp

DB
└─ MySQL 8.4.11

Mail
└─ Mailpit v1.30.5
```

## 必要なもの

- Docker Desktop
- Git

## セットアップ

リポジトリを取得します。

```bash
git clone リポジトリURL
cd docker-web-environment
```

環境変数ファイルを作成します。

```bash
cp .env.example .env
```

必要に応じて `.env` の内容を変更してください。

```env
MYSQL_ROOT_PASSWORD=your-root-password
MYSQL_USER=app
MYSQL_PASSWORD=your-password
MYSQL_DATABASE=sample
```

## 起動

```bash
docker compose up --detach --build
```

各サービスの状態を確認します。

```bash
docker compose ps
```

次の3サービスが `Up` になっていれば起動成功です。

```text
app
db
mail
```

## アクセス先

- PHPアプリ: `http://localhost:8000`
- Mailpit: `http://localhost:8025`
- MySQL: `127.0.0.1:3306`

## サービス間の接続

Docker Compose内では、サービス名をホスト名として使用します。

```text
App → db:3306
App → mail:1025
```

PHPからMySQLへ接続するときは、`localhost` ではなく `db` を使用します。

## ディレクトリ構成

```text
.
├── compose.yaml
├── .env.example
├── .gitignore
├── README.md
├── docker
│   ├── app
│   │   ├── Dockerfile
│   │   └── msmtprc
│   └── db
│       └── init
│           └── init-user.sql
└── src
    └── index.php
```

## ログ確認

すべてのサービスのログを確認します。

```bash
docker compose logs
```

サービスごとに確認する場合。

```bash
docker compose logs app
docker compose logs db
docker compose logs mail
```

ログをリアルタイムで確認する場合。

```bash
docker compose logs --follow
```

## コンテナ内でMySQLへ接続

```bash
docker compose exec db \
  mysql --user=app --password sample
```

パスワードを求められたら、`.env` に設定した `MYSQL_PASSWORD` を入力します。

## 停止

```bash
docker compose down
```

コンテナとネットワークは削除されますが、DBやMailpitのボリュームは残ります。

## データも含めて削除

```bash
docker compose down --volumes
```

このコマンドを実行すると、MySQLのデータやMailpitの保存データも削除されます。

## 再ビルド

Dockerfileを変更した場合は、再ビルドして起動します。

```bash
docker compose up --detach --build
```

キャッシュを使わずに再ビルドする場合。

```bash
docker compose build --no-cache
docker compose up --detach
```

## 主な使用イメージ

- `php:8.4`
- `mysql:8.4.11`
- `axllent/mailpit:v1.30.5`