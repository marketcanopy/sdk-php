<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetConditionRuleDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FieldSetConditionRuleDto_applyTo|null $applyTo The applyTo property
    */
    private ?FieldSetConditionRuleDto_applyTo $applyTo = null;
    
    /**
     * @var string|null $contextGroupKey The contextGroupKey property
    */
    private ?string $contextGroupKey = null;
    
    /**
     * @var FieldSetConditionRuleDto_if|null $escapedIf The if property
    */
    private ?FieldSetConditionRuleDto_if $escapedIf = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<FieldSetConditionRuleDto_then>|null $then The then property
    */
    private ?array $then = null;
    
    /**
     * Instantiates a new FieldSetConditionRuleDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetConditionRuleDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetConditionRuleDto {
        return new FieldSetConditionRuleDto();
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
     * @return FieldSetConditionRuleDto_applyTo|null
    */
    public function getApplyTo(): ?FieldSetConditionRuleDto_applyTo {
        return $this->applyTo;
    }

    /**
     * Gets the contextGroupKey property value. The contextGroupKey property
     * @return string|null
    */
    public function getContextGroupKey(): ?string {
        return $this->contextGroupKey;
    }

    /**
     * Gets the if property value. The if property
     * @return FieldSetConditionRuleDto_if|null
    */
    public function getEscapedIf(): ?FieldSetConditionRuleDto_if {
        return $this->escapedIf;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applyTo' => fn(ParseNode $n) => $o->setApplyTo($n->getEnumValue(FieldSetConditionRuleDto_applyTo::class)),
            'contextGroupKey' => fn(ParseNode $n) => $o->setContextGroupKey($n->getStringValue()),
            'if' => fn(ParseNode $n) => $o->setEscapedIf($n->getObjectValue([FieldSetConditionRuleDto_if::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'then' => fn(ParseNode $n) => $o->setThen($n->getCollectionOfObjectValues([FieldSetConditionRuleDto_then::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the then property value. The then property
     * @return array<FieldSetConditionRuleDto_then>|null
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
     * @param FieldSetConditionRuleDto_applyTo|null $value Value to set for the applyTo property.
    */
    public function setApplyTo(?FieldSetConditionRuleDto_applyTo $value): void {
        $this->applyTo = $value;
    }

    /**
     * Sets the contextGroupKey property value. The contextGroupKey property
     * @param string|null $value Value to set for the contextGroupKey property.
    */
    public function setContextGroupKey(?string $value): void {
        $this->contextGroupKey = $value;
    }

    /**
     * Sets the if property value. The if property
     * @param FieldSetConditionRuleDto_if|null $value Value to set for the if property.
    */
    public function setEscapedIf(?FieldSetConditionRuleDto_if $value): void {
        $this->escapedIf = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the then property value. The then property
     * @param array<FieldSetConditionRuleDto_then>|null $value Value to set for the then property.
    */
    public function setThen(?array $value): void {
        $this->then = $value;
    }

}
