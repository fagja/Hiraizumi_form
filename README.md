# 平泉町アンケートフォーム

A PHP and MariaDB prototype for a community survey in Hiraizumi, Japan. It asks how residents get local news and which public information channels they use. The form displays responses on submission without storing them.

2022年に PHP で制作した、自治体からの情報の受け取り方を尋ねるアンケートの試作版です。回答者の年代・居住区・職業などを選び、普段利用する情報源や行政の広報媒体について回答できます。設問の一部には他自治体のサンプル文言が残っています。

**現在の実装範囲**
[メイン画面](server/index.php) でラジオボタンとチェックボックスの回答を受け取り、送信後に同じページで選択内容を表示します。MariaDB に接続しますが、回答の保存・集計は未実装です。動作確認には架空の情報を使ってください。

## ローカルで試す

Docker Compose v2 を使います。リポジトリ直下で設定ファイルを作成します。

```sh
cp .env.example .env
```

既に `.env` があれば上書きせず、[設定例](.env.example) と照らし合わせてください。

| 変数 | 用途 |
| --- | --- |
| `MYSQL_DATABASE` | 初回起動時に作成するデータベース名 |
| `MYSQL_USER` | PHP から接続する一般ユーザー |
| `MYSQL_PASSWORD` | 一般ユーザー用の新しいパスワード |
| `MYSQL_ROOT_PASSWORD` | MariaDB 管理者専用の別のパスワード |

パスワードはそれぞれ異なるランダムな値を設定します。例えば `openssl rand -hex 24` を2回実行して生成できます。`.env` と `mysql-data/` は Git の管理対象外です。

```sh
docker compose config --quiet
docker compose up -d --build
```

MariaDB の初期化が完了したら [アンケート画面](http://127.0.0.1:8080/) を開きます。接続できない場合は `docker compose logs db` で起動状況を確認してください。終了時は `docker compose down` を実行します。

既存の `mysql-data/` を使う場合、環境変数を変更しても以前のデータベースのパスワードは変わりません。管理者側で認証情報を更新し、対象データベースにアクセスできる一般ユーザーを用意してください。

## 実装を読む

- [server/index.php](server/index.php) で入力項目と POST 後の表示処理を確認できます。
- [server/common/](server/common/) に PDO の接続設定と共通関数があります。
- [server/db/sql/db_setup.sql](server/db/sql/db_setup.sql) は回答者属性用のテーブル定義です。画面の確認にテーブル作成は不要です。
- [docker-compose.yml](docker-compose.yml) で PHP 8.1・Apache と MariaDB 10.7 を起動します。開発当時の構成を使ったローカル検証用です。
