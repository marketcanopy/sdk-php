<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetGroupDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $addLabel The addLabel property
    */
    private ?string $addLabel = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var FieldSetGroupDto_hiddenIf|null $hiddenIf The hiddenIf property
    */
    private ?FieldSetGroupDto_hiddenIf $hiddenIf = null;
    
    /**
     * @var string|null $itemLabel The itemLabel property
    */
    private ?string $itemLabel = null;
    
    /**
     * @var array<FieldSetGroupItemDto>|null $items Group items (fieldId + flags + overrides)
    */
    private ?array $items = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var float|null $max The max property
    */
    private ?float $max = null;
    
    /**
     * @var float|null $min The min property
    */
    private ?float $min = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var FieldSetGroupPrefillDto|null $prefill The prefill property
    */
    private ?FieldSetGroupPrefillDto $prefill = null;
    
    /**
     * @var string|null $removeLabel The removeLabel property
    */
    private ?string $removeLabel = null;
    
    /**
     * @var FieldSetGroupDto_rendering|null $rendering Initial presentation mode for this repeatable group (FE derives runtime state from row completeness).
    */
    private ?FieldSetGroupDto_rendering $rendering = null;
    
    /**
     * @var bool|null $repeatable The repeatable property
    */
    private ?bool $repeatable = null;
    
    /**
     * @var FieldSetGroupDto_requiredIf|null $requiredIf The requiredIf property
    */
    private ?FieldSetGroupDto_requiredIf $requiredIf = null;
    
    /**
     * @var string|null $sectionKey The sectionKey property
    */
    private ?string $sectionKey = null;
    
    /**
     * Instantiates a new FieldSetGroupDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMax(10);
        $this->setMin(0);
        $this->setRepeatable(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetGroupDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetGroupDto {
        return new FieldSetGroupDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the addLabel property value. The addLabel property
     * @return string|null
    */
    public function getAddLabel(): ?string {
        return $this->addLabel;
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
            'addLabel' => fn(ParseNode $n) => $o->setAddLabel($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'hiddenIf' => fn(ParseNode $n) => $o->setHiddenIf($n->getObjectValue([FieldSetGroupDto_hiddenIf::class, 'createFromDiscriminatorValue'])),
            'itemLabel' => fn(ParseNode $n) => $o->setItemLabel($n->getStringValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FieldSetGroupItemDto::class, 'createFromDiscriminatorValue'])),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'prefill' => fn(ParseNode $n) => $o->setPrefill($n->getObjectValue([FieldSetGroupPrefillDto::class, 'createFromDiscriminatorValue'])),
            'removeLabel' => fn(ParseNode $n) => $o->setRemoveLabel($n->getStringValue()),
            'rendering' => fn(ParseNode $n) => $o->setRendering($n->getEnumValue(FieldSetGroupDto_rendering::class)),
            'repeatable' => fn(ParseNode $n) => $o->setRepeatable($n->getBooleanValue()),
            'requiredIf' => fn(ParseNode $n) => $o->setRequiredIf($n->getObjectValue([FieldSetGroupDto_requiredIf::class, 'createFromDiscriminatorValue'])),
            'sectionKey' => fn(ParseNode $n) => $o->setSectionKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the hiddenIf property value. The hiddenIf property
     * @return FieldSetGroupDto_hiddenIf|null
    */
    public function getHiddenIf(): ?FieldSetGroupDto_hiddenIf {
        return $this->hiddenIf;
    }

    /**
     * Gets the itemLabel property value. The itemLabel property
     * @return string|null
    */
    public function getItemLabel(): ?string {
        return $this->itemLabel;
    }

    /**
     * Gets the items property value. Group items (fieldId + flags + overrides)
     * @return array<FieldSetGroupItemDto>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the max property value. The max property
     * @return float|null
    */
    public function getMax(): ?float {
        return $this->max;
    }

    /**
     * Gets the min property value. The min property
     * @return float|null
    */
    public function getMin(): ?float {
        return $this->min;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the prefill property value. The prefill property
     * @return FieldSetGroupPrefillDto|null
    */
    public function getPrefill(): ?FieldSetGroupPrefillDto {
        return $this->prefill;
    }

    /**
     * Gets the removeLabel property value. The removeLabel property
     * @return string|null
    */
    public function getRemoveLabel(): ?string {
        return $this->removeLabel;
    }

    /**
     * Gets the rendering property value. Initial presentation mode for this repeatable group (FE derives runtime state from row completeness).
     * @return FieldSetGroupDto_rendering|null
    */
    public function getRendering(): ?FieldSetGroupDto_rendering {
        return $this->rendering;
    }

    /**
     * Gets the repeatable property value. The repeatable property
     * @return bool|null
    */
    public function getRepeatable(): ?bool {
        return $this->repeatable;
    }

    /**
     * Gets the requiredIf property value. The requiredIf property
     * @return FieldSetGroupDto_requiredIf|null
    */
    public function getRequiredIf(): ?FieldSetGroupDto_requiredIf {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('addLabel', $this->getAddLabel());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('hiddenIf', $this->getHiddenIf());
        $writer->writeStringValue('itemLabel', $this->getItemLabel());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeFloatValue('max', $this->getMax());
        $writer->writeFloatValue('min', $this->getMin());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('prefill', $this->getPrefill());
        $writer->writeStringValue('removeLabel', $this->getRemoveLabel());
        $writer->writeEnumValue('rendering', $this->getRendering());
        $writer->writeBooleanValue('repeatable', $this->getRepeatable());
        $writer->writeObjectValue('requiredIf', $this->getRequiredIf());
        $writer->writeStringValue('sectionKey', $this->getSectionKey());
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
     * Sets the addLabel property value. The addLabel property
     * @param string|null $value Value to set for the addLabel property.
    */
    public function setAddLabel(?string $value): void {
        $this->addLabel = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the hiddenIf property value. The hiddenIf property
     * @param FieldSetGroupDto_hiddenIf|null $value Value to set for the hiddenIf property.
    */
    public function setHiddenIf(?FieldSetGroupDto_hiddenIf $value): void {
        $this->hiddenIf = $value;
    }

    /**
     * Sets the itemLabel property value. The itemLabel property
     * @param string|null $value Value to set for the itemLabel property.
    */
    public function setItemLabel(?string $value): void {
        $this->itemLabel = $value;
    }

    /**
     * Sets the items property value. Group items (fieldId + flags + overrides)
     * @param array<FieldSetGroupItemDto>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param float|null $value Value to set for the max property.
    */
    public function setMax(?float $value): void {
        $this->max = $value;
    }

    /**
     * Sets the min property value. The min property
     * @param float|null $value Value to set for the min property.
    */
    public function setMin(?float $value): void {
        $this->min = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the prefill property value. The prefill property
     * @param FieldSetGroupPrefillDto|null $value Value to set for the prefill property.
    */
    public function setPrefill(?FieldSetGroupPrefillDto $value): void {
        $this->prefill = $value;
    }

    /**
     * Sets the removeLabel property value. The removeLabel property
     * @param string|null $value Value to set for the removeLabel property.
    */
    public function setRemoveLabel(?string $value): void {
        $this->removeLabel = $value;
    }

    /**
     * Sets the rendering property value. Initial presentation mode for this repeatable group (FE derives runtime state from row completeness).
     * @param FieldSetGroupDto_rendering|null $value Value to set for the rendering property.
    */
    public function setRendering(?FieldSetGroupDto_rendering $value): void {
        $this->rendering = $value;
    }

    /**
     * Sets the repeatable property value. The repeatable property
     * @param bool|null $value Value to set for the repeatable property.
    */
    public function setRepeatable(?bool $value): void {
        $this->repeatable = $value;
    }

    /**
     * Sets the requiredIf property value. The requiredIf property
     * @param FieldSetGroupDto_requiredIf|null $value Value to set for the requiredIf property.
    */
    public function setRequiredIf(?FieldSetGroupDto_requiredIf $value): void {
        $this->requiredIf = $value;
    }

    /**
     * Sets the sectionKey property value. The sectionKey property
     * @param string|null $value Value to set for the sectionKey property.
    */
    public function setSectionKey(?string $value): void {
        $this->sectionKey = $value;
    }

}
