<?php
/**
 * [b_testimonial_form] - let visitors submit their own testimonial.
 *
 * Collecting testimonials by email and retyping them is the reason most sites have
 * three. This is the piece every competitor charges for, or ships only in the paid
 * tier; here it is free, because a testimonial plugin that cannot collect testimonials
 * is only half a plugin.
 *
 * Submissions are saved as pending posts. Nothing a visitor types is ever published
 * without an editor approving it.
 *
 * Usage:
 *
 *   [b_testimonial_form]
 *   [b_testimonial_form category="hosting" rating="no" title="Tell us what you think"]
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The fields the form collects, and how each is validated.
 *
 * Kept as data so the form, the validator and the tests all read the same list -
 * a field added here appears everywhere at once.
 *
 * @return array<string,array>
 */
function btstm_submission_fields() {
	return array(
		'name'        => array(
			'label'    => __( 'Your name', 'b-testimonial' ),
			'type'     => 'text',
			'required' => true,
			'max'      => 100,
		),
		'email'       => array(
			'label'    => __( 'Email', 'b-testimonial' ),
			'type'     => 'email',
			'required' => true,
			'max'      => 200,
			// Never shown on the front end; it is how the site owner replies.
			'private'  => true,
		),
		'designation' => array(
			'label'    => __( 'Job title or company', 'b-testimonial' ),
			'type'     => 'text',
			'required' => false,
			'max'      => 150,
		),
		'rating'      => array(
			'label'    => __( 'Rating', 'b-testimonial' ),
			'type'     => 'rating',
			'required' => false,
		),
		'content'     => array(
			'label'    => __( 'Your testimonial', 'b-testimonial' ),
			'type'     => 'textarea',
			'required' => true,
			'min'      => 10,
			'max'      => 5000,
		),
	);
}

/**
 * Validate one submission.
 *
 * @param array $input Raw, unslashed request data.
 * @return array{values:array,errors:array<string,string>}
 */
function btstm_validate_submission( $input ) {
	$values = array();
	$errors = array();

	foreach ( btstm_submission_fields() as $key => $field ) {
		$raw = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';

		switch ( $field['type'] ) {
			case 'email':
				$value = sanitize_email( $raw );

				/**
				 * sanitize_email() strips whatever it cannot use, so a typo comes
				 * back as an empty string. Comparing against the raw input is what
				 * tells "you left this blank" apart from "this is not an address".
				 */
				if ( '' !== trim( $raw ) && ( '' === $value || ! is_email( $value ) ) ) {
					$errors[ $key ] = __( 'That email address does not look right.', 'b-testimonial' );
					$value          = '';
				}
				break;

			case 'rating':
				$value = (int) $raw;
				$value = ( $value >= 1 && $value <= 5 ) ? $value : '';
				break;

			case 'textarea':
				// Plain text: a visitor has no business submitting markup.
				$value = sanitize_textarea_field( $raw );
				break;

			default:
				$value = sanitize_text_field( $raw );
		}

		if ( is_string( $value ) ) {
			if ( isset( $field['max'] ) && mb_strlen( $value ) > $field['max'] ) {
				/* translators: 1: field label, 2: character limit. */
				$errors[ $key ] = sprintf( __( '%1$s must be %2$d characters or fewer.', 'b-testimonial' ), $field['label'], $field['max'] );
			} elseif ( isset( $field['min'] ) && '' !== $value && mb_strlen( $value ) < $field['min'] ) {
				/* translators: 1: field label, 2: character minimum. */
				$errors[ $key ] = sprintf( __( '%1$s must be at least %2$d characters.', 'b-testimonial' ), $field['label'], $field['min'] );
			}
		}

		if ( ! empty( $field['required'] ) && ( '' === $value || null === $value ) && ! isset( $errors[ $key ] ) ) {
			/* translators: %s: field label. */
			$errors[ $key ] = sprintf( __( '%s is required.', 'b-testimonial' ), $field['label'] );
		}

		$values[ $key ] = $value;
	}

	return array(
		'values' => $values,
		'errors' => $errors,
	);
}

/**
 * Cheap, dependency-free spam checks.
 *
 * A honeypot field bots fill in and a minimum time-on-page, both of which cost a
 * real visitor nothing. Deliberately not a CAPTCHA: those punish the people you
 * are asking for a favour.
 *
 * @param array $input Raw request data.
 * @return string Reason, or '' when the submission looks human.
 */
