<?php declare(strict_types=1);

namespace HL7\FHIR;

/*!
 * This class was generated with the PHPFHIR library (https://github.com/dcarbone/php-fhir) using
 * class definitions from HL7 FHIR (https://www.hl7.org/fhir/)
 * 
 * Class creation date: October 10th, 2025 17:07+0000
 * 
 * PHPFHIR Copyright:
 * 
 * Copyright 2016-2025 Daniel Carbone (daniel.p.carbone@gmail.com)
 * 
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 * 
 *        http://www.apache.org/licenses/LICENSE-2.0
 * 
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 * 
 */

abstract class Autoloader
{
    private const _ROOT_NAMESPACE = 'HL7\FHIR\\';

    private const _VERSION_AUTOLOADER_MAP = [
        0 => [
            'HL7\FHIR\Versions\R4\\',
            'HL7\FHIR\Versions\R4\Autoloader',
            __DIR__ . '/Versions/R4/Autoloader.php',
        ],
    ];

    private const _CORE_CLASS_MAP = [
        // core types
        'HL7\FHIR\Types\CommentContainerInterface' => __DIR__ . '/Types/CommentContainerInterface.php',
        'HL7\FHIR\Types\ValueContainerTrait' => __DIR__ . '/Types/ValueContainerTrait.php',
        'HL7\FHIR\Types\CommentContainerTrait' => __DIR__ . '/Types/CommentContainerTrait.php',
        'HL7\FHIR\Types\ValueContainerTypeInterface' => __DIR__ . '/Types/ValueContainerTypeInterface.php',
        'HL7\FHIR\Types\ResourceContainerTypeInterface' => __DIR__ . '/Types/ResourceContainerTypeInterface.php',
        'HL7\FHIR\Types\ElementTypeInterface' => __DIR__ . '/Types/ElementTypeInterface.php',
        'HL7\FHIR\Types\ResourceIDTypeInterface' => __DIR__ . '/Types/ResourceIDTypeInterface.php',
        'HL7\FHIR\Types\ResourceTypeInterface' => __DIR__ . '/Types/ResourceTypeInterface.php',
        'HL7\FHIR\Types\PrimitiveTypeInterface' => __DIR__ . '/Types/PrimitiveTypeInterface.php',
        'HL7\FHIR\Types\SourceXMLNamespaceTrait' => __DIR__ . '/Types/SourceXMLNamespaceTrait.php',
        'HL7\FHIR\Types\TypeInterface' => __DIR__ . '/Types/TypeInterface.php',
        'HL7\FHIR\Types\ContainedTypeInterface' => __DIR__ . '/Types/ContainedTypeInterface.php',
        'HL7\FHIR\Types\PrimitiveContainerTypeInterface' => __DIR__ . '/Types/PrimitiveContainerTypeInterface.php',
        'HL7\FHIR\FHIRVersion' => __DIR__ . '/FHIRVersion.php',
        'HL7\FHIR\Versions\VersionTypeMapInterface' => __DIR__ . '/Versions/VersionTypeMapInterface.php',
        'HL7\FHIR\Versions\VersionConfigInterface' => __DIR__ . '/Versions/VersionConfigInterface.php',
        'HL7\FHIR\Versions\VersionInterface' => __DIR__ . '/Versions/VersionInterface.php',
        'HL7\FHIR\Versions\VersionConfig' => __DIR__ . '/Versions/VersionConfig.php',
        'HL7\FHIR\Encoding\XMLSerializationOptionsTrait' => __DIR__ . '/Encoding/XMLSerializationOptionsTrait.php',
        'HL7\FHIR\Encoding\XMLWriter' => __DIR__ . '/Encoding/XMLWriter.php',
        'HL7\FHIR\Encoding\SerializeConfig' => __DIR__ . '/Encoding/SerializeConfig.php',
        'HL7\FHIR\Encoding\ResourceParser' => __DIR__ . '/Encoding/ResourceParser.php',
        'HL7\FHIR\Encoding\SerializeFormatEnum' => __DIR__ . '/Encoding/SerializeFormatEnum.php',
        'HL7\FHIR\Encoding\JSONSerializationOptionsTrait' => __DIR__ . '/Encoding/JSONSerializationOptionsTrait.php',
        'HL7\FHIR\Encoding\UnserializeConfig' => __DIR__ . '/Encoding/UnserializeConfig.php',
        'HL7\FHIR\Encoding\ValueXMLLocationEnum' => __DIR__ . '/Encoding/ValueXMLLocationEnum.php',
        'HL7\FHIR\Constants' => __DIR__ . '/Constants.php',
        'HL7\FHIR\Client\SortDirectionEnum' => __DIR__ . '/Client/SortDirectionEnum.php',
        'HL7\FHIR\Client\Client' => __DIR__ . '/Client/Client.php',
        'HL7\FHIR\Client\Response' => __DIR__ . '/Client/Response.php',
        'HL7\FHIR\Client\Request' => __DIR__ . '/Client/Request.php',
        'HL7\FHIR\Client\ClientErrorException' => __DIR__ . '/Client/ClientErrorException.php',
        'HL7\FHIR\Client\UnexpectedResponseCodeException' => __DIR__ . '/Client/UnexpectedResponseCodeException.php',
        'HL7\FHIR\Client\ClientInterface' => __DIR__ . '/Client/ClientInterface.php',
        'HL7\FHIR\Client\Config' => __DIR__ . '/Client/Config.php',
        'HL7\FHIR\Client\AbstractClientException' => __DIR__ . '/Client/AbstractClientException.php',
        'HL7\FHIR\Client\HTTPMethodEnum' => __DIR__ . '/Client/HTTPMethodEnum.php',
        'HL7\FHIR\Client\ResponseHeaders' => __DIR__ . '/Client/ResponseHeaders.php',
        'HL7\FHIR\Validation\Validator' => __DIR__ . '/Validation/Validator.php',
        'HL7\FHIR\Validation\TypeValidationsTrait' => __DIR__ . '/Validation/TypeValidationsTrait.php',
        'HL7\FHIR\Validation\RuleInterface' => __DIR__ . '/Validation/RuleInterface.php',
        'HL7\FHIR\Validation\Rules\ValueOneOfRule' => __DIR__ . '/Validation/Rules/ValueOneOfRule.php',
        'HL7\FHIR\Validation\Rules\ValuePatternMatchRule' => __DIR__ . '/Validation/Rules/ValuePatternMatchRule.php',
        'HL7\FHIR\Validation\Rules\ValueMaxLengthRule' => __DIR__ . '/Validation/Rules/ValueMaxLengthRule.php',
        'HL7\FHIR\Validation\Rules\MaxOccursRule' => __DIR__ . '/Validation/Rules/MaxOccursRule.php',
        'HL7\FHIR\Validation\Rules\MinOccursRule' => __DIR__ . '/Validation/Rules/MinOccursRule.php',
        'HL7\FHIR\Validation\Rules\ValueMinLengthRule' => __DIR__ . '/Validation/Rules/ValueMinLengthRule.php',
    ];

