<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EmailTemplateListItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NexusServices|null $contextType The contextType property
    */
    private ?NexusServices $contextType = null;
    
    /**
     * @var bool|null $hasUpdate The hasUpdate property
    */
    private ?bool $hasUpdate = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isCustomized The isCustomized property
    */
    private ?bool $isCustomized = null;
    
    /**
     * @var bool|null $isSystem The isSystem property
    */
    private ?bool $isSystem = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $parentTemplateId The parentTemplateId property
    */
    private ?string $parentTemplateId = null;
    
    /**
     * @var float|null $parentVersion The parentVersion property
    */
    private ?float $parentVersion = null;
    
    /**
     * @var EmailTemplateType|null $type The type property
    */
    private ?EmailTemplateType $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var float|null $version The version property
    */
    private ?float $version = null;
    
    /**
     * Instantiates a new EmailTemplateListItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setHasUpdate(false);
        $this->setIsCustomized(false);
        $this->setIsSystem(false);
        $this->setVersion(1);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmailTemplateListItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmailTemplateListItem {
        return new EmailTemplateListItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contextType property value. The contextType property
     * @return NexusServices|null
    */
    public function getContextType(): ?NexusServices {
        return $this->contextType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contextType' => fn(ParseNode $n) => $o->setContextType($n->getEnumValue(NexusServices::class)),
            'hasUpdate' => fn(ParseNode $n) => $o->setHasUpdate($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isCustomized' => fn(ParseNode $n) => $o->setIsCustomized($n->getBooleanValue()),
            'isSystem' => fn(ParseNode $n) => $o->setIsSystem($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentTemplateId' => fn(ParseNode $n) => $o->setParentTemplateId($n->getStringValue()),
            'parentVersion' => fn(ParseNode $n) => $o->setParentVersion($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(EmailTemplateType::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getFloatValue()),
        ];
    }

    /**
     * Gets the hasUpdate property value. The hasUpdate property
     * @return bool|null
    */
    public function getHasUpdate(): ?bool {
        return $this->hasUpdate;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isCustomized property value. The isCustomized property
     * @return bool|null
    */
    public function getIsCustomized(): ?bool {
        return $this->isCustomized;
    }

    /**
     * Gets the isSystem property value. The isSystem property
     * @return bool|null
    */
    public function getIsSystem(): ?bool {
        return $this->isSystem;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentTemplateId property value. The parentTemplateId property
     * @return string|null
    */
    public function getParentTemplateId(): ?string {
        return $this->parentTemplateId;
    }

    /**
     * Gets the parentVersion property value. The parentVersion property
     * @return float|null
    */
    public function getParentVersion(): ?float {
        return $this->parentVersion;
    }

    /**
     * Gets the type property value. The type property
     * @return EmailTemplateType|null
    */
    public function getType(): ?EmailTemplateType {
        return $this->type;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the version property value. The version property
     * @return float|null
    */
    public function getVersion(): ?float {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('contextType', $this->getContextType());
        $writer->writeBooleanValue('hasUpdate', $this->getHasUpdate());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isCustomized', $this->getIsCustomized());
        $writer->writeBooleanValue('isSystem', $this->getIsSystem());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('parentTemplateId', $this->getParentTemplateId());
        $writer->writeFloatValue('parentVersion', $this->getParentVersion());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeFloatValue('version', $this->getVersion());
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
     * Sets the contextType property value. The contextType property
     * @param NexusServices|null $value Value to set for the contextType property.
    */
    public function setContextType(?NexusServices $value): void {
        $this->contextType = $value;
    }

    /**
     * Sets the hasUpdate property value. The hasUpdate property
     * @param bool|null $value Value to set for the hasUpdate property.
    */
    public function setHasUpdate(?bool $value): void {
        $this->hasUpdate = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isCustomized property value. The isCustomized property
     * @param bool|null $value Value to set for the isCustomized property.
    */
    public function setIsCustomized(?bool $value): void {
        $this->isCustomized = $value;
    }

    /**
     * Sets the isSystem property value. The isSystem property
     * @param bool|null $value Value to set for the isSystem property.
    */
    public function setIsSystem(?bool $value): void {
        $this->isSystem = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentTemplateId property value. The parentTemplateId property
     * @param string|null $value Value to set for the parentTemplateId property.
    */
    public function setParentTemplateId(?string $value): void {
        $this->parentTemplateId = $value;
    }

    /**
     * Sets the parentVersion property value. The parentVersion property
     * @param float|null $value Value to set for the parentVersion property.
    */
    public function setParentVersion(?float $value): void {
        $this->parentVersion = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param EmailTemplateType|null $value Value to set for the type property.
    */
    public function setType(?EmailTemplateType $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param float|null $value Value to set for the version property.
    */
    public function setVersion(?float $value): void {
        $this->version = $value;
    }

}
