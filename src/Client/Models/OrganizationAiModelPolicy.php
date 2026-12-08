<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationAiModelPolicy implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<OrganizationAiModelPolicy_allowedServingRegions>|null $allowedServingRegions The serving regions turns may use. Absent or empty means any; `global` is allowed only when listed.
    */
    private ?array $allowedServingRegions = null;
    
    /**
     * @var array<string>|null $excludedOriginCountries ISO 3166-1 alpha-2 codes of developer countries whose models turns may not use. Absent or empty means none is excluded.
    */
    private ?array $excludedOriginCountries = null;
    
    /**
     * Instantiates a new OrganizationAiModelPolicy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiModelPolicy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiModelPolicy {
        return new OrganizationAiModelPolicy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowedServingRegions property value. The serving regions turns may use. Absent or empty means any; `global` is allowed only when listed.
     * @return array<OrganizationAiModelPolicy_allowedServingRegions>|null
    */
    public function getAllowedServingRegions(): ?array {
        return $this->allowedServingRegions;
    }

    /**
     * Gets the excludedOriginCountries property value. ISO 3166-1 alpha-2 codes of developer countries whose models turns may not use. Absent or empty means none is excluded.
     * @return array<string>|null
    */
    public function getExcludedOriginCountries(): ?array {
        return $this->excludedOriginCountries;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowedServingRegions' => fn(ParseNode $n) => $o->setAllowedServingRegions($n->getCollectionOfEnumValues(OrganizationAiModelPolicy_allowedServingRegions::class)),
            'excludedOriginCountries' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedOriginCountries($val);
            },
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('allowedServingRegions', $this->getAllowedServingRegions());
        $writer->writeCollectionOfPrimitiveValues('excludedOriginCountries', $this->getExcludedOriginCountries());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the allowedServingRegions property value. The serving regions turns may use. Absent or empty means any; `global` is allowed only when listed.
     * @param array<OrganizationAiModelPolicy_allowedServingRegions>|null $value Value to set for the allowedServingRegions property.
    */
    public function setAllowedServingRegions(?array $value): void {
        $this->allowedServingRegions = $value;
    }

    /**
     * Sets the excludedOriginCountries property value. ISO 3166-1 alpha-2 codes of developer countries whose models turns may not use. Absent or empty means none is excluded.
     * @param array<string>|null $value Value to set for the excludedOriginCountries property.
    */
    public function setExcludedOriginCountries(?array $value): void {
        $this->excludedOriginCountries = $value;
    }

}
