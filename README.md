# Semantic Bundle

[![Latest Stable Version](https://poser.pugx.org/mediawiki/semantic-bundle/v/stable)](https://packagist.org/packages/mediawiki/semantic-bundle)
[![Download count](https://poser.pugx.org/mediawiki/semantic-bundle/downloads)](https://packagist.org/packages/mediawiki/semantic-bundle)
[![License](https://poser.pugx.org/mediawiki/semantic-bundle/license)](COPYING)

Bundle extension that installs and loads Semantic MediaWiki and associated extensions.

This bundle is for everyone who wants to get the full Semantic MediaWiki experience without
individually install all extensions or figure out what those extensions are in the first place.

Semantic Bundle is maintained by [Professional Wiki]. Contact us for [MediaWiki development], [managed wiki hosting], or [MediaWiki support], including [Semantic MediaWiki support].

## Bundled extensions

* **[Semantic MediaWiki](https://www.mediawiki.org/wiki/Extension:Semantic_MediaWiki)** – Allows storing structured data in pages and querying it
* **[Semantic Compound Queries](https://www.mediawiki.org/wiki/Extension:Semantic_Compound_Queries)** – Provides a parser function that displays multiple semantic queries at the same time
* **[Semantic Extra Special Properties](https://www.mediawiki.org/wiki/Extension:Semantic_Extra_Special_Properties)** – Adds extra special properties to all pages
* **[Semantic Result Formats](https://www.mediawiki.org/wiki/Extension:Semantic_Result_Formats)** – Provides additional formats for semantic queries
* **[Maps](https://www.mediawiki.org/wiki/Extension:Maps)** – Allows embedding of dynamic maps, geocoding, and geospatial operations
* **[Mermaid](https://www.mediawiki.org/wiki/Extension:Mermaid)** – Provides a parser function to generate diagrams and flowcharts with the help of the mermaid script language
* **[Modern Timeline](https://www.mediawiki.org/wiki/Extension:Modern_Timeline)** – Provides a modern timeline visualization for Semantic MediaWiki as a result format
* **[Page Forms](https://www.mediawiki.org/wiki/Extension:Page_Forms)** – Allows editing pages via user-defined forms

Only in Semantic Bundle 5.0 and earlier:

* **[Semantic Breadcrumb Links](https://www.mediawiki.org/wiki/Extension:Semantic_Breadcrumb_Links)** – Allows building breadcrumb links using semantic annotations
* **[Semantic Cite](https://www.mediawiki.org/wiki/Extension:Semantic_Cite)** – Allows managing citation resources using semantic annotations
* **[Semantic Interlanguage Links](https://www.mediawiki.org/wiki/Extension:Semantic_Interlanguage_Links)** – Allows creating and managing interlanguage links with semantic annotations
* **[Semantic Meta Tags](https://www.mediawiki.org/wiki/Extension:Semantic_Meta_Tags)** – Allows extending the meta elements in the HTML header of a page with content generated from semantic annotations

## Semantic Bundle Versions

<table>
	<tr>
		<th>Semantic Bundle</th>
		<th>Supported PHP</th>
		<th>Supported MediaWiki</th>
		<th>Bundled SMW</th>
	</tr>
	<tr>
		<td><strong>8.0.0</strong></td>
		<td>8.2 - 8.4</td>
		<td>1.43.4 - 1.46</td>
		<td>^7.5.2</td>
	</tr>
	<tr>
		<td><strong>7.0.0</strong></td>
		<td>8.1 - 8.3</td>
		<td>1.39</td>
		<td>^5.1.0</td>
	</tr>
    <tr>
		<td><strong>6.1.0</strong></td>
		<td>7.4 - 8.2</td>
		<td>1.35 - 1.41</td>
		<td>~4.2.0</td>
	</tr>
    <tr>
		<td><strong>6.0.0</strong></td>
		<td>7.4 - 8.1</td>
		<td>1.35 - 1.38</td>
		<td>~4.0.1</td>
	</tr>
	<tr>
		<td><strong>5.0.0</strong></td>
		<td>7.1 - 7.4</td>
		<td>1.31 - 1.35</td>
		<td>~3.2.0</td>
	</tr>
</table>

## Installation

Semantic Bundle is installed using [Composer](https://getcomposer.org) with
[MediaWiki's built-in support for Composer](https://www.mediawiki.org/wiki/Composer).

These steps are for MediaWiki 1.43 up to 1.46. For MediaWiki 1.39, follow the
[steps of Semantic Bundle 7.0.0](https://github.com/ProfessionalWiki/SemanticBundle/tree/7.0.0#installation).
If you upgrade from an earlier version, first make the changes listed for
[version 8.0.0](#semantic-bundle-800-2026-12-31).

### Step 1/3: composer update

Change to the base directory of your MediaWiki installation and execute these two commands:
```
COMPOSER=composer.local.json composer require --no-update mediawiki/semantic-bundle:~8.0
```
```
composer update --no-dev -o
```

### Step 2/3: modify LocalSettings.php

Add the following line to the end of your
["LocalSettings.php" file](https://www.mediawiki.org/wiki/Manual:LocalSettings.php):

```php
require_once __DIR__ . '/extensions/SemanticBundle/SemanticBundle.php';
```

### Step 3/3: run update.php

Run the [update.php script](https://www.mediawiki.org/wiki/Manual:Update.php)
from the base directory of your MediaWiki installation: 

    php maintenance/update.php

### Verify everything went alright

Check the "Special:Version" page on your wiki. If it lists Semantic MediaWiki, the installation was successful. 

Finally, please consider [sponsoring the project].

## How this works

This section provides extra background to people familiar with the MediaWiki
extension registration mechanism. Understanding that it is not required to use Semantic Bundle.

Semantic Bundle pulls all relevant Semantic MediaWiki extensions via Composer by defining
them as dependencies in its `require` section. By including `SemanticBundle.php`, you enable these
extensions since `SemanticBundle.php` calls `wfLoadExtensions`, just like you would have if you
had installed them individually.

If you want only to load some of the extensions, you can call `wfLoadExtensions` yourself instead
of including `SemanticBundle.php`.

## Update/version policy

Like these included extensions, Semantic Bundle follows [semantic versioning](https://semver.org/).
This means that we avoid breaking changes in all but our major versions.

In other words, if you install version `~42.0` of Semantic Bundle, you can run `composer update` at any
later time without worrying a breaking change will be included. No extensions will be removed, no extensions
will be added, and no extensions will be upgraded to a new version with breaking changes.

To get the latest set of extensions included by Semantic Bundle, make sure your "composer.local.json"
file contains the latest version of the Semantic Bundle.

## Version history

### Semantic Bundle 8.0.0 (2026-12-31)

* Raised minimum PHP version from 8.1 to 8.2 and added support for PHP 8.4
* Raised minimum MediaWiki version from 1.39 to 1.43.4 and added support for MediaWiki 1.44 up to 1.46
* Upgraded Semantic MediaWiki from ^5.1.0 to ^7.5.2
* Upgraded Semantic Result Formats from ^5.2.0 to ^6.0.2
* Upgraded Semantic Extra Special Properties from ^4.0.0 to ^5.0.2
* Upgraded Semantic Compound Queries from ^3.0.0 to ^4.0.1
* Upgraded Maps from ^11.0.1 to ^15.1.0
* Upgraded Modern Timeline from ^2.0.0 to ^4.0.1
* Upgraded Page Forms from the commit used in 7.0.0 to ^6.2.1
* Fixed the error page when saving with `$smwgShowFactbox` switched on

When you upgrade from an earlier version:

* Remove `mediawiki/page-forms` from your "composer.local.json" file if it is listed there. Otherwise,
  `composer update` stops with an error.
* Remove the `enableSemantics` line from your "LocalSettings.php" file, as it no longer has any effect. If other
  systems use the RDF export of your wiki,
  [set `$smwgNamespace`](https://github.com/SemanticMediaWiki/SemanticMediaWiki/blob/7.5.2/docs/releasenotes/RELEASE-NOTES-7.0.0.md#upgrading)
  to keep its addresses.
* Go through the
  [actions that Semantic MediaWiki 7 requires](https://github.com/SemanticMediaWiki/SemanticMediaWiki/blob/7.5.2/docs/releasenotes/RELEASE-NOTES-7.0.0.md#action-required-when-upgrading).
* Maps now loads KML and GeoJSON files only from your own wiki. To allow other sites again, set
  `$egMapsAllowExternalDataFiles = true;`.

### Semantic Bundle 7.0.0 (2026-12-31)

* Raised minimum PHP version from 7.4 to 8.1 and added support for PHP 8.3
* Raised minimum MediaWiki version from 1.35 to 1.39
* Upgraded Semantic MediaWiki from ^4.2.0 to ^5.1.0
* Upgraded Semantic Result Formats from ^4.2.0 to ^5.2.0
* Upgraded Semantic Extra Special Properties from ^3.0.5 to ^4.0.0
* Upgraded Semantic Compound Queries from ^2.2.0 to ^3.0.0
* Upgraded Maps from ^10.2.0 to ^11.0.1
* Upgraded Modern Timeline from ^1.2.0 to ^2.0.0
* Upgraded Mermaid from ^3.1.0 to ^6.0.2
* Upgraded Page Forms from 5.6.3 to the last commit that supports MediaWiki 1.39, which the first command in
  [step 1](#step-13-composer-update) adds to your "composer.local.json" file
* Known issue: leave `$smwgShowFactbox` at its default. With the factbox switched on, saving a page can end on an
  error page, although the page is saved ([Semantic MediaWiki issue #6204](https://github.com/SemanticMediaWiki/SemanticMediaWiki/issues/6204))

### Semantic Bundle 6.1.0 (2024-07-25)

* Added support for PHP 8.2
* Added support for MediaWiki 1.39 up to 1.41
* Upgraded Semantic MediaWiki from ^4.0.1 to ^4.2.0
* Upgraded Semantic Result Formats from ^4.0.1 to ^4.2.0
* Upgraded Semantic Extra Special Properties from ^3.0.1 to ^3.0.5
* Upgraded Maps from ^9.0.7 to ^10.2.0
* Upgraded Page Forms ^5.0.0 to 5.6.3

### Semantic Bundle 6.0.1 (2022-04-09)

* Fixed loading of Semantic MediaWiki

### Semantic Bundle 6.0.0 (2022-04-08)

* Raised minimum PHP version from 7.1 to 7.4 and added support for PHP 8.0
* Raised minimum MediaWiki version from 1.31 to 1.35 and added support for MediaWiki 1.36 up to 1.38
* Removed Semantic Breadcrumb Links
* Removed Semantic Cite
* Removed Semantic Interlanguage Links
* Removed Semantic Meta Tags
* Upgraded Semantic MediaWiki from ^3.2 to ^4.0.1
* Upgraded Semantic Result Formats from ^3.0 to ^4.0.1
* Upgraded Maps from ^7.20.1 to ^9.0.7
* Upgraded Mermaid from ^2.1.1 to ^3.1.0
* Upgraded Semantic Extra Special Properties from ^2.0 to ^3.0.1

### Semantic Bundle 5.0.0 (2021-08-05)

* Upgraded Page Forms from ~4.6 to ~5.0

### Semantic Bundle 4.0.0 (2020-11-02)

* Removed Semantic Glossary

### Semantic Bundle 3.2.0 (2020-09-13)

* Upgraded Semantic MediaWiki from ~3.1.0 to ~3.2.0

### Semantic Bundle 3.1.2 (2020-03-17)

* Fixed defect in 3.1.1 that made Composer ignore that release

### Semantic Bundle 3.1.1 (2020-03-15)

* Fixed compatibility with MediaWiki 1.31 (by preventing the installation of Mermaid newer than 2.0.x)

### Semantic Bundle 3.1.0 (2020-01-26)

* Upgraded Maps from ~7.4.0 to ~7.15

### Semantic Bundle 3.0.1 (2019-10-29)

* Fixed double loading of Semantic MediaWiki that happened in some cases

### Semantic Bundle 3.0.0 (2019-09-24)

* Upgraded Semantic MediaWiki from ~3.0.0 to ~3.1.0

### Semantic Bundle 2.0.0 (2019-09-09)

* Upgraded Semantic Interlanguage Links from ~1.5 to ~2.0

### Semantic Bundle 1.0.0 (2019-09-05)

* Initial release for MediaWiki 1.31.x and Semantic MediaWiki 3.0.x

[Professional Wiki]: https://professional.wiki/
[sponsoring the project]: https://github.com/sponsors/JeroenDeDauw
[MediaWiki development]: https://professional.wiki/en/mediawiki-development
[managed wiki hosting]: https://professional.wiki/en/hosting
[MediaWiki support]: https://professional.wiki/en/professional-mediawiki-support
[Semantic MediaWiki support]: https://professional.wiki/en/semantic-mediawiki-services
