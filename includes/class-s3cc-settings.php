<?php
defined( 'ABSPATH' ) || exit;

/**
 * Reads the plugin option and fills in defaults, the WordPress side of normalizeCookiesConfig.js.
 */
class S3CC_Settings {

	const OPTION           = 's3_cookie_consent';
	const SCRIPT_LOCATIONS = array( 'head', 'body', 'footer' );
	const SCRIPT_SCOPES    = array( 'all', 'only', 'except' );

	const DEFAULT_PREFERENCES = array(
		'essential'    => array(
			'label' => 'Essential',
			'desc'  => 'Required for the website to work, including security, forms, call and enquiry tracking, and remembering your cookie choice.',
		),
		'nonEssential' => array(
			'label' => 'Non-Essential',
			'desc'  => 'Analytics, advertising and other third-party tools that help us measure and improve the website.',
		),
	);

	/**
	 * Sections 1 to 7 of the cookie policy, in order, each a heading and its default HTML. A site replaces a section's
	 * text with policy_text[key]; a blank one keeps this default, so it follows plugin updates. {privacy_url} and
	 * {legal_name} are filled in when the policy renders. The intro and section 8 (Contact Us) are built from the
	 * policy fields instead. Ported from the CMS modules/cookie_policy.twig.
	 */
	const POLICY_SECTIONS = array(
		'cookies'     => array(
			'title' => 'What Are Cookies?',
			'html'  => '<p>Cookies are small text files placed on your device when you visit a website. We also use similar technologies, such as browser local storage, tags, and scripts, that store or read information on your device. In this policy, "cookies" refers to all of these technologies.</p>' . "\n"
				. '<p>Cookies help a website function properly, remember your settings, show us how the website is used, and, with your consent, measure and support our marketing.</p>' . "\n"
				. '<p>Some cookies are essential for the website to operate. All other cookies are optional and are used only if you choose to accept them.</p>',
		),
		'types'       => array(
			'title' => 'Types of Cookies We Use',
			'html'  => '<h3>Strictly Necessary Cookies</h3>' . "\n"
				. '<p>These cookies are required for the website to function and cannot be switched off. They support functions such as security, page navigation, form submission, session management, and remembering your cookie preferences.</p>' . "\n"
				. '<p>Strictly necessary cookies do not require your consent.</p>' . "\n"
				. '<h3>Non-Essential Cookies</h3>' . "\n"
				. '<p>Non-essential cookies are used only if you select "Accept All." They include:</p>' . "\n"
				. '<ul>' . "\n"
				. '<li><strong>Analytics and performance:</strong> help us understand how visitors use the website, such as which pages are visited most often and whether visitors encounter errors.</li>' . "\n"
				. '<li><strong>Functionality:</strong> remember choices you make and provide enhanced features, such as embedded content or interactive tools.</li>' . "\n"
				. '<li><strong>Advertising and marketing:</strong> help us understand which advertisements or marketing sources lead visitors to contact us, and measure the effectiveness of our advertising.</li>' . "\n"
				. '</ul>' . "\n"
				. '<p>Where required, these cookies will only be placed after you have given consent.</p>',
		),
		'third_party' => array(
			'title' => 'Third-Party Cookies',
			'html'  => '<p>Some cookies are set by third-party services used on our website, such as analytics providers, embedded content, advertising platforms, or other technology suppliers. These third parties process information according to their own privacy and cookie policies. Third-party non-essential cookies are activated only if you select "Accept All."</p>',
		),
		'managing'    => array(
			'title' => 'Managing Your Cookie Preferences',
			'html'  => '<p>When you first visit our website, you will be asked to choose how cookies are used. You can:</p>' . "\n"
				. '<ul>' . "\n"
				. '<li>Accept All cookies; or</li>' . "\n"
				. '<li>Reject Non-Essential cookies.</li>' . "\n"
				. '</ul>' . "\n"
				. '<p>You can change your choice at any time using <a href="#cookie-settings" role="button" data-s3-cookie-settings>Cookie Settings</a>. You can also control or delete cookies through your browser settings. Blocking certain cookies may affect how the website functions.</p>',
		),
		'when'        => array(
			'title' => 'When We Use Cookies',
			'html'  => '<p>Strictly necessary cookies are used because they are required to provide the website and the services you request, and to keep the website secure.</p>' . "\n"
				. '<p>Non-essential cookies are used only after you have given your consent by selecting "Accept All."</p>',
		),
		'personal'    => array(
			'title' => 'Personal Information',
			'html'  => '<p>Some cookies may collect information such as online identifiers, IP addresses, device and browser information, or information about how you use our website.</p>' . "\n"
				. '<p>For more information about how we handle personal information collected through our website, please see our <a href="{privacy_url}">Website Privacy Policy</a>.</p>' . "\n"
				. '<p>This Cookie Policy does not govern your medical records or protected health information.</p>',
		),
		'changes'     => array(
			'title' => 'Changes to This Cookie Policy',
			'html'  => '<p>We may update this Cookie Policy from time to time to reflect changes to our website, the technologies we use, or legal requirements. The current version will always be available on our website, and the "Last updated" date above will reflect the most recent revision.</p>',
		),
	);

