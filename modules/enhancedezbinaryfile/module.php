<?php
/**
 * The module enhancedezbinaryfile: the files visitors upload with a form.
 *
 *   download   a file of the download folder ([RemoveFiles] DownloadPath), by the id of its information collection
 *              attribute; policy enhancedezbinaryfile/download
 *
 * The files stay out of reach of the web server (no rewrite rule serves the download folder): a form may let
 * anonymous visitors upload, and only the people allowed to read what was collected should open what they sent.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

$Module = array( 'name' => 'Enhanced File',
                 'variable_params' => false );

$ViewList = array();
$ViewList['download'] = array(
    'script' => 'download.php',
    'params' => array( 'CollectionAttributeID' ),
    'functions' => array( 'download' ) );

$FunctionList = array();
// open the files visitors uploaded with a form (the link on the collected information page and in its mail)
$FunctionList['download'] = array();

?>
