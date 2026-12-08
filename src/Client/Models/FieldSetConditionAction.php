<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetConditionAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var FieldSetConditionAction_action|null $action The action property
    */
    private ?FieldSetConditionAction_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FieldSetConditionAction_options>|null $options For setOptions
    */
    private ?array $options = null;
    
    /**
     * @var string|null $target fieldId, groupKey, or fieldId when contextGroupKey is set
    */
    private ?string $target = null;
    
    /**
     * @var FieldSetConditionAction_value|null $value For setValue
    */
    private ?FieldSetConditionAction_value $value = null;
    
    /**
     * Instantiates a new FieldSetConditionAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetConditionAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetConditionAction {
        return new FieldSetConditionAction();
    }

    /**
     * Gets the action property value. The action property
     * @return FieldSetConditionAction_action|null
    */
    public function getAction(): ?FieldSetConditionAction_action {
        return $this->action;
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
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(FieldSetConditionAction_action::class)),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getCollectionOfObjectValues([FieldSetConditionAction_options::class, 'createFromDiscriminatorValue'])),
            'target' => fn(ParseNode $n) => $o->setTarget($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getObjectValue([FieldSetConditionAction_value::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the options property value. For setOptions
     * @return array<FieldSetConditionAction_options>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Gets the target property value. fieldId, groupKey, or fieldId when contextGroupKey is set
     * @return string|null
    */
    public function getTarget(): ?string {
        return $this->target;
    }

    /**
     * Gets the value property value. For setValue
     * @return FieldSetConditionAction_value|null
    */
    public function getValue(): ?FieldSetConditionAction_value {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeCollectionOfObjectValues('options', $this->getOptions());
        $writer->writeStringValue('target', $this->getTarget());
        $writer->writeObjectValue('value', $this->getValue());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param FieldSetConditionAction_action|null $value Value to set for the action property.
    */
    public function setAction(?FieldSetConditionAction_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the options property value. For setOptions
     * @param array<FieldSetConditionAction_options>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

    /**
     * Sets the target property value. fieldId, groupKey, or fieldId when contextGroupKey is set
     * @param string|null $value Value to set for the target property.
    */
    public function setTarget(?string $value): void {
        $this->target = $value;
    }

    /**
     * Sets the value property value. For setValue
     * @param FieldSetConditionAction_value|null $value Value to set for the value property.
    */
    public function setValue(?FieldSetConditionAction_value $value): void {
        $this->value = $value;
    }

}
