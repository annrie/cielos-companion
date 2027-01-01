<?php
/**
 * ヒーローの見本を並べるページ。見本の一覧は includes/hero-showcase.php にある。
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 調整中に古いファイルの参照を掴まないよう、このページはキャッシュさせない
if ( ! defined( 'DONOTCACHEPAGE' ) ) {
	define( 'DONOTCACHEPAGE', true );
}
nocache_headers();

$cielos_companion_samples = cielos_companion_hero_samples();

get_header();
?>

<nav class="hero-showcase-nav">
	<div class="hero-showcase-nav-inner">
		<div class="hero-showcase-nav-list">
			<?php foreach ( $cielos_companion_samples as $cielos_companion_sample ) : ?>
				<a href="#hero-<?php echo esc_attr( $cielos_companion_sample['id'] ); ?>" class="hero-showcase-nav-link"><?php echo esc_html( $cielos_companion_sample['label'] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</nav>

<main id="main" tabindex="-1">
	<?php foreach ( $cielos_companion_samples as $cielos_companion_sample ) : ?>
		<div id="hero-<?php echo esc_attr( $cielos_companion_sample['id'] ); ?>" class="hero-showcase-anchor">
			<div class="hero-showcase-label">
				<span><?php echo esc_html( $cielos_companion_sample['description'] ); ?></span>
			</div>
			<?php cielos_hero_mount( $cielos_companion_sample['id'], $cielos_companion_sample['sample'] ?? array() ); ?>
		</div>
	<?php endforeach; ?>
</main>

<?php
get_footer();
