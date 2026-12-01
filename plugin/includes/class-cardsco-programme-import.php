<?php
/**
 * The small import inside the occasion setup.
 *
 * Step 2 asks for very little: a name and the day and month. That is a much
 * narrower job than the full four step import, so it gets its own path rather
 * than dragging someone through column mapping for three columns. The reading
 * and date handling underneath are the same tested pieces.
 *
 * @package CardsCo
 */

defined( 'ABSPATH' ) || exit;

class CardsCo_Programme_Import {

	/**
	 * Header names accepted for each field.
	 *
	 * @return array<string, string[]>
	 */
	public static function columns( $occasion_label = '' ) {
		/*
		 * The occasion names its own date column.
		 *
		 * The template offered on the step heads that column with the
		 * occasion's label — "Welcome", "Thank You" — and the mapper did
		 * not know those words, so a file made from our own template came
		 * back with every date missing and nobody told you why.
		 */
		$dates = array( 'birthday', 'date of birth', 'dob', 'birth date', 'date', 'anniversary', 'start date' );

		if ( '' !== (string) $occasion_label ) {
			array_unshift( $dates, strtolower( (string) $occasion_label ) );
			$dates[] = strtolower( (string) $occasion_label ) . ' date';
		}

		return array(
			'first_name' => array( 'first name', 'firstname', 'first', 'forename', 'given name' ),
			'last_name'  => array( 'last name', 'lastname', 'last', 'surname', 'family name' ),
			'full_name'  => array( 'name', 'full name', 'employee name', 'person' ),
			'date'       => $dates,
			'email'      => array( 'email', 'e-mail', 'email address' ),

			/*
			 * Where the card goes, when the cards go to people rather than
			 * to one office. These were not read at all, so a list uploaded
			 * with addresses on it lost them without a word, and step 5
			 * then had nothing to show.
			 *
			 * Three address lines because that is what the recipient form
			 * holds and what a UK address usually needs; anything beyond
			 * them is joined on.
			 */
			'address_1'  => array( 'address', 'address 1', 'address line 1', 'address1', 'street', 'street address' ),
			'address_2'  => array( 'address 2', 'address line 2', 'address2' ),
			'address_3'  => array( 'address 3', 'address line 3', 'address3', 'town', 'city' ),
			'postcode'   => array( 'postcode', 'post code', 'postal code', 'zip', 'zip code' ),
			'country'    => array( 'country' ),
		);
	}

	/**
	 * The example file offered on the step.
	 *
	 * @param array $programme Programme row.
	 * @return string CSV body.
	 */
	public static function template( array $programme ) {
		$type  = CardsCo_Category::primary_type( $programme['category'], (int) $programme['company_id'] );
		$label = $type ? strtolower( $type['label'] ) : __( 'date', 'cardsco' );

		$rows = array(
			array( 'First name', 'Last name', ucfirst( $label ) ),
			array( 'Tunde', 'Bakare', '14 November' ),
			array( 'Hannah', 'Lee', '03/11' ),
			array( 'Marcus', 'Reid', '1990-12-16' ),
		);

		$out = '';

		foreach ( $rows as $row ) {
			$out .= implode( ',', $row ) . "\n";
		}

		return $out;
	}

	/**
	 * Read an uploaded list into a programme.
	 *
	 * Creates anybody new, attaches the date, and puts everyone in the
	 * programme. Somebody already on the company's list is matched rather
	 * than duplicated.
	 *
	 * @param int   $programme_id Programme ID.
	 * @param array $file One entry from $_FILES.
	 * @return array|WP_Error Summary.
	 */
	public static function run( $programme_id, array $file ) {
		$programme = CardsCo_Programme::get( $programme_id );

		if ( ! $programme ) {
			return new WP_Error( 'cardsco_import_programme', __( 'That occasion could not be found.', 'cardsco' ) );
		}

		$path = self::stash( $file );

		if ( is_wp_error( $path ) ) {
			return $path;
		}

		return self::read_file( $programme_id, $path );
	}

