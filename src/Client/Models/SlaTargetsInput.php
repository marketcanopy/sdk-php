<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SlaTargetsInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $firstResponseMins The firstResponseMins property
    */
    private ?float $firstResponseMins = null;
    
    /**
     * @var float|null $nextResponseMins The nextResponseMins property
    */
    private ?float $nextResponseMins = null;
    
    /**
     * @var float|null $resolutionMins The resolutionMins property
    */
    private ?float $resolutionMins = null;
    
    /**
     * Instantiates a new SlaTargetsInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SlaTargetsInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SlaTargetsInput {
        return new SlaTargetsInput();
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
            'firstResponseMins' => fn(ParseNode $n) => $o->setFirstResponseMins($n->getFloatValue()),
            'nextResponseMins' => fn(ParseNode $n) => $o->setNextResponseMins($n->getFloatValue()),
            'resolutionMins' => fn(ParseNode $n) => $o->setResolutionMins($n->getFloatValue()),
        ];
    }

    /**
     * Gets the firstResponseMins property value. The firstResponseMins property
     * @return float|null
    */
    public function getFirstResponseMins(): ?float {
        return $this->firstResponseMins;
    }

    /**
     * Gets the nextResponseMins property value. The nextResponseMins property
     * @return float|null
    */
    public function getNextResponseMins(): ?float {
        return $this->nextResponseMins;
    }

    /**
     * Gets the resolutionMins property value. The resolutionMins property
     * @return float|null
    */
    public function getResolutionMins(): ?float {
        return $this->resolutionMins;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('firstResponseMins', $this->getFirstResponseMins());
        $writer->writeFloatValue('nextResponseMins', $this->getNextResponseMins());
        $writer->writeFloatValue('resolutionMins', $this->getResolutionMins());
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
     * Sets the firstResponseMins property value. The firstResponseMins property
     * @param float|null $value Value to set for the firstResponseMins property.
    */
    public function setFirstResponseMins(?float $value): void {
        $this->firstResponseMins = $value;
    }

    /**
     * Sets the nextResponseMins property value. The nextResponseMins property
     * @param float|null $value Value to set for the nextResponseMins property.
    */
    public function setNextResponseMins(?float $value): void {
        $this->nextResponseMins = $value;
    }

    /**
     * Sets the resolutionMins property value. The resolutionMins property
     * @param float|null $value Value to set for the resolutionMins property.
    */
    public function setResolutionMins(?float $value): void {
        $this->resolutionMins = $value;
    }

}
