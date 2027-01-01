<?php

declare( strict_types = 1 );

namespace SemanticBundle\Tests\System;

use Composer\InstalledVersions;
use MediaWiki\MediaWikiServices;
use MediaWiki\Parser\ParserOptions;
use MediaWiki\Registration\ExtensionRegistry;
use MediaWiki\Title\Title;
use PHPUnit\Framework\TestCase;

/**
 * Not a MediaWikiIntegrationTestCase: that drops the hooks that Maps registers while MediaWiki starts.
 *
 * @coversNothing
 */
class BundleTest extends TestCase {

	/**
	 * @dataProvider provideRequiredExtensions
	 */
	public function testRequiredExtensionIsLoaded( string $package ): void {
		$name = basename( (string)InstalledVersions::getInstallPath( $package ) );

		$this->assertTrue( ExtensionRegistry::getInstance()->isLoaded( $name ), "$name is loaded" );
	}

	public static function provideRequiredExtensions(): iterable {
		$composer = json_decode( file_get_contents( __DIR__ . '/../../composer.json' ), true );

		foreach ( array_keys( $composer['require'] ) as $package ) {
			if ( !in_array( $package, [ 'php', 'composer/installers' ] ) ) {
				yield $package => [ $package ];
			}
		}
	}

	/**
	 * @dataProvider provideWikitext
	 */
	public function testWikitext( string $wikitext, string $expectedHtml ): void {
		$this->assertStringContainsString( $expectedHtml, $this->parse( $wikitext ) );
	}

	public static function provideWikitext(): iterable {
		yield 'Semantic Result Formats' => [ '{{#smwdoc: tree }}', 'smwtable' ];
		yield 'Modern Timeline' => [ '{{#smwdoc: moderntimeline }}', 'smwtable' ];
		yield 'Maps as a result format' => [ '{{#smwdoc: leaflet }}', 'smwtable' ];
		yield 'Maps' => [ '{{#display_map: 52.52, 13.4 }}', 'maps-map' ];
		yield 'Mermaid' => [ '{{#mermaid: graph TD; A-->B }}', 'ext-mermaid' ];
		yield 'Semantic Compound Queries' => [
			'{{#compound_query: [[Has capital::Nowhere]] |default=No such capital }}',
			'No such capital'
		];
		yield 'Page Forms' => [ '{{#forminput: form=City }}', 'pfFormInput' ];
	}

	private function parse( string $wikitext ): string {
		return MediaWikiServices::getInstance()->getParser()->parse(
			$wikitext,
			Title::newFromText( 'Semantic Bundle test' ),
			ParserOptions::newFromAnon()
		)->getRawText();
	}

}