	/**
	 * Take an uploaded file off the request and put it somewhere readable.
	 *
	 * Separate from run() because campaigns need the same checks: that there
	 * really was an upload, that it is a CSV and not a spreadsheet somebody
	 * renamed, and that it lands somewhere the reader can open.
	 *
	 * @param array $file One entry from $_FILES.
	 * @return string|WP_Error Absolute path to the saved file.
	 */
	public static function stash( array $file ) {
		$allowed = CardsCo_Import::accept_list( $file );

		if ( is_wp_error( $allowed ) ) {
			return $allowed;
		}

		$dir = CardsCo_Import::storage_dir();

		if ( is_wp_error( $dir ) ) {
			return $dir;
		}

		$path = trailingslashit( $dir ) . wp_generate_password( 20, false, false ) . '.csv';

		if ( ! move_uploaded_file( $file['tmp_name'], $path ) ) {
			return new WP_Error( 'cardsco_import_move', __( 'The file could not be saved.', 'cardsco' ) );
		}

		// Readable by the web user and nobody else, and never runnable.
		@chmod( $path, 0600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors

		return $path;
	}

	/**
	 * Read a list that is already on disk into a programme.
	 *
	 * Split out from run() so the reading can be exercised without an actual
	 * HTTP upload: everything interesting happens here, and run() only does
	 * the upload checks around it.
	 *
	 * @param int    $programme_id Programme ID.
	 * @param string $path Absolute path to a readable CSV.
	 * @param bool   $delete Remove the file afterwards.
	 * @return array|WP_Error Summary.
	 */
	public static function read_file( $programme_id, $path, $delete = true ) {
		$programme = CardsCo_Programme::get( $programme_id );

		if ( ! $programme ) {
			return new WP_Error( 'cardsco_import_programme', __( 'That occasion could not be found.', 'cardsco' ) );
		}

		$company_id = (int) $programme['company_id'];

		$read = self::read_into_company(
			$company_id,
			CardsCo_Category::primary_type( $programme['category'], $company_id ),
			CardsCo_Category::get( $programme['category'] )['audience'] ?? 'both',
			$path,
			$delete
		);

		if ( is_wp_error( $read ) ) {
			return $read;
		}

		CardsCo_Programme::add_recipients( $programme_id, $read['recipient_ids'] );

		/*
		 * How many of the file's people are on the occasion now.
		 *
		 * "Added" counts people created in the company's books and
		 * "matched" counts people who were already in them, which is a
		 * distinction about records rather than about this occasion. A
		 * file of six people who all already existed reported "0 people
		 * added", which reads as nothing having happened when in fact
		 * six are on the occasion.
		 */
		$read['summary']['on_occasion'] = count( array_unique( $read['recipient_ids'] ) );

		return $read['summary'];
	}

	/**
	 * Read a list into a company's people, without binding it to anything.
	 *
	 * The reading is the same wherever the file comes from: the same columns,
	 * the same way of settling whether 03/04 is March or April, the same
	 * matching of somebody already on the books. What differs is what the
	 * people are wanted for, so that is left to the caller — an occasion adds
	 * them to itself, a campaign ticks them on its audience.
	 *
	 * Split out when campaigns needed it. Writing a second reader would have
	 * meant two ideas of how to read a date, and the one in a quieter corner
	 * would have been the one that got it wrong.
	 *
	 * @param int        $company_id Company the people belong to.
	 * @param array|null $type       Occasion type to date them against, if any.
	 * @param string     $audience   'employee', 'customer' or 'both'.
	 * @param string     $path       Absolute path to a readable CSV.
	 * @param bool       $delete     Remove the file afterwards.
	 * @return array{summary: array, recipient_ids: int[]}|WP_Error
	 */
	public static function read_into_company( $company_id, $type, $audience, $path, $delete = true ) {
		$company_id = (int) $company_id;

		if ( ! $company_id ) {
			return new WP_Error( 'cardsco_import_company', __( 'That company could not be found.', 'cardsco' ) );
		}

		$csv    = new CardsCo_CSV( $path );
		$opened = $csv->open();

		if ( is_wp_error( $opened ) ) {
			if ( $delete ) {
				wp_delete_file( $path );
			}

			return $opened;
		}

		$map = self::map_headers( $csv->headers(), is_array( $type ) ? (string) $type["label"] : "" );

		if ( empty( $map['first_name'] ) && empty( $map['full_name'] ) ) {
			if ( $delete ) {
				wp_delete_file( $path );
			}

			return new WP_Error(
				'cardsco_import_noname',
				__( 'We could not find a name column. The first row should name the columns, for example: First name, Last name, Birthday.', 'cardsco' )
			);
		}

		$recipient_type = in_array( $audience, array( 'customer', 'employee' ), true ) ? $audience : 'customer';

		// Read the dates across the whole file before reading any single one,
		// so 03/04 is settled by the column rather than by the row.
		$order = self::detect_order( $csv, $map );

		$summary = array(
			'total'        => 0,
			'added'        => 0,
			'matched'      => 0,
			'addressed'    => 0,
			'with_date'    => 0,
			'missing_date' => 0,
			'problems'     => array(),
			'order'        => $order,
		);

		$recipient_ids = array();

		/*
		 * Everybody the company already has, read once. Each row used to
		 * ask the database who it matched — twice — and then again on the
		 * way in, so a list of 200 was some 1,200 round trips and the page
		 * sat on "Reading your file…" while they were made. The matching is
		 * the same; it is done here against what was read.
		 */
		$known = self::known_people( $company_id );

		/*
		 * And saved as one piece of work. Hundreds of separate saves each
		 * wait on the disk; together they wait once. It also means a file
		 * that fails halfway leaves nothing half-read behind.
		 */
		global $wpdb;
		$wpdb->query( 'START TRANSACTION' );

		foreach ( $csv->records() as $record ) {
			$summary['total']++;

			$data  = $record['data'];
			$first = isset( $map['first_name'] ) ? trim( (string) ( $data[ $map['first_name'] ] ?? '' ) ) : '';
			$last  = isset( $map['last_name'] ) ? trim( (string) ( $data[ $map['last_name'] ] ?? '' ) ) : '';

			if ( ( '' === $first && '' === $last ) && isset( $map['full_name'] ) ) {
				list( $first, $last ) = CardsCo_Import::split_name( (string) ( $data[ $map['full_name'] ] ?? '' ) );
			}

			if ( '' === $first && '' === $last ) {
				$summary['problems'][] = sprintf(
					/* translators: %d: line number. */
					__( 'Line %d has no name', 'cardsco' ),
					(int) $record['line']
				);
				continue;
			}

			$email = isset( $map['email'] ) ? sanitize_email( (string) ( $data[ $map['email'] ] ?? '' ) ) : '';
			$email = is_email( $email ) ? $email : '';

			/*
			 * The address, where the file carries one. Lines are joined
			 * with newlines because that is how the recipient holds an
			 * address and how a writer copies it onto an envelope.
			 */
			$lines = array();

			foreach ( array( 'address_1', 'address_2', 'address_3' ) as $cardsco_part ) {
				if ( ! isset( $map[ $cardsco_part ] ) ) {
					continue;
				}

				$line = trim( (string) ( $data[ $map[ $cardsco_part ] ] ?? '' ) );

				if ( '' !== $line ) {
					$lines[] = $line;
				}
			}

			$address  = implode( "\n", $lines );
			$postcode = isset( $map['postcode'] ) ? trim( (string) ( $data[ $map['postcode'] ] ?? '' ) ) : '';
			$country  = isset( $map['country'] ) ? trim( (string) ( $data[ $map['country'] ] ?? '' ) ) : '';

			if ( '' !== $address || '' !== $postcode ) {
				$summary['addressed']++;
			}

			$existing = self::match_person( $known, $email, $first, $last );

			if ( $existing ) {
				$recipient_id = (int) $existing;
				$summary['matched']++;

				/*
				 * Somebody already here gets the address the file brings,
				 * but an empty column never wipes what is on file: a list
				 * uploaded for the dates should not clear addresses
				 * somebody typed in by hand.
				 */
				$fill = array();

				if ( '' !== $address ) {
					$fill['address'] = $address;
				}

				if ( '' !== $postcode ) {
					$fill['postcode'] = $postcode;
				}

				if ( '' !== $country ) {
					$fill['country'] = $country;
				}

				/* Only what the file changes. Saving back what is already there was a read and a write a row. */
				foreach ( $fill as $cc_field => $cc_value ) {
					if ( isset( $known['rows'][ $recipient_id ][ $cc_field ] ) && (string) $known['rows'][ $recipient_id ][ $cc_field ] === (string) $cc_value ) {
						unset( $fill[ $cc_field ] );
					}
				}

				if ( $fill ) {
					CardsCo_Recipient::update( $recipient_id, $fill );
					$known['rows'][ $recipient_id ] = array_merge( (array) ( $known['rows'][ $recipient_id ] ?? array() ), $fill );
				}
			} else {
				$created = CardsCo_Recipient::create(
					array(
						'company_id'      => $company_id,
						'type'            => $recipient_type,
						'first_name'      => $first,
						'last_name'       => $last,
						'email'           => $email,
						'address'         => $address,
						'postcode'        => $postcode,
						'country'         => $country,
						'source'          => 'import',
						'allow_duplicate' => true,
						'quiet'           => true,
					)
				);

				if ( is_wp_error( $created ) ) {
					$summary['problems'][] = sprintf(
						/* translators: 1: line number, 2: reason. */
						__( 'Line %1$d: %2$s', 'cardsco' ),
						(int) $record['line'],
						implode( ' ', $created->get_error_messages() )
					);
					continue;
				}

				$recipient_id = (int) $created;
				$summary['added']++;

				/* So the same person twice in one file is one person, as before. */
				self::remember_person(
					$known,
					array(
						'id'         => $recipient_id,
						'email'      => $email,
						'first_name' => $first,
						'last_name'  => $last,
						'status'     => 'active',
						'address'    => $address,
						'postcode'   => $postcode,
						'country'    => $country,
					)
				);
			}

			$recipient_ids[] = $recipient_id;

			$raw = isset( $map['date'] ) ? trim( (string) ( $data[ $map['date'] ] ?? '' ) ) : '';

			if ( '' === $raw || ! $type ) {
				$summary['missing_date']++;
				continue;
			}

			$parsed = CardsCo_Date_Parser::parse( $raw, $order );

			if ( ! $parsed ) {
				$summary['missing_date']++;
				$summary['problems'][] = sprintf(
					/* translators: 1: line number, 2: the value. */
					__( 'Line %1$d: could not read the date "%2$s"', 'cardsco' ),
					(int) $record['line'],
					mb_substr( $raw, 0, 20 )
				);
				continue;
			}

			CardsCo_Occasion::save(
				array(
					'recipient_id'     => $recipient_id,
					'occasion_type_id' => (int) $type['id'],
					'event_day'        => $parsed['day'],
					'event_month'      => $parsed['month'],
					'event_year'       => $parsed['year'],
				)
			);

			$summary['with_date']++;
		}

		$wpdb->query( 'COMMIT' );

		if ( $summary['added'] ) {
			cardsco_log(
				array(
					'company_id'  => $company_id,
					'object_type' => 'recipient',
					'object_id'   => 0,
					'action'      => 'imported',
					'summary'     => sprintf(
						/* translators: %s: how many people. */
						_n( '%s person added from a file', '%s people added from a file', $summary['added'], 'cardsco' ),
						number_format_i18n( $summary['added'] )
					),
				)
			);
		}

		// The file holds names, so it does not stay on the server.
		if ( $delete ) {
			wp_delete_file( $path );
		}

		// Keep the list short enough to read on screen.
		$summary['problem_count'] = count( $summary['problems'] );
		$summary['problems']      = array_slice( $summary['problems'], 0, 20 );

		return array(
			'summary'       => $summary,
			'recipient_ids' => $recipient_ids,
		);
	}

	/**
	 * Everybody a company has, laid out to be matched against.
	 *
	 * @param int $company_id Company.
	 * @return array{email:array<string,int>,name:array<string,int>,rows:array<int,array>}
	 */
	protected static function known_people( $company_id ) {
		global $wpdb;

		$known = array(
			'email' => array(),
			'name'  => array(),
			'rows'  => array(),
		);

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT id, email, first_name, last_name, status, address, postcode, country FROM ' . cardsco_table( 'recipients' ) . ' WHERE company_id = %d ORDER BY id ASC', // phpcs:ignore WordPress.DB.PreparedSQL
				absint( $company_id )
			),
			ARRAY_A
		);

