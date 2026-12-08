<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetConditionRule implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FieldSetConditionRule_applyTo|null $applyTo The applyTo property
    */
    private ?FieldSetConditionRule_applyTo $applyTo = null;
    
    /**
     * @var string|null $contextGroupKey If evaluating within a group
    */
    private ?string $contextGroupKey = null;
    
    /**
     * @var FieldSetConditionRule_if|null $escapedIf Condition DSL
    */
    private ?FieldSetConditionRule_if $escapedIf = null;
    
    /**
     * @var string|null $id Optional reference ID
    */
    private ?string $id = null;
    
    /**
     * @var array<FieldSetConditionAction>|null $then The then property
    */
    private ?array $then = null;
    
    /**
     * Instantiates a new FieldSetConditionRule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setApplyTo(new FieldSetConditionRule_applyTo('each'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetConditionRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetConditionRule {
        return new FieldSetConditionRule();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applyTo property value. The applyTo property
     * @return FieldSetConditionRule_applyTo|null
    */
    public function getApplyTo(): ?FieldSetConditionRule_applyTo {
        return $this->applyTo;
    }

    /**
     * Gets the contextGroupKey property value. If evaluating within a group
     * @return string|null
    */
    public function getContextGroupKey(): ?string {
        return $this->contextGroupKey;
    }

    /**
     * Gets the if property value. Condition DSL
     * @return FieldSetConditionRule_if|null
    */
    public function getEscapedIf(): ?FieldSetConditionRule_if {
        return $this->escapedIf;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applyTo' => fn(ParseNode $n) => $o->setApplyTo($n->getEnumValue(FieldSetConditionRule_applyTo::class)),
            'contextGroupKey' => fn(ParseNode $n) => $o->setContextGroupKey($n->getStringValue()),
            'if' => fn(ParseNode $n) => $o->setEscapedIf($n->getObjectValue([FieldSetConditionRule_if::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'then' => fn(ParseNode $n) => $o->setThen($n->getCollectionOfObjectValues([FieldSetConditionAction::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. Optional reference ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the then property value. The then property
     * @return array<FieldSetConditionAction>|null
    */
    public function getThen(): ?array {
        return $this->then;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('applyTo', $this->getApplyTo());
        $writer->writeStringValue('contextGroupKey', $this->getContextGroupKey());
        $writer->writeObjectValue('if', $this->getEscapedIf());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('then', $this->getThen());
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
     * Sets the applyTo property value. The applyTo property
     * @param FieldSetConditionRule_applyTo|null $value Value to set for the applyTo property.
    */
    public function setApplyTo(?FieldSetConditionRule_applyTo $value): void {
        $this->applyTo = $value;
    }

    /**
     * Sets the contextGroupKey property value. If evaluating within a group
     * @param string|null $value Value to set for the contextGroupKey property.
    */
    public function setContextGroupKey(?string $value): void {
        $this->contextGroupKey = $value;
    }

    /**
     * Sets the if property value. Condition DSL
     * @param FieldSetConditionRule_if|null $value Value to set for the if property.
    */
    public function setEscapedIf(?FieldSetConditionRule_if $value): void {
        $this->escapedIf = $value;
    }

    /**
     * Sets the id property value. Optional reference ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the then property value. The then property
     * @param array<FieldSetConditionAction>|null $value Value to set for the then property.
    */
    public function setThen(?array $value): void {
        $this->then = $value;
    }

}
