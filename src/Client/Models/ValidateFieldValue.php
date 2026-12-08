<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ValidateFieldValue implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fieldKey The fieldKey property
    */
    private ?string $fieldKey = null;
    
    /**
     * @var ValidateFieldValue_value|null $value Value to validate (any JSON-serializable value)
    */
    private ?ValidateFieldValue_value $value = null;
    
    /**
     * Instantiates a new ValidateFieldValue and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ValidateFieldValue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ValidateFieldValue {
        return new ValidateFieldValue();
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
            'fieldKey' => fn(ParseNode $n) => $o->setFieldKey($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getObjectValue([ValidateFieldValue_value::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fieldKey property value. The fieldKey property
     * @return string|null
    */
    public function getFieldKey(): ?string {
        return $this->fieldKey;
    }

    /**
     * Gets the value property value. Value to validate (any JSON-serializable value)
     * @return ValidateFieldValue_value|null
    */
    public function getValue(): ?ValidateFieldValue_value {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fieldKey', $this->getFieldKey());
        $writer->writeObjectValue('value', $this->getValue());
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
     * Sets the fieldKey property value. The fieldKey property
     * @param string|null $value Value to set for the fieldKey property.
    */
    public function setFieldKey(?string $value): void {
        $this->fieldKey = $value;
    }

    /**
     * Sets the value property value. Value to validate (any JSON-serializable value)
     * @param ValidateFieldValue_value|null $value Value to set for the value property.
    */
    public function setValue(?ValidateFieldValue_value $value): void {
        $this->value = $value;
    }

}
