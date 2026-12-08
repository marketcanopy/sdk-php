<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldBooleanLabels implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $falseLabel The falseLabel property
    */
    private ?string $falseLabel = null;
    
    /**
     * @var string|null $trueLabel The trueLabel property
    */
    private ?string $trueLabel = null;
    
    /**
     * Instantiates a new FieldBooleanLabels and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setFalseLabel('No');
        $this->setTrueLabel('Yes');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldBooleanLabels
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldBooleanLabels {
        return new FieldBooleanLabels();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the falseLabel property value. The falseLabel property
     * @return string|null
    */
    public function getFalseLabel(): ?string {
        return $this->falseLabel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'falseLabel' => fn(ParseNode $n) => $o->setFalseLabel($n->getStringValue()),
            'trueLabel' => fn(ParseNode $n) => $o->setTrueLabel($n->getStringValue()),
        ];
    }

    /**
     * Gets the trueLabel property value. The trueLabel property
     * @return string|null
    */
    public function getTrueLabel(): ?string {
        return $this->trueLabel;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('falseLabel', $this->getFalseLabel());
        $writer->writeStringValue('trueLabel', $this->getTrueLabel());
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
     * Sets the falseLabel property value. The falseLabel property
     * @param string|null $value Value to set for the falseLabel property.
    */
    public function setFalseLabel(?string $value): void {
        $this->falseLabel = $value;
    }

    /**
     * Sets the trueLabel property value. The trueLabel property
     * @param string|null $value Value to set for the trueLabel property.
    */
    public function setTrueLabel(?string $value): void {
        $this->trueLabel = $value;
    }

}
