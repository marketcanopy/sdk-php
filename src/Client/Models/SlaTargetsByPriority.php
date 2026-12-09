<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SlaTargetsByPriority implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SlaTargets|null $low The low property
    */
    private ?SlaTargets $low = null;
    
    /**
     * @var SlaTargets|null $normal The normal property
    */
    private ?SlaTargets $normal = null;
    
    /**
     * @var SlaTargets|null $urgent The urgent property
    */
    private ?SlaTargets $urgent = null;
    
    /**
     * Instantiates a new SlaTargetsByPriority and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SlaTargetsByPriority
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SlaTargetsByPriority {
        return new SlaTargetsByPriority();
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
            'low' => fn(ParseNode $n) => $o->setLow($n->getObjectValue([SlaTargets::class, 'createFromDiscriminatorValue'])),
            'normal' => fn(ParseNode $n) => $o->setNormal($n->getObjectValue([SlaTargets::class, 'createFromDiscriminatorValue'])),
            'urgent' => fn(ParseNode $n) => $o->setUrgent($n->getObjectValue([SlaTargets::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the low property value. The low property
     * @return SlaTargets|null
    */
    public function getLow(): ?SlaTargets {
        return $this->low;
    }

    /**
     * Gets the normal property value. The normal property
     * @return SlaTargets|null
    */
    public function getNormal(): ?SlaTargets {
        return $this->normal;
    }

    /**
     * Gets the urgent property value. The urgent property
     * @return SlaTargets|null
    */
    public function getUrgent(): ?SlaTargets {
        return $this->urgent;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('low', $this->getLow());
        $writer->writeObjectValue('normal', $this->getNormal());
        $writer->writeObjectValue('urgent', $this->getUrgent());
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
     * Sets the low property value. The low property
     * @param SlaTargets|null $value Value to set for the low property.
    */
    public function setLow(?SlaTargets $value): void {
        $this->low = $value;
    }

    /**
     * Sets the normal property value. The normal property
     * @param SlaTargets|null $value Value to set for the normal property.
    */
    public function setNormal(?SlaTargets $value): void {
        $this->normal = $value;
    }

    /**
     * Sets the urgent property value. The urgent property
     * @param SlaTargets|null $value Value to set for the urgent property.
    */
    public function setUrgent(?SlaTargets $value): void {
        $this->urgent = $value;
    }

}
