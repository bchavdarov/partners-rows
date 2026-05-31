<?php
/**
 * Plugin Name: Partners Rows
 * Description: Display a Bootstrap partner row using Media Library images. Shortcode: [partners_row ids="12,34,56" links="https://a.com,https://b.com,https://c.com"]
 * Version: 1.1.0
 * Author: Datteq Ltd.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Get image URL from attachment ID.
 */
function pr_get_image_url( $id ) {
	$url = wp_get_attachment_image_url( $id, 'large' );
	return $url ? $url : '';
}

/**
 * Shortcode:
 * [partners_row ids="12,34,56" links="https://a.com,https://b.com,https://c.com"]
 */
function pr_partners_row( $atts ) {

	$atts = shortcode_atts(
		[
			'ids'   => '',
			'links' => '',
		],
		$atts,
		'partners_row'
	);

	$ids   = array_filter( array_map( 'trim', explode( ',', $atts['ids'] ) ) );
	$links = array_map( 'trim', explode( ',', $atts['links'] ) );

	if ( empty( $ids ) ) {
		return '';
	}

	ob_start();
	?>

	<style>
		.partner-item {
			display: flex;
			flex-direction: column;
			height: 100%;
		}

		.partner-card {
			background: #fff;
			border: 1px solid #dee2e6;
			border-radius: 0.75rem;
			overflow: hidden;
			transition: all 0.3s ease;
		}

		.partner-card:hover {
			transform: translateY(-4px);
			box-shadow: 0 0.5rem 1rem rgba(0,0,0,.1);
		}

		.logo-wrapper {
			aspect-ratio: 1 / 1;
			overflow: hidden;
		}

		.logo-wrapper img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.partner-caption {
			margin-top: .75rem;
			text-align: center;
			font-weight: 600;
			color: #495057;
		}

		.partner-link {
			text-decoration: none;
			color: inherit;
			display: block;
		}
	</style>

	<div class="container my-4">
		<div class="row g-4">

			<?php foreach ( $ids as $i => $id ) :

				$id = absint( $id );

				$img = pr_get_image_url( $id );

				if ( ! $img ) {
					continue;
				}

				$caption = get_the_title( $id );
				$link    = $links[ $i ] ?? '';
				?>

				<div class="col-12 col-md-6 col-lg-3">
					<div class="partner-item">

						<?php if ( ! empty( $link ) ) : ?>
							<a
								class="partner-link"
								href="<?php echo esc_url( $link ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							>
						<?php endif; ?>

							<div class="partner-card">
								<div class="logo-wrapper">
									<img
										src="<?php echo esc_url( $img ); ?>"
										alt="<?php echo esc_attr( $caption ); ?>"
									>
								</div>
							</div>

						<?php if ( ! empty( $link ) ) : ?>
							</a>
						<?php endif; ?>

						<div class="partner-caption">
							<?php echo esc_html( $caption ); ?>
						</div>

					</div>
				</div>

			<?php endforeach; ?>

		</div>
	</div>

	<?php

	return ob_get_clean();
}

add_shortcode( 'partners_row', 'pr_partners_row' );