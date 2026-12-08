<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateField implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdateField_defaultValue|null $defaultValue Default value for form pre-population
    */
    private ?UpdateField_defaultValue $defaultValue = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var FieldInputConfigDto|null $input The input property
    */
    private ?FieldInputConfigDto $input = null;
    
    /**
     * @var bool|null $isGlobal When true, create a global field (organizationId is not stored). Requires fields.manage.
    */
    private ?bool $isGlobal = null;
    
    /**
     * @var string|null $key Flat camelCase leaf key with no dots or spaces
    */
    private ?string $key = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<FieldOptionDto>|null $options The options property
    */
    private ?array $options = null;
    
    /**
     * @var string|null $optionsRefCollection The optionsRefCollection property
    */
    private ?string $optionsRefCollection = null;
    
    /**
     * @var string|null $optionsRefLabelField The optionsRefLabelField property
    */
    private ?string $optionsRefLabelField = null;
    
    /**
     * @var string|null $optionsRefValueField The optionsRefValueField property
    */
    private ?string $optionsRefValueField = null;
    
    /**
     * @var UpdateField_sensitivity|null $sensitivity The sensitivity property
    */
    private ?UpdateField_sensitivity $sensitivity = null;
    
    /**
     * @var UpdateField_sourceRef|null $sourceRef The sourceRef property
    */
    private ?UpdateField_sourceRef $sourceRef = null;
    
    /**
     * @var UpdateField_status|null $status Defaults to active if not provided
    */
    private ?UpdateField_status $status = null;
    
    /**
     * Instantiates a new UpdateField and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsGlobal(false);
        $this->setStatus(new UpdateField_status('active'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateField
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateField {
        return new UpdateField();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultValue property value. Default value for form pre-population
     * @return UpdateField_defaultValue|null
    */
    public function getDefaultValue(): ?UpdateField_defaultValue {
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
            'defaultValue' => fn(ParseNode $n) => $o->setDefaultValue($n->getObjectValue([UpdateField_defaultValue::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'input' => fn(ParseNode $n) => $o->setInput($n->getObjectValue([FieldInputConfigDto::class, 'createFromDiscriminatorValue'])),
            'isGlobal' => fn(ParseNode $n) => $o->setIsGlobal($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getCollectionOfObjectValues([FieldOptionDto::class, 'createFromDiscriminatorValue'])),
            'optionsRefCollection' => fn(ParseNode $n) => $o->setOptionsRefCollection($n->getStringValue()),
            'optionsRefLabelField' => fn(ParseNode $n) => $o->setOptionsRefLabelField($n->getStringValue()),
            'optionsRefValueField' => fn(ParseNode $n) => $o->setOptionsRefValueField($n->getStringValue()),
            'sensitivity' => fn(ParseNode $n) => $o->setSensitivity($n->getEnumValue(UpdateField_sensitivity::class)),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([UpdateField_sourceRef::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateField_status::class)),
        ];
    }

    /**
     * Gets the input property value. The input property
     * @return FieldInputConfigDto|null
    */
    public function getInput(): ?FieldInputConfigDto {
        return $this->input;
    }

    /**
     * Gets the isGlobal property value. When true, create a global field (organizationId is not stored). Requires fields.manage.
     * @return bool|null
    */
    public function getIsGlobal(): ?bool {
        return $this->isGlobal;
    }

    /**
     * Gets the key property value. Flat camelCase leaf key with no dots or spaces
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the options property value. The options property
     * @return array<FieldOptionDto>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Gets the optionsRefCollection property value. The optionsRefCollection property
     * @return string|null
    */
    public function getOptionsRefCollection(): ?string {
        return $this->optionsRefCollection;
    }

    /**
     * Gets the optionsRefLabelField property value. The optionsRefLabelField property
     * @return string|null
    */
    public function getOptionsRefLabelField(): ?string {
        return $this->optionsRefLabelField;
    }

    /**
     * Gets the optionsRefValueField property value. The optionsRefValueField property
     * @return string|null
    */
    public function getOptionsRefValueField(): ?string {
        return $this->optionsRefValueField;
    }

    /**
     * Gets the sensitivity property value. The sensitivity property
     * @return UpdateField_sensitivity|null
    */
    public function getSensitivity(): ?UpdateField_sensitivity {
        return $this->sensitivity;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return UpdateField_sourceRef|null
    */
    public function getSourceRef(): ?UpdateField_sourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the status property value. Defaults to active if not provided
     * @return UpdateField_status|null
    */
    public function getStatus(): ?UpdateField_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('defaultValue', $this->getDefaultValue());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('input', $this->getInput());
        $writer->writeBooleanValue('isGlobal', $this->getIsGlobal());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('options', $this->getOptions());
        $writer->writeStringValue('optionsRefCollection', $this->getOptionsRefCollection());
        $writer->writeStringValue('optionsRefLabelField', $this->getOptionsRefLabelField());
        $writer->writeStringValue('optionsRefValueField', $this->getOptionsRefValueField());
        $writer->writeEnumValue('sensitivity', $this->getSensitivity());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the defaultValue property value. Default value for form pre-population
     * @param UpdateField_defaultValue|null $value Value to set for the defaultValue property.
    */
    public function setDefaultValue(?UpdateField_defaultValue $value): void {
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
     * Sets the input property value. The input property
     * @param FieldInputConfigDto|null $value Value to set for the input property.
    */
    public function setInput(?FieldInputConfigDto $value): void {
        $this->input = $value;
    }

    /**
     * Sets the isGlobal property value. When true, create a global field (organizationId is not stored). Requires fields.manage.
     * @param bool|null $value Value to set for the isGlobal property.
    */
    public function setIsGlobal(?bool $value): void {
        $this->isGlobal = $value;
    }

    /**
     * Sets the key property value. Flat camelCase leaf key with no dots or spaces
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the options property value. The options property
     * @param array<FieldOptionDto>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

    /**
     * Sets the optionsRefCollection property value. The optionsRefCollection property
     * @param string|null $value Value to set for the optionsRefCollection property.
    */
    public function setOptionsRefCollection(?string $value): void {
        $this->optionsRefCollection = $value;
    }

    /**
     * Sets the optionsRefLabelField property value. The optionsRefLabelField property
     * @param string|null $value Value to set for the optionsRefLabelField property.
    */
    public function setOptionsRefLabelField(?string $value): void {
        $this->optionsRefLabelField = $value;
    }

    /**
     * Sets the optionsRefValueField property value. The optionsRefValueField property
     * @param string|null $value Value to set for the optionsRefValueField property.
    */
    public function setOptionsRefValueField(?string $value): void {
        $this->optionsRefValueField = $value;
    }

    /**
     * Sets the sensitivity property value. The sensitivity property
     * @param UpdateField_sensitivity|null $value Value to set for the sensitivity property.
    */
    public function setSensitivity(?UpdateField_sensitivity $value): void {
        $this->sensitivity = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param UpdateField_sourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?UpdateField_sourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the status property value. Defaults to active if not provided
     * @param UpdateField_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateField_status $value): void {
        $this->status = $value;
    }

}
