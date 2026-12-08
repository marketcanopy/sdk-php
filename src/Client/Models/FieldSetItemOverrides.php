<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetItemOverrides implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FieldSetItemOverrides_computedValue|null $computedValue Computed value configuration
    */
    private ?FieldSetItemOverrides_computedValue $computedValue = null;
    
    /**
     * @var FieldSetItemOverrides_computeWhen|null $computeWhen The computeWhen property
    */
    private ?FieldSetItemOverrides_computeWhen $computeWhen = null;
    
    /**
     * @var FieldSetItemOverrides_defaultValue|null $defaultValue Static default value
    */
    private ?FieldSetItemOverrides_defaultValue $defaultValue = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $hint The hint property
    */
    private ?string $hint = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<FieldSetItemOverrides_options>|null $options Override options for select-like inputs
    */
    private ?array $options = null;
    
    /**
     * @var FieldSetItemOverrides_validation|null $validation Validation constraints (e.g., { minDate: "today" })
    */
    private ?FieldSetItemOverrides_validation $validation = null;
    
    /**
     * Instantiates a new FieldSetItemOverrides and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetItemOverrides
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetItemOverrides {
        return new FieldSetItemOverrides();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the computedValue property value. Computed value configuration
     * @return FieldSetItemOverrides_computedValue|null
    */
    public function getComputedValue(): ?FieldSetItemOverrides_computedValue {
        return $this->computedValue;
    }

    /**
     * Gets the computeWhen property value. The computeWhen property
     * @return FieldSetItemOverrides_computeWhen|null
    */
    public function getComputeWhen(): ?FieldSetItemOverrides_computeWhen {
        return $this->computeWhen;
    }

    /**
     * Gets the defaultValue property value. Static default value
     * @return FieldSetItemOverrides_defaultValue|null
    */
    public function getDefaultValue(): ?FieldSetItemOverrides_defaultValue {
        return $this->defaultValue;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'computedValue' => fn(ParseNode $n) => $o->setComputedValue($n->getObjectValue([FieldSetItemOverrides_computedValue::class, 'createFromDiscriminatorValue'])),
            'computeWhen' => fn(ParseNode $n) => $o->setComputeWhen($n->getEnumValue(FieldSetItemOverrides_computeWhen::class)),
            'defaultValue' => fn(ParseNode $n) => $o->setDefaultValue($n->getObjectValue([FieldSetItemOverrides_defaultValue::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'hint' => fn(ParseNode $n) => $o->setHint($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getCollectionOfObjectValues([FieldSetItemOverrides_options::class, 'createFromDiscriminatorValue'])),
            'validation' => fn(ParseNode $n) => $o->setValidation($n->getObjectValue([FieldSetItemOverrides_validation::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the hint property value. The hint property
     * @return string|null
    */
    public function getHint(): ?string {
        return $this->hint;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the options property value. Override options for select-like inputs
     * @return array<FieldSetItemOverrides_options>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Gets the validation property value. Validation constraints (e.g., { minDate: "today" })
     * @return FieldSetItemOverrides_validation|null
    */
    public function getValidation(): ?FieldSetItemOverrides_validation {
        return $this->validation;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('computedValue', $this->getComputedValue());
        $writer->writeEnumValue('computeWhen', $this->getComputeWhen());
        $writer->writeObjectValue('defaultValue', $this->getDefaultValue());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('hint', $this->getHint());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('options', $this->getOptions());
        $writer->writeObjectValue('validation', $this->getValidation());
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
     * Sets the computedValue property value. Computed value configuration
     * @param FieldSetItemOverrides_computedValue|null $value Value to set for the computedValue property.
    */
    public function setComputedValue(?FieldSetItemOverrides_computedValue $value): void {
        $this->computedValue = $value;
    }

    /**
     * Sets the computeWhen property value. The computeWhen property
     * @param FieldSetItemOverrides_computeWhen|null $value Value to set for the computeWhen property.
    */
    public function setComputeWhen(?FieldSetItemOverrides_computeWhen $value): void {
        $this->computeWhen = $value;
    }

    /**
     * Sets the defaultValue property value. Static default value
     * @param FieldSetItemOverrides_defaultValue|null $value Value to set for the defaultValue property.
    */
    public function setDefaultValue(?FieldSetItemOverrides_defaultValue $value): void {
        $this->defaultValue = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the hint property value. The hint property
     * @param string|null $value Value to set for the hint property.
    */
    public function setHint(?string $value): void {
        $this->hint = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the options property value. Override options for select-like inputs
     * @param array<FieldSetItemOverrides_options>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

    /**
     * Sets the validation property value. Validation constraints (e.g., { minDate: "today" })
     * @param FieldSetItemOverrides_validation|null $value Value to set for the validation property.
    */
    public function setValidation(?FieldSetItemOverrides_validation $value): void {
        $this->validation = $value;
    }

}