function btstm_submission_is_spam( $input ) {
	// The honeypot is hidden with CSS; a human never sees it, a bot fills it in.
	if ( ! empty( $input['website'] ) ) {
		return 'honeypot';
	}

	// The form always sends this. A request without it did not come from the form.
	$started = (int) ( $input['started'] ?? 0 );

	if ( ! $started || ( time() - $started ) < 3 ) {
		return 'too-fast';
	}

	if ( btstm_submission_count() >= 5 ) {
		return 'rate-limit';
	}

	// Link-stuffing is what almost all testimonial spam actually is.
	$content = $input['content'] ?? '';

	if ( preg_match_all( '#https?://#i', $content ) > 2 ) {
		return 'links';
	}

	/**
	 * Filter the spam verdict.
	 *
	 * @param string $reason Empty when the submission looks fine.
	 * @param array  $input  Raw request data.
	 */
	return apply_filters( 'btstm_submission_spam_reason', '', $input );
}

/**
 * Submissions from this visitor's IP address in the last ten minutes.
 *
 * The address is only kept as a hash, in a transient that expires on its own.
 *
 * @param bool $add Count one more submission.
 * @return int
 */
function btstm_submission_count( $add = false ) {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	if ( '' === $ip ) {
		return 0;
	}

	$key   = 'btstm_sub_' . md5( wp_hash( $ip ) );
	$count = (int) get_transient( $key );

	if ( $add ) {
		set_transient( $key, ++$count, 10 * MINUTE_IN_SECONDS );
	}

	return $count;
}

/**
 * Whether the same testimonial was sent before, for example because the visitor reloaded the page.
 *
 * @param string $hash Hash of the cleaned values, stored with the testimonial.
 * @return bool
 */
function btstm_submission_exists( $hash ) {
	$found = get_posts(
		array(
			'post_type'   => 'btstestimonial',
			'post_status' => array( 'pending', 'draft', 'future', 'private', 'publish' ),
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_btstm_sent', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one lookup per sent form.
			'meta_value'  => $hash, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);

	return ! empty( $found );
}

/**
 * Save a validated submission as a pending testimonial.
 *
 * @param array $values Output of btstm_validate_submission().
 * @param array $args   Shortcode arguments (category, auto-publish threshold).
 * @return int|WP_Error
 */
function btstm_store_submission( $values, $args = array() ) {
	/**
	 * wp_insert_post() and update_post_meta() both run wp_unslash() over what they
	 * are given, because they expect data straight off $_POST. These values have
	 * already been unslashed and sanitised, so they have to be slashed again or a
	 * backslash anywhere in the review - a Windows path, a bit of code - is eaten.
	 */
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'btstestimonial',
			'post_title'  => wp_slash( $values['name'] ),
			'post_status' => 'pending',
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	update_post_meta(
		$post_id,
		'bts_meta',
		wp_slash(
			array(
				'bts_name'        => $values['name'],
				'bts_designation' => $values['designation'],
				'bts_ratting'     => $values['rating'],
				'bts_feedback'    => $values['content'],
				'bts_image'       => '',
			)
		)
	);

	// Kept out of bts_meta so it can never be printed by a design template.
	update_post_meta( $post_id, '_btstm_submitter_email', wp_slash( $values['email'] ) );
	update_post_meta( $post_id, '_btstm_submitted', 1 );

	btstm_submission_count( true );

	$category = trim( (string) ( $args['category'] ?? '' ) );

	if ( '' !== $category ) {
		$terms = array();

		// Existing categories only, by slug or name. The form never creates one.
		foreach ( array_filter( array_map( 'trim', explode( ',', $category ) ) ) as $name ) {
			$term = get_term_by( 'slug', $name, 'btscategory' );
			$term = $term ? $term : get_term_by( 'name', $name, 'btscategory' );

			if ( $term ) {
				$terms[] = $term->term_id;
			}
		}

		wp_set_object_terms( $post_id, $terms, 'btscategory' );
	}

	/**
	 * Publish straight away when the rating is high enough.
	 *
	 * Off by default (0): auto-publishing anything a stranger typed is a decision
	 * the site owner has to make deliberately.
	 */
	$threshold = (int) ( $args['auto_publish'] ?? 0 );
	$page      = get_post();

	// Not from a draft or a preview: its author may not be allowed to publish.
	if ( $page && 'publish' !== $page->post_status ) {
		$threshold = 0;
	}

	if ( $threshold > 0 && '' !== $values['rating'] && (int) $values['rating'] >= $threshold ) {
		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_status' => 'publish',
			)
		);
	}

	/**
	 * Fires after a front-end submission is stored.
	 *
	 * @param int   $post_id New testimonial.
	 * @param array $values  Validated values.
	 */
	do_action( 'btstm_testimonial_submitted', $post_id, $values );

	return $post_id;
}

