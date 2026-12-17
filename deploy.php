<?php
/**
 * Orbis 5 deploy
 *
 * @package orbis-5
 */

declare(strict_types=1);

namespace Deployer;

require 'recipe/common.php';

set( 'theme_slug', 'orbis-5' );

set( 'build_path', './build/' );

$deployer_import = getenv( 'DEPLOYER_IMPORT' );

if ( false !== $deployer_import && '' !== $deployer_import ) {
	import( $deployer_import );
}

/**
 * Build.
 *
 * @link https://github.com/woocommerce/woocommerce/blob/48fdb94bf311c977d15cbaa3d8dab66bac01feb7/plugins/woocommerce/.distignore
 * @link https://github.com/woocommerce/woocommerce/blob/48fdb94bf311c977d15cbaa3d8dab66bac01feb7/plugins/woocommerce/bin/build-zip.sh
 */
task(
	'build',
	function () {
		runLocally( 'composer run-script build' );
	}
)->once();

task(
	'deploy:update_code',
	function () {
		upload( '{{build_path}}/orbis-5/', '{{release_path}}' );
	}
);

task(
	'deploy:symlink_theme',
	function () {
		run( 'ln -sfn {{deploy_path}}/current {{themes_dir}}/{{theme_slug}}' );
	}
);

after( 'deploy:symlink', 'deploy:symlink_theme' );

task(
	'deploy',
	[
		'build',
		'deploy:prepare',
		'deploy:publish',
	]
);
