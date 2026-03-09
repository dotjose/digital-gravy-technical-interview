<?php
/**
 * LinkBlock — renders an <a> tag with dedicated attributes and inner blocks.
 *
 * @package DgInterview
 */

declare(strict_types=1);

namespace DgInterview\Blocks;

/**
 * Represents the dg-interview/link block.
 */
class LinkBlock implements Block {

	use RendersHtmlAttributes;

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Returns block name.
	 *
	 * @return string
	 */
	public function block_name(): string {
		return self::PREFIX . '/link';
	}

	/**
	 * Returns handled HTML tags.
	 *
	 * @return string[]
	 */
	public function html_tags(): array {
		return array( 'a' );
	}

	/**
	 * Registers the block with WordPress.
	 */
	public function register_block(): void {
		register_block_type(
			$this->block_name(),
			array(
				'api_version'     => '3',
				'attributes'      => array(
					'href'           => array(
						'type' => 'string',
						'default' => '#',
					),
					'target'         => array(
						'type' => 'string',
						'default' => '',
					),
					'htmlAttributes' => array(
						'type' => 'object',
						'default' => array(),
					),
				),
				'supports'        => array( 'html' => false ),
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	/**
	 * Renders the anchor element.
	 *
	 * Always outputs href and target (defaults '#' and '' when missing or empty)
	 * so the block HTML in the editor and frontend is complete. Inner content
	 * defaults to "Default link" when empty.
	 *
	 * @param array{href?: string, target?: string, htmlAttributes?: array<string, mixed>} $attributes Block attributes.
	 * @param string                                                                       $content  Inner HTML content.
	 * @return string
	 */
	public function render( array $attributes, string $content ): string {
		$href   = ( isset( $attributes['href'] ) && '' !== (string) $attributes['href'] ) ? (string) $attributes['href'] : '#';
		$target = isset( $attributes['target'] ) ? (string) $attributes['target'] : '';
		$inner  = '' !== $content ? $content : 'Default link';
		$attr_string = $this->render_html_attributes( $attributes );

		return sprintf(
			'<a href="%s" target="%s"%s>%s</a>',
			esc_attr( $href ),
			esc_attr( $target ),
			$attr_string,
			$inner
		);
	}

	/**
	 * Serializes an HTML anchor back into a Gutenberg block comment.
	 *
	 * Ensures href and target are always present in the block comment (with
	 * defaults '#' and '' when missing) so saved Gutenberg comments are complete.
	 *
	 * @param HtmlElementDto $element Parsed HTML element.
	 * @param BlockRegistry  $registry Registry to serialize inner blocks.
	 * @return string
	 */
	public function serialize_from_html( HtmlElementDto $element, BlockRegistry $registry ): string {
		$inner_blocks = $registry->serialize_inner_html( $element->inner_html );

		// First-class block attributes: always include href and target with defaults
		$href   = isset( $element->attributes['href'] ) && '' !== (string) $element->attributes['href']
			? (string) $element->attributes['href']
			: '#';
		$target = isset( $element->attributes['target'] ) ? (string) $element->attributes['target'] : '';

		$block_attrs = array(
			'href'   => $href,
			'target' => $target,
		);

		// htmlAttributes: all other attributes (id, class, style, etc.), excluding href/target
		$html_attrs = array();
		foreach ( $element->attributes as $name => $value ) {
			if ( 'href' !== $name && 'target' !== $name && '' !== (string) $value ) {
				$html_attrs[ $name ] = $value;
			}
		}
		if ( ! empty( $html_attrs ) ) {
			$block_attrs['htmlAttributes'] = $html_attrs;
		}

		$attrs_json = ' ' . wp_json_encode( $block_attrs );

		return sprintf(
			"<!-- wp:%1\$s%2\$s -->\n%3\$s\n<!-- /wp:%1\$s -->\n\n",
			$this->block_name(),
			$attrs_json,
			$inner_blocks,
		);
	}
}
