<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationPageMatchRule implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationPageMatchRule_field|null $field The field property
    */
    private ?AutomationPageMatchRule_field $field = null;
    
    /**
     * @var AutomationPageMatchRule_op|null $op The op property
    */
    private ?AutomationPageMatchRule_op $op = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new AutomationPageMatchRule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationPageMatchRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationPageMatchRule {
        return new AutomationPageMatchRule();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the field property value. The field property
     * @return AutomationPageMatchRule_field|null
    */
    public function getField(): ?AutomationPageMatchRule_field {
        return $this->field;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'field' => fn(ParseNode $n) => $o->setField($n->getEnumValue(AutomationPageMatchRule_field::class)),
            'op' => fn(ParseNode $n) => $o->setOp($n->getEnumValue(AutomationPageMatchRule_op::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the op property value. The op property
     * @return AutomationPageMatchRule_op|null
    */
    public function getOp(): ?AutomationPageMatchRule_op {
        return $this->op;
    }

    /**
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('field', $this->getField());
        $writer->writeEnumValue('op', $this->getOp());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the field property value. The field property
     * @param AutomationPageMatchRule_field|null $value Value to set for the field property.
    */
    public function setField(?AutomationPageMatchRule_field $value): void {
        $this->field = $value;
    }

    /**
     * Sets the op property value. The op property
     * @param AutomationPageMatchRule_op|null $value Value to set for the op property.
    */
    public function setOp(?AutomationPageMatchRule_op $value): void {
        $this->op = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
