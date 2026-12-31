#! /bin/bash

set -ex

MW_BRANCH=$1
EXTENSION_NAME=$2

wget "https://github.com/wikimedia/mediawiki/archive/refs/heads/$MW_BRANCH.tar.gz" -nv

tar -zxf "$MW_BRANCH.tar.gz"
mv "mediawiki-$MW_BRANCH" mediawiki

cd mediawiki

# MediaWiki leaves its PHPUnit configuration out of the tarball. Since 1.46 it is a template.
wget -nv "https://raw.githubusercontent.com/wikimedia/mediawiki/$MW_BRANCH/phpunit.xml.dist" || \
	wget -nv "https://raw.githubusercontent.com/wikimedia/mediawiki/$MW_BRANCH/phpunit.xml.template"

composer install --no-progress --no-interaction --prefer-dist

php maintenance/install.php --dbtype sqlite --dbname mw --dbpath "$(pwd)" --pass AdminPassword WikiName AdminUser

if [ ! -f phpunit.xml.dist ]; then
	php tests/phpunit/generatePHPUnitConfig.php
	cp phpunit.xml phpunit.xml.dist
fi

cat <<EOT >> LocalSettings.php
error_reporting( E_ALL );
ini_set( 'display_errors', '1' );
\$wgShowExceptionDetails = true;
require_once __DIR__ . '/extensions/$EXTENSION_NAME/$EXTENSION_NAME.php';
EOT

cat <<EOT >> composer.local.json
{
	"extra": {
		"merge-plugin": {
			"include": [
				"extensions/$EXTENSION_NAME/composer.json"
			]
		}
	}
}
EOT
