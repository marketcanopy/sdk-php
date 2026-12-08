<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FieldSetItem_fieldId|null $fieldId Reference to a Field. When populated (via `include=fields`), this field contains the full Field object.
    */
    private ?FieldSetItem_fieldId $fieldId = null;
    
    /**
     * @var bool|null $hidden The hidden property
    */
    private ?bool $hidden = null;
    
    /**
     * @var FieldSetItem_hiddenIf|null $hiddenIf The hiddenIf property
    */
    private ?FieldSetItem_hiddenIf $hiddenIf = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var FieldSetItemOverrides|null $overrides The overrides property
    */
    private ?FieldSetItemOverrides $overrides = null;
    
    /**
     * @var FieldSetItem_prefill|null $prefill Declarative pre-fill from PrefillContext: path string, path string[], { path }, or { literal }
    */
    private ?FieldSetItem_prefill $prefill = null;
    
    /**
     * @var bool|null $readOnly The readOnly property
    */
    private ?bool $readOnly = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var string|null $requiredAtStageId Optional stage reference for when this field becomes required (when required=true). If omitted, requiredness is not stage-gated.
    */
    private ?string $requiredAtStageId = null;
    
    /**
     * @var FieldSetItem_requiredIf|null $requiredIf The requiredIf property
    */
    private ?FieldSetItem_requiredIf $requiredIf = null;
    
    /**
     * @var string|null $sectionKey The sectionKey property
    */
    private ?string $sectionKey = null;
    
    /**
     * @var bool|null $urlPrefillable The urlPrefillable property
    */
    private ?bool $urlPrefillable = null;
    
    /**
     * Instantiates a new FieldSetItem and sets the default values.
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
     * @return FieldSetItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetItem {
        return new FieldSetItem();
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
            'fieldId' => fn(ParseNode $n) => $o->setFieldId($n->getObjectValue([FieldSetItem_fieldId::class, 'createFromDiscriminatorValue'])),
            'hidden' => fn(ParseNode $n) => $o->setHidden($n->getBooleanValue()),
            'hiddenIf' => fn(ParseNode $n) => $o->setHiddenIf($n->getObjectValue([FieldSetItem_hiddenIf::class, 'createFromDiscriminatorValue'])),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'overrides' => fn(ParseNode $n) => $o->setOverrides($n->getObjectValue([FieldSetItemOverrides::class, 'createFromDiscriminatorValue'])),
            'prefill' => fn(ParseNode $n) => $o->setPrefill($n->getObjectValue([FieldSetItem_prefill::class, 'createFromDiscriminatorValue'])),
            'readOnly' => fn(ParseNode $n) => $o->setReadOnly($n->getBooleanValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'requiredAtStageId' => fn(ParseNode $n) => $o->setRequiredAtStageId($n->getStringValue()),
            'requiredIf' => fn(ParseNode $n) => $o->setRequiredIf($n->getObjectValue([FieldSetItem_requiredIf::class, 'createFromDiscriminatorValue'])),
            'sectionKey' => fn(ParseNode $n) => $o->setSectionKey($n->getStringValue()),
            'urlPrefillable' => fn(ParseNode $n) => $o->setUrlPrefillable($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the fieldId property value. Reference to a Field. When populated (via `include=fields`), this field contains the full Field object.
     * @return FieldSetItem_fieldId|null
    */
    public function getFieldId(): ?FieldSetItem_fieldId {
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
     * @return FieldSetItem_hiddenIf|null
    */
    public function getHiddenIf(): ?FieldSetItem_hiddenIf {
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
     * @return FieldSetItemOverrides|null
    */
    public function getOverrides(): ?FieldSetItemOverrides {
        return $this->overrides;
    }

    /**
     * Gets the prefill property value. Declarative pre-fill from PrefillContext: path string, path string[], { path }, or { literal }
     * @return FieldSetItem_prefill|null
    */
    public function getPrefill(): ?FieldSetItem_prefill {
        return $this->prefill;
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
     * Gets the requiredAtStageId property value. Optional stage reference for when this field becomes required (when required=true). If omitted, requiredness is not stage-gated.
     * @return string|null
    */
    public function getRequiredAtStageId(): ?string {
        return $this->requiredAtStageId;
    }

    /**
     * Gets the requiredIf property value. The requiredIf property
     * @return FieldSetItem_requiredIf|null
    */
    public function getRequiredIf(): ?FieldSetItem_requiredIf {
        return $this->requiredIf;
    }

    /**
     * Gets the sectionKey property value. The sectionKey property
     * @return string|null
    */
    public function getSectionKey(): ?string {
        return $this->sectionKey;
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
        $writer->writeObjectValue('fieldId', $this->getFieldId());
        $writer->writeBooleanValue('hidden', $this->getHidden());
        $writer->writeObjectValue('hiddenIf', $this->getHiddenIf());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('overrides', $this->getOverrides());
        $writer->writeObjectValue('prefill', $this->getPrefill());
        $writer->writeBooleanValue('readOnly', $this->getReadOnly());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeStringValue('requiredAtStageId', $this->getRequiredAtStageId());
        $writer->writeObjectValue('requiredIf', $this->getRequiredIf());
        $writer->writeStringValue('sectionKey', $this->getSectionKey());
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
     * Sets the fieldId property value. Reference to a Field. When populated (via `include=fields`), this field contains the full Field object.
     * @param FieldSetItem_fieldId|null $value Value to set for the fieldId property.
    */
    public function setFieldId(?FieldSetItem_fieldId $value): void {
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
     * @param FieldSetItem_hiddenIf|null $value Value to set for the hiddenIf property.
    */
    public function setHiddenIf(?FieldSetItem_hiddenIf $value): void {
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
     * @param FieldSetItemOverrides|null $value Value to set for the overrides property.
    */
    public function setOverrides(?FieldSetItemOverrides $value): void {
        $this->overrides = $value;
    }

    /**
     * Sets the prefill property value. Declarative pre-fill from PrefillContext: path string, path string[], { path }, or { literal }
     * @param FieldSetItem_prefill|null $value Value to set for the prefill property.
    */
    public function setPrefill(?FieldSetItem_prefill $value): void {
        $this->prefill = $value;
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
     * Sets the requiredAtStageId property value. Optional stage reference for when this field becomes required (when required=true). If omitted, requiredness is not stage-gated.
     * @param string|null $value Value to set for the requiredAtStageId property.
    */
    public function setRequiredAtStageId(?string $value): void {
        $this->requiredAtStageId = $value;
    }

    /**
     * Sets the requiredIf property value. The requiredIf property
     * @param FieldSetItem_requiredIf|null $value Value to set for the requiredIf property.
    */
    public function setRequiredIf(?FieldSetItem_requiredIf $value): void {
        $this->requiredIf = $value;
    }

    /**
     * Sets the sectionKey property value. The sectionKey property
     * @param string|null $value Value to set for the sectionKey property.
    */
    public function setSectionKey(?string $value): void {
        $this->sectionKey = $value;
    }

    /**
     * Sets the urlPrefillable property value. The urlPrefillable property
     * @param bool|null $value Value to set for the urlPrefillable property.
    */
    public function setUrlPrefillable(?bool $value): void {
        $this->urlPrefillable = $value;
    }

}