    private static bool $_registered = false;

    private static array $_versionRegistered = [
        0 => false,
    ];

    public static function register(): bool
    {
        if (!self::$_registered) {
            self::$_registered = spl_autoload_register(__CLASS__ . '::loadClass');
        }
        return self::$_registered;
    }

    public static function unregister(): bool
    {
        if (self::$_registered) {
            if (spl_autoload_unregister(__CLASS__ . '::loadClass')) {
                self::$_registered = false;
                return true;
            }
        }
        return false;
    }

    public static function loadClass(string $class): null|bool
    {
        if (isset(self::_CORE_CLASS_MAP[$class])) {
            return (bool)require self::_CORE_CLASS_MAP[$class];
        } else if (!str_starts_with($class, self::_ROOT_NAMESPACE)) {
            return null;
        } else if (str_starts_with($class, self::_VERSION_AUTOLOADER_MAP[0][0])) {
            if (self::$_versionRegistered[0]) {
                return null;
            }
            require self::_VERSION_AUTOLOADER_MAP[0][2];
            \HL7\FHIR\Versions\R4\Autoloader::register();
            self::$_versionRegistered[0] = true;
            if ($class !== self::_VERSION_AUTOLOADER_MAP[0][1]) {
                return \HL7\FHIR\Versions\R4\Autoloader::loadClass($class);
            } else {
                return true;
            }
        } else {
            return null;
        }
    }
}

Autoloader::register();
