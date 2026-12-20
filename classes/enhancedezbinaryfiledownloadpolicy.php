<?php
/**
 * Gives the policy enhancedezbinaryfile/download to every role that may read collected information.
 *
 * The files visitors upload with a form open through enhancedezbinaryfile/download/<id>, which needs its own policy.
 * Whoever may read the collected information (infocollector/read or infocollector/*) should open the files that came
 * with it, so each such role gets enhancedezbinaryfile/download, without limitations, as infocollector/read has
 * none. A role with every module (*) or already with enhancedezbinaryfile/download or enhancedezbinaryfile/* is left
 * as it is. Used by bin/php/grantdownloadpolicy.php (dry run unless --apply) and by the site installers.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

class enhancedezbinaryfileDownloadPolicy
{
    const MODULE = 'enhancedezbinaryfile';
    const FUNCTION_NAME = 'download';

    /**
     * The roles that read collected information and lack the download policy.
     *
     * @return array[] array( 'id' => int, 'name' => string ) per role, by id
     */
    public static function rolesToGrant()
    {
        $roles = array();
        foreach ( eZRole::fetchList() as $role )
        {
            if ( self::needsGrant( self::policyPairs( $role->policyList() ) ) )
                $roles[] = array( 'id' => (int)$role->attribute( 'id' ), 'name' => (string)$role->attribute( 'name' ) );
        }
        usort( $roles, function ( $a, $b ) { return $a['id'] - $b['id']; } );
        return $roles;
    }

    /**
     * Whether a role with these module/function pairs should get the policy. No kernel needed.
     *
     * @param array $pairs array( array( module, function ), ... )
     * @return bool
     */
    public static function needsGrant( array $pairs )
    {
        $readsCollections = false;
        foreach ( $pairs as $pair )
        {
            list( $module, $function ) = $pair;
            if ( $module === '*' )
                return false;
            if ( $module === self::MODULE && ( $function === self::FUNCTION_NAME || $function === '*' ) )
                return false;
            if ( $module === 'infocollector' && ( $function === 'read' || $function === '*' ) )
                $readsCollections = true;
        }
        return $readsCollections;
    }

    /**
     * Adds the policy to each role of rolesToGrant() and clears the role and user caches.
     *
     * @return array[] the roles that got it
     */
    public static function grant()
    {
        $roles = self::rolesToGrant();
        foreach ( $roles as $row )
        {
            $role = eZRole::fetch( $row['id'] );
            if ( $role instanceof eZRole )
                $role->appendPolicy( self::MODULE, self::FUNCTION_NAME );
        }
        if ( $roles )
        {
            eZRole::expireCache();
            eZUser::cleanupCache();
        }
        return $roles;
    }

    private static function policyPairs( $policies )
    {
        $pairs = array();
        foreach ( (array)$policies as $policy )
            $pairs[] = array( (string)$policy->attribute( 'module_name' ), (string)$policy->attribute( 'function_name' ) );
        return $pairs;
    }
}
