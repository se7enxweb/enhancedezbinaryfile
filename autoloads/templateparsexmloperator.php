<?php
/*!
  \class   TemplateParseXMLOperator templateparsexmloperator.php
  \ingroup eZTemplateOperators
  \brief   Handles template operator parsexml
  \version 2.0
  \date    20 April 2009
  \author  Administrator User

  By using parsexml you can ...

  Example:
\code
{$value|parsexml|wash}
\endcode
*/

class TemplateParseXMLOperator
{
    public $Operators;

    /*!
      Constructor, does nothing by default.
    */
    function __construct()
    {
    	$this->Operators = array( 'parsexml','filecheck' );
    }

    /*!
     \return an array with the template operator name.
    */
    function operatorList()
    {
         return $this->Operators;
    }
    /*!
     \return true to tell the template engine that the parameter list exists per operator type,
             this is needed for operator classes that have multiple operators.
    */
    function namedParameterPerOperator()
    {
        return true;
    }
    /*!
     See eZTemplateOperator::namedParameterList
    */
    function namedParameterList()
    {
        return array( 'parsexml' => array( 'first_param' => array( 'type' => 'string',
                                                                    'required' => false,
                                                                    'default' => 'default text' ) ));
    }
    /*!
     Executes the PHP function for the operator cleanup and modifies \a $operatorValue.
    */
    function modify( $tpl, $operatorName, $operatorParameters, $rootNamespace, $currentNamespace, &$operatorValue, $namedParameters )
    {
        switch ( $operatorName )
        {
            case 'parsexml':
            {
                $firstParam = $namedParameters['first_param'];
                if ( trim( $operatorValue ) != '' )
        		{
        			$dom = new DOMDocument( '1.0', 'utf-8' );
        			if ($dom->loadXML( $operatorValue ))
        			{
        				$FileAttributeValue = $dom->getElementsByTagName( $firstParam )->item(0)->textContent;
        				if( !$FileAttributeValue )
        					$FileAttributeValue = $dom->getElementsByTagName( $firstParam )->item(0)->getAttribute('value');
        			}
        			$operatorValue=$FileAttributeValue;
        		}
            } break;
            case 'filecheck':
            {
                $operatorValue = self::storedFileExists( $operatorValue );
            } break;
        }
    }

    /**
     * Whether the file a collection attribute's binaryfile-info XML names (Filename, the path below the installation
     * that eZHTTPFile::store() gave it) is still there. eZSys::wwwDir() is the site's URL prefix, not a directory, and
     * is not put in front of the path.
     *
     * @param string $xmlText
     * @return bool
     */
    static function storedFileExists( $xmlText )
    {
        $path = self::storedFilePath( $xmlText );
        return $path !== '' && is_file( $path );
    }

    /**
     * The Filename of a collection attribute's binaryfile-info XML, '' when there is none.
     *
     * @param string $xmlText
     * @return string
     */
    static function storedFilePath( $xmlText )
    {
        return self::storedFileValue( $xmlText, 'Filename' );
    }

    /**
     * One value of a collection attribute's binaryfile-info XML (Filename, OriginalFilename, MimeType, ...), as an
     * element's text or its value attribute; '' when the XML or the element is not there.
     *
     * @param string $xmlText
     * @param string $name
     * @return string
     */
    static function storedFileValue( $xmlText, $name )
    {
        if ( !is_string( $xmlText ) || trim( $xmlText ) === '' )
            return '';
        $dom = new DOMDocument( '1.0', 'utf-8' );
        if ( !@$dom->loadXML( $xmlText ) )
            return '';
        $element = $dom->getElementsByTagName( $name )->item( 0 );
        if ( !$element )
            return '';
        return (string)( $element->textContent !== '' ? $element->textContent : $element->getAttribute( 'value' ) );
    }
}
?>
