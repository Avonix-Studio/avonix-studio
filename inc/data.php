<?php
/**
 * Theme content data.
 *
 * All site copy is hardcoded here in the studio's real voice (per the brand brief).
 * No em dashes, sentence case headlines, no corporate filler. Edit these arrays to
 * update content without touching templates.
 *
 * @package Avonix_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero trust strip items.
 *
 * @return array
 */
function avonix_trust_items() {
	return array(
		'Shopify Partner',
		'50+ stores shipped',
		'4.9 stars on Fiverr',
		'Live in 6 countries',
	);
}

/**
 * Logo wall brand names.
 *
 * @return array
 */
function avonix_brands() {
	return array(
		'Project Ratchet',
		'Boss Ambitionz',
		'Mysuru Naturals',
		'444 Active',
		'Ayushoveda',
		'Creative Cart',
		'Dehato',
		'KAIMODE',
		'Epic Panels',
		'Pro Fitness SG',
		'Veda Vitality',
		'Himalayan Junglee',
	);
}

/**
 * Featured case studies for The Shelf.
 *
 * @return array
 */
function avonix_featured_work() {
	return array(
		array(
			'brand'    => 'Project Ratchet',
			'meta'     => 'Fidget rings, Sweden, global.',
			'outcome'  => 'Funded over 600 percent past goal on Kickstarter. Now shipping to 57 plus countries.',
			'role'     => 'Campaign design, comparison charts, product toggles, and graphics.',
			'url'      => 'projectratchet.com',
			'tint'     => '#E8E2D6',
			'accent'   => '#1A1814',
			'tagline'  => 'Fidget, engineered.',
			'category' => 'Kickstarter campaign',
		),
		array(
			'brand'    => 'Boss Ambitionz',
			'meta'     => 'Streetwear, United States.',
			'outcome'  => 'A US streetwear brand that came back three times. Full store and full brand.',
			'role'     => 'Shopify store, branding, and marketing creative.',
			'url'      => 'bossambitionz.com',
			'tint'     => '#1A1A1A',
			'accent'   => '#4338FF',
			'tagline'  => 'Worn by ambition.',
			'category' => 'FW collection',
		),
		array(
			'brand'    => 'Mysuru Naturals',
			'meta'     => 'Natural skincare, India.',
			'outcome'  => 'ISO and GMP certified skincare. Nine builds and counting.',
			'role'     => 'Custom Shopify store and brand styling.',
			'url'      => 'mysurunaturals.com',
			'tint'     => '#DCE5D8',
			'accent'   => '#2E3F2B',
			'tagline'  => 'Skincare, rooted in ritual.',
			'category' => 'Best of the harvest',
		),
		array(
			'brand'    => 'YouuMatter2',
			'meta'     => 'Therapy practice, India.',
			'outcome'  => 'Not every site sells a product. This one had to earn trust.',
			'role'     => 'Service website, booking flow, and sensitive long form copy.',
			'url'      => 'youumatter2.com',
			'tint'     => '#E5E1F2',
			'accent'   => '#3A2F6E',
			'tagline'  => 'Therapy that meets you where you are.',
			'category' => 'Book a session',
		),
	);
}

/**
 * Secondary work gallery.
 *
 * @return array
 */
function avonix_secondary_work() {
	return array(
		array(
			'brand'  => 'Creative Cart',
			'tag'    => 'Custom build',
			'tint'   => '#FFE9D6',
			'accent' => '#C0411A',
		),
		array(
			'brand'  => 'Dehato',
			'tag'    => 'Brand + store',
			'tint'   => '#E0E8D9',
			'accent' => '#3A4A2F',
		),
		array(
			'brand'  => 'KAIMODE',
			'tag'    => 'Streetwear',
			'tint'   => '#1B1B1F',
			'accent' => '#F4F5F7',
		),
		array(
			'brand'  => 'Epic Panels',
			'tag'    => 'Hardware',
			'tint'   => '#D9DDE3',
			'accent' => '#1F2630',
		),
		array(
			'brand'  => 'Veda Vitality',
			'tag'    => 'Wellness',
			'tint'   => '#E7DFD3',
			'accent' => '#5C3A1E',
		),
		array(
			'brand'  => '444 Active',
			'tag'    => 'Activewear',
			'tint'   => '#DDE7E4',
			'accent' => '#1F3A37',
		),
		array(
			'brand'  => 'Ayushoveda',
			'tag'    => 'Skincare',
			'tint'   => '#EFE2D2',
			'accent' => '#5E3A21',
		),
		array(
			'brand'  => 'Himalayan Junglee',
			'tag'    => 'F&B',
			'tint'   => '#D6E0D1',
			'accent' => '#2D3A24',
		),
	);
}

