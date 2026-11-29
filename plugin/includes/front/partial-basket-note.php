<?php
/**
 * Beside the cards in the basket and at the checkout: why they are fixed,
 * and the way back to where they can be changed.
 *
 * @package CardsCo
 *
 * @var array[] $orders Each: name, cards, links (label to address).
 */

defined( 'ABSPATH' ) || exit;
?>
<?php foreach ( $orders as $cc_order ) : ?>
	<section class="cc-basket-note">
		<p class="cc-basket-note-head">
			<?php
			$cc_cards = sprintf(
				/* translators: %s: how many. */
				_n( '%s card, for %s person', '%s cards, for %s people', $cc_order['cards'], 'cardsco' ),
				number_format_i18n( $cc_order['cards'] ),
				number_format_i18n( $cc_order['cards'] )
			);

			echo esc_html( '' !== $cc_order['name'] ? $cc_order['name'] . ' — ' . $cc_cards : $cc_cards );
			?>
		</p>
		<p class="cc-basket-note-blurb">
			<?php esc_html_e( 'One card is written for each person, so the cards can’t be removed or changed here. Edit this order instead and the price follows.', 'cardsco' ); ?>
		</p>

		<?php if ( $cc_order['links'] ) : ?>
			<p class="cc-basket-note-go">
				<span class="cc-basket-note-label"><?php esc_html_e( 'Edit this order:', 'cardsco' ); ?></span>
				<?php foreach ( $cc_order['links'] as $cc_label => $cc_to ) : ?>
					<a class="cc-basket-note-link" href="<?php echo esc_url( $cc_to ); ?>"><?php echo esc_html( $cc_label ); ?></a>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
	</section>
<?php endforeach; ?>
