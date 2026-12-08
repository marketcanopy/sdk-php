<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetGroupItemDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fieldId The fieldId property
    */
    private ?string $fieldId = null;
    
    /**
     * @var bool|null $hidden The hidden property
    */
    private ?bool $hidden = null;
    
    /**
     * @var FieldSetGroupItemDto_hiddenIf|null $hiddenIf The hiddenIf property
    */
    private ?FieldSetGroupItemDto_hiddenIf $hiddenIf = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var FieldSetGroupItemDto_overrides|null $overrides The overrides property
    */
    private ?FieldSetGroupItemDto_overrides $overrides = null;
    
    /**
     * @var bool|null $readOnly The readOnly property
    */
    private ?bool $readOnly = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var string|null $requiredAtStageId Optional required-at stageId. Field becomes required once currentStage.order >= requiredAtStage.order.
    */
    private ?string $requiredAtStageId = null;
    
    /**
     * @var FieldSetGroupItemDto_requiredIf|null $requiredIf The requiredIf property
    */
    private ?FieldSetGroupItemDto_requiredIf $requiredIf = null;
    
    /**
     * @var bool|null $urlPrefillable The urlPrefillable property
    */
    private ?bool $urlPrefillable = null;
    
    /**
     * Instantiates a new FieldSetGroupItemDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setHidden(false);
        $this->setReadOnly(false);
        $this->setRequired(false);
        $this->setUrlPrefillable(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetGroupItemDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetGroupItemDto {
        return new FieldSetGroupItemDto();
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
            'fieldId' => fn(ParseNode $n) => $o->setFieldId($n->getStringValue()),
            'hidden' => fn(ParseNode $n) => $o->setHidden($n->getBooleanValue()),
            'hiddenIf' => fn(ParseNode $n) => $o->setHiddenIf($n->getObjectValue([FieldSetGroupItemDto_hiddenIf::class, 'createFromDiscriminatorValue'])),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'overrides' => fn(ParseNode $n) => $o->setOverrides($n->getObjectValue([FieldSetGroupItemDto_overrides::class, 'createFromDiscriminatorValue'])),
            'readOnly' => fn(ParseNode $n) => $o->setReadOnly($n->getBooleanValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'requiredAtStageId' => fn(ParseNode $n) => $o->setRequiredAtStageId($n->getStringValue()),
            'requiredIf' => fn(ParseNode $n) => $o->setRequiredIf($n->getObjectValue([FieldSetGroupItemDto_requiredIf::class, 'createFromDiscriminatorValue'])),
            'urlPrefillable' => fn(ParseNode $n) => $o->setUrlPrefillable($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the fieldId property value. The fieldId property
     * @return string|null
    */
    public function getFieldId(): ?string {
        return $this->fieldId;
    }

    /**
     * Gets the hidden property value. The hidden property
     * @return bool|null
    */
    public function getHidden(): ?bool {
        return $this->hidden;
    }

    /**
     * Gets the hiddenIf property value. The hiddenIf property
     * @return FieldSetGroupItemDto_hiddenIf|null
    */
    public function getHiddenIf(): ?FieldSetGroupItemDto_hiddenIf {
        return $this->hiddenIf;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the overrides property value. The overrides property
     * @return FieldSetGroupItemDto_overrides|null
    */
    public function getOverrides(): ?FieldSetGroupItemDto_overrides {
        return $this->overrides;
    }

    /**
     * Gets the readOnly property value. The readOnly property
     * @return bool|null
    */
    public function getReadOnly(): ?bool {
        return $this->readOnly;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Gets the requiredAtStageId property value. Optional required-at stageId. Field becomes required once currentStage.order >= requiredAtStage.order.
     * @return string|null
    */
    public function getRequiredAtStageId(): ?string {
        return $this->requiredAtStageId;
    }

    /**
     * Gets the requiredIf property value. The requiredIf property
     * @return FieldSetGroupItemDto_requiredIf|null
    */
    public function getRequiredIf(): ?FieldSetGroupItemDto_requiredIf {
        return $this->requiredIf;
    }

    /**
     * Gets the urlPrefillable property value. The urlPrefillable property
     * @return bool|null
    */
    public function getUrlPrefillable(): ?bool {
        return $this->urlPrefillable;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fieldId', $this->getFieldId());
        $writer->writeBooleanValue('hidden', $this->getHidden());
        $writer->writeObjectValue('hiddenIf', $this->getHiddenIf());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('overrides', $this->getOverrides());
        $writer->writeBooleanValue('readOnly', $this->getReadOnly());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeStringValue('requiredAtStageId', $this->getRequiredAtStageId());
        $writer->writeObjectValue('requiredIf', $this->getRequiredIf());
        $writer->writeBooleanValue('urlPrefillable', $this->getUrlPrefillable());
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
     * Sets the fieldId property value. The fieldId property
     * @param string|null $value Value to set for the fieldId property.
    */
    public function setFieldId(?string $value): void {
        $this->fieldId = $value;
    }

    /**
     * Sets the hidden property value. The hidden property
     * @param bool|null $value Value to set for the hidden property.
    */
    public function setHidden(?bool $value): void {
        $this->hidden = $value;
    }

    /**
     * Sets the hiddenIf property value. The hiddenIf property
     * @param FieldSetGroupItemDto_hiddenIf|null $value Value to set for the hiddenIf property.
    */
    public function setHiddenIf(?FieldSetGroupItemDto_hiddenIf $value): void {
        $this->hiddenIf = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the overrides property value. The overrides property
     * @param FieldSetGroupItemDto_overrides|null $value Value to set for the overrides property.
    */
    public function setOverrides(?FieldSetGroupItemDto_overrides $value): void {
        $this->overrides = $value;
    }

    /**
     * Sets the readOnly property value. The readOnly property
     * @param bool|null $value Value to set for the readOnly property.
    */
    public function setReadOnly(?bool $value): void {
        $this->readOnly = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the requiredAtStageId property value. Optional required-at stageId. Field becomes required once currentStage.order >= requiredAtStage.order.
     * @param string|null $value Value to set for the requiredAtStageId property.
    */
    public function setRequiredAtStageId(?string $value): void {
        $this->requiredAtStageId = $value;
    }

    /**
     * Sets the requiredIf property value. The requiredIf property
     * @param FieldSetGroupItemDto_requiredIf|null $value Value to set for the requiredIf property.
    */
    public function setRequiredIf(?FieldSetGroupItemDto_requiredIf $value): void {
        $this->requiredIf = $value;
    }

    /**
     * Sets the urlPrefillable property value. The urlPrefillable property
     * @param bool|null $value Value to set for the urlPrefillable property.
    */
    public function setUrlPrefillable(?bool $value): void {
        $this->urlPrefillable = $value;
    }

}