	public static function defaults() {
		return array(
			'enabled'                 => false,
			'title'                   => 'Your Privacy Choices',
			'content'                 => '<p>We use essential cookies to make this website work. With your permission, we would also like to use non-essential cookies to understand how you use our website and to measure our advertising. You can accept or reject non-essential cookies, and change your choice at any time using "Cookie Settings" in the website footer. For more information, see our <a href="/cookie-policy/">Cookie Policy</a>.</p>',
			'preferences'             => false,
			'pref_essential_label'    => '',
			'pref_essential_desc'     => '',
			'pref_nonessential_label' => '',
			'pref_nonessential_desc'  => '',
			'ga_ids'                  => '',
			'ga_essential'            => true,
			'ga_cookieless'           => false,
			'ga_gateway_path'         => '',
			'wc_id'                   => '',
			'wc_v2'                   => false,
			'wc_essential'            => true,
			'meta_pixel_ids'          => '',
			'scripts'                 => array(),
			'policy_legal_name'       => '',
			'policy_email'            => '',
			'policy_privacy_url'      => '',
			'policy_address'          => '',
			'policy_phone'            => '',
			'policy_updated'          => 'November 2, 2026',
			'policy_text'             => array(),
		);
	}

	public static function get() {
		$saved = get_option( self::OPTION, array() );
		$s     = array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );

		$s['scripts']     = self::normalize_scripts( $s['scripts'] );
		$s['policy_text'] = self::normalize_policy_text( $s['policy_text'] );