/**
 * Tell the site owner a testimonial is waiting.
 *
 * @param int   $post_id Testimonial.
 * @param array $values  Validated values.
 */
function btstm_notify_submission( $post_id, $values ) {
	/**
	 * Where the notification goes. Return an empty value to switch it off.
	 *
	 * @param string $to Admin email by default.
	 */
	$to = apply_filters( 'btstm_submission_notify_email', get_option( 'admin_email' ) );

	if ( empty( $to ) ) {
		return;
	}

	// With auto_publish the testimonial can be online already.
	$live = 'publish' === get_post_status( $post_id );

	$subject = sprintf(
		/* translators: %s: site name. */
		$live ? __( '[%s] New testimonial published', 'b-testimonial' ) : __( '[%s] New testimonial awaiting review', 'b-testimonial' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES )
	);

	$body = sprintf(
		/* translators: 1: submitter name, 2: rating, 3: review text, 4: edit link. */
		$live
			? __( "%1\$s left a testimonial. It is already online.\n\nRating: %2\$s\n\n%3\$s\n\nEdit it here:\n%4\$s", 'b-testimonial' )
			: __( "%1\$s left a testimonial.\n\nRating: %2\$s\n\n%3\$s\n\nReview and publish it here:\n%4\$s", 'b-testimonial' ),
		$values['name'],
		'' === $values['rating'] ? __( 'not given', 'b-testimonial' ) : $values['rating'] . '/5',
		$values['content'],
		admin_url( 'post.php?post=' . $post_id . '&action=edit' )
	);

	wp_mail( $to, $subject, $body );
}

add_action( 'btstm_testimonial_submitted', 'btstm_notify_submission', 10, 2 );

