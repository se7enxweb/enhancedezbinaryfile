#!/usr/bin/env php
<?php
/**
 * Gives the policy enhancedezbinaryfile/download to every role that may read collected information
 * (infocollector/read or infocollector/*), so the people who read a form's results can open the files that came with
 * it. Without --apply it only lists the roles it would change.
 *
 *   php extension/enhancedezbinaryfile/bin/php/grantdownloadpolicy.php [-s <siteaccess>]            # dry run
 *   php extension/enhancedezbinaryfile/bin/php/grantdownloadpolicy.php [-s <siteaccess>] --apply    # change them
 *
 * Run it from the installation root. Exit status: 0 done (or nothing to do), 1 the class is missing.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

require 'autoload.php';

$cli = eZCLI::instance();
$script = eZScript::instance( array( 'description' => "Gives enhancedezbinaryfile/download to every role that may read collected information.\n"
                                                       . "Without --apply only the roles it would change are listed.",
                                     'use-session' => false,
                                     'use-modules' => true,
                                     'use-extensions' => true ) );
$script->startup();
$options = $script->getOptions( '[apply]', '', array( 'apply' => 'add the policy (without it: a dry run)' ) );
$script->initialize();

if ( !class_exists( 'enhancedezbinaryfileDownloadPolicy' ) )
{
    require_once __DIR__ . '/../../classes/enhancedezbinaryfiledownloadpolicy.php';
}

$roles = enhancedezbinaryfileDownloadPolicy::rolesToGrant();
if ( !$roles )
{
    $cli->output( 'PASS: no role needs it: every role that reads collected information can already open the files' );
    $script->shutdown( 0 );
}

foreach ( $roles as $role )
{
    $cli->output( sprintf( '%s role %d "%s": add enhancedezbinaryfile/download', $options['apply'] ? 'grant' : 'would grant', $role['id'], $role['name'] ) );
}

if ( !$options['apply'] )
{
    $cli->output( 'DRY RUN: ' . count( $roles ) . ' role(s) would change; run again with --apply' );
    $script->shutdown( 0 );
}

$granted = enhancedezbinaryfileDownloadPolicy::grant();
$cli->output( 'PASS: ' . count( $granted ) . ' role(s) got enhancedezbinaryfile/download; role and user caches cleared' );
$script->shutdown( 0 );
