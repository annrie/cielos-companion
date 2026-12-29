# Cielos Companion

[Cielos](https://github.com/annrie/cielos) テーマから、テーマに入れるべきでない機能を分けたプラグインです。

A plugin that holds the features that do not belong in the [Cielos](https://github.com/annrie/cielos) theme.

## 日本語

有効にすると働きます。設定は、共有用の画像だけです。

- 記事・固定ページ・一覧・検索結果に、説明文、OGP、Twitter Card のタグを出します。404 には出しません
- 正規 URL は、記事・固定ページ・トップ・記事一覧と、カテゴリーやタグの1ページ目に出します。ほかのページでは、間違った URL を伝えないよう出しません
- アイキャッチの無いページで使う共有用の画像を、「外観」→「カスタマイズ」→「サイト基本情報」で選べます。選ばなければ、画像のタグは出しません
- 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を `head` から外します

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。自分で止めるときは、次の1行を子テーマなどに足します。

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

テーマのときのフィルター `cielos_seo_meta_enabled` で止めていたサイトは、そのままで止まります。

止めても、WordPress 自体は記事と固定ページに正規 URL を出します。自分で出しているサイトでは、`remove_action( 'wp_head', 'rel_canonical' );` も足してください。

### 入れ方

1. [Releases](https://github.com/annrie/cielos-companion/releases) の zip を、管理画面の「プラグインを追加」からアップロードして有効にします
2. Cielos 1.0.48 以前を使っている場合は、**先にこのプラグインを有効にし、後からテーマを更新**します。両方が有効な間も、タグは二重になりません
3. 「外観」→「カスタマイズ」→「サイト基本情報」で、共有用の画像を選びます。テーマに入っていた画像は使わなくなります

WordPress 6.0 以上、PHP 8.0 以上で動きます。

### 開発

ビルドは要りません。

```bash
wp eval-file tests/seo.php                       # タグの中身を確かめる
bash tests/head.sh http://localhost:10008        # head のタグの数を確かめる
bash tests/head.sh http://localhost:10008 none   # プラグインを止めたとき
bash scripts/package.sh                          # 配布用の zip を作る
```

## English

Activate it and it works. The only setting is the share image.

- Prints meta description, Open Graph and Twitter Card tags on posts, pages, archives and search results, but not on 404 pages
- Prints a canonical URL on posts, pages, the front page, the posts page and the first page of a category or tag. Elsewhere it is left out rather than guessed
- Lets you choose a share image for pages without a featured image under Appearance > Customize > Site Identity. Without one, no image tags are printed
- Removes tags most sites do not need from the `head`: RSD link, feed links, shortlink, the WordPress version and the emoji script

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, no SEO tags are printed. To turn them off yourself, add this line to a child theme:

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

Sites that turned the tags off with the theme's `cielos_seo_meta_enabled` filter stay off.

WordPress itself still prints a canonical URL on posts and pages. If your site prints its own, also add `remove_action( 'wp_head', 'rel_canonical' );`.

### Installation

1. Upload the zip from [Releases](https://github.com/annrie/cielos-companion/releases) under "Add Plugin" and activate it
2. If you use Cielos 1.0.48 or older, **activate this plugin first and update the theme afterwards**. The tags are not printed twice while both are in place
3. Choose a share image under Appearance > Customize > Site Identity. The image built into the theme is no longer used

Requires WordPress 6.0 and PHP 8.0 or later.

### Development

There is no build step.

```bash
wp eval-file tests/seo.php                       # check what the tags contain
bash tests/head.sh http://localhost:10008        # count the tags in the head
bash tests/head.sh http://localhost:10008 none   # with the plugin deactivated
bash scripts/package.sh                          # build the zip
```

## License

GPLv2 or later. The head cleanup is based on [FoundationPress](https://github.com/olefredrik/FoundationPress) (MIT License).
