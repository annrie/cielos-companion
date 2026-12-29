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

Themes should not handle SEO, so these features were moved out of the Cielos theme into this plugin. It has no settings: activate it and it works.

* Meta description, canonical URL, Open Graph and Twitter Card tags for posts, pages, archives and search results
* A default share image for pages without a featured image
* Removes tags most sites do not need from the head: RSD link, feed links, shortlink, the WordPress version and the emoji script

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, this plugin does not print any SEO tags.

テーマに SEO の機能を入れない方針に合わせて、Cielos テーマから分けたプラグインです。設定はありません。有効にすると働きます。

* 記事・固定ページ・一覧・検索結果に、説明文、正規 URL、OGP、Twitter Card のタグを出します
* アイキャッチの無いページには、共有用の既定の画像を使います
* 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を head から外します

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。

== Installation ==

1. Upload the plugin and activate it.
2. If you use Cielos 1.0.48 or older, activate this plugin first and update the theme afterwards. The tags are not printed twice while both are in place.

== Frequently Asked Questions ==

= How do I turn off the SEO tags? =

Add this to your child theme or a small plugin:

`add_filter( 'cielos_companion_seo_enabled', '__return_false' );`

= Does it work with other themes? =

Yes. Nothing in the plugin depends on the theme.

== Changelog ==

= 1.0.0 =
* First release. SEO meta tags and head cleanup moved from Cielos 1.0.48.
* The content of password-protected posts is no longer used as the meta description.

== Credits ==

The head cleanup is based on FoundationPress by Ole Fredrik Lie (MIT License).
