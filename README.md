# 🪶 Laravel Blade Study

Laravel と Blade を使った学習用プロジェクトです。  
Docker（Laravel Sail）で環境構築し、基本的な CRUD 機能を実装しています。

## 🚀 環境構築

1️⃣ Laravel プロジェクト作成

```bash
curl -s https://laravel.build/laravel-blade-study | bash
cd laravel-blade-study
```

2️⃣ Sail 起動

```bash
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'
sail up -d
```

3️⃣ ストレージリンク作成

```bash
sail artisan storage:link
```

## 🗄️ マイグレーション実行

```bash
sail artisan migrate
```

sessions テーブルが無いエラーが出た場合は以下で再作成

```bash
sail artisan make:migration create_sessions_table --create=sessions
sail artisan migrate
```

## ⚙️ 機能一覧（CRUD）

| 機能     | HTTP メソッド | エンドポイント  | コントローラメソッド |
| -------- | ------------- | --------------- | -------------------- |
| 一覧表示 | GET           | `/tasks`        | `index()`            |
| 登録     | POST          | `/tasks`        | `store()`            |
| 更新     | PUT           | `/tasks/{task}` | `update()`           |
| 削除     | DELETE        | `/tasks/{task}` | `destroy()`          |

## 🧩 コントローラ構成

`app/Http/Controllers/TaskController.php`

-   index() : タスク一覧を取得し、tasks/index.blade.php に渡す
-   store() : タスク新規登録
-   update() : タスクタイトルの更新
-   destroy() : タスク削除

## 🧠 バリデーション構成

バリデーションロジックをコントローラから分離して、保守性と再利用性を高めています。
`app/Http/Requests/TaskRequest.php`

```php
public function rules(): array
{
    return [
        'title' => 'required|max:255',
    ];
}
```

## 🎨 Blade レイアウト構成

```bash
resources/views/
└── tasks/index.blade.php ← タスク一覧ビュー

```

## 🧰 よく使うコマンド

| コマンド                                      | 内容                              |
| --------------------------------------------- | --------------------------------- |
| `sail artisan migrate:fresh`                  | DB 初期化して再マイグレーション   |
| `sail artisan make:controller TaskController` | コントローラ作成                  |
| `sail artisan make:request TaskRequest`       | バリデーション用 FormRequest 作成 |
| `sail artisan route:list`                     | 登録ルート確認                    |
