<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationFrequencyCap implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $perVisitor The perVisitor property
    */
    private ?float $perVisitor = null;
    
    /**
     * @var float|null $windowHours The windowHours property
    */
    private ?float $windowHours = null;
    
    /**
     * Instantiates a new AutomationFrequencyCap and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationFrequencyCap
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationFrequencyCap {
        return new AutomationFrequencyCap();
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
            'perVisitor' => fn(ParseNode $n) => $o->setPerVisitor($n->getFloatValue()),
            'windowHours' => fn(ParseNode $n) => $o->setWindowHours($n->getFloatValue()),
        ];
    }

    /**
     * Gets the perVisitor property value. The perVisitor property
     * @return float|null
    */
    public function getPerVisitor(): ?float {
        return $this->perVisitor;
    }

    /**
     * Gets the windowHours property value. The windowHours property
     * @return float|null
    */
    public function getWindowHours(): ?float {
        return $this->windowHours;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('perVisitor', $this->getPerVisitor());
        $writer->writeFloatValue('windowHours', $this->getWindowHours());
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
     * Sets the perVisitor property value. The perVisitor property
     * @param float|null $value Value to set for the perVisitor property.
    */
    public function setPerVisitor(?float $value): void {
        $this->perVisitor = $value;
    }

    /**
     * Sets the windowHours property value. The windowHours property
     * @param float|null $value Value to set for the windowHours property.
    */
    public function setWindowHours(?float $value): void {
        $this->windowHours = $value;
    }

}
