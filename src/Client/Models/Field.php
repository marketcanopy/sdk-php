<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Field implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var Field_defaultValue|null $defaultValue Default value for form pre-population
    */
    private ?Field_defaultValue $defaultValue = null;
    
    /**
     * @var bool|null $deleted Whether this record is deleted
    */
    private ?bool $deleted = null;
    
    /**
     * @var DateTime|null $deletedAt When this record was deleted
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $deletedBy User who deleted this record
    */
    private ?string $deletedBy = null;
    
    /**
     * @var string|null $description Help text for UI
    */
    private ?string $description = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var FieldInputConfig|null $input The input property
    */
    private ?FieldInputConfig $input = null;
    
    /**
     * @var bool|null $isGlobal When true, this field is global and organizationId is not stored.
    */
    private ?bool $isGlobal = null;
    
    /**
     * @var string|null $key Unique, stable flat camelCase field key
    */
    private ?string $key = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<FieldOption>|null $options The options property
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
     * @var string|null $organizationId Organization ID (tenant boundary). Omitted when isGlobal=true.
    */
    private ?string $organizationId = null;
    
    /**
     * @var Field_sensitivity|null $sensitivity The sensitivity property
    */
    private ?Field_sensitivity $sensitivity = null;
    
    /**
     * @var Field_sourceRef|null $sourceRef The sourceRef property
    */
    private ?Field_sourceRef $sourceRef = null;
    
    /**
     * @var Field_status|null $status The status property
    */
    private ?Field_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new Field and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setIsGlobal(false);
        $this->setStatus(new Field_status('active'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Field
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Field {
        return new Field();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the defaultValue property value. Default value for form pre-population
     * @return Field_defaultValue|null
    */
    public function getDefaultValue(): ?Field_defaultValue {
        return $this->defaultValue;
    }

    /**
     * Gets the deleted property value. Whether this record is deleted
     * @return bool|null
    */
    public function getDeleted(): ?bool {
        return $this->deleted;
    }

    /**
     * Gets the deletedAt property value. When this record was deleted
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deletedBy property value. User who deleted this record
     * @return string|null
    */
    public function getDeletedBy(): ?string {
        return $this->deletedBy;
    }

    /**
     * Gets the description property value. Help text for UI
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'defaultValue' => fn(ParseNode $n) => $o->setDefaultValue($n->getObjectValue([Field_defaultValue::class, 'createFromDiscriminatorValue'])),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'input' => fn(ParseNode $n) => $o->setInput($n->getObjectValue([FieldInputConfig::class, 'createFromDiscriminatorValue'])),
            'isGlobal' => fn(ParseNode $n) => $o->setIsGlobal($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getCollectionOfObjectValues([FieldOption::class, 'createFromDiscriminatorValue'])),
            'optionsRefCollection' => fn(ParseNode $n) => $o->setOptionsRefCollection($n->getStringValue()),
            'optionsRefLabelField' => fn(ParseNode $n) => $o->setOptionsRefLabelField($n->getStringValue()),
            'optionsRefValueField' => fn(ParseNode $n) => $o->setOptionsRefValueField($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'sensitivity' => fn(ParseNode $n) => $o->setSensitivity($n->getEnumValue(Field_sensitivity::class)),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([Field_sourceRef::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Field_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the input property value. The input property
     * @return FieldInputConfig|null
    */
    public function getInput(): ?FieldInputConfig {
        return $this->input;
    }

    /**
     * Gets the isGlobal property value. When true, this field is global and organizationId is not stored.
     * @return bool|null
    */
    public function getIsGlobal(): ?bool {
        return $this->isGlobal;
    }

    /**
     * Gets the key property value. Unique, stable flat camelCase field key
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
     * @return array<FieldOption>|null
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
     * Gets the organizationId property value. Organization ID (tenant boundary). Omitted when isGlobal=true.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the sensitivity property value. The sensitivity property
     * @return Field_sensitivity|null
    */
    public function getSensitivity(): ?Field_sensitivity {
        return $this->sensitivity;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return Field_sourceRef|null
    */
    public function getSourceRef(): ?Field_sourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the status property value. The status property
     * @return Field_status|null
    */
    public function getStatus(): ?Field_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeObjectValue('defaultValue', $this->getDefaultValue());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('input', $this->getInput());
        $writer->writeBooleanValue('isGlobal', $this->getIsGlobal());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('options', $this->getOptions());
        $writer->writeStringValue('optionsRefCollection', $this->getOptionsRefCollection());
        $writer->writeStringValue('optionsRefLabelField', $this->getOptionsRefLabelField());
        $writer->writeStringValue('optionsRefValueField', $this->getOptionsRefValueField());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeEnumValue('sensitivity', $this->getSensitivity());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the defaultValue property value. Default value for form pre-population
     * @param Field_defaultValue|null $value Value to set for the defaultValue property.
    */
    public function setDefaultValue(?Field_defaultValue $value): void {
        $this->defaultValue = $value;
    }

    /**
     * Sets the deleted property value. Whether this record is deleted
     * @param bool|null $value Value to set for the deleted property.
    */
    public function setDeleted(?bool $value): void {
        $this->deleted = $value;
    }

    /**
     * Sets the deletedAt property value. When this record was deleted
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deletedBy property value. User who deleted this record
     * @param string|null $value Value to set for the deletedBy property.
    */
    public function setDeletedBy(?string $value): void {
        $this->deletedBy = $value;
    }

    /**
     * Sets the description property value. Help text for UI
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the input property value. The input property
     * @param FieldInputConfig|null $value Value to set for the input property.
    */
    public function setInput(?FieldInputConfig $value): void {
        $this->input = $value;
    }

    /**
     * Sets the isGlobal property value. When true, this field is global and organizationId is not stored.
     * @param bool|null $value Value to set for the isGlobal property.
    */
    public function setIsGlobal(?bool $value): void {
        $this->isGlobal = $value;
    }

    /**
     * Sets the key property value. Unique, stable flat camelCase field key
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
     * @param array<FieldOption>|null $value Value to set for the options property.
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
     * Sets the organizationId property value. Organization ID (tenant boundary). Omitted when isGlobal=true.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the sensitivity property value. The sensitivity property
     * @param Field_sensitivity|null $value Value to set for the sensitivity property.
    */
    public function setSensitivity(?Field_sensitivity $value): void {
        $this->sensitivity = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param Field_sourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?Field_sourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Field_status|null $value Value to set for the status property.
    */
    public function setStatus(?Field_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

}
