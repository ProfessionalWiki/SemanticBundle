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

	public function testStoredPropertyIsFoundByQuery(): void {
		$this->editPage( 'Semantic Bundle test country', '[[Has capital::Semantic Bundle test city]]' );
		$this->runJobs();

		$html = $this->getServiceContainer()->getParser()->parse(
			'{{#ask: [[Has capital::Semantic Bundle test city]] |default=nothing }}',
			Title::newFromText( 'Semantic Bundle test' ),
			ParserOptions::newFromAnon()
		)->getRawText();

		$this->assertStringContainsString( 'Semantic Bundle test country', $html );
	}

}
