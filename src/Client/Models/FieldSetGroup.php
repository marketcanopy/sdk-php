<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetGroup implements AdditionalDataHolder, Parsable 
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
     * @var FieldSetGroup_hiddenIf|null $hiddenIf When set and this condition evaluates true, the entire group is hidden and not required. Same DSL as FieldSetGroupItem.hiddenIf.
    */
    private ?FieldSetGroup_hiddenIf $hiddenIf = null;
    
    /**
     * @var string|null $itemLabel The itemLabel property
    */
    private ?string $itemLabel = null;
    
    /**
     * @var array<FieldSetGroupItem>|null $items The items property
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
     * @var FieldSetGroupPrefill|null $prefill The prefill property
    */
    private ?FieldSetGroupPrefill $prefill = null;
    
    /**
     * @var string|null $removeLabel The removeLabel property
    */
    private ?string $removeLabel = null;
    
    /**
     * @var FieldSetGroup_rendering|null $rendering Initial presentation mode for this repeatable group (FE derives runtime state from row completeness).
    */
    private ?FieldSetGroup_rendering $rendering = null;
    
    /**
     * @var bool|null $repeatable The repeatable property
    */
    private ?bool $repeatable = null;
    
    /**
     * @var FieldSetGroup_requiredIf|null $requiredIf When set, the group requires at least one row only while this condition evaluates true (e.g. bond amount above the instant-issue limit). Same DSL as FieldSetGroupItem.requiredIf.
    */
    private ?FieldSetGroup_requiredIf $requiredIf = null;
    
    /**
     * @var string|null $sectionKey The sectionKey property
    */
    private ?string $sectionKey = null;
    
    /**
     * Instantiates a new FieldSetGroup and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRepeatable(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetGroup
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetGroup {
        return new FieldSetGroup();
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
            'hiddenIf' => fn(ParseNode $n) => $o->setHiddenIf($n->getObjectValue([FieldSetGroup_hiddenIf::class, 'createFromDiscriminatorValue'])),
            'itemLabel' => fn(ParseNode $n) => $o->setItemLabel($n->getStringValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FieldSetGroupItem::class, 'createFromDiscriminatorValue'])),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'prefill' => fn(ParseNode $n) => $o->setPrefill($n->getObjectValue([FieldSetGroupPrefill::class, 'createFromDiscriminatorValue'])),
            'removeLabel' => fn(ParseNode $n) => $o->setRemoveLabel($n->getStringValue()),
            'rendering' => fn(ParseNode $n) => $o->setRendering($n->getEnumValue(FieldSetGroup_rendering::class)),
            'repeatable' => fn(ParseNode $n) => $o->setRepeatable($n->getBooleanValue()),
            'requiredIf' => fn(ParseNode $n) => $o->setRequiredIf($n->getObjectValue([FieldSetGroup_requiredIf::class, 'createFromDiscriminatorValue'])),
            'sectionKey' => fn(ParseNode $n) => $o->setSectionKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the hiddenIf property value. When set and this condition evaluates true, the entire group is hidden and not required. Same DSL as FieldSetGroupItem.hiddenIf.
     * @return FieldSetGroup_hiddenIf|null
    */
    public function getHiddenIf(): ?FieldSetGroup_hiddenIf {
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
     * Gets the items property value. The items property
     * @return array<FieldSetGroupItem>|null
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
     * @return FieldSetGroupPrefill|null
    */
    public function getPrefill(): ?FieldSetGroupPrefill {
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
     * @return FieldSetGroup_rendering|null
    */
    public function getRendering(): ?FieldSetGroup_rendering {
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
     * Gets the requiredIf property value. When set, the group requires at least one row only while this condition evaluates true (e.g. bond amount above the instant-issue limit). Same DSL as FieldSetGroupItem.requiredIf.
     * @return FieldSetGroup_requiredIf|null
    */
    public function getRequiredIf(): ?FieldSetGroup_requiredIf {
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
     * Sets the hiddenIf property value. When set and this condition evaluates true, the entire group is hidden and not required. Same DSL as FieldSetGroupItem.hiddenIf.
     * @param FieldSetGroup_hiddenIf|null $value Value to set for the hiddenIf property.
    */
    public function setHiddenIf(?FieldSetGroup_hiddenIf $value): void {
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
     * Sets the items property value. The items property
     * @param array<FieldSetGroupItem>|null $value Value to set for the items property.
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
     * @param FieldSetGroupPrefill|null $value Value to set for the prefill property.
    */
    public function setPrefill(?FieldSetGroupPrefill $value): void {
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
     * @param FieldSetGroup_rendering|null $value Value to set for the rendering property.
    */
    public function setRendering(?FieldSetGroup_rendering $value): void {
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
     * Sets the requiredIf property value. When set, the group requires at least one row only while this condition evaluates true (e.g. bond amount above the instant-issue limit). Same DSL as FieldSetGroupItem.requiredIf.
     * @param FieldSetGroup_requiredIf|null $value Value to set for the requiredIf property.
    */
    public function setRequiredIf(?FieldSetGroup_requiredIf $value): void {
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
