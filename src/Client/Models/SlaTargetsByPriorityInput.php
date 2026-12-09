<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SlaTargetsByPriorityInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SlaTargetsInput|null $low The low property
    */
    private ?SlaTargetsInput $low = null;
    
    /**
     * @var SlaTargetsInput|null $normal The normal property
    */
    private ?SlaTargetsInput $normal = null;
    
    /**
     * @var SlaTargetsInput|null $urgent The urgent property
    */
    private ?SlaTargetsInput $urgent = null;
    
    /**
     * Instantiates a new SlaTargetsByPriorityInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SlaTargetsByPriorityInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SlaTargetsByPriorityInput {
        return new SlaTargetsByPriorityInput();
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
            'low' => fn(ParseNode $n) => $o->setLow($n->getObjectValue([SlaTargetsInput::class, 'createFromDiscriminatorValue'])),
            'normal' => fn(ParseNode $n) => $o->setNormal($n->getObjectValue([SlaTargetsInput::class, 'createFromDiscriminatorValue'])),
            'urgent' => fn(ParseNode $n) => $o->setUrgent($n->getObjectValue([SlaTargetsInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the low property value. The low property
     * @return SlaTargetsInput|null
    */
    public function getLow(): ?SlaTargetsInput {
        return $this->low;
    }

    /**
     * Gets the normal property value. The normal property
     * @return SlaTargetsInput|null
    */
    public function getNormal(): ?SlaTargetsInput {
        return $this->normal;
    }

    /**
     * Gets the urgent property value. The urgent property
     * @return SlaTargetsInput|null
    */
    public function getUrgent(): ?SlaTargetsInput {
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
     * @param SlaTargetsInput|null $value Value to set for the low property.
    */
    public function setLow(?SlaTargetsInput $value): void {
        $this->low = $value;
    }

    /**
     * Sets the normal property value. The normal property
     * @param SlaTargetsInput|null $value Value to set for the normal property.
    */
    public function setNormal(?SlaTargetsInput $value): void {
        $this->normal = $value;
    }

    /**
     * Sets the urgent property value. The urgent property
     * @param SlaTargetsInput|null $value Value to set for the urgent property.
    */
    public function setUrgent(?SlaTargetsInput $value): void {
        $this->urgent = $value;
    }

}
