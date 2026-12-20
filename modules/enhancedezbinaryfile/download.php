<?php
/**
 * enhancedezbinaryfile/download/<id> (policy enhancedezbinaryfile/download): the file a visitor uploaded with a
 * form, by the id of its information collection attribute, as a download under the name it was uploaded with.
 *
 * Only a file inside the download folder ([RemoveFiles] DownloadPath below the storage directory) is sent; anything
 * else, a removed file included, is "not available".
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

$Module = $Params['Module'];

if ( !class_exists( 'TemplateParseXMLOperator' ) )
{
    require_once eZExtension::baseDirectory() . '/enhancedezbinaryfile/autoloads/templateparsexmloperator.php';
}

$collectionAttribute = eZPersistentObject::fetchObject( eZInformationCollectionAttribute::definition(), null,
                                                       array( 'id' => (int)$Params['CollectionAttributeID'] ) );
$classAttribute = $collectionAttribute instanceof eZInformationCollectionAttribute ? $collectionAttribute->attribute( 'contentclass_attribute' ) : null;
if ( !$classAttribute instanceof eZContentClassAttribute || $classAttribute->attribute( 'data_type_string' ) !== 'enhancedezbinaryfile' )
{
    return $Module->handleError( eZError::KERNEL_NOT_AVAILABLE, 'kernel' );
}

$xmlText = $collectionAttribute->attribute( 'data_text' );
$path = TemplateParseXMLOperator::storedFilePath( $xmlText );
$downloadPath = trim( (string)eZINI::instance( 'module.ini' )->variable( 'RemoveFiles', 'DownloadPath' ), '/' );
$downloadDirectory = $downloadPath !== '' ? realpath( eZSys::storageDirectory() . '/' . $downloadPath ) : false;
$file = $path !== '' ? realpath( $path ) : false;

if ( $downloadDirectory === false || $file === false || !is_file( $file )
     || strpos( $file, rtrim( $downloadDirectory, DIRECTORY_SEPARATOR ) . DIRECTORY_SEPARATOR ) !== 0 )
{
    return $Module->handleError( eZError::KERNEL_NOT_AVAILABLE, 'kernel' );
}

$originalName = basename( str_replace( '\\', '/', TemplateParseXMLOperator::storedFileValue( $xmlText, 'OriginalFilename' ) ) );
eZFile::download( $file, true, $originalName !== '' ? $originalName : basename( $file ) );
eZExecution::cleanExit();
