<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationAiPinningSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $allowedModelKeys Catalog keys members may pin. Absent means every active, pinnable entry.
    */
    private ?array $allowedModelKeys = null;
    
    /**
     * @var bool|null $enabled Whether members may pin a model. Absent means on.
    */
    private ?bool $enabled = null;
    
    /**
     * Instantiates a new OrganizationAiPinningSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiPinningSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiPinningSettings {
        return new OrganizationAiPinningSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowedModelKeys property value. Catalog keys members may pin. Absent means every active, pinnable entry.
     * @return array<string>|null
    */
    public function getAllowedModelKeys(): ?array {
        return $this->allowedModelKeys;
    }

    /**
     * Gets the enabled property value. Whether members may pin a model. Absent means on.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowedModelKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAllowedModelKeys($val);
            },
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('allowedModelKeys', $this->getAllowedModelKeys());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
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
     * Sets the allowedModelKeys property value. Catalog keys members may pin. Absent means every active, pinnable entry.
     * @param array<string>|null $value Value to set for the allowedModelKeys property.
    */
    public function setAllowedModelKeys(?array $value): void {
        $this->allowedModelKeys = $value;
    }

    /**
     * Sets the enabled property value. Whether members may pin a model. Absent means on.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

}
