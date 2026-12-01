<?php
/**
 * The basket is the order, and is held to it.
 *
 * One card is written for each person. What somebody pays for is
 * therefore decided by who is on their occasion or campaign, and the
 * basket is only that sum written down: a line for each design, for as
 * many cards as that design was given.
 *
 * WooCommerce does not know this. It offers a remove link and a quantity
 * box on every line, as it would for a shop selling jars of jam — and a
 * line taken out here is not a jar put back on the shelf. It is the
 * people who were to be sent that design left with no card, on an order
 * that then starts and says nothing; or thirty cards paid for as twelve,
 * at the wrong rate.
 *
 * So: the controls are taken off; anything that changes one of our lines
 * anyway is put right at once; the basket is checked again at the door
 * before any money is taken; and beside the cards is the way back to
 * where the order can be changed properly, with the price following.
 *
 * A card sent from the public page is its own order, one line, so it may
 * be taken out whole. Its quantity is held the same way.
 *
 * @package CardsCo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keeps basket lines equal to the orders they stand for.
 */
class CardsCo_Basket {

	/** Late enough on render_block to come after everything WooCommerce does to its own blocks. */
	const AFTER_WOO = 99999;

	/** @var int Above zero while the plugin itself is changing the basket. */
	protected static $ours = 0;

