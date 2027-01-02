<?php
/**
 * CSV import and export, plus one-click migration from the two plugins most people
 * are already using.
 *
 * Moving between testimonial plugins normally means retyping everything, which is
 * exactly why people stay put. Importing directly from Strong Testimonials and Real
 * Testimonials removes that, and CSV covers everything else - a spreadsheet, a Google
 * Sheets export, a scrape of an old site.
 *
 * @package b-testimonial
 */

namespace BTSTM\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ImportExport {

	const PAGE_SLUG = 'b-testimonial-import-export';

	/** Columns of the CSV, in order. Also the accepted import headers. */
	const COLUMNS = array( 'name', 'designation', 'rating', 'content', 'image', 'categories', 'date', 'status' );

	/** Statuses that are exported and kept on import. */
	const STATUSES = array( 'publish', 'draft', 'pending', 'private', 'future' );

	/**
	 * The CSV escape character.
	 *
	 * PHP 8.4 deprecates calling fputcsv()/fgetcsv() without this, and PHP 9 changes
	 * the default to "" regardless. Passing it now silences the notice and pins the
	 * behaviour: a backslash typed in a review stays a backslash rather than escaping
	 * whatever follows it, which is what round-trips through a spreadsheet.
	 */
	const CSV_ESCAPE = '';

