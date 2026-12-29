# Cielos Companion

[Cielos](https://github.com/annrie/cielos) テーマから、テーマに入れるべきでない機能を分けたプラグインです。

A plugin that holds the features that do not belong in the [Cielos](https://github.com/annrie/cielos) theme.

## 日本語

設定はありません。有効にすると働きます。

- 記事・固定ページ・一覧・検索結果に、説明文、正規 URL、OGP、Twitter Card のタグを出します。404 には出しません
- アイキャッチの無いページには、共有用の既定の画像を使います
- 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を `head` から外します

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。自分で止めるときは、次の1行を子テーマなどに足します。

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

### 入れ方

1. [Releases](https://github.com/annrie/cielos-companion/releases) の zip を、管理画面の「プラグインを追加」からアップロードして有効にします
2. Cielos 1.0.48 以前を使っている場合は、**先にこのプラグインを有効にし、後からテーマを更新**します。両方が有効な間も、タグは二重になりません

WordPress 6.0 以上、PHP 8.0 以上で動きます。

### 開発

ビルドは要りません。

```bash
bash tests/head.sh http://localhost:10008        # head のタグの数を確かめる
bash tests/head.sh http://localhost:10008 none   # プラグインを止めたとき
bash scripts/package.sh                          # 配布用の zip を作る
```

## English

There are no settings. Activate it and it works.

- Prints meta description, canonical URL, Open Graph and Twitter Card tags on posts, pages, archives and search results, but not on 404 pages
- Uses a default share image on pages without a featured image
- Removes tags most sites do not need from the `head`: RSD link, feed links, shortlink, the WordPress version and the emoji script

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, no SEO tags are printed. To turn them off yourself, add this line to a child theme:

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

### Installation

1. Upload the zip from [Releases](https://github.com/annrie/cielos-companion/releases) under "Add Plugin" and activate it
2. If you use Cielos 1.0.48 or older, **activate this plugin first and update the theme afterwards**. The tags are not printed twice while both are in place

Requires WordPress 6.0 and PHP 8.0 or later.

### Development

There is no build step.

```bash
bash tests/head.sh http://localhost:10008        # count the tags in the head
bash tests/head.sh http://localhost:10008 none   # with the plugin deactivated
bash scripts/package.sh                          # build the zip
```

## License

GPLv2 or later. The head cleanup is based on [FoundationPress](https://github.com/olefredrik/FoundationPress) (MIT License).
