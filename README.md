# Cielos Companion

[Cielos](https://github.com/annrie/cielos) テーマから、テーマに入れるべきでない機能を分けたプラグインです。

A plugin that holds the features that do not belong in the [Cielos](https://github.com/annrie/cielos) theme.

## 日本語

有効にすると働きます。設定は、共有用の画像だけです。

- 記事・固定ページ・一覧・検索結果に、説明文、OGP、Twitter Card のタグを出します。404 には出しません
- 正規 URL は、記事・固定ページ・トップ・記事一覧と、カテゴリーやタグの1ページ目に出します。ほかのページでは、間違った URL を伝えないよう出しません
- アイキャッチの無いページで使う共有用の画像を、「外観」→「カスタマイズ」→「サイト基本情報」で選べます。選ばなければ、画像のタグは出しません
- 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を `head` から外します
- ブロックを2つ足します。27種類の装飾から選べる「Uno テーマ見出し」と、開発者向けの見本「Cielos Theme Block」です。見出しの装飾は Cielos テーマが持っているので、ほかのテーマでは、公開された画面に装飾が付きません
- 固定ページのテンプレート「ヒーローの見本」を足します。Cielos テーマのヒーローを1ページに並べて見せるもので、Cielos テーマが有効なときだけ一覧に出ます（[見本](https://cielos.phantomoon.com/hero-showcase/)）

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。自分で止めるときは、次の1行を子テーマなどに足します。

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

テーマのときのフィルター `cielos_seo_meta_enabled` で止めていたサイトは、そのままで止まります。

止めても、WordPress 自体は記事と固定ページに正規 URL を出します。自分で出しているサイトでは、`remove_action( 'wp_head', 'rel_canonical' );` も足してください。

### 入れ方

1. [Releases](https://github.com/annrie/cielos-companion/releases) の `cielos-companion-*.zip` を、管理画面の「プラグインを追加」からアップロードして有効にします。「Source code」の zip にはビルドしたファイルが無く、ブロックが出ません
2. Cielos 1.0.49 以前を使っている場合は、**先にこのプラグインの 1.1.0 以上を入れて有効にし、後からテーマを更新**します。1.0.0 にはブロックが入っていません。両方が有効な間も、タグやブロックは二重になりません
3. Cielos 1.0.55 以前の「ヒーローの見本」のテンプレートを使っている場合も、**先にこのプラグインの 1.2.0 以上を入れて**から、テーマを更新します。ページの設定はそのままで動きます
4. 「外観」→「カスタマイズ」→「サイト基本情報」で、共有用の画像を選びます。テーマに入っていた画像は使わなくなります

WordPress 6.0 以上、PHP 8.0 以上で動きます。

### 開発

ブロックは Vue で書いています。編集画面で Vue を動かす仕組みと、装飾やブロックの足し方は [docs/custom-blocks.md](docs/custom-blocks.md) にあります。

```bash
pnpm install
pnpm build                                       # ブロックを build/ に出力する
pnpm lint && pnpm typecheck
wp eval-file tests/seo.php                       # タグの中身を確かめる
wp eval-file tests/blocks.php                    # ブロックの登録を確かめる
wp eval-file tests/hero-showcase.php             # 見本ページのテンプレートを確かめる
bash tests/head.sh http://localhost:10008        # head のタグの数を確かめる
bash tests/head.sh http://localhost:10008 none   # プラグインを止めたとき
pnpm archive                                     # ビルドして配布用の zip を作る
```

## English

Activate it and it works. The only setting is the share image.

- Prints meta description, Open Graph and Twitter Card tags on posts, pages, archives and search results, but not on 404 pages
- Prints a canonical URL on posts, pages, the front page, the posts page and the first page of a category or tag. Elsewhere it is left out rather than guessed
- Lets you choose a share image for pages without a featured image under Appearance > Customize > Site Identity. Without one, no image tags are printed
- Removes tags most sites do not need from the `head`: RSD link, feed links, shortlink, the WordPress version and the emoji script
- Adds two blocks: "Uno テーマ見出し", a heading with 27 styles, and "Cielos Theme Block", a sample for developers. The heading styles come from the Cielos theme, so other themes show plain headings on the site
- Adds a page template, "Hero Showcase", that lists every hero of the Cielos theme on one page ([example](https://cielos.phantomoon.com/hero-showcase/)). It appears in the template list only while the Cielos theme is active

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, no SEO tags are printed. To turn them off yourself, add this line to a child theme:

```php
add_filter( 'cielos_companion_seo_enabled', '__return_false' );
```

Sites that turned the tags off with the theme's `cielos_seo_meta_enabled` filter stay off.

WordPress itself still prints a canonical URL on posts and pages. If your site prints its own, also add `remove_action( 'wp_head', 'rel_canonical' );`.

### Installation

1. Upload `cielos-companion-*.zip` from [Releases](https://github.com/annrie/cielos-companion/releases) under "Add Plugin" and activate it. The "Source code" zip has no built files, so the blocks do not appear
2. If you use Cielos 1.0.49 or older, **install and activate version 1.1.0 or later of this plugin first, and update the theme afterwards**. Version 1.0.0 does not include the blocks. Tags and blocks are not duplicated while both are in place
3. If you use the "Hero Showcase" page template of Cielos 1.0.55 or older, **install version 1.2.0 or later of this plugin first**, and update the theme afterwards. The page keeps working without changing its settings
4. Choose a share image under Appearance > Customize > Site Identity. The image built into the theme is no longer used

Requires WordPress 6.0 and PHP 8.0 or later.

### Development

The blocks are written in Vue. [docs/custom-blocks.md](docs/custom-blocks.md) (in Japanese) explains how Vue runs inside the editor and how to add styles and blocks.

```bash
pnpm install
pnpm build                                       # write the blocks to build/
pnpm lint && pnpm typecheck
wp eval-file tests/seo.php                       # check what the tags contain
wp eval-file tests/blocks.php                    # check how the blocks are registered
wp eval-file tests/hero-showcase.php             # check the Hero Showcase page template
bash tests/head.sh http://localhost:10008        # count the tags in the head
bash tests/head.sh http://localhost:10008 none   # with the plugin deactivated
pnpm archive                                     # build the blocks and the zip
```

## License

GPLv2 or later. The head cleanup is based on [FoundationPress](https://github.com/olefredrik/FoundationPress) (MIT License). The blocks include [Vue](https://github.com/vuejs/core) (MIT License).
