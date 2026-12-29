=== Cielos Companion ===
Contributors: annrie
Tags: seo, meta description, open graph, canonical
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds SEO meta tags and head cleanup to sites running the Cielos theme.

== Description ==

Themes should not handle SEO, so these features were moved out of the Cielos theme into this plugin. Activate it and it works. The only setting is the share image.

* Meta description, Open Graph and Twitter Card tags for posts, pages, archives and search results
* Canonical URL for posts, pages, the front page, the posts page and the first page of a category or tag. Elsewhere it is left out rather than guessed
* A share image for pages without a featured image, chosen under Appearance > Customize > Site Identity
* Removes tags most sites do not need from the head: RSD link, feed links, shortlink, the WordPress version and the emoji script

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, this plugin does not print any SEO tags.

テーマに SEO の機能を入れない方針に合わせて、Cielos テーマから分けたプラグインです。有効にすると働きます。設定は、共有用の画像だけです。

* 記事・固定ページ・一覧・検索結果に、説明文、OGP、Twitter Card のタグを出します
* 正規 URL は、記事・固定ページ・トップ・記事一覧と、カテゴリーやタグの1ページ目に出します。ほかのページでは、間違った URL を伝えないよう出しません
* アイキャッチの無いページで使う共有用の画像を、「外観」→「カスタマイズ」→「サイト基本情報」で選べます
* 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を head から外します

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。

== Installation ==

1. Upload the plugin and activate it.
2. If you use Cielos 1.0.48 or older, activate this plugin first and update the theme afterwards. The tags are not printed twice while both are in place.
3. Choose a share image under Appearance > Customize > Site Identity. The theme's built-in image is no longer used.

== Frequently Asked Questions ==

= How do I turn off the SEO tags? =

Add this to your child theme or a small plugin:

`add_filter( 'cielos_companion_seo_enabled', '__return_false' );`

The theme's old filter, `cielos_seo_meta_enabled`, still works.

WordPress itself still prints a canonical URL on posts and pages. If your site prints its own, remove that one too:

`remove_action( 'wp_head', 'rel_canonical' );`

= Does it work with other themes? =

Yes. Nothing in the plugin depends on the theme.

== Changelog ==

= 1.0.0 =
* First release. SEO meta tags and head cleanup moved from Cielos 1.0.48.
* The content of password-protected posts is no longer used as the meta description.
* No canonical URL on page 2 and later of archives, date and author archives, and search results. The theme printed the wrong one there.
* The size of the share image is the actual size of the image.
* The built-in share image was replaced with a setting.

== Credits ==

The head cleanup is based on FoundationPress by Ole Fredrik Lie (MIT License).