/**
 * Render [b_testimonial_form].
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function btstm_submission_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'title'        => '',
			'category'     => '',
			'rating'       => 'yes',
			'button'       => '',
			'success'      => '',
			'auto_publish' => 0,
			'login'        => 'no',
		),
		$atts,
		'b_testimonial_form'
	);

	if ( 'yes' === $atts['login'] && ! is_user_logged_in() ) {
		return '<div class="btstmForm__notice btstmForm__notice--info">'
			. esc_html__( 'Please log in to leave a testimonial.', 'b-testimonial' )
			. '</div>';
	}

	wp_enqueue_style( 'btstm-brand' );
	wp_enqueue_style( 'btstm-form' );

	$errors  = array();
	$values  = array_fill_keys( array_keys( btstm_submission_fields() ), '' );
	$success = false;

	/**
	 * Shortcodes can run more than once per request (excerpts, page builders, the
	 * form placed twice). The POST is handled the first time only and later runs
	 * reuse that result, so one submission is never stored twice.
	 */
	static $handled = null;

	// Two forms on one page: only the one that was sent stores the review and shows the answer.
	$form      = md5( wp_json_encode( $atts ) );
	$sent_form = isset( $_POST['btstm_form'] ) ? sanitize_key( wp_unslash( $_POST['btstm_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- only compared, the nonce is checked below.
	$is_sent   = '' === $sent_form || $form === $sent_form;

	if ( $is_sent && null !== $handled ) {
		list( $errors, $values, $success ) = $handled;
	} elseif ( $is_sent && isset( $_POST['btstm_submit'] ) && isset( $_POST['btstm_nonce'] ) ) {
		// A plain POST, so the form works with JavaScript switched off.
		$nonce = sanitize_text_field( wp_unslash( $_POST['btstm_nonce'] ) );

		// Prefixed names: a plain "name" in a POST makes WordPress look for a page of that name.
		$input = array();

		foreach ( array_merge( array( 'website', 'started' ), array_keys( btstm_submission_fields() ) ) as $key ) {
			$raw           = isset( $_POST[ 'btstm_' . $key ] ) ? wp_unslash( $_POST[ 'btstm_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- btstm_validate_submission() cleans every field.
			$input[ $key ] = is_scalar( $raw ) ? (string) $raw : '';
		}

		// The form shows the cleaned text again when something goes wrong.
		$checked = btstm_validate_submission( $input );
		$values  = $checked['values'];
		$hash    = md5( wp_json_encode( $values ) );

		if ( ! wp_verify_nonce( $nonce, 'btstm_submit_testimonial' ) ) {
			$errors['_form'] = __( 'This form expired. Please try again.', 'b-testimonial' );
		} elseif ( btstm_submission_exists( $hash ) ) {
			// The same text again: the visitor reloaded the page.
			$success = true;
		} elseif ( '' !== btstm_submission_is_spam( $input ) ) {
			// Say nothing useful to a bot; a human can simply send it again.
			$errors['_form'] = __( 'Your testimonial could not be submitted. Please try again.', 'b-testimonial' );
		} elseif ( $checked['errors'] ) {
			$errors = $checked['errors'];
		} else {
			$stored = btstm_store_submission( $values, $atts );

			if ( is_wp_error( $stored ) ) {
				$errors['_form'] = $stored->get_error_message();
			} else {
				$success = true;
				update_post_meta( $stored, '_btstm_sent', $hash );
			}
		}

		$handled = array( $errors, $values, $success );
	}

	static $live = false;

	if ( isset( $stored ) && ! is_wp_error( $stored ) ) {
		$live = 'publish' === get_post_status( $stored );
	}

	$success_text = $live
		? __( 'Thank you. Your testimonial is now online.', 'b-testimonial' )
		: __( 'Thank you. Your testimonial has been sent for review.', 'b-testimonial' );
	$success_text = '' !== trim( (string) $atts['success'] ) ? $atts['success'] : $success_text;

	if ( $success ) {
		return '<div class="btstmForm__notice btstmForm__notice--success" role="status">'
			. esc_html( $success_text )
			. '</div>';
	}

	// Own ids for every form, or a label of the second form sets a field of the first.
	$prefix = wp_unique_id( 'btstm_form_' ) . '_';
	$button = '' !== trim( (string) $atts['button'] ) ? $atts['button'] : __( 'Submit testimonial', 'b-testimonial' );

	ob_start();
	?>
	<form class="btstmForm" method="post" novalidate>
		<?php if ( '' !== trim( (string) $atts['title'] ) ) : ?>
			<h3 class="btstmForm__title"><?php echo esc_html( $atts['title'] ); ?></h3>
		<?php endif; ?>

		<?php if ( isset( $errors['_form'] ) ) : ?>
			<div class="btstmForm__notice btstmForm__notice--error" role="alert"><?php echo esc_html( $errors['_form'] ); ?></div>
		<?php endif; ?>

		<?php // Not wp_nonce_field(): it prints an id, which two forms on a page would share. ?>
		<input type="hidden" name="btstm_nonce" value="<?php echo esc_attr( wp_create_nonce( 'btstm_submit_testimonial' ) ); ?>" />
		<input type="hidden" name="btstm_form" value="<?php echo esc_attr( $form ); ?>" />
		<input type="hidden" name="btstm_started" value="<?php echo esc_attr( time() ); ?>" />

		<?php
		/**
		 * Honeypot. Hidden from people with CSS and from screen readers with
		 * aria-hidden, but left in the DOM for bots to fill in.
		 */
		?>
		<div class="btstmForm__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $prefix ); ?>website"><?php esc_html_e( 'Leave this field empty', 'b-testimonial' ); ?></label>
			<input type="text" id="<?php echo esc_attr( $prefix ); ?>website" name="btstm_website" tabindex="-1" autocomplete="off" value="" />
		</div>

		<?php foreach ( btstm_submission_fields() as $key => $field ) : ?>
			<?php
			if ( 'rating' === $key && 'yes' !== $atts['rating'] ) {
				continue;
			}

			$id      = $prefix . $key;
			$invalid = isset( $errors[ $key ] );
			?>
			<p class="btstmForm__row btstmForm__row--<?php echo esc_attr( $key ); ?><?php echo $invalid ? ' has-error' : ''; ?>">
				<label class="btstmForm__label" id="<?php echo esc_attr( $id ); ?>_label"<?php if ( 'rating' !== $field['type'] ) : ?> for="<?php echo esc_attr( $id ); ?>"<?php endif; ?>>
					<?php echo esc_html( $field['label'] ); ?>
					<?php if ( ! empty( $field['required'] ) ) : ?>
						<span class="btstmForm__required" aria-hidden="true">*</span>
					<?php endif; ?>
				</label>

				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea class="btstmForm__input" id="<?php echo esc_attr( $id ); ?>" name="btstm_<?php echo esc_attr( $key ); ?>" rows="5"
						<?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>
						maxlength="<?php echo (int) $field['max']; ?>"
						<?php if ( $invalid ) : ?>aria-describedby="<?php echo esc_attr( $id ); ?>_error"<?php endif; ?>
					><?php echo esc_textarea( $values[ $key ] ); ?></textarea>

				<?php elseif ( 'rating' === $field['type'] ) : ?>
					<span class="btstmForm__rating" role="radiogroup" aria-labelledby="<?php echo esc_attr( $id ); ?>_label">
						<?php for ( $star = 5; $star >= 1; $star-- ) : ?>
							<input type="radio" id="<?php echo esc_attr( $id . '_' . $star ); ?>" name="btstm_rating" value="<?php echo (int) $star; ?>"
								<?php checked( (int) $values[ $key ], $star ); ?> />
							<label for="<?php echo esc_attr( $id . '_' . $star ); ?>">
								<span class="screen-reader-text">
									<?php
									printf(
										/* translators: %d: number of stars. */
										esc_html( _n( '%d star', '%d stars', $star, 'b-testimonial' ) ),
										(int) $star
									);
									?>
								</span>
								<svg viewBox="0 0 512 480" width="24" height="24" aria-hidden="true" focusable="false"><use xlink:href="#btstm-star" href="#btstm-star"></use></svg>
							</label>
						<?php endfor; ?>
					</span>

				<?php else : ?>
					<input class="btstmForm__input" type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>"
						name="btstm_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $values[ $key ] ); ?>"
						<?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>
						maxlength="<?php echo (int) $field['max']; ?>"
						<?php if ( $invalid ) : ?>aria-describedby="<?php echo esc_attr( $id ); ?>_error"<?php endif; ?> />
				<?php endif; ?>

				<?php if ( $invalid ) : ?>
					<span class="btstmForm__error" id="<?php echo esc_attr( $id ); ?>_error"><?php echo esc_html( $errors[ $key ] ); ?></span>
				<?php endif; ?>
			</p>
		<?php endforeach; ?>

		<p class="btstmForm__row btstmForm__row--submit">
			<button type="submit" class="btstmForm__button" name="btstm_submit" value="1"><?php echo esc_html( $button ); ?></button>
		</p>
	</form>
	<?php

	// The rating stars come from the shared sprite.
	BTSTM::need_star_sprite();

	return btstm_escape_brackets( ob_get_clean() );
}

add_shortcode( 'b_testimonial_form', 'btstm_submission_form_shortcode' );

/**
 * Mark front-end submissions in the testimonial list, so a moderator can tell at a
 * glance what came from a visitor and what an editor typed.
 *
 * @param string[] $columns Existing columns.
 * @return string[]
 */
function btstm_submitted_column( $columns ) {
	$columns['btstm_source'] = __( 'Source', 'b-testimonial' );

	return $columns;
}

add_filter( 'manage_btstestimonial_posts_columns', 'btstm_submitted_column' );

add_action(
	'manage_btstestimonial_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'btstm_source' !== $column ) {
			return;
		}

		// The _bts_ names are from the test versions 1.3 to 1.5.
		if ( get_post_meta( $post_id, '_btstm_submitted', true ) || get_post_meta( $post_id, '_bts_submitted', true ) ) {
			$email = get_post_meta( $post_id, '_btstm_submitter_email', true );
			$email = $email ? $email : get_post_meta( $post_id, '_bts_submitter_email', true );

			echo '<span class="bts-source bts-source--visitor">' . esc_html__( 'Visitor', 'b-testimonial' ) . '</span>';

			// Contributors see this list too. The address is for people who can moderate the review.
			if ( $email && current_user_can( 'edit_post', $post_id ) ) {
				echo '<br /><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			}

			return;
		}

		$migrated = get_post_meta( $post_id, '_btstm_migrated_from', true );
		$migrated = $migrated ? $migrated : get_post_meta( $post_id, '_bts_migrated_from', true );

		if ( $migrated ) {
			echo '<span class="bts-source">' . esc_html( $migrated ) . '</span>';

			return;
		}

		echo '<span class="bts-source">' . esc_html__( 'Editor', 'b-testimonial' ) . '</span>';
	},
	10,
	2
);