		return $s;
	}

	/**
	 * Section overrides keyed like POLICY_SECTIONS. Unknown keys and blank text are dropped, so they use the default.
	 */
	public static function normalize_policy_text( $text ) {
		$out = array();
		foreach ( array_keys( self::POLICY_SECTIONS ) as $key ) {
			if ( is_array( $text ) && isset( $text[ $key ] ) && is_string( $text[ $key ] ) && '' !== trim( $text[ $key ] ) ) {
				$out[ $key ] = $text[ $key ];
			}
		}
		return $out;
	}

	/**
	 * Sections 1 to 7 as the policy shows them, safe to print: each one's heading, and its HTML with the placeholders
	 * filled in. A site's own text goes through wp_kses_post (it may have been written to the option directly); the
	 * default is the plugin's own, so it prints as written.
	 */
	public static function policy_sections( $s, $name, $privacy ) {
		$fill = array(
			'{privacy_url}' => esc_url( $privacy ),
			'{legal_name}'  => esc_html( $name ),
		);
		$out  = array();
		foreach ( self::POLICY_SECTIONS as $key => $section ) {
			$custom      = isset( $s['policy_text'][ $key ] );
			$out[ $key ] = array(
				'title'  => $section['title'],
				'html'   => strtr( $custom ? wp_kses_post( $s['policy_text'][ $key ] ) : $section['html'], $fill ),
				'custom' => $custom,
			);
		}
		return $out;
	}

	public static function normalize_scripts( $scripts ) {
		$out = array();
		foreach ( is_array( $scripts ) ? $scripts : array() as $row ) {
			if ( ! is_array( $row ) || empty( $row['id'] ) ) {
				continue;
			}
			$out[] = array(
				'id'        => (string) $row['id'],
				'name'      => isset( $row['name'] ) ? (string) $row['name'] : '',
				'location'  => isset( $row['location'] ) && in_array( $row['location'], self::SCRIPT_LOCATIONS, true ) ? $row['location'] : 'head',
				'essential' => ! empty( $row['essential'] ),
				'active'    => ! empty( $row['active'] ),
				'code'      => isset( $row['code'] ) ? (string) $row['code'] : '',
			) + self::normalize_scope( $row );
		}
		return $out;
	}

	/**
	 * Scope and page paths for a script row. A scoped row with no paths falls back to all pages.
	 */
	public static function normalize_scope( $row ) {
		$pages = array();
		$raw   = isset( $row['pages'] ) ? $row['pages'] : array();
		foreach ( is_array( $raw ) ? $raw : preg_split( '/[\r\n]+/', (string) $raw ) as $line ) {
			$path = self::page_path( $line );
			if ( '' !== $path && ! in_array( $path, $pages, true ) ) {
				$pages[] = $path;
			}
		}
		$scope = isset( $row['scope'] ) && in_array( $row['scope'], self::SCRIPT_SCOPES, true ) ? $row['scope'] : 'all';
		return array(
			'scope' => $pages ? $scope : 'all',
			'pages' => $pages,
		);
	}

	/**
	 * Path from a pasted line (URL or path), lowercased with a leading and trailing slash; `*` is kept as a wildcard.
	 */
	public static function page_path( $line ) {
		$line = trim( (string) $line );
		if ( '' === $line ) {
			return '';
		}
		$path = (string) wp_parse_url( $line, PHP_URL_PATH );
		$path = strtolower( preg_replace( '#[^a-zA-Z0-9/_.*%~-]#', '', $path ) );
		$path = '/' . trim( $path, '/' );
		return '/' === $path || '*' === substr( $path, -1 ) ? $path : $path . '/';
	}

	public static function script_matches_path( $script, $path ) {
		if ( 'all' === $script['scope'] ) {
			return true;
		}
		$path = self::page_path( $path );
		$hit  = false;
		foreach ( $script['pages'] as $pattern ) {
			$regex = '#^' . str_replace( '\*', '.*', preg_quote( $pattern, '#' ) ) . '$#';
			if ( preg_match( $regex, $path ) ) {
				$hit = true;
				break;
			}
		}
		return 'only' === $script['scope'] ? $hit : ! $hit;
	}

	/**
	 * Preferences panel entries, or null when the panel is off. Blank labels and descriptions fall back to the defaults.
	 */
	public static function preferences( $s ) {
		if ( empty( $s['preferences'] ) ) {
			return null;
		}
		$d = self::DEFAULT_PREFERENCES;
		return array(
			'essential'    => array(
				array(
					'label' => $s['pref_essential_label'] ? $s['pref_essential_label'] : $d['essential']['label'],
					'desc'  => $s['pref_essential_desc'] ? $s['pref_essential_desc'] : $d['essential']['desc'],
				),
			),
			'nonEssential' => array(
				array(
					'label' => $s['pref_nonessential_label'] ? $s['pref_nonessential_label'] : $d['nonEssential']['label'],
					'desc'  => $s['pref_nonessential_desc'] ? $s['pref_nonessential_desc'] : $d['nonEssential']['desc'],
				),
			),
		);
	}

	/**
	 * Legal name setting, then the Yoast or Rank Math organisation name, then the Site Title.
	 */
	public static function legal_name( $s ) {
		if ( '' !== $s['policy_legal_name'] ) {
			return $s['policy_legal_name'];
		}
		return self::seo_org_name() ?: get_bloginfo( 'name' );
	}

	public static function seo_org_name() {
		$yoast = get_option( 'wpseo_titles' );
		if ( is_array( $yoast ) && ! empty( $yoast['company_name'] ) ) {
			return trim( (string) $yoast['company_name'] );
		}
		$rank_math = get_option( 'rank-math-options-titles' );
		if ( is_array( $rank_math ) && ! empty( $rank_math['knowledgegraph_name'] ) ) {
			return trim( (string) $rank_math['knowledgegraph_name'] );
		}
		return '';
	}

	/**
	 * essential, optional (blocked until Accept) or cookieless (Consent Mode), as in the CMS.
	 */
	public static function ga_mode( $s ) {
		if ( $s['ga_essential'] ) {
			return 'essential';
		}
		return $s['ga_cookieless'] ? 'cookieless' : 'optional';
	}

	public static function split_ids( $value ) {
		return array_values( array_filter( array_map( 'trim', explode( ',', (string) $value ) ), 'strlen' ) );
	}

	/**
	 * Google tags only load in production, or anywhere with ?loadTags=1 (same switch as the CMS).
	 */
	public static function is_live() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$override = isset( $_GET['loadTags'] ) && '1' === $_GET['loadTags'];
		return $override || 'production' === wp_get_environment_type();
	}

	public static function has_builtin_tags( $s ) {
		return '' !== $s['ga_ids'] || '' !== $s['wc_id'] || '' !== $s['meta_pixel_ids'];
	}

	public static function js_config( $s ) {
		$live = self::is_live();
		return array(
			'enabled'   => (bool) $s['enabled'],
			'ga'        => array(
				'ids'         => self::split_ids( $s['ga_ids'] ),
				'mode'        => self::ga_mode( $s ),
				'live'        => $live,
				'gatewayPath' => $live ? $s['ga_gateway_path'] : '',
			),
			'wc'        => array(
				'id'        => $s['wc_id'],
				'v2'        => (bool) $s['wc_v2'],
				'essential' => (bool) $s['wc_essential'],
			),
			'metaPixel' => array(
				'ids' => self::split_ids( $s['meta_pixel_ids'] ),
			),
		);
	}

	/**
	 * JSON that is safe to print inside an inline <script>.
	 */
	public static function json( $value ) {
		return wp_json_encode( $value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	}
}