	/**
	 * Post types the migration importers read from.
	 *
	 * Each entry maps one source plugin's storage to ours. Keeping this as data rather
	 * than a method per plugin means adding a fourth source is one array entry.
	 */
	const SOURCES = array(
		'strong-testimonials' => array(
			'label'     => 'Strong Testimonials',
			'post_type' => 'wpm-testimonial',
			'taxonomy'  => 'wpm-testimonial-category',
			'meta'      => array(
				'name'        => array( 'client_name' ),
				'designation' => array( 'company_name', 'client_title' ),
				'rating'      => array( 'star_rating', 'rating' ),
			),
			// The review text is the post content, and the photo is the featured image.
			'content'   => 'post_content',
			'image'     => 'thumbnail',
		),
		'real-testimonials'   => array(
			'label'     => 'Real Testimonials',
			'post_type' => 'spt_testimonial',
			'taxonomy'  => 'testimonial_cat',
			// All fields sit in this one array.
			'group'     => 'sp_tpro_meta_options',
			'meta'      => array(
				'name'        => array( 'tpro_name' ),
				'designation' => array( 'tpro_designation', 'tpro_company_name' ),
				'rating'      => array( 'tpro_rating' ),
			),
			'content'   => 'post_content',
			'image'     => 'thumbnail',
		),
	);

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_page' ) );
		add_action( 'admin_post_btstm_export_csv', array( $this, 'handle_export' ) );
		add_action( 'admin_post_btstm_import_csv', array( $this, 'handle_import' ) );
		add_action( 'admin_post_btstm_migrate', array( $this, 'handle_migrate' ) );
	}

	public function register_page() {
		add_submenu_page(
			'edit.php?post_type=btstestimonial',
			__( 'Import / Export', 'b-testimonial' ),
			__( 'Import / Export', 'b-testimonial' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render' )
		);
	}

	/* -------------------------------------------------------------------------
	 * Shared helpers
	 * ---------------------------------------------------------------------- */

	/**
	 * Which of the supported source plugins have testimonials on this site.
	 *
	 * Checked by counting posts rather than by looking for an active plugin: people
	 * deactivate the old plugin before migrating, and the data is still there.
	 *
	 * @return array<string,array{label:string,count:int}>
	 */
	public function available_sources() {
		$found = array();

		foreach ( self::SOURCES as $key => $source ) {
			$ids = get_posts(
				array(
					'post_type'      => $source['post_type'],
					'post_status'    => self::STATUSES,
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);

			if ( ! empty( $ids ) ) {
				$found[ $key ] = array(
					'label' => $source['label'],
					'count' => count( $ids ),
				);
			}
		}

		return $found;
	}

	/**
	 * First non-empty value among several possible meta keys.
	 *
	 * @param int      $post_id Source post.
	 * @param string[] $keys    Meta keys to try, in order of preference.
	 * @param string   $group   Meta key of the array that holds them, if there is one.
	 * @return string
	 */
	protected function first_meta( $post_id, $keys, $group = '' ) {
		$grouped = '' !== $group ? (array) get_post_meta( $post_id, $group, true ) : array();

		foreach ( (array) $keys as $key ) {
			$value = '' !== $group ? ( $grouped[ $key ] ?? '' ) : get_post_meta( $post_id, $key, true );

			if ( is_array( $value ) ) {
				$value = reset( $value );
			}

			if ( '' !== $value && null !== $value ) {
				return (string) $value;
			}
		}

		return '';
	}

	/**
	 * Status for a copy. A copy has no password, so a protected testimonial becomes private.
	 *
	 * @param WP_Post $post Testimonial.
	 * @return string
	 */
	private function status_of( $post ) {
		return '' !== $post->post_password && in_array( $post->post_status, array( 'publish', 'future' ), true ) ? 'private' : $post->post_status;
	}

	/**
	 * Create one testimonial from a normalised row.
	 *
	 * @param array $row Keys as in self::COLUMNS.
	 * @return int|WP_Error Post id.
	 */
	public function create_testimonial( $row ) {
		$name    = sanitize_text_field( $row['name'] ?? '' );
		$content = (string) ( $row['content'] ?? '' );
		$status  = strtolower( trim( (string) ( $row['status'] ?? '' ) ) );

		if ( '' === trim( $name ) && '' === trim( $content ) ) {
			return new \WP_Error( 'bts_empty_row', __( 'Row has neither a name nor any review text.', 'b-testimonial' ) );
		}

		$postarr = array(
			'post_type'   => 'btstestimonial',
			'post_title'  => '' !== $name ? $name : wp_trim_words( wp_strip_all_tags( $content ), 6, '' ),
			// A review nobody approved yet must stay unpublished.
			'post_status' => in_array( $status, self::STATUSES, true ) ? $status : ( '' === $status ? 'publish' : 'pending' ),
		);

		$date = trim( (string) ( $row['date'] ?? '' ) );

		if ( '' !== $date ) {
			$timestamp = $this->parse_date( $date );

			if ( $timestamp ) {
				$postarr['post_date'] = gmdate( 'Y-m-d H:i:s', $timestamp );
			}
		}

		// Both wp_insert_post() and update_post_meta() unslash what they are handed, so
		// values read out of a CSV have to be slashed or every backslash in them is lost.
		$post_id = wp_insert_post( wp_slash( $postarr ), true );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		// Real Testimonials saves the rating as a word.
		$words  = array( 'one_star' => 1, 'two_star' => 2, 'three_star' => 3, 'four_star' => 4, 'five_star' => 5 );
		$rating = $row['rating'] ?? 0;
		$rating = (int) round( (float) str_replace( ',', '.', (string) ( $words[ $rating ] ?? $rating ) ) );
		$rating = ( $rating >= 1 && $rating <= 5 ) ? $rating : '';

		update_post_meta(
			$post_id,
			'bts_meta',
			wp_slash(
				array(
					'bts_name'        => $name,
					'bts_designation' => sanitize_text_field( $row['designation'] ?? '' ),
					'bts_ratting'     => $rating,
					'bts_feedback'    => wp_kses_post( $content ),
					'bts_image'       => esc_url_raw( $row['image'] ?? '' ),
				)
			)
		);

		$categories = array_filter( array_map( 'trim', explode( '|', (string) ( $row['categories'] ?? '' ) ) ) );

		if ( ! empty( $categories ) ) {
			// wp_set_object_terms creates missing terms when given names.
			wp_set_object_terms( $post_id, $categories, 'btscategory' );
		}

		return $post_id;
	}

	/* -------------------------------------------------------------------------
	 * Export
	 * ---------------------------------------------------------------------- */

	/**
	 * Build the CSV of all testimonials.
	 *
	 * Returned as a string rather than streamed so it can be tested without a
	 * request, and so a failure cannot leave a half-written download behind.
	 *
	 * @return string
	 */
	public function build_csv() {
		$ids = get_posts(
			array(
				'post_type'      => 'btstestimonial',
				'post_status'    => self::STATUSES,
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'orderby'        => 'date',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		// An in-memory file, so fputcsv() does the quoting.
		$file = new \SplTempFileObject();

		// See the note on CSV_ESCAPE.
		$file->fputcsv( self::COLUMNS, ',', '"', self::CSV_ESCAPE );

		foreach ( $ids as $id ) {
			$meta  = get_post_meta( $id, 'bts_meta', true );
			$meta  = is_array( $meta ) ? $meta : array();
			$terms = get_the_terms( $id, 'btscategory' );
			$terms = ( empty( $terms ) || is_wp_error( $terms ) ) ? array() : wp_list_pluck( $terms, 'name' );

			$file->fputcsv(
				array_map(
					array( $this, 'csv_cell' ),
					array(
						$meta['bts_name'] ?? get_the_title( $id ),
						$meta['bts_designation'] ?? '',
						$meta['bts_ratting'] ?? '',
						$meta['bts_feedback'] ?? '',
						$meta['bts_image'] ?? '',
						implode( '|', $terms ),
						get_the_date( 'Y-m-d', $id ),
						$this->status_of( get_post( $id ) ),
					)
				),
				',',
				'"',
				self::CSV_ESCAPE
			);
		}

		$file->rewind();
		$csv = '';

		while ( ! $file->eof() ) {
			$csv .= $file->fgets();
		}

		return $csv;
	}

	/**
	 * Visitors fill in names and reviews through the submission form. A cell that
	 * starts with = + - @ would run as a formula in Excel or Sheets, so it gets a
	 * leading apostrophe. import_csv() takes it off again.
	 *
	 * @param mixed $value Cell value.
	 * @return string
	 */
	private function csv_cell( $value ) {
		// Fields of an older release can hold a list. Take the value the designs show.
		if ( is_array( $value ) ) {
			$value = $value['url'] ?? reset( $value );
		}

		$value = is_scalar( $value ) ? (string) $value : '';

		return ( '' !== $value && false !== strpos( "=+-@\t\r", $value[0] ) ) ? "'" . $value : $value;
	}

	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to export testimonials.', 'b-testimonial' ), 403 );
		}

		check_admin_referer( 'btstm_export_csv' );

		// A BOM, so Excel opens UTF-8 names correctly instead of mangling them.
		$csv = "\xEF\xBB\xBF" . $this->build_csv();

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=testimonials-' . gmdate( 'Y-m-d' ) . '.csv' );
		header( 'Content-Length: ' . strlen( $csv ) );

		echo $csv; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSV download.
		exit;
	}

	/* -------------------------------------------------------------------------
	 * Import
	 * ---------------------------------------------------------------------- */

	/**
	 * Turn CSV text into testimonials.
	 *
	 * @param string $csv Raw file contents.
	 * @return array{imported:int,skipped:int,errors:string[]}
	 */
	public function import_csv( $csv ) {
		$result = array(
			'imported' => 0,
			'skipped'  => 0,
			'errors'   => array(),
		);

		$csv = $this->to_utf8( (string) $csv );

		$file = new \SplTempFileObject();
		$file->fwrite( $csv );
		$file->rewind();

		// Excel writes semicolons in many countries, and tabs in its "Unicode text" files.
		$first = preg_replace( '/"[^"]*"/', '', (string) strtok( $csv, "\r\n" ) );
		$count = array( ',' => substr_count( $first, ',' ), ';' => substr_count( $first, ';' ), "\t" => substr_count( $first, "\t" ) );
		$comma = array_search( max( $count ), $count, true );

		$header = $file->fgetcsv( $comma, '"', self::CSV_ESCAPE );

		if ( ! $header || array( null ) === $header ) {
			$result['errors'][] = __( 'The file is empty.', 'b-testimonial' );

			return $result;
		}

		// Map by header name, so column order does not matter and extra columns are
		// simply ignored.
		$map = array();

		foreach ( $header as $index => $label ) {
			$key = sanitize_key( str_replace( ' ', '_', trim( (string) $label ) ) );

			// A few friendly aliases for the names people actually use.
			$aliases = array(
				'author'       => 'name',
				'client'       => 'name',
				'client_name'  => 'name',
				'title'        => 'designation',
				'company'      => 'designation',
				'position'     => 'designation',
				'job_title'    => 'designation',
				'stars'        => 'rating',
				'score'        => 'rating',
				'text'         => 'content',
				'review'       => 'content',
				'testimonial'  => 'content',
				'feedback'     => 'content',
				'photo'        => 'image',
				'avatar'       => 'image',
				'image_url'    => 'image',
				'category'     => 'categories',
				'tags'         => 'categories',
			);

			$key = $aliases[ $key ] ?? $key;

			if ( in_array( $key, self::COLUMNS, true ) ) {
				$map[ $key ] = $index;
			}
		}

		if ( ! isset( $map['content'] ) && ! isset( $map['name'] ) ) {
			$result['errors'][] = __( 'No "name" or "content" column found. The first row must be a header row.', 'b-testimonial' );

			return $result;
		}

		$line = 1;

		while ( ! $file->eof() ) {
			$row = $file->fgetcsv( $comma, '"', self::CSV_ESCAPE );
			$line++;

			// fgetcsv returns array(null) for a blank line, false at the end.
			if ( ! is_array( $row ) || array( null ) === $row || array() === $row ) {
				continue;
			}

			$normalised = array();

			foreach ( $map as $key => $index ) {
				$value = (string) ( $row[ $index ] ?? '' );

				// Undo the apostrophe csv_cell() puts in front of formula characters.
				$normalised[ $key ] = preg_match( "/^'[=+\-@\t\r]/", $value ) ? substr( $value, 1 ) : $value;
			}

			$created = $this->create_testimonial( $normalised );

			if ( is_wp_error( $created ) ) {
				$result['skipped']++;

				if ( count( $result['errors'] ) < 10 ) {
					/* translators: 1: line number, 2: reason. */
					$result['errors'][] = sprintf( __( 'Line %1$d skipped: %2$s', 'b-testimonial' ), $line, $created->get_error_message() );
				}

				continue;
			}

			$result['imported']++;

			if ( '' !== trim( $normalised['date'] ?? '' ) && ! $this->parse_date( $normalised['date'] ) && count( $result['errors'] ) < 10 ) {
				/* translators: 1: line number, 2: the date in the file. */
				$result['errors'][] = sprintf( __( 'Line %1$d: the date "%2$s" was not understood, today is used. Write dates as 2026-12-31.', 'b-testimonial' ), $line, $normalised['date'] );
			}
		}

		return $result;
	}

	/**
	 * CSV text as UTF-8 without a byte order mark.
	 *
	 * @param string $csv File contents.
	 * @return string
	 */
	private function to_utf8( $csv ) {
		if ( 0 === strpos( $csv, "\xEF\xBB\xBF" ) ) {
			$csv = substr( $csv, 3 );
		}

		$from = 0 === strpos( $csv, "\xFF\xFE" ) ? 'UTF-16LE' : ( 0 === strpos( $csv, "\xFE\xFF" ) ? 'UTF-16BE' : '' );

		if ( '' !== $from ) {
			$csv = substr( $csv, 2 );
		} elseif ( ! preg_match( '//u', $csv ) ) {
			$from = 'Windows-1252'; // What Excel on Windows writes in a plain CSV.
		}

		return '' !== $from && function_exists( 'mb_convert_encoding' ) ? mb_convert_encoding( $csv, 'UTF-8', $from ) : $csv;
	}

	/**
	 * Read a date. 25/12/2025 can only be day first, which strtotime() does not try.
	 *
	 * @param string $date Date text.
	 * @return int|false
	 */
	private function parse_date( $date ) {
		$date = trim( $date );

		if ( preg_match( '#^(\d{1,2})/(\d{1,2})/(\d{4})(.*)$#', $date, $part ) && $part[1] > 12 ) {
			$date = $part[3] . '-' . $part[2] . '-' . $part[1] . $part[4];
		}

		return strtotime( $date );
	}

	public function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to import testimonials.', 'b-testimonial' ), 403 );
		}

		check_admin_referer( 'btstm_import_csv' );

		if ( empty( $_FILES['btstm_csv']['tmp_name'] ) || ! is_string( $_FILES['btstm_csv']['tmp_name'] ) || ! is_uploaded_file( $_FILES['btstm_csv']['tmp_name'] ) ) {
			$this->redirect_with( array( 'btstm_error' => __( 'No file was uploaded.', 'b-testimonial' ) ) );
		}

		// By extension: a CSV with HTML in its reviews is detected as HTML on some servers.
		// The file is only parsed, never stored.
		$name    = isset( $_FILES['btstm_csv']['name'] ) ? sanitize_file_name( wp_unslash( $_FILES['btstm_csv']['name'] ) ) : '';
		$checked = wp_check_filetype( $name, array( 'csv' => 'text/csv', 'txt' => 'text/plain' ) );

		if ( ! $checked['ext'] ) {
			$this->redirect_with( array( 'btstm_error' => __( 'That file is not a CSV.', 'b-testimonial' ) ) );
		}

		$csv = file_get_contents( $_FILES['btstm_csv']['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local upload.

		$result = $this->import_csv( $csv );

		$this->redirect_with(
			array(
				'btstm_imported' => $result['imported'],
				'btstm_skipped'  => $result['skipped'],
				'btstm_error'    => $result['errors'] ? implode( ' ', $result['errors'] ) : null,
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Migration from another plugin
	 * ---------------------------------------------------------------------- */

	/**
	 * Copy testimonials out of a supported plugin.
	 *
	 * Nothing is deleted or altered at the source: if the result is wrong, the old
	 * plugin still has everything and the copies can simply be trashed.
	 *
	 * @param string $source Key of self::SOURCES.
	 * @return array{imported:int,skipped:int,errors:string[]}
	 */
	public function migrate( $source ) {
		global $wpdb;

		$result = array( 'imported' => 0, 'skipped' => 0, 'already' => 0, 'errors' => array() );

		if ( ! isset( self::SOURCES[ $source ] ) ) {
			$result['errors'][] = __( 'Unknown source plugin.', 'b-testimonial' );

			return $result;
		}

		$config = self::SOURCES[ $source ];
		$group  = $config['group'] ?? '';

		// The other plugin may be switched off. Its categories can only be read when registered.
		if ( ! taxonomy_exists( $config['taxonomy'] ) ) {
			register_taxonomy( $config['taxonomy'], $config['post_type'], array( 'public' => false, 'rewrite' => false ) );
		}

		$posts = get_posts(
			array(
				'post_type'      => $config['post_type'],
				'post_status'    => self::STATUSES,
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		/**
		 * Which of these have already been brought over. Every migrated testimonial
		 * records the id it came from, so a second run - a double click on the button,
		 * or someone repeating the migration months later after adding more reviews at
		 * the source - adds only what is new instead of duplicating the lot.
		 */
		$done = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT src.meta_value FROM {$wpdb->postmeta} src
				 INNER JOIN {$wpdb->postmeta} from_ ON from_.post_id = src.post_id AND from_.meta_key IN ( '_btstm_migrated_from', '_bts_migrated_from' )
				 INNER JOIN {$wpdb->posts} p ON p.ID = src.post_id AND p.post_type = 'btstestimonial'
				 WHERE src.meta_key IN ( '_btstm_source_id', '_bts_source_id' ) AND from_.meta_value = %s",
				$source
			)
		);
		$done = array_flip( array_map( 'absint', (array) $done ) );

		foreach ( $posts as $post ) {
			if ( isset( $done[ $post->ID ] ) ) {
				$result['already']++;

				continue;
			}

			$terms = get_the_terms( $post->ID, $config['taxonomy'] );
			$terms = ( empty( $terms ) || is_wp_error( $terms ) ) ? array() : wp_list_pluck( $terms, 'name' );

			$image = '';

			if ( 'thumbnail' === $config['image'] && has_post_thumbnail( $post->ID ) ) {
				$image = (string) get_the_post_thumbnail_url( $post->ID, 'full' );
			}

			$name = $this->first_meta( $post->ID, $config['meta']['name'], $group );

			$created = $this->create_testimonial(
				array(
					'name'        => '' !== $name ? $name : $post->post_title,
					'designation' => $this->first_meta( $post->ID, $config['meta']['designation'], $group ),
					'rating'      => $this->first_meta( $post->ID, $config['meta']['rating'], $group ),
					'content'     => $post->post_content,
					'image'       => $image,
					'categories'  => implode( '|', $terms ),
					'date'        => $post->post_date,
					'status'      => $this->status_of( $post ),
				)
			);

			if ( is_wp_error( $created ) ) {
				$result['skipped']++;

				if ( count( $result['errors'] ) < 10 ) {
					$result['errors'][] = $created->get_error_message();
				}

				continue;
			}

			// Remember where it came from, so a repeated migration can be spotted and
			// so anyone debugging can trace a testimonial back to its original.
			update_post_meta( $created, '_btstm_migrated_from', $source );
			update_post_meta( $created, '_btstm_source_id', $post->ID );

			$result['imported']++;
		}

		return $result;
	}

	public function handle_migrate() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to import testimonials.', 'b-testimonial' ), 403 );
		}

		check_admin_referer( 'btstm_migrate' );

		$source = isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : '';
		$result = $this->migrate( $source );

		$this->redirect_with(
			array(
				'btstm_imported' => $result['imported'],
				'btstm_skipped'  => $result['skipped'],
				'btstm_already'  => $result['already'],
				'btstm_error'    => $result['errors'] ? implode( ' ', $result['errors'] ) : null,
			)
		);
	}

	/* -------------------------------------------------------------------------
	 * Screen
	 * ---------------------------------------------------------------------- */

	protected function redirect_with( $args ) {
		$url = add_query_arg(
			array_filter(
				$args,
				static function ( $value ) {
					return null !== $value;
				}
			),
			admin_url( 'edit.php?post_type=btstestimonial&page=' . self::PAGE_SLUG )
		);

		wp_safe_redirect( $url );
		exit;
	}

	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$action  = admin_url( 'admin-post.php' );
		$sources = $this->available_sources();

		// Read-only notice arguments; every value is cast or escaped before printing.
		$imported = isset( $_GET['btstm_imported'] ) ? absint( $_GET['btstm_imported'] ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$skipped  = isset( $_GET['btstm_skipped'] ) ? absint( $_GET['btstm_skipped'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$already  = isset( $_GET['btstm_already'] ) ? absint( $_GET['btstm_already'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$error    = isset( $_GET['btstm_error'] ) ? sanitize_text_field( wp_unslash( $_GET['btstm_error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<div class="wrap btstmImportExport">
			<h1><?php esc_html_e( 'Import / Export Testimonials', 'b-testimonial' ); ?></h1>

			<?php if ( null !== $imported ) : ?>
				<div class="notice notice-success">
					<p>
						<?php
						printf(
							/* translators: 1: number imported, 2: number skipped. */
							esc_html__( 'Imported %1$s testimonials. Skipped %2$s.', 'b-testimonial' ),
							esc_html( number_format_i18n( $imported ) ),
							esc_html( number_format_i18n( $skipped ) )
						);

						// Otherwise a second migration reads as "nothing happened".
						if ( $already ) {
							echo ' ';
							printf(
								/* translators: %s: number already migrated. */
								esc_html( _n( '%s was brought over by an earlier migration and was left alone.', '%s were brought over by an earlier migration and were left alone.', $already, 'b-testimonial' ) ),
								esc_html( number_format_i18n( $already ) )
							);
						}
						?>
					</p>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $error ) : ?>
				<div class="notice notice-error"><p><?php echo esc_html( $error ); ?></p></div>
			<?php endif; ?>

			<div class="btstmAdminCard">
				<div class="btstmAdminCard__header"><h2 class="btstmAdminCard__title"><?php esc_html_e( 'Export', 'b-testimonial' ); ?></h2></div>
				<div class="btstmAdminCard__body">
					<p class="btstmAdminText"><?php esc_html_e( 'Download every testimonial as a CSV file - a backup, or a list for another site. Importing it here adds every testimonial again and leaves the old ones in place.', 'b-testimonial' ); ?></p>
					<form method="post" action="<?php echo esc_url( $action ); ?>">
						<?php wp_nonce_field( 'btstm_export_csv' ); ?>
						<input type="hidden" name="action" value="btstm_export_csv" />
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Download CSV', 'b-testimonial' ); ?></button>
					</form>
				</div>
			</div>

			<div class="btstmAdminCard">
				<div class="btstmAdminCard__header"><h2 class="btstmAdminCard__title"><?php esc_html_e( 'Import from CSV', 'b-testimonial' ); ?></h2></div>
				<div class="btstmAdminCard__body">
					<p class="btstmAdminText">
						<?php esc_html_e( 'The first row must be a header row. Recognised columns:', 'b-testimonial' ); ?>
						<code class="btstmAdminCode"><?php echo esc_html( implode( ', ', self::COLUMNS ) ); ?></code>
					</p>
					<p class="btstmAdminText"><?php esc_html_e( 'Column order does not matter and unknown columns are ignored. Separate several categories with a vertical bar: Hosting|Support', 'b-testimonial' ); ?></p>
					<form method="post" action="<?php echo esc_url( $action ); ?>" enctype="multipart/form-data">
						<?php wp_nonce_field( 'btstm_import_csv' ); ?>
						<input type="hidden" name="action" value="btstm_import_csv" />
						<input type="file" name="btstm_csv" accept=".csv,text/csv" required />
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Import', 'b-testimonial' ); ?></button>
					</form>
				</div>
			</div>

			<div class="btstmAdminCard">
				<div class="btstmAdminCard__header"><h2 class="btstmAdminCard__title"><?php esc_html_e( 'Move from another plugin', 'b-testimonial' ); ?></h2></div>
				<div class="btstmAdminCard__body">
					<?php if ( empty( $sources ) ) : ?>
						<p class="btstmAdminText"><?php esc_html_e( 'No testimonials from Strong Testimonials or Real Testimonials were found on this site.', 'b-testimonial' ); ?></p>
					<?php else : ?>
						<p class="btstmAdminText"><?php esc_html_e( 'Nothing is changed or deleted in the other plugin - this only makes copies.', 'b-testimonial' ); ?></p>
						<?php foreach ( $sources as $key => $source ) : ?>
							<form method="post" action="<?php echo esc_url( $action ); ?>" style="margin-bottom:12px">
								<?php wp_nonce_field( 'btstm_migrate' ); ?>
								<input type="hidden" name="action" value="btstm_migrate" />
								<input type="hidden" name="source" value="<?php echo esc_attr( $key ); ?>" />
								<button type="submit" class="button">
									<?php
									printf(
										/* translators: 1: plugin name, 2: number of testimonials. */
										esc_html__( 'Import %1$s testimonials from %2$s', 'b-testimonial' ),
										esc_html( number_format_i18n( $source['count'] ) ),
										esc_html( $source['label'] )
									);
									?>
								</button>
							</form>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}

ImportExport::instance();
