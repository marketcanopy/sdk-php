<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PatchLeadAnswers implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PatchLeadAnswers_set|null $set Values to set/merge. Keys are dot-paths (supports array indices). Field leaf keys are field keys (e.g. business.<fieldKey>, owners[0].<fieldKey>).
    */
    private ?PatchLeadAnswers_set $set = null;
    
    /**
     * @var array<string>|null $unset Dot-path keys to remove
    */
    private ?array $unset = null;
    
    /**
     * Instantiates a new PatchLeadAnswers and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchLeadAnswers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchLeadAnswers {
        return new PatchLeadAnswers();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'set' => fn(ParseNode $n) => $o->setSet($n->getObjectValue([PatchLeadAnswers_set::class, 'createFromDiscriminatorValue'])),
            'unset' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setUnset($val);
            },
        ];
    }

    /**
     * Gets the set property value. Values to set/merge. Keys are dot-paths (supports array indices). Field leaf keys are field keys (e.g. business.<fieldKey>, owners[0].<fieldKey>).
     * @return PatchLeadAnswers_set|null
    */
    public function getSet(): ?PatchLeadAnswers_set {
        return $this->set;
    }

    /**
     * Gets the unset property value. Dot-path keys to remove
     * @return array<string>|null
    */
    public function getUnset(): ?array {
        return $this->unset;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('set', $this->getSet());
        $writer->writeCollectionOfPrimitiveValues('unset', $this->getUnset());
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
     * Sets the set property value. Values to set/merge. Keys are dot-paths (supports array indices). Field leaf keys are field keys (e.g. business.<fieldKey>, owners[0].<fieldKey>).
     * @param PatchLeadAnswers_set|null $value Value to set for the set property.
    */
    public function setSet(?PatchLeadAnswers_set $value): void {
        $this->set = $value;
    }

    /**
     * Sets the unset property value. Dot-path keys to remove
     * @param array<string>|null $value Value to set for the unset property.
    */
    public function setUnset(?array $value): void {
        $this->unset = $value;
    }

}
