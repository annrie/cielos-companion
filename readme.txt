=== Cielos Companion ===
Contributors: annrie
Tags: seo, open graph, canonical, blocks, heading
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds SEO meta tags, head cleanup and custom blocks to sites running the Cielos theme.

== Description ==

Themes should not handle SEO or register blocks, so these features were moved out of the Cielos theme into this plugin. Activate it and it works. The only setting is the share image.

* Meta description, Open Graph and Twitter Card tags for posts, pages, archives and search results
* Canonical URL for posts, pages, the front page, the posts page and the first page of a category or tag. Elsewhere it is left out rather than guessed
* A share image for pages without a featured image, chosen under Appearance > Customize > Site Identity
* Removes tags most sites do not need from the head: RSD link, feed links, shortlink, the WordPress version and the emoji script
* Two blocks: a heading block with 27 styles and a small sample block for developers. The heading styles come from the Cielos theme, so other themes show plain headings on the site
* A page template, "Hero Showcase", that lists every hero of the Cielos theme on one page. It appears in the template list only while the Cielos theme is active

If Yoast SEO, All in One SEO, SEOPress, Rank Math or SEO SIMPLE PACK is active, this plugin does not print any SEO tags.

テーマに SEO の機能や独自ブロックを入れない方針に合わせて、Cielos テーマから分けたプラグインです。有効にすると働きます。設定は、共有用の画像だけです。

* 記事・固定ページ・一覧・検索結果に、説明文、OGP、Twitter Card のタグを出します
* 正規 URL は、記事・固定ページ・トップ・記事一覧と、カテゴリーやタグの1ページ目に出します。ほかのページでは、間違った URL を伝えないよう出しません
* アイキャッチの無いページで使う共有用の画像を、「外観」→「カスタマイズ」→「サイト基本情報」で選べます
* 多くのサイトで使わないタグ（RSD、フィードへのリンク、短縮 URL、WordPress の版、絵文字のスクリプト）を head から外します
* ブロックを2つ足します。27種類の装飾から選べる見出しと、開発者向けの小さな見本です。見出しの装飾は Cielos テーマが持っているので、ほかのテーマでは、公開された画面に装飾が付きません
* 固定ページのテンプレート「ヒーローの見本」を足します。Cielos テーマのヒーローを1ページに並べて見せるもので、Cielos テーマが有効なときだけ一覧に出ます

Yoast SEO、All in One SEO、SEOPress、Rank Math、SEO SIMPLE PACK のどれかが有効なときは、SEO のタグを出しません。

== Installation ==

1. Upload the plugin and activate it.
2. If you use Cielos 1.0.49 or older, install version 1.1.0 or later of this plugin first and update the theme afterwards. Tags and blocks are not duplicated while both are in place.
3. If you use the "Hero Showcase" page template of Cielos 1.0.55 or older, install version 1.2.0 or later of this plugin before you update the theme. The page keeps working without changing its settings.
4. Choose a share image under Appearance > Customize > Site Identity. The theme's built-in image is no longer used.

== Frequently Asked Questions ==

= How do I turn off the SEO tags? =

Add this to your child theme or a small plugin:

`add_filter( 'cielos_companion_seo_enabled', '__return_false' );`

The theme's old filter, `cielos_seo_meta_enabled`, still works.

WordPress itself still prints a canonical URL on posts and pages. If your site prints its own, remove that one too:

`remove_action( 'wp_head', 'rel_canonical' );`

= Does it work with other themes? =

Yes. The only part that needs Cielos is the look of the heading block. With other themes, its headings appear without decoration.

== Changelog ==

= 1.2.1 =
* The "Hero Showcase" page uses the same header as other pages. The header and the menu button stay on screen near the footer, and the current menu item is easier to read in light mode. Needs Cielos 1.1.2 or later for the solid header color; update the theme first.
* Fixed: after the address bar showed or hid while the mobile menu was open, the row of sample links moved down the page.

= 1.2.0 =
* Added the "Hero Showcase" page template from Cielos 1.0.55. Pages that use it keep working. While an older Cielos is active, the theme's own template is used.

= 1.1.1 =
* Security: hardened how the heading block removes its own `span` wrapper. In older browsers, a crafted heading saved by another author could have turned into unsafe HTML when recovered in the editor.

= 1.1.0 =
* Added the two blocks from Cielos 1.0.49 (`uno/theme-heading` and `uno/my-block`). Existing posts keep working. While an older Cielos is active, the theme's own blocks are used.
* Fixed: headings containing `&` or `<` showed entities or broke the block when reopened.
* Fixed: undo and redo of the heading text did not show in the editor.

= 1.0.0 =
* First release. SEO meta tags and head cleanup moved from Cielos 1.0.48.
* The content of password-protected posts is no longer used as the meta description.
* No canonical URL on page 2 and later of archives, date and author archives, and search results. The theme printed the wrong one there.
* The size of the share image is the actual size of the image.
* The built-in share image was replaced with a setting.

== Credits ==

The blocks include [Vue](https://github.com/vuejs/core) (MIT License). The source is in the [GitHub repository](https://github.com/annrie/cielos-companion).

The head cleanup is based on FoundationPress by Ole Fredrik Lie (MIT License).