		foreach ( (array) $rows as $row ) {
			self::remember_person( $known, $row );
		}

		return $known;
	}

	/**
	 * Add one person to what is known.
	 *
	 * The first to hold an email address or a name keeps it, which is the
	 * one the database handed back when it was asked row by row.
	 *
	 * @param array $known By reference.
	 * @param array $row   id, email, first_name, last_name, status, address, postcode, country.
	 * @return void
	 */
	protected static function remember_person( array &$known, array $row ) {
		$id    = (int) $row['id'];
		$email = self::fold( (string) ( $row['email'] ?? '' ) );

		if ( '' !== $email && ! isset( $known['email'][ $email ] ) ) {
			$known['email'][ $email ] = $id;
		}

		/* By name, only somebody still on the list: an archived namesake is not this person. */
		if ( 'active' === (string) ( $row['status'] ?? 'active' ) ) {
			$name = self::fold( (string) ( $row['first_name'] ?? '' ) ) . '|' . self::fold( (string) ( $row['last_name'] ?? '' ) );

			if ( ! isset( $known['name'][ $name ] ) ) {
				$known['name'][ $name ] = $id;
			}
		}

		$known['rows'][ $id ] = array(
			'address'  => (string) ( $row['address'] ?? '' ),
			'postcode' => (string) ( $row['postcode'] ?? '' ),
			'country'  => (string) ( $row['country'] ?? '' ),
		);
	}

	/**
	 * Who a row is, among the people already known: by email first, then by name.
	 *
	 * @param array  $known From known_people().
	 * @param string $email Email, may be empty.
	 * @param string $first First name.
	 * @param string $last  Last name.
	 * @return int Their id, or 0.
	 */
	protected static function match_person( array $known, $email, $first, $last ) {
		$email = self::fold( (string) $email );

		if ( '' !== $email && isset( $known['email'][ $email ] ) ) {
			return (int) $known['email'][ $email ];
		}

		$name = self::fold( (string) $first ) . '|' . self::fold( (string) $last );

		return (int) ( $known['name'][ $name ] ?? 0 );
	}

	/**
	 * A name or an email address as the database compares it: capitals,
	 * accents and the space after it making no difference.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	protected static function fold( $text ) {
		$text = remove_accents( trim( (string) $text ) );

		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $text ) : strtolower( $text );
	}

	/**
	 * Match the file's headers to the few fields this step wants.
	 *
	 * @param string[] $headers Column names.
	 * @return array<string, string> Field mapped to header.
	 */
	public static function map_headers( array $headers, $occasion_label = '' ) {
		$map   = array();
		$taken = array();

		foreach ( self::columns( $occasion_label ) as $field => $aliases ) {
			$aliases = array_map( array( 'CardsCo_Import', 'normalise' ), $aliases );

			foreach ( $headers as $header ) {
				if ( isset( $taken[ $header ] ) ) {
					continue;
				}

				if ( in_array( CardsCo_Import::normalise( $header ), $aliases, true ) ) {
					$map[ $field ]    = $header;
					$taken[ $header ] = true;
					break;
				}
			}
		}

		// Separate first and last columns beat a single full name column.
		if ( isset( $map['first_name'], $map['last_name'] ) ) {
			unset( $map['full_name'] );
		}

		return $map;
	}

	/**
	 * Work out whether the date column is day first or month first.
	 *
	 * @param CardsCo_CSV $csv Reader.
	 * @param array       $map Header map.
	 * @return string 'day' or 'month'.
	 */
	public static function detect_order( CardsCo_CSV $csv, array $map ) {
		if ( empty( $map['date'] ) ) {
			return 'day';
		}

		$values = array();

		foreach ( $csv->records( 200 ) as $record ) {
			$value = trim( (string) ( $record['data'][ $map['date'] ] ?? '' ) );

			if ( '' !== $value ) {
				$values[] = $value;
			}
		}

		$verdict = CardsCo_Date_Parser::detect_order( $values );

		return $verdict['order'];
	}

	/**
	 * Add one person by hand.
	 *
	 * @param int   $programme_id Programme ID.
	 * @param array $data first_name, last_name, day, month, year, email.
	 * @return int|WP_Error Recipient ID.
	 */
	public static function add_one( $programme_id, array $data ) {
		$programme = CardsCo_Programme::get( $programme_id );

		if ( ! $programme ) {
			return new WP_Error( 'cardsco_import_programme', __( 'That occasion could not be found.', 'cardsco' ) );
		}

		$company_id = (int) $programme['company_id'];
		$audience   = CardsCo_Category::get( $programme['category'] )['audience'] ?? 'both';

		$recipient = CardsCo_Recipient::create(
			array(
				'company_id'      => $company_id,
				'type'            => in_array( $audience, array( 'customer', 'employee' ), true ) ? $audience : 'customer',
				'first_name'      => $data['first_name'] ?? '',
				'last_name'       => $data['last_name'] ?? '',
				'email'           => $data['email'] ?? '',
				'allow_duplicate' => true,
			)
		);

		if ( is_wp_error( $recipient ) ) {
			return $recipient;
		}

		$recipient_id = (int) $recipient;
		$type         = CardsCo_Category::primary_type( $programme['category'], $company_id );
		$day          = absint( $data['day'] ?? 0 );
		$month        = absint( $data['month'] ?? 0 );

		if ( $type && $day && $month ) {
			CardsCo_Occasion::save(
				array(
					'recipient_id'     => $recipient_id,
					'occasion_type_id' => (int) $type['id'],
					'event_day'        => $day,
					'event_month'      => $month,
					'event_year'       => absint( $data['year'] ?? 0 ),
				)
			);
		}

		CardsCo_Programme::add_recipients( $programme_id, array( $recipient_id ) );

		return $recipient_id;
	}

	/**
	 * The people in a programme, with the date the programme runs on.
	 *
	 * @param array $programme Programme row.
	 * @param int   $limit Rows to return.
	 * @return array[]
	 */
	public static function people( array $programme, $limit = 100 ) {
		global $wpdb;

		$type = CardsCo_Category::primary_type( $programme['category'], (int) $programme['company_id'] );

		$link       = cardsco_table( 'programme_recipients' );
		$recipients = cardsco_table( 'recipients' );
		$occasions  = cardsco_table( 'occasions' );

		$type_id = $type ? (int) $type['id'] : 0;

		return (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT r.id, r.first_name, r.last_name, r.email, r.address_status,
						o.event_day, o.event_month, o.event_year, o.next_occurrence
				 FROM {$link} l
				 INNER JOIN {$recipients} r ON r.id = l.recipient_id AND r.status = 'active'
				 LEFT JOIN {$occasions} o ON o.recipient_id = l.recipient_id AND o.occasion_type_id = %d
				 WHERE l.programme_id = %d
				 ORDER BY (o.event_month IS NULL), o.event_month ASC, o.event_day ASC, r.last_name ASC
				 LIMIT %d", // phpcs:ignore WordPress.DB.PreparedSQL
				$type_id,
				(int) $programme['id'],
				absint( $limit )
			),
			ARRAY_A
		);
	}
}
