<?php
/**
 * Tests what the theme changes in a store.
 *
 * @package Base_Layr
 */

/**
 * Store tests.
 *
 * @group shop
 */
class Base_Layr_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave the tests out on a site without a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
	}

	/**
	 * The header already links to these pages. A Navigation block without a menu
	 * renders the list on its own, past the filters that run before a block.
	 */
	public function test_page_lists_leave_out_the_cart_checkout_and_account() {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			$page = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "Utility $name",
				)
			);
			update_option( "woocommerce_{$name}_page_id", $page );
		}
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'About us',
			)
		);

		foreach ( array( '<!-- wp:page-list /-->', '<!-- wp:navigation /-->' ) as $block ) {
			$html = do_blocks( $block );
			$this->assertStringContainsString( 'About us', $html );
			$this->assertStringNotContainsString( 'Utility', $html );
		}
	}

	/**
	 * A list prints a page under its parent, so a page under a hidden one would vanish with it.
	 */
	public function test_pages_under_the_account_stay_in_page_lists() {
		$create_page = static function ( $title, $parent_id ) {
			return self::factory()->post->create(
				array(
					'post_type'   => 'page',
					'post_title'  => $title,
					'post_parent' => $parent_id,
				)
			);
		};
		$account     = $create_page( 'Utility account', 0 );
		update_option( 'woocommerce_myaccount_page_id', $account );
		$create_page( 'Opening hours', $create_page( 'Help', $account ) );

		$html = do_blocks( '<!-- wp:page-list /-->' );
		$this->assertStringContainsString( 'Help', $html );
		$this->assertStringContainsString( 'Opening hours', $html );
		$this->assertStringNotContainsString( 'Utility', $html );

		$below_account = do_blocks( sprintf( '<!-- wp:page-list {"parentPageID":%d} /-->', $account ) );
		$this->assertStringContainsString( 'Help', $below_account );
	}

	/**
	 * Data for test_pages_load_the_shop_stylesheets_they_use().
	 *
	 * @return array[]
	 */
	public function data_pages_and_stylesheets() {
		return array(
			'an ordinary page'          => array( '', 'Hello', array( 'woocommerce' ) ),
			'the cart'                  => array( 'woocommerce_is_cart', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the checkout'              => array( 'woocommerce_is_checkout', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the account'               => array( 'woocommerce_is_account_page', '', array( 'woocommerce', 'woocommerce-account' ) ),
			'a second page with a cart' => array( '', '<!-- wp:woocommerce/cart /-->', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'a page to track an order'  => array( '', '[woocommerce_order_tracking]', array( 'woocommerce', 'woocommerce-account' ) ),
		);
	}

	/**
	 * Each stylesheet comes after the one before it, because the later ones build on the first.
	 *
	 * @dataProvider data_pages_and_stylesheets
	 *
	 * @param string   $filter   WooCommerce filter that says which page this is, or nothing.
	 * @param string   $content  Content of the page.
	 * @param string[] $expected Stylesheets, in order.
	 */
	public function test_pages_load_the_shop_stylesheets_they_use( $filter, $content, $expected ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		if ( $filter ) {
			add_filter( $filter, '__return_true' );
		}
		$this->go_to( get_permalink( $page ) );

		unset( $GLOBALS['wp_styles'] );
		base_layr_enqueue_woocommerce_styles();

		$handles = array_map(
			static function ( $name ) {
				return 'base-layr-' . $name;
			},
			$expected
		);
		$this->assertSame( $handles, wp_styles()->queue );
	}

	/**
	 * WooCommerce puts the value into a media query. A site may have set its own.
	 */
	public function test_tables_stack_for_larger_text_too() {
		$media = static function () {
			return WC_Frontend_Scripts::get_styles()['woocommerce-smallscreen']['media'];
		};
		$this->assertSame( 'only screen and (max-width: 768px), only screen and (max-width: 48em)', $media() );

		add_filter( 'woocommerce_style_smallscreen_breakpoint', static fn() => '600px', 5 );
		$this->assertSame( 'only screen and (max-width: 600px)', $media() );
	}

	/**
	 * Create a product.
	 *
	 * @param array $props Properties besides the name and the price.
	 * @return int Product ID.
	 */
	private function create_product( $props = array() ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			array_merge(
				array(
					'name'          => 'Brass holder',
					'regular_price' => 32,
				),
				$props
			)
		);
		$product->save();
		delete_transient( 'wc_products_onsale' );

		return $product->get_id();
	}

	/**
	 * Show a pattern the way it was saved, or as it is inserted now.
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param string $saved Saved markup, when there is some.
	 * @return string
	 */
	private function shown_pattern( $slug, $saved = '' ) {
		return trim( do_blocks( $saved ? $saved : $this->inserted_pattern( $slug ) ) );
	}

	/**
	 * Read the markup a pattern has when it is inserted.
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 * @return string
	 */
	private function inserted_pattern( $slug ) {
		ob_start();
		include get_theme_file_path( "patterns/$slug.php" );
		return ob_get_clean();
	}

	/**
	 * Data for test_sections_wait_until_the_shop_has_something_for_them().
	 *
	 * @return array[]
	 */
	public function data_sections_and_what_they_need() {
		return array(
			'a featured product'   => array( 'shop-featured', array( 'featured' => true ) ),
			'a sold product'       => array( 'shop-best-sellers', array( 'total_sales' => 3 ) ),
			'a product on sale'    => array( 'shop-sale-banner', array( 'sale_price' => 20 ) ),
			'a category grid'      => array( 'shop-categories', array( 'category_ids' => 'Candles' ) ),
			'a category to choose' => array( 'shop-category-band', array( 'category_ids' => 'Candles' ) ),
			'a review'             => array( 'shop-reviews', array( 'review' => true ) ),
		);
	}

	/**
	 * A heading such as "On sale" over nothing is a promise the shop does not keep.
	 *
	 * @dataProvider data_sections_and_what_they_need
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param array  $props What the product needs.
	 */
	public function test_sections_wait_until_the_shop_has_something_for_them( $slug, $props ) {
		$this->create_product();
		$this->assertSame( '', $this->shown_pattern( $slug ) );

		if ( isset( $props['category_ids'] ) ) {
			$props['category_ids'] = array( self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) ) );
		}
		$product = $this->create_product( array_diff_key( $props, array( 'review' => true ) ) );
		if ( isset( $props['review'] ) ) {
			self::factory()->comment->create(
				array(
					'comment_post_ID' => $product,
					'comment_type'    => 'review',
				)
			);
		}

		$this->assertStringContainsString( '<h2', $this->shown_pattern( $slug ) );
	}

	/**
	 * Data for test_best_sellers_ignore_sales_of_products_the_section_cannot_list().
	 *
	 * @return array[]
	 */
	public function data_unlisted_products() {
		return array(
			'hidden'       => array( array( 'catalog_visibility' => 'hidden' ) ),
			'search only'  => array( array( 'catalog_visibility' => 'search' ) ),
			'out of stock' => array( array( 'stock_status' => 'outofstock' ) ),
		);
	}

	/**
	 * The row would show products nobody has bought as the ones people buy most.
	 *
	 * @dataProvider data_unlisted_products
	 *
	 * @param array $props What keeps the sold product out of the row.
	 */
	public function test_best_sellers_ignore_sales_of_products_the_section_cannot_list( $props ) {
		$this->create_product();
		$this->create_product( array_merge( $props, array( 'total_sales' => 3 ) ) );

		$this->assertSame( '', $this->shown_pattern( 'shop-best-sellers' ) );
	}

	/**
	 * The grid is saved without a category when the shop has none yet.
	 */
	public function test_a_category_grid_added_before_the_categories_fills_up_later() {
		$saved = $this->inserted_pattern( 'shop-categories' );
		$this->assertSame( '', $this->shown_pattern( 'shop-categories', $saved ) );

		foreach ( array( 'Candles', 'Holders' ) as $name ) {
			$category = self::factory()->term->create(
				array(
					'taxonomy' => 'product_cat',
					'name'     => $name,
				)
			);
			$this->create_product( array( 'category_ids' => array( $category ) ) );
		}

		$grid = $this->shown_pattern( 'shop-categories', $saved );
		$this->assertStringContainsString( 'Candles', $grid );
		$this->assertStringContainsString( 'Holders', $grid );
	}

	/**
	 * Data for test_a_section_with_content_of_the_owner_always_shows().
	 *
	 * @return array[]
	 */
	public function data_changed_sections() {
		$slugs = array( 'shop-product-hero', 'shop-featured', 'shop-best-sellers', 'shop-sale-banner', 'shop-categories', 'shop-category-band', 'shop-reviews' );
		$cases = array();
		foreach ( $slugs as $slug ) {
			$cases[ "$slug, text instead" ]      = array( $slug, '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
			$cases[ "$slug, shortcode instead" ] = array( $slug, "<!-- wp:shortcode -->\nOwner [products]\n<!-- /wp:shortcode -->" );
			$cases[ "$slug, text beside" ]       = array( $slug, '$0<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
			$cases[ "$slug, picture beside" ]    = array( $slug, '$0<!-- wp:image --><figure class="wp-block-image"><img src="a.jpg" alt="Owner"/></figure><!-- /wp:image -->' );
			$cases[ "$slug, classic beside" ]    = array( $slug, '$0<p>Owner</p>' );
			$cases[ "$slug, synced beside" ]     = array( $slug, '$0<!-- wp:block {"ref":%d} /-->' );
			$cases[ "$slug, products beside" ]   = array( $slug, '$0<!-- wp:woocommerce/product-collection {"query":{"perPage":1,"postType":"product","inherit":false,"isProductCollectionBlock":true}} --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template --><!-- wp:post-title /--><!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->' );
		}
		return $cases;
	}

	/**
	 * The editor shows the section either way, so an owner would not notice that it is gone.
	 *
	 * @dataProvider data_changed_sections
	 *
	 * @param string $slug   Slug of the pattern, without the name of the theme.
	 * @param string $change Replacement for the shop block of the pattern, which is $0.
	 */
	public function test_a_section_with_content_of_the_owner_always_shows( $slug, $change ) {
		$pattern = $this->inserted_pattern( $slug );
		$this->create_product( array( 'name' => 'Owner' ) );
		$synced = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => 'Owner',
			)
		);

		$saved = preg_replace( '#<!-- wp:(woocommerce/(?:product-collection|single-product|all-reviews|featured-category)|terms-query) .*<!-- /wp:\1 -->#s', str_replace( '%d', $synced, $change ), $pattern, 1, $changed );
		$this->assertSame( 1, $changed );
		$this->assertStringContainsString( 'Owner', $this->shown_pattern( $slug, $saved ) );
	}

	/**
	 * Only the section goes, not what the owner put around it.
	 */
	public function test_an_empty_section_in_a_group_or_a_synced_pattern_stays_out() {
		$this->create_product();
		$group  = '<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' . $this->inserted_pattern( 'shop-sale-banner' ) . '</div><!-- /wp:group -->';
		$synced = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $group ),
			)
		);

		foreach ( array( $group, '<!-- wp:block {"ref":' . $synced . '} /-->' ) as $saved ) {
			$shown = do_blocks( $saved );
			$this->assertStringContainsString( 'Owner', $shown );
			$this->assertStringNotContainsString( 'On sale', $shown );
		}
	}

	/**
	 * In both categories they would make Base Layr the same list as All.
	 */
	public function test_shop_patterns_are_in_the_category_of_the_shop_only() {
		$shop = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( $pattern['name'], 'base-layr/shop-' ) ) {
				$shop[ $pattern['name'] ] = $pattern['categories'];
			}
		}

		$this->assertCount( count( glob( get_theme_file_path( 'patterns/shop-*.php' ) ) ), $shop );
		foreach ( $shop as $name => $categories ) {
			$this->assertContains( 'base-layr-shop', $categories, $name );
			$this->assertNotContains( 'base-layr', $categories, $name );
		}
	}

	/**
	 * A home page is often made before the first product, and is saved without one.
	 */
	public function test_a_home_page_made_in_an_empty_shop_fills_up_later() {
		$saved = $this->inserted_pattern( 'shop-home' );
		$empty = $this->shown_pattern( 'shop-home', $saved );
		$this->assertStringContainsString( 'No products yet', $empty );
		$this->assertStringNotContainsString( 'Shop by category', $empty );

		$this->create_product();

		$filled = $this->shown_pattern( 'shop-home', $saved );
		preg_match( '#<h1.*?</h1>#s', $filled, $title );
		$this->assertStringContainsString( 'Brass holder', $title[0] ?? '' );
		$this->assertStringNotContainsString( 'No products yet', $filled );
	}

	/**
	 * People buy on the page of the product, where they can also pick its options.
	 */
	public function test_a_home_page_links_to_its_product_instead_of_selling_it() {
		$product = new WC_Product_Variable();
		$product->set_name( 'Brass holder' );
		$product->save();

		$home = $this->shown_pattern( 'shop-home' );
		$link = '#<a class="[^"]*wp-element-button[^"]*" href="' . preg_quote( esc_url( get_permalink( $product->get_id() ) ), '#' ) . '"[^>]*>View product<span class="screen-reader-text">: Brass holder</span></a>#';
		$this->assertMatchesRegularExpression( $link, $home );
		$this->assertStringNotContainsString( 'add-to-cart-with-options', $home );

		$this->create_product( array( 'featured' => true ) );
		$this->assertStringContainsString( 'add-to-cart-with-options', $this->shown_pattern( 'shop-product-hero' ) );
	}

	/**
	 * The words about the shop are there before the first product is.
	 */
	public function test_a_story_home_page_made_in_an_empty_shop_fills_up_later() {
		$saved = $this->inserted_pattern( 'shop-home-story' );
		$empty = $this->shown_pattern( 'shop-home-story', $saved );
		$this->assertStringContainsString( 'Get to know the shop</h1>', $empty );
		$this->assertStringContainsString( 'No products yet', $empty );

		$this->create_product();

		$filled = $this->shown_pattern( 'shop-home-story', $saved );
		$this->assertStringContainsString( 'Brass holder', $filled );
		$this->assertStringNotContainsString( 'No products yet', $filled );
	}

	/**
	 * Data for test_a_home_page_of_products_only_fills_up_later().
	 *
	 * @return array[]
	 */
	public function data_home_pages_of_products_only() {
		return array(
			'Index'      => array( 'shop-home-index', 'Everything in the shop, A to Z', 'No products yet' ),
			'Letter'     => array( 'shop-home-letter', 'Hello, and come in.', 'No products yet' ),
			'Price List' => array( 'shop-home-price-list', 'Price list', 'Nothing to order right now' ),
			'Newest'     => array( 'shop-home-newest', 'The newest is the largest', 'No products yet' ),
		);
	}

	/**
	 * In an empty shop such a page has its title and says once that nothing is there.
	 *
	 * @dataProvider data_home_pages_of_products_only
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param string $title Its main heading.
	 * @param string $note  What it says without products.
	 */
	public function test_a_home_page_of_products_only_fills_up_later( $slug, $title, $note ) {
		$saved = $this->inserted_pattern( $slug );
		$empty = $this->shown_pattern( $slug, $saved );
		$this->assertStringContainsString( $title . '</h1>', $empty );
		$this->assertSame( 1, substr_count( $empty, $note ) );

		$this->create_product();

		$filled = $this->shown_pattern( $slug, $saved );
		$this->assertStringContainsString( 'Brass holder', $filled );
		$this->assertStringNotContainsString( $note, $filled );
	}

	/**
	 * Create a product category.
	 *
	 * @param string $name  Name.
	 * @param int    $above Category above it.
	 * @return int Term ID.
	 */
	private function create_category( $name, $above = 0 ) {
		return self::factory()->term->create(
			array(
				'taxonomy' => 'product_cat',
				'name'     => $name,
				'parent'   => $above,
			)
		);
	}

	/**
	 * A letter is read for months. What it says about the shop has to stay true.
	 */
	public function test_a_letter_says_only_what_is_true_of_the_shop_now() {
		$saved = $this->inserted_pattern( 'shop-home-letter' );
		$empty = $this->shown_pattern( 'shop-home-letter', $saved );
		foreach ( array( 'The latest to come in', 'What people buy most', 'Only looking?' ) as $sentence ) {
			$this->assertStringNotContainsString( $sentence, $empty );
		}

		$this->create_product( array( 'category_ids' => array( $this->create_default_category() ) ) );
		$unsold = $this->shown_pattern( 'shop-home-letter', $saved );
		$this->assertStringContainsString( 'The latest to come in', $unsold );
		$this->assertStringNotContainsString( 'What people buy most', $unsold );
		$this->assertStringNotContainsString( 'Only looking?', $unsold );

		$sold   = $this->create_product(
			array(
				'name'         => 'Oak stool',
				'total_sales'  => 3,
				'category_ids' => array( $this->create_category( 'Furniture' ) ),
			)
		);
		$letter = $this->shown_pattern( 'shop-home-letter', $saved );
		$this->assertMatchesRegularExpression( '#What people buy most.*Oak stool.*Only looking\?.*Furniture#s', $letter );

		$product = wc_get_product( $sold );
		$product->set_name( 'Ash stool' );
		$product->save();
		$renamed = $this->shown_pattern( 'shop-home-letter', $saved );
		$this->assertStringContainsString( 'Ash stool', $renamed );
		$this->assertStringNotContainsString( 'Oak stool', $renamed );

		$product->set_status( 'private' );
		$product->save();
		$this->assertStringNotContainsString( 'stool', $this->shown_pattern( 'shop-home-letter', $saved ) );
	}

	/**
	 * The words of the owner stay, also when the shop has nothing for the sentence.
	 */
	public function test_a_sentence_of_a_letter_with_more_words_always_shows() {
		$saved = preg_replace( '#(What people buy most:</p>\s*<!-- /wp:paragraph -->)#', '$1<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->', $this->inserted_pattern( 'shop-home-letter' ), 1, $changed );
		$this->assertSame( 1, $changed );
		$this->assertStringContainsString( 'Owner', $this->shown_pattern( 'shop-home-letter', $saved ) );
	}

	/**
	 * Between the words of a sentence a description of the picture is noise, and a
	 * gray square says nothing.
	 */
	public function test_a_small_picture_is_silent_and_left_out_when_there_is_none() {
		$this->create_product();
		$this->assertStringNotContainsString( '<img', $this->shown_pattern( 'shop-home-letter' ) );

		$picture = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		update_post_meta( $picture, '_wp_attachment_image_alt', 'A field' );
		$this->create_product( array( 'image_id' => $picture ) );

		$letter = $this->shown_pattern( 'shop-home-letter' );
		$this->assertStringContainsString( 'alt=""', $letter );
		$this->assertStringNotContainsString( 'A field', $letter );
		$this->assertStringContainsString( 'A field', $this->shown_pattern( 'shop-home-newest' ) );
	}

	/**
	 * Read the lines of a price list.
	 *
	 * @param string $saved Saved markup of the pattern.
	 * @return array[] Names of the products under each heading.
	 */
	private function price_list( $saved ) {
		preg_match_all( '#<h([23])[^>]*>(.*?)</h\1>#s', $this->shown_pattern( 'shop-home-price-list', $saved ), $headings, PREG_SET_ORDER );
		$list = array();
		foreach ( $headings as list( , $level, $text ) ) {
			if ( '2' === $level ) {
				$category          = $text;
				$list[ $category ] = array();
			} else {
				$list[ $category ][] = wp_strip_all_tags( $text );
			}
		}
		return $list;
	}

	/**
	 * The categories are those of the day the pattern was added. No product may be missing.
	 */
	public function test_a_price_list_keeps_up_with_the_categories() {
		$candles = $this->create_category( 'Candles' );
		$tall    = $this->create_category( 'Tall candles', $candles );
		$holders = $this->create_category( 'Holders' );
		$this->create_product(
			array(
				'name'         => 'Taper',
				'category_ids' => array( $candles, $tall ),
			)
		);
		$this->create_product(
			array(
				'name'         => 'Gift set',
				'category_ids' => array( $candles, $holders ),
			)
		);
		$saved = $this->inserted_pattern( 'shop-home-price-list' );

		$list = $this->price_list( $saved );
		$this->assertSame( array( 'Gift set', 'Taper' ), $list['Candles'], 'A category below another one makes no second line.' );
		$this->assertSame( array( 'Gift set' ), $list['Holders'] );
		$this->assertSame( array(), $list['Everything else'] );

		wp_update_term( $candles, 'product_cat', array( 'name' => 'Lights' ) );
		$this->create_product(
			array(
				'name'         => 'Match box',
				'category_ids' => array( $this->create_category( 'Matches' ) ),
			)
		);
		wp_delete_term( $holders, 'product_cat' );

		$list = $this->price_list( $saved );
		$this->assertArrayHasKey( 'Lights', $list );
		$this->assertArrayNotHasKey( 'Candles', $list );
		$this->assertArrayNotHasKey( 'Holders', $list );
		$this->assertSame( array( 'Match box' ), $list['Everything else'] );
	}

	/**
	 * A category without products is a heading over nothing.
	 */
	public function test_a_price_list_leaves_out_a_category_that_became_empty() {
		$category = $this->create_category( 'Candles' );
		$product  = $this->create_product( array( 'category_ids' => array( $category ) ) );
		$this->create_product( array( 'name' => 'Match box' ) );
		$saved = $this->inserted_pattern( 'shop-home-price-list' );
		$this->assertArrayHasKey( 'Candles', $this->price_list( $saved ) );

		wp_trash_post( $product );
		$this->assertArrayNotHasKey( 'Candles', $this->price_list( $saved ) );
	}

	/**
	 * A category with nothing but categories in it is listed by the name shoppers know.
	 */
	public function test_a_price_list_has_the_products_of_a_subcategory_once() {
		$candles = $this->create_category( 'Candles' );
		$this->create_product(
			array(
				'name'         => 'Taper',
				'category_ids' => array( $this->create_category( 'Tall candles', $candles ) ),
			)
		);
		$this->assertSame(
			array(
				'Candles'          => array( 'Taper' ),
				'Everything else'  => array(),
				'Before you order' => array(),
			),
			$this->price_list( $this->inserted_pattern( 'shop-home-price-list' ) )
		);
	}

	/**
	 * Create products in a category.
	 *
	 * @param int   $count    How many.
	 * @param int   $category Term ID.
	 * @param array $props    More properties.
	 * @return void
	 */
	private function create_products( $count, $category, $props = array() ) {
		for ( $i = 1; $i <= $count; $i++ ) {
			$this->create_product(
				array_merge(
					array(
						'name'         => "Product $i",
						'category_ids' => array( $category ),
					),
					$props
				)
			);
		}
	}

	/**
	 * The editor makes requests for every list and every product, also in the
	 * window a new page opens with.
	 */
	public function test_a_price_list_asks_the_editor_for_little() {
		for ( $i = 1; $i <= 12; $i++ ) {
			$this->create_products( 1, $this->create_category( "Category $i" ) );
		}
		preg_match_all( '#wp:woocommerce/product-collection .*?"perPage":(\d+)#', $this->inserted_pattern( 'shop-home-price-list' ), $lists );
		$this->assertCount( 9, $lists[1] );
		$this->assertLessThanOrEqual( 18, array_sum( $lists[1] ) );
	}

	/**
	 * With more categories than lists, the smallest ones share the last list.
	 */
	public function test_a_price_list_gives_the_largest_categories_a_list() {
		$this->create_products( 1, $this->create_category( 'A small one' ), array( 'name' => 'Match box' ) );
		$parent = $this->create_category( 'Zinc' );
		$this->create_products( 3, $this->create_category( 'Buckets', $parent ) );
		for ( $i = 1; $i <= 7; $i++ ) {
			$this->create_products( 2, $this->create_category( "Category $i" ) );
		}

		$list = $this->price_list( $this->inserted_pattern( 'shop-home-price-list' ) );
		$this->assertSame( array( 'Category 1', 'Category 2', 'Category 3', 'Category 4', 'Category 5', 'Category 6', 'Category 7', 'Zinc', 'Everything else', 'Before you order' ), array_keys( $list ) );
		$this->assertSame( array( 'Match box' ), $list['Everything else'] );
	}

	/**
	 * The editor has the first products only. Another number is a choice.
	 */
	public function test_visitors_see_the_whole_price_list_unless_the_owner_picks_a_number() {
		$this->create_products( 5, $this->create_category( 'Candles' ) );
		$saved = $this->inserted_pattern( 'shop-home-price-list' );
		$this->assertCount( 5, $this->price_list( $saved )['Candles'] );

		$changed = str_replace( '"perPage":2,"pages"', '"perPage":3,"pages"', $saved, $count );
		$this->assertSame( 2, $count );
		$this->assertCount( 3, $this->price_list( $changed )['Candles'] );

		$without_class = preg_replace( '/base-layr-price-list ?/', '', $saved );
		$this->assertCount( 2, $this->price_list( $without_class )['Candles'] );
	}

	/**
	 * WordPress and WooCommerce read pictures one by one, and render each list twice.
	 */
	public function test_a_long_price_list_takes_no_more_queries_than_a_short_one() {
		// Without a cart page, WooCommerce looks for it again for every button.
		update_option( 'woocommerce_cart_page_id', self::factory()->post->create( array( 'post_type' => 'page' ) ) );
		$category = $this->create_category( 'Candles' );
		$add      = function ( $count ) use ( $category ) {
			for ( $i = 0; $i < $count; $i++ ) {
				$pictures = self::factory()->attachment->create_many( 2, array( 'post_mime_type' => 'image/jpeg' ) );
				$this->create_product(
					array(
						'image_id'          => $pictures[0],
						'gallery_image_ids' => array( $pictures[1] ),
						'category_ids'      => array( $category ),
					)
				);
			}
		};
		$add( 1 );
		$saved   = $this->inserted_pattern( 'shop-home-price-list' );
		$queries = function () use ( $saved ) {
			wp_cache_flush();
			$before = get_num_queries();
			$this->shown_pattern( 'shop-home-price-list', $saved );
			return get_num_queries() - $before;
		};
		// WooCommerce keeps what it has read of a product, so only new ones count.
		$queries();
		$add( 1 );
		$short = $queries();
		$add( 7 );
		$this->assertLessThanOrEqual( $short + 2, $queries() );

		$rendered = 0;
		$count    = static function ( $markup ) use ( &$rendered ) {
			++$rendered;
			return $markup;
		};
		add_filter( 'render_block_woocommerce/product-price', $count );
		$this->shown_pattern( 'shop-home-price-list', $saved );
		remove_filter( 'render_block_woocommerce/product-price', $count );
		$this->assertSame( 9, $rendered );
	}

	/**
	 * The heading says everything, and WooCommerce has a setting for what that is.
	 */
	public function test_an_index_marks_what_is_out_of_stock_or_leaves_it_out() {
		$this->create_product();
		$this->create_product(
			array(
				'name'           => 'Counted cup',
				'manage_stock'   => true,
				'stock_quantity' => 5,
			)
		);
		$this->create_product(
			array(
				'name'         => 'Oak stool',
				'stock_status' => 'outofstock',
			)
		);
		// WooCommerce remembers the IDs of its stock terms from before the tests, so what the list asks for is tested.
		$asked = array();
		add_filter(
			'render_block_context',
			static function ( $context, $block ) use ( &$asked ) {
				if ( 'woocommerce/product-template' === $block['blockName'] ) {
					$asked = $context['query']['woocommerceStockStatus'];
				}
				return $context;
			},
			20,
			2
		);
		$saved = $this->inserted_pattern( 'shop-home-index' );
		$index = $this->shown_pattern( 'shop-home-index', $saved );
		$this->assertSame( array( 'instock', 'onbackorder', 'outofstock' ), $asked );
		$this->assertSame( 1, substr_count( $index, 'Out of stock' ) );
		$this->assertMatchesRegularExpression( '#Oak stool</a>.*Out of stock#s', $index );

		update_option( 'woocommerce_hide_out_of_stock_items', 'yes' );
		$this->shown_pattern( 'shop-home-index', $saved );
		$this->assertSame( array( 'instock', 'onbackorder' ), $asked );
	}

	/**
	 * Most small shops give their products no number.
	 */
	public function test_a_price_list_shows_a_number_only_where_there_is_one() {
		$this->create_product();
		$this->assertStringNotContainsString( 'No.</span>', $this->shown_pattern( 'shop-home-price-list' ) );

		$this->create_product( array( 'sku' => 'BH-1' ) );
		$this->assertMatchesRegularExpression( '#No\.</span>\s*<span class="sku"[^>]*>BH-1<#', $this->shown_pattern( 'shop-home-price-list' ) );
	}

	/**
	 * The heading promises everything in the shop.
	 */
	public function test_an_index_of_many_products_has_more_pages() {
		for ( $i = 1; $i <= 30; $i++ ) {
			$this->create_product( array( 'name' => "Product $i" ) );
		}
		$index = $this->shown_pattern( 'shop-home-index' );
		$this->assertSame( 30, substr_count( $index, '<h2' ) );
		$this->assertStringNotContainsString( 'wp-block-query-pagination-next', $index );

		$this->create_product( array( 'name' => 'Zinc bucket' ) );
		$index = $this->shown_pattern( 'shop-home-index' );
		$this->assertStringNotContainsString( 'Zinc bucket', $index );
		$this->assertStringContainsString( 'wp-block-query-pagination-next', $index );
		$this->assertStringContainsString( 'query-0-page=2"', $index );
		$this->assertStringNotContainsString( 'query-0-page=3"', $index );

		$chosen = str_replace( '"perPage":10,', '"perPage":4,', $this->inserted_pattern( 'shop-home-index' ), $count );
		$this->assertSame( 1, $count );
		$this->assertSame( 4, substr_count( $this->shown_pattern( 'shop-home-index', $chosen ), '<h2' ) );
	}

	/**
	 * The hero prints a product at full size, as the title of the page.
	 */
	public function test_a_product_hero_passes_over_hidden_and_protected_products() {
		$shown = $this->create_product(
			array(
				'name'         => 'Visible one',
				'date_created' => '2024-01-01',
			)
		);
		$this->create_product(
			array(
				'name'               => 'Hidden gift wrap',
				'catalog_visibility' => 'hidden',
				'featured'           => true,
				'date_created'       => '2025-01-01',
			)
		);
		$this->create_product(
			array(
				'name'               => 'Found by search only',
				'catalog_visibility' => 'search',
				'date_created'       => '2025-01-02',
			)
		);
		$this->create_product(
			array(
				'name'          => 'Private offer',
				'post_password' => 'secret',
				'date_created'  => '2025-01-03',
			)
		);

		$this->assertSame( $shown, base_layr_newest_product_id() );
	}

	/**
	 * A featured product that is sold out comes after any product that can be bought.
	 */
	public function test_a_product_hero_leads_with_a_product_that_can_be_bought() {
		$sold_out = $this->create_product(
			array(
				'name'         => 'Sold out',
				'featured'     => true,
				'stock_status' => 'outofstock',
				'date_created' => '2025-01-02',
			)
		);
		$this->assertSame( $sold_out, base_layr_newest_product_id(), 'Alone in the shop.' );

		$backorder = $this->create_product(
			array(
				'name'         => 'To order',
				'stock_status' => 'onbackorder',
				'date_created' => '2024-01-01',
			)
		);
		$this->assertSame( $backorder, base_layr_newest_product_id(), 'Beside one that can be ordered.' );

		$featured = $this->create_product(
			array(
				'name'         => 'In stock',
				'featured'     => true,
				'date_created' => '2023-01-01',
			)
		);
		$this->assertSame( $featured, base_layr_newest_product_id(), 'Beside a featured one in stock.' );
	}

	/**
	 * A product without a price has no button to buy it.
	 */
	public function test_a_product_hero_passes_over_a_product_without_a_price() {
		$first = $this->create_product( array( 'date_created' => '2023-01-01' ) );
		$free  = $this->create_product(
			array(
				'regular_price' => 0,
				'date_created'  => '2024-01-01',
			)
		);
		$none  = $this->create_product(
			array(
				'regular_price' => '',
				'featured'      => true,
				'date_created'  => '2025-01-01',
			)
		);
		$this->assertSame( $free, base_layr_newest_product_id() );

		wp_delete_post( $first, true );
		wp_delete_post( $free, true );
		foreach ( array( 'no', 'yes' ) as $hides ) {
			update_option( 'woocommerce_hide_out_of_stock_items', $hides );
			$this->assertSame( $none, base_layr_newest_product_id(), 'Alone in the shop.' );
		}
	}

	/**
	 * A shop that hides what is sold out has nothing to lead with then.
	 */
	public function test_a_product_hero_stays_out_when_everything_is_sold_out_and_hidden() {
		update_option( 'woocommerce_hide_out_of_stock_items', 'yes' );
		$this->create_product( array( 'stock_status' => 'outofstock' ) );

		$this->assertSame( 0, base_layr_newest_product_id() );
		$this->assertSame( '', $this->shown_pattern( 'shop-product-hero' ) );
	}

	/**
	 * Data for test_a_default_category_the_owner_made_their_own_is_a_category().
	 *
	 * @return array[]
	 */
	public function data_default_categories() {
		return array(
			'as WooCommerce made it' => array( array(), false ),
			'renamed'                => array( array( 'name' => 'Candles' ), true ),
			'with another address'   => array( array( 'slug' => 'candles' ), true ),
		);
	}

	/**
	 * WooCommerce's "Uncategorized" is not something to choose, a real category is.
	 *
	 * @dataProvider data_default_categories
	 *
	 * @param array $change What the owner changed about the default category.
	 * @param bool  $shown  Whether the sections offer it.
	 */
	public function test_a_default_category_the_owner_made_their_own_is_a_category( $change, $shown ) {
		$default = $this->create_default_category();
		if ( $change ) {
			wp_update_term( $default, 'product_cat', $change );
		}
		$this->create_product( array( 'category_ids' => array( $default ) ) );

		foreach ( array( 'shop-categories', 'shop-category-band' ) as $slug ) {
			$this->assertSame( $shown, '' !== $this->shown_pattern( $slug ), $slug );
		}
	}

	/**
	 * Create the category as WooCommerce does on install. The test library empties the terms.
	 *
	 * @return int Term ID.
	 */
	private function create_default_category() {
		$category = self::factory()->term->create(
			array(
				'taxonomy' => 'product_cat',
				'name'     => 'Uncategorized',
				'slug'     => 'uncategorized',
			)
		);
		update_option( 'default_product_cat', $category );

		return $category;
	}

	/**
	 * Another category is no reason to offer "Uncategorized" beside it.
	 */
	public function test_the_category_band_leaves_out_uncategorized() {
		$this->create_product( array( 'category_ids' => array( $this->create_default_category() ) ) );
		$this->create_product( array( 'category_ids' => array( self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) ) ) ) );

		$band = $this->shown_pattern( 'shop-category-band' );
		$this->assertStringContainsString( 'wp-block-term ', $band );
		$this->assertStringNotContainsString( 'Uncategorized', $band );
		$this->assertContains(
			'Uncategorized',
			get_terms(
				array(
					'taxonomy' => 'product_cat',
					'fields'   => 'names',
				)
			),
			'The category is only left out of the band.'
		);
	}

	/**
	 * In a shop without products there are no filters to blame.
	 */
	public function test_an_empty_shop_does_not_ask_for_fewer_filters() {
		$this->go_to( add_query_arg( 'min_price', 900, get_post_type_archive_link( 'product' ) ) );
		$this->assertStringContainsString( 'No products yet', $this->shown_pattern( 'hidden-shop-products' ) );
	}

	/**
	 * Data for test_an_empty_list_of_products_blames_only_what_the_visitor_asked_for().
	 *
	 * @return array[]
	 */
	public function data_empty_product_lists() {
		return array(
			'a category'          => array( array(), 'No products yet' ),
			'a filter'            => array( array( 'min_price' => 900 ), 'Try fewer filters.' ),
			'a search'            => array( array( 's' => 'nothing' ), 'Try another word.' ),
			'a search and filter' => array(
				array(
					's'         => 'nothing',
					'min_price' => 900,
				),
				'Try another word or fewer filters.',
			),
		);
	}

	/**
	 * A category without products has no word and no filter to change.
	 *
	 * @dataProvider data_empty_product_lists
	 *
	 * @param array  $query    What the visitor asked for.
	 * @param string $expected Text of the empty list.
	 */
	public function test_an_empty_list_of_products_blames_only_what_the_visitor_asked_for( $query, $expected ) {
		$this->create_product();
		$category = self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) );
		$url      = isset( $query['s'] ) ? add_query_arg( 'post_type', 'product', home_url( '/' ) ) : get_term_link( $category );
		$this->go_to( add_query_arg( $query, $url ) );

		$this->assertStringContainsString( $expected, $this->shown_pattern( 'hidden-shop-products' ) );
	}

	/**
	 * The Single Products template lists the upsells itself, right above the related products.
	 */
	public function test_upsells_show_once_on_a_product() {
		$this->assertFalse( has_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display' ) );

		$category = $this->create_category( 'Candles' );
		$in       = array( 'category_ids' => array( $category ) );
		$upsell   = $this->create_product( $in );
		$related  = $this->create_product( $in );
		$product  = $this->create_product( $in + array( 'upsell_ids' => array( $upsell ) ) );

		$this->assertSame( array( $related ), array_map( 'intval', wc_get_related_products( $product ) ) );
	}

	/**
	 * A plugin may add a status, so its name and its text are not to be trusted.
	 */
	public function test_the_status_of_an_order_is_a_badge() {
		$order = wc_create_order( array( 'status' => 'on-hold' ) );
		$badge = get_echo( 'do_action', array( 'woocommerce_my_account_my_orders_column_order-status', $order ) );
		$this->assertSame( '<span class="base-layr-status is-on-hold">On hold</span>', $badge );

		add_filter(
			'wc_order_statuses',
			static function ( $statuses ) {
				return array( 'wc-on-hold' => 'Waiting <b>for you</b>' ) + $statuses;
			}
		);
		$badge = get_echo( 'do_action', array( 'woocommerce_my_account_my_orders_column_order-status', $order ) );
		$this->assertStringContainsString( 'Waiting &lt;b&gt;for you', $badge );
	}

	/**
	 * WooCommerce puts an account link of its own into a header that it does not know.
	 */
	public function test_the_headers_have_one_account_link() {
		$added = static function ( $slug ) {
			$header = array(
				'slug'       => $slug,
				'blockTypes' => array( 'core/template-part/header' ),
				'content'    => '<!-- wp:navigation /-->',
			);
			return apply_filters( 'hooked_block_types', array(), 'after', 'core/navigation', $header );
		};
		$this->assertContains( 'woocommerce/customer-account', $added( 'another/header' ), 'Another header.' );

		foreach ( array( 'base-layr/header', 'base-layr/header-action' ) as $slug ) {
			$this->assertSame( array(), $added( $slug ), $slug );
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
			$this->assertSame( 1, substr_count( do_blocks( $pattern['content'] ), 'class="wc-block-customer-account__link' ), $slug );
		}
	}

	/**
	 * Plugins and widgets make a list of pages with this function of WordPress.
	 */
	public function test_wp_list_pages_leaves_out_the_cart_checkout_and_account() {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			update_option(
				"woocommerce_{$name}_page_id",
				self::factory()->post->create(
					array(
						'post_type'  => 'page',
						'post_title' => "Utility $name",
					)
				)
			);
		}
		$about = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'About us',
			)
		);
		$other = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$html = wp_list_pages(
			array(
				'echo'    => false,
				'exclude' => (string) $other,
			)
		);
		$this->assertStringContainsString( get_permalink( $about ), $html );
		$this->assertStringNotContainsString( 'Utility', $html );
		$this->assertStringNotContainsString( get_permalink( $other ), $html, 'What the caller leaves out stays out.' );
	}

	/**
	 * A page a store takes out of the account menu must not come back as a card.
	 */
	public function test_account_cards_follow_the_account_menu() {
		add_filter(
			'woocommerce_account_menu_items',
			static function ( $items ) {
				unset( $items['edit-address'] );
				return $items;
			}
		);

		$cards = get_echo( 'do_action', array( 'woocommerce_account_dashboard' ) );
		$this->assertStringContainsString( wc_get_account_endpoint_url( 'orders' ), $cards );
		$this->assertStringNotContainsString( wc_get_account_endpoint_url( 'edit-address' ), $cards );
	}
}
