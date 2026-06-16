<?php
/**
 * Call to action band with the "Start a project" contact form.
 *
 * @package Avonix_Studio
 */

$avonix_budgets = avonix_budget_ranges();
$avonix_status  = isset( $_GET['avonix'] ) ? sanitize_key( wp_unslash( $_GET['avonix'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<section id="start" class="avx-cta">
	<div class="avx-container avx-cta__grid">
		<div class="avx-cta__intro">
			<p class="eyebrow avx-cta__eyebrow avx-reveal"><?php esc_html_e( 'Start a project', 'avonix-studio' ); ?></p>
			<h2 class="avx-cta__title font-display avx-reveal" data-avx-delay="0.05"><?php esc_html_e( 'Have a store that should be doing more?', 'avonix-studio' ); ?></h2>
			<p class="avx-cta__sub avx-reveal" data-avx-delay="0.1"><?php esc_html_e( 'Tell us what you are building. We will tell you what we would do.', 'avonix-studio' ); ?></p>
		</div>

		<div class="avx-cta__form-wrap">
			<?php if ( 'sent' === $avonix_status ) : ?>
				<p class="avx-cta__notice avx-cta__notice--ok" role="status">
					<?php esc_html_e( 'Brief received. Krishna will reply within 24 hours.', 'avonix-studio' ); ?>
				</p>
			<?php elseif ( 'error' === $avonix_status ) : ?>
				<p class="avx-cta__notice avx-cta__notice--err" role="alert">
					<?php esc_html_e( 'Something went wrong. Please check the form and try again.', 'avonix-studio' ); ?>
				</p>
			<?php endif; ?>

			<form class="avx-cta__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-avx-form>
				<input type="hidden" name="action" value="avonix_contact" />
				<input type="hidden" name="_avonix_redirect" value="<?php echo esc_url( home_url( '/' ) ); ?>" />
				<?php wp_nonce_field( 'avonix_contact', 'avonix_contact_nonce' ); ?>

				<p class="avx-cta__hp" aria-hidden="true">
					<label>Website<input type="text" name="avonix_website" tabindex="-1" autocomplete="off" /></label>
				</p>

				<label class="avx-field">
					<span class="avx-sr-only"><?php esc_html_e( 'Name', 'avonix-studio' ); ?></span>
					<input required name="name" type="text" placeholder="<?php esc_attr_e( 'Name', 'avonix-studio' ); ?>" />
				</label>
				<label class="avx-field">
					<span class="avx-sr-only"><?php esc_html_e( 'Email', 'avonix-studio' ); ?></span>
					<input required name="email" type="email" placeholder="<?php esc_attr_e( 'Email', 'avonix-studio' ); ?>" />
				</label>
				<label class="avx-field avx-field--full">
					<span class="avx-sr-only"><?php esc_html_e( 'Store URL or what you are building', 'avonix-studio' ); ?></span>
					<input name="store" type="text" placeholder="<?php esc_attr_e( 'Store URL or what you are building', 'avonix-studio' ); ?>" />
				</label>
				<label class="avx-field">
					<span class="avx-sr-only"><?php esc_html_e( 'Budget range', 'avonix-studio' ); ?></span>
					<select required name="budget" class="avx-select">
						<option value="" disabled selected><?php esc_html_e( 'Budget range', 'avonix-studio' ); ?></option>
						<?php foreach ( $avonix_budgets as $budget ) : ?>
							<option value="<?php echo esc_attr( $budget ); ?>"><?php echo esc_html( $budget ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="avx-field">
					<span class="avx-sr-only"><?php esc_html_e( 'Timing', 'avonix-studio' ); ?></span>
					<input name="timing" type="text" placeholder="<?php esc_attr_e( 'Timing', 'avonix-studio' ); ?>" />
				</label>
				<label class="avx-field avx-field--full">
					<span class="avx-sr-only"><?php esc_html_e( 'A short message', 'avonix-studio' ); ?></span>
					<textarea name="message" rows="4" placeholder="<?php esc_attr_e( 'A short message', 'avonix-studio' ); ?>"></textarea>
				</label>
				<button type="submit" class="avx-btn avx-btn--primary avx-btn--lg avx-field--full"><?php esc_html_e( 'Start a project', 'avonix-studio' ); ?></button>
			</form>
		</div>
	</div>
</section>
