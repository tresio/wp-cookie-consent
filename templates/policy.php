<?php
/**
 * Cookie policy text, ported from the CMS cookie_policy.twig. Sections 1 to 7 come from
 * S3CC_Settings::POLICY_SECTIONS, or the site's own text for a section (Settings → Cookie Consent → Policy text).
 *
 * @var array  $s
 * @var string $name
 * @var string $privacy
 * @var array  $sections S3CC_Settings::policy_sections()
 */
defined( 'ABSPATH' ) || exit;
$s3cc_site = home_url( '/' );
?>
<div class="s3-cookie-policy">
	<?php if ( $s['policy_updated'] ) : ?>
		<p><em>Last updated: <?php echo esc_html( $s['policy_updated'] ); ?></em></p>
	<?php endif; ?>
	<p>This Cookie Policy explains how <?php echo esc_html( $name ); ?> ("we," "us," or "our") uses cookies and similar technologies on the following website:</p>
	<ul>
		<li><a href="<?php echo esc_url( $s3cc_site ); ?>"><?php echo esc_html( untrailingslashit( $s3cc_site ) ); ?></a></li>
	</ul>
	<p>This Cookie Policy should be read alongside our <a href="<?php echo esc_url( $privacy ); ?>">Website Privacy Policy</a>.</p>

	<?php foreach ( array_values( $sections ) as $s3cc_i => $s3cc_section ) : ?>
		<h2><?php echo (int) ( $s3cc_i + 1 ) . '. ' . esc_html( $s3cc_section['title'] ); ?></h2>
		<?php echo $s3cc_section['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- policy_sections() kses a site's own text. ?>

	<?php endforeach; ?>

	<h2>8. Contact Us</h2>
	<p>If you have questions about our use of cookies or this Cookie Policy, please contact:</p>
	<div class="contact">
		<p><strong><?php echo esc_html( $name ); ?></strong></p>
		<?php if ( $s['policy_address'] ) : ?>
			<div class="address"><?php echo wp_kses_post( wpautop( $s['policy_address'] ) ); ?></div>
		<?php endif; ?>
		<?php if ( $s['policy_phone'] ) : ?>
			<p>Phone: <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $s['policy_phone'] ) ); ?>"><?php echo esc_html( $s['policy_phone'] ); ?></a></p>
		<?php endif; ?>
		<?php if ( $s['policy_email'] ) : ?>
			<p>Email: <a href="mailto:<?php echo esc_attr( $s['policy_email'] ); ?>"><?php echo esc_html( $s['policy_email'] ); ?></a></p>
		<?php else : ?>
			<p>Or reach us through our <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">contact page</a>.</p>
		<?php endif; ?>
	</div>
</div>
