<?php

declare( strict_types = 1 );

namespace SemanticBundle\Tests\System;

use MediaWiki\Parser\ParserOptions;
use MediaWiki\Title\Title;
use MediaWikiIntegrationTestCase;
use SMW\Services\ServicesFactory;
use SMW\StoreFactory;

/**
 * @group Database
 * @coversNothing
 */
class StoredPropertyTest extends MediaWikiIntegrationTestCase {

	protected function setUp(): void {
		parent::setUp();

		// Once used by another test, Semantic MediaWiki stays connected to the tables of the wiki itself.
		StoreFactory::clear();
		ServicesFactory::clear();
		ServicesFactory::getInstance()->getConnectionManager()->releaseConnections();
	}

	/**
	 * @dataProvider provideResultFormats
	 */
	public function testSavedPageIsShownInResultFormat( string $format, string $expectedHtml ): void {
		$this->editPage( 'Semantic Bundle test country', '[[Has capital::Semantic Bundle test city]]' );
		$this->runJobs();

		$html = $this->getServiceContainer()->getParser()->parse(
			"{{#ask: [[Has capital::Semantic Bundle test city]] |?Modification date |format=$format |default=nothing }}",
			Title::newFromText( 'Semantic Bundle test' ),
			ParserOptions::newFromAnon()
		)->getContentHolderText();

		$this->assertStringContainsString( $expectedHtml, $html );
	}

	public static function provideResultFormats(): iterable {
		yield 'Semantic MediaWiki' => [ 'table', 'Semantic Bundle test country' ];
		yield 'Semantic Result Formats' => [ 'tree |parent=Has capital', '<li><a' ];
		yield 'Modern Timeline' => [ 'moderntimeline', 'modern&#95;timeline' ];
		yield 'Maps' => [ 'leaflet |staticlocations=52.52, 13.4', 'maps-map' ];
	}

}
