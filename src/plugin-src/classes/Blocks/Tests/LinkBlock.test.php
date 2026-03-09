<?php
/**
 * LinkBlock tests.
 *
 * @package DgInterview
 */

declare(strict_types=1);

namespace DgInterview\Blocks\Tests;

use DgInterview\Blocks\BlockRegistry;
use DgInterview\Blocks\HtmlElementDto;
use DgInterview\Blocks\LinkBlock;
use DgInterview\Blocks\ParagraphBlock;
use WP_UnitTestCase;

/**
 * Tests for the LinkBlock class.
 */
class LinkBlockTest extends WP_UnitTestCase {

	/**
	 * The block instance.
	 *
	 * @var LinkBlock
	 */
	private LinkBlock $block;

	/**
	 * Registry with child blocks registered for serialization tests.
	 *
	 * @var BlockRegistry
	 */
	private BlockRegistry $registry;

	/**
	 * Set up test fixtures.
	 *
	 * @return void
	 */
	public function setUp(): void {
		parent::setUp();
		$this->block    = new LinkBlock();
		$this->registry = new BlockRegistry();
		$this->registry->register( new ParagraphBlock() );
	}

	// ── Render tests ───────────────────────────────────────────────────

	/**
	 * Renders anchor with default attributes.
	 *
	 * @test
	 */
	public function renders_anchor_with_defaults(): void {
		$result = $this->block->render( array(), '' );
		$this->assertSame( '<a href="#" target="">Default link</a>', $result );
	}

	/**
	 * Renders anchor with href, target, and htmlAttributes.
	 *
	 * @test
	 */
	public function renders_anchor_with_attributes(): void {
		$result = $this->block->render(
			array(
				'href'           => '/about',
				'target'         => '_blank',
				'htmlAttributes' => array( 'id' => 'link1' ),
			),
			'About',
		);

		$this->assertStringContainsString( '<a href="/about" target="_blank" id="link1">About</a>', $result );
	}

	/**
	 * Preserves inner content of the link.
	 *
	 * @test
	 */
	public function preserves_inner_content(): void {
		$result = $this->block->render(
			array( 'href' => '/contact' ),
			'<p>Contact us</p>',
		);
		$this->assertSame( '<a href="/contact" target=""><p>Contact us</p></a>', $result );
	}

	/**
	 * Renders HTML attributes like id and class.
	 *
	 * @test
	 */
	public function renders_html_attributes(): void {
		$result = $this->block->render(
			array(
				'htmlAttributes' => array(
					'id' => 'link-wrapper',
					'class' => 'btn',
				),
			),
			'Click',
		);

		$this->assertStringContainsString( 'id="link-wrapper"', $result );
		$this->assertStringContainsString( 'class="btn"', $result );
	}

	/**
	 * Uses defaults for href and target if omitted.
	 *
	 * @test
	 */
	public function renders_href_and_target_defaults_when_missing(): void {
		$result = $this->block->render( array( 'htmlAttributes' => array() ), 'Home' );
		$this->assertStringContainsString( 'href="#"', $result );
		$this->assertStringContainsString( 'target=""', $result );
	}

	/**
	 * Falls back to # when href is present but empty string.
	 *
	 * @test
	 */
	public function renders_default_href_when_empty_string(): void {
		$result = $this->block->render(
			array(
				'href'   => '',
				'target' => '',
			),
			'Link'
		);
		$this->assertStringContainsString( 'href="#"', $result );
		$this->assertStringContainsString( 'target=""', $result );
	}

	// ── Serialization tests ────────────────────────────────────────────

	/**
	 * Serializes empty anchor block.
	 *
	 * @test
	 */
	public function serializes_empty_anchor(): void {
		$element = new HtmlElementDto( 'a', '', '' );
		$result  = $this->block->serialize_from_html( $element, $this->registry );

		$this->assertStringContainsString( '<!-- wp:dg-interview/link', $result );
		$this->assertStringContainsString( '<!-- /wp:dg-interview/link -->', $result );
	}

	/**
	 * Serializer fills missing href and target with defaults so Gutenberg comment is complete.
	 *
	 * @test
	 */
	public function serializes_href_and_target_defaults_when_missing(): void {
		$element = new HtmlElementDto( 'a', '', '', array() );
		$result  = $this->block->serialize_from_html( $element, $this->registry );

		$this->assertStringContainsString( '"href":"#"', $result );
		$this->assertStringContainsString( '"target":""', $result );
	}

	/**
	 * Serializes inner content block.
	 *
	 * @test
	 */
	public function serializes_inner_content(): void {
		$element = new HtmlElementDto( 'a', '<p>About</p>', 'About' );
		$result  = $this->block->serialize_from_html( $element, $this->registry );

		$this->assertStringContainsString( '<!-- wp:dg-interview/paragraph {"content":"About"} /-->', $result );
	}

	/**
	 * Serializes htmlAttributes for anchor.
	 *
	 * @test
	 */
	public function serializes_html_attributes(): void {
		$element = new HtmlElementDto(
			'a',
			'',
			'',
			array(
				'id' => 'link1',
				'class' => 'btn',
			)
		);
		$result  = $this->block->serialize_from_html( $element, $this->registry );

		$this->assertStringContainsString( '"htmlAttributes":{"id":"link1","class":"btn"}', $result );
	}

	/**
	 * Preserves dynamic expressions in href and target.
	 *
	 * @test
	 */
	public function preserves_dynamic_expressions(): void {
		$result = $this->block->render(
			array(
				'href' => '{this.slug}',
				'target' => '{this.target}',
			),
			'Dynamic'
		);
		$this->assertStringContainsString( 'href="{this.slug}"', $result );
		$this->assertStringContainsString( 'target="{this.target}"', $result );
	}
}