	/** @var bool Whether the note beside the cards has been printed on this page. */
	protected static $shown = false;

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public static function init() {
		// The controls.
		add_filter( 'woocommerce_cart_item_remove_link', array( __CLASS__, 'no_remove_link' ), 20, 2 );
		add_filter( 'woocommerce_cart_item_quantity', array( __CLASS__, 'fixed_quantity' ), 20, 3 );
		add_filter( 'woocommerce_store_api_product_quantity_editable', array( __CLASS__, 'not_editable' ), 20, 3 );

		// Whatever gets past them.
		add_action( 'woocommerce_cart_item_removed', array( __CLASS__, 'removed' ), 20, 2 );
		add_action( 'woocommerce_after_cart_item_quantity_update', array( __CLASS__, 'changed' ), 20, 0 );
		add_action( 'woocommerce_check_cart_items', array( __CLASS__, 'at_the_door' ), 5, 0 );

		// The way back.
		add_action( 'woocommerce_before_cart', array( __CLASS__, 'print_note' ), 5 );
		add_action( 'woocommerce_before_checkout_form', array( __CLASS__, 'print_note' ), 5 );
		/*
		 * Last, and it has to be. WooCommerce finishes its own work on the
		 * basket and checkout blocks' markup through this same filter, and
		 * expects what it is handed to begin with the block. Put in front
		 * any earlier, the note took that place: on WooCommerce 11 the
		 * checkout then drew its grey placeholders and never filled them in.
		 */
		add_filter( 'render_block', array( __CLASS__, 'note_on_block' ), self::AFTER_WOO, 2 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
	}

	/**
	 * Mark a stretch of code as the plugin's own change to the basket.
	 *
	 * Filling the basket, emptying it for the next order — those are not a
	 * customer taking a card out, and must not be undone.
	 *
	 * @param bool $yes True going in, false coming out.
	 * @return void
	 */
	public static function ours( $yes ) {
		self::$ours = max( 0, self::$ours + ( $yes ? 1 : -1 ) );
	}

	/**
	 * Which order a basket line belongs to.
	 *
	 * @param mixed $line A basket line.
	 * @return array{0:string,1:int}|null The kind — occasion, campaign or send — and its id.
	 */
	public static function of( $line ) {
		if ( ! is_array( $line ) ) {
			return null;
		}

		if ( isset( $line[ CardsCo_Checkout::PROGRAMME ] ) ) {
			return array( 'occasion', (int) $line[ CardsCo_Checkout::PROGRAMME ] );
		}

		if ( isset( $line[ CardsCo_Checkout::CAMPAIGN ] ) ) {
			return array( 'campaign', (int) $line[ CardsCo_Checkout::CAMPAIGN ] );
		}

		if ( isset( $line[ CardsCo_Send::LINE ] ) ) {
			return array( 'send', 0 );
		}

		return null;
	}

	/**
	 * No remove link on an occasion's or a campaign's cards.
	 *
	 * @param string $link The link.
	 * @param string $key  The line's key.
	 * @return string
	 */
	public static function no_remove_link( $link, $key ) {
		$line = self::cart() ? WC()->cart->get_cart_item( $key ) : null;
		$of   = self::of( $line );

		return $of && 'send' !== $of[0] ? '' : $link;
	}

	/**
	 * The quantity as a number, not a box to type in.
	 *
	 * @param string $box  The quantity field.
	 * @param string $key  The line's key.
	 * @param array  $line The line.
	 * @return string
	 */
	public static function fixed_quantity( $box, $key, $line = array() ) {
		if ( ! self::of( $line ) ) {
			return $box;
		}

		return sprintf( '<span class="cc-basket-qty">%s</span>', esc_html( number_format_i18n( (int) $line['quantity'] ) ) );
	}

	/**
	 * The same, for the block basket and checkout.
	 *
	 * @param bool   $editable Whether the quantity may be changed.
	 * @param object $product  The product.
	 * @param array  $line     The line.
	 * @return bool
	 */
	public static function not_editable( $editable, $product = null, $line = array() ) {
		return self::of( $line ) ? false : $editable;
	}

	/**
	 * A line was taken out.
	 *
	 * The basket no longer has it to be found, so which order it belonged
	 * to is read from what WooCommerce keeps of a removed line.
	 *
	 * @param string $key  The line's key.
	 * @param object $cart The basket.
	 * @return void
	 */
	public static function removed( $key, $cart = null ) {
		if ( self::$ours ) {
			return;
		}

		$was = is_object( $cart ) && isset( $cart->removed_cart_contents[ $key ] ) ? $cart->removed_cart_contents[ $key ] : null;
		$of  = self::of( $was );

		self::mend( $of && 'send' !== $of[0] ? array( $of[0] . ':' . $of[1] ) : array() );
	}

	/**
	 * A line's quantity was changed.
	 *
	 * @return void
	 */
	public static function changed() {
		if ( ! self::$ours ) {
			self::mend();
		}
	}

	/**
	 * At the door: checked once more before the basket is shown or paid for.
	 *
	 * @return void
	 */
	public static function at_the_door() {
		self::mend( array(), self::paying() );
	}

	/**
	 * Is this request somebody pressing the button that pays?
	 *
	 * @return bool
	 */
	protected static function paying() {
		// phpcs:disable WordPress.Security.NonceVerification -- reading which request this is, not acting on it.
		if ( isset( $_GET['wc-ajax'] ) && 'checkout' === sanitize_key( wp_unslash( $_GET['wc-ajax'] ) ) ) {
			return true;
		}

		if ( isset( $_POST['woocommerce-process-checkout-nonce'] ) || isset( $_POST['woocommerce_checkout_place_order'] ) ) {
			return true;
		}
		// phpcs:enable WordPress.Security.NonceVerification

		$uri    = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		return 'POST' === $method && false !== strpos( $uri, 'wc/store' ) && 1 === preg_match( '~/checkout(\?|/|$)~', $uri );
	}

	/**
	 * Make the basket equal to the orders in it.
	 *
	 * Asked afresh each time, from the people on the order as they are
	 * now — so this also catches somebody who added people in another tab
	 * after the basket was filled, and would otherwise have paid for
	 * fewer cards than will be written.
	 *
	 * @param string[] $also   Orders to look at that may have no line left: kind:id.
	 * @param bool     $paying Whether money is about to be taken. If the basket
	 *                         had to change then, the payment stops so the
	 *                         total is seen before it is paid.
	 * @return bool Whether anything had to be put right.
	 */
	public static function mend( array $also = array(), $paying = false ) {
		if ( self::$ours || ! self::cart() ) {
			return false;
		}

		/*
		 * Everything from here is the plugin's own doing. Marked once for
		 * the whole of it, so that taking lines out and putting them back
		 * can never be mistaken for the customer and set this off again
		 * from inside itself.
		 */
		self::ours( true );

		try {
			$said = self::put_right( $also );
		} finally {
			self::ours( false );
		}

		if ( $said && $paying ) {
			$said[] = __( 'Your basket has been put right. Check the total, then pay.', 'cardsco' );
		}

		$type = $paying ? 'error' : 'notice';

		foreach ( array_unique( $said ) as $message ) {
			if ( function_exists( 'wc_has_notice' ) && ! wc_has_notice( $message, $type ) ) {
				wc_add_notice( $message, $type );
			}
		}

		return (bool) $said;
	}

	/**
	 * The work of mend(): compare, and change what differs.
	 *
	 * @param string[] $also Orders to look at that may have no line left.
	 * @return string[] What to tell the customer; empty when nothing changed.
	 */
	protected static function put_right( array $also ) {
		$have = array();
		$said = array();

		foreach ( WC()->cart->get_cart() as $key => $line ) {
			$of = self::of( $line );

			if ( ! $of ) {
				continue;
			}

			if ( 'send' === $of[0] ) {
				$want = CardsCo_Send::ordering( (array) $line[ CardsCo_Send::LINE ] );

				if ( (int) $line['quantity'] !== (int) $want ) {
					WC()->cart->set_quantity( $key, (int) $want, true );

					$said[] = __( 'One card is written for each person, so the number of cards cannot be changed here.', 'cardsco' );
				}

				continue;
			}

			$product = isset( $line['product_id'] ) ? (int) $line['product_id'] : 0;
			$id      = $of[0] . ':' . $of[1];

			$have[ $id ][ $product ] = ( $have[ $id ][ $product ] ?? 0 ) + (int) $line['quantity'];
		}

		/* An order whose only line was the one removed is not in the basket to be found. */
		foreach ( $also as $id ) {
			if ( ! isset( $have[ $id ] ) ) {
				$have[ $id ] = array();
			}
		}

		foreach ( $have as $id => $lines ) {
			list( $kind, $of ) = explode( ':', $id );

			$want = self::wanted( $kind, (int) $of );

			if ( is_wp_error( $want ) ) {
				/* It cannot be bought as it stands: nothing of it stays to be paid for. */
				if ( $lines ) {
					self::clear( $kind, (int) $of );
					$said[] = $want->get_error_message();
				}

				continue;
			}

			ksort( $want );
			ksort( $lines );

			if ( $want === $lines ) {
				continue;
			}

			self::clear( $kind, (int) $of );
			self::fill( $kind, (int) $of, $want );

			$said[] = __( 'One card is written for each person, so cards cannot be removed here. To change the cards or who gets one, use “Edit this order”.', 'cardsco' );
		}

		return $said;
	}

	/**
	 * What an order's basket must hold: product id to quantity.
	 *
	 * @param string $kind occasion or campaign.
	 * @param int    $id   Its id.
	 * @return array<int,int>|WP_Error
	 */
	protected static function wanted( $kind, $id ) {
		$gone = new WP_Error( 'cardsco_gone', __( 'That order is no longer there to pay for, so it has been taken out of your basket.', 'cardsco' ) );

		if ( 'occasion' === $kind ) {
			$programme = CardsCo_Programme::get( $id );
			$lines     = $programme ? CardsCo_Checkout::programme_lines( $programme ) : $gone;
		} else {
			$campaign = CardsCo_Campaign::get( $id );

			/* Once it has left draft it has been paid for. Nothing of it belongs in a basket. */
			if ( ! $campaign || 'draft' !== (string) $campaign['status'] ) {
				return $gone;
			}

			/* Counted afresh, as paying does: the people as they are now. */
			$campaign = CardsCo_Campaign::recount( $id );
			$lines    = $campaign ? CardsCo_Checkout::campaign_lines( $campaign ) : $gone;
		}

		if ( is_wp_error( $lines ) ) {
			return $lines;
		}

		$want = array();

		foreach ( $lines as $line ) {
			$product = (int) ( $line['product'] ?? $line[0] );
			$qty     = (int) ( $line['qty'] ?? $line[1] );

			$want[ $product ] = ( $want[ $product ] ?? 0 ) + $qty;
		}

		return $want;
	}

	/**
	 * Take an order's lines out.
	 *
	 * @param string $kind occasion or campaign.
	 * @param int    $id   Its id.
	 * @return void
	 */
	protected static function clear( $kind, $id ) {
		if ( 'occasion' === $kind ) {
			CardsCo_Checkout::forget( $id );
		} else {
			CardsCo_Checkout::forget_campaign( $id );
		}
	}

	/**
	 * Put an order's lines in.
	 *
	 * @param string         $kind occasion or campaign.
	 * @param int            $id   Its id.
	 * @param array<int,int> $want Product id to quantity.
	 * @return void
	 */
	protected static function fill( $kind, $id, array $want ) {
		$mark = 'occasion' === $kind ? CardsCo_Checkout::PROGRAMME : CardsCo_Checkout::CAMPAIGN;

		self::ours( true );
		CardsCo_Shop::adding_ours( true );

		try {
			foreach ( $want as $product => $qty ) {
				CardsCo_Catalogue::ensure_uncapped( (int) $product );
				WC()->cart->add_to_cart( (int) $product, (int) $qty, 0, array(), array( $mark => (int) $id ) );
			}
		} finally {
			CardsCo_Shop::adding_ours( false );
			self::ours( false );
		}
	}

	/**
	 * The orders in the basket, for the note beside them.
	 *
	 * @return array[] Each: name, cards, links (label to address).
	 */
	public static function orders() {
		if ( ! self::cart() ) {
			return array();
		}

		$found = array();

		foreach ( WC()->cart->get_cart() as $line ) {
			$of = self::of( $line );

			if ( ! $of || 'send' === $of[0] ) {
				continue;
			}

			$id = $of[0] . ':' . $of[1];

			if ( ! isset( $found[ $id ] ) ) {
				$found[ $id ] = array( 'kind' => $of[0], 'id' => $of[1], 'cards' => 0 );
			}

			$found[ $id ]['cards'] += (int) $line['quantity'];
		}

		$orders = array();

		foreach ( $found as $one ) {
			$links = array();

			if ( 'occasion' === $one['kind'] ) {
				$row  = CardsCo_Programme::get( $one['id'] );
				$name = $row ? (string) $row['name'] : '';
				$page = (string) CardsCo_Shortcodes::page_for( 'cardsco_setup' );
				$arg  = CardsCo_Setup::ARG;
				$open = $row && 'draft' === (string) $row['status'];
				$list = (string) CardsCo_Shortcodes::page_for( 'cardsco_occasions' );
			} else {
				$row  = CardsCo_Campaign::get( $one['id'] );
				$name = $row ? (string) $row['name'] : '';
				$page = (string) CardsCo_Shortcodes::page_for( 'cardsco_campaigns' );
				$arg  = CardsCo_Builder::ARG;
				$open = $row && 'draft' === (string) $row['status'];
				$list = $page;
			}

			if ( $open && '' !== $page ) {
				$links[ __( 'Change the cards', 'cardsco' ) ]      = add_query_arg( array( $arg => $one['id'], 'step' => 3 ), $page );
				$links[ __( 'Change who gets one', 'cardsco' ) ] = add_query_arg( array( $arg => $one['id'], 'step' => 2 ), $page );
			} elseif ( '' !== $list ) {
				$links[ 'occasion' === $one['kind'] ? __( 'Back to your occasions', 'cardsco' ) : __( 'Back to your campaigns', 'cardsco' ) ] = $list;
			}

			$orders[] = array(
				'name'  => $name,
				'cards' => (int) $one['cards'],
				'links' => $links,
			);
		}

		return $orders;
	}

	/**
	 * The note beside the cards: why they are fixed, and the way to change them.
	 *
	 * @return string
	 */
	public static function note() {
		$orders = self::orders();

		if ( ! $orders ) {
			return '';
		}

		ob_start();
		include CARDSCO_PATH . 'includes/front/partial-basket-note.php';

		return (string) ob_get_clean();
	}

	/**
	 * Print it, once on a page.
	 *
	 * @return void
	 */
	public static function print_note() {
		if ( self::$shown ) {
			return;
		}

		$note = self::note();

		if ( '' !== $note ) {
			self::$shown = true;
			echo $note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the partial.
		}
	}

	/**
	 * The same above the block basket and block checkout.
	 *
	 * @param string $html  The block.
	 * @param array  $block What it is.
	 * @return string
	 */
	public static function note_on_block( $html, $block ) {
		$name = is_array( $block ) && isset( $block['blockName'] ) ? (string) $block['blockName'] : '';

		if ( self::$shown || ! in_array( $name, array( 'woocommerce/cart', 'woocommerce/checkout' ), true ) ) {
			return $html;
		}

		$note = self::note();

		if ( '' === $note ) {
			return $html;
		}

		self::$shown = true;

		return $note . $html;
	}

	/**
	 * Mark the page, so the block basket's own remove link can be hidden.
	 *
	 * @param string[] $classes The body's classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		if ( self::orders() ) {
			$classes[] = 'cc-basket-fixed';
		}

		return $classes;
	}

	/**
	 * Is there a basket to look at?
	 *
	 * @return bool
	 */
	protected static function cart() {
		return function_exists( 'WC' ) && WC() && ! is_null( WC()->cart );
	}
}