/**
 * Services blocks.
 *
 * @return array
 */
function avonix_services() {
	return array(
		array(
			'title' => 'Store design and build.',
			'copy'  => 'Custom Shopify stores built in Liquid. Clean, fast, made to convert. Not a theme with your logo slapped on.',
			'tags'  => array( 'Liquid', 'Dawn', 'custom sections', 'JSON templates' ),
		),
		array(
			'title' => 'Speed and conversion.',
			'copy'  => 'Slow stores lose sales. We tune speed and rebuild the parts that leak revenue.',
			'tags'  => array( 'Core Web Vitals', 'CRO', 'A and B layout' ),
		),
		array(
			'title' => 'Brand and identity.',
			'copy'  => 'Logos, brand guides, and a look your customers remember.',
			'tags'  => array( 'logo system', 'brand guide', 'type and color' ),
		),
		array(
			'title' => 'Product visuals.',
			'copy'  => 'Studio grade product images using AI and Photoshop. No expensive shoot required.',
			'tags'  => array( 'AI imagery', 'retouching', 'lifestyle mockups' ),
		),
		array(
			'title' => '3D and motion.',
			'copy'  => 'Cinematic product animation, CGI, and motion graphics that stop the scroll.',
			'tags'  => array( '3D', 'CGI', 'motion graphics' ),
		),
		array(
			'title' => 'UGC video ads.',
			'copy'  => 'Creator style video ads built to perform on TikTok, Reels, and Shorts.',
			'tags'  => array( 'ad scripts', 'creator briefs', 'direct response' ),
		),
	);
}

/**
 * Process steps.
 *
 * @return array
 */
function avonix_process() {
	return array(
		array(
			'n'     => '01',
			'title' => 'Discovery',
			'copy'  => 'We learn the brand, the customer, and the numbers.',
		),
		array(
			'n'     => '02',
			'title' => 'Design',
			'copy'  => 'We design the store and the brand around how people actually buy.',
		),
		array(
			'n'     => '03',
			'title' => 'Build',
			'copy'  => 'Clean Liquid, tested on real devices.',
		),
		array(
			'n'     => '04',
			'title' => 'Launch',
			'copy'  => 'We ship, QA, and hand over a store you can run.',
		),
		array(
			'n'     => '05',
			'title' => 'Support',
			'copy'  => 'We stay on for fixes and growth work.',
		),
	);
}

/**
 * About stat blocks.
 *
 * @return array
 */
function avonix_stats() {
	return array(
		array(
			'value'    => 50,
			'suffix'   => '+',
			'label'    => 'Stores shipped',
			'decimals' => 0,
		),
		array(
			'value'    => 5,
			'suffix'   => '+',
			'label'    => 'Years building',
			'decimals' => 0,
		),
		array(
			'value'    => 6,
			'suffix'   => '',
			'label'    => 'Countries live',
			'decimals' => 0,
		),
		array(
			'value'    => 4.9,
			'suffix'   => '★',
			'label'    => 'Fiverr rating',
			'decimals' => 1,
		),
	);
}

/**
 * Testimonials.
 *
 * @return array
 */
function avonix_testimonials() {
	return array(
		array(
			'quote' => 'Krishna was a lifesaver. He handled the brief professionally, understood the commercial intent, and delivered clean, ecommerce ready images with zero issues.',
			'by'    => 'Repeat client, undergarment brand',
		),
		array(
			'quote' => 'Fast, excellent work.',
			'by'    => 'Client, Netherlands',
		),
	);
}

/**
 * Contact form budget ranges.
 *
 * @return array
 */
function avonix_budget_ranges() {
	return array(
		'Under $2k',
		'$2k to $5k',
		'$5k to $10k',
		'$10k to $25k',
		'$25k +',
	);
}
