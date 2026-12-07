<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TagResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $color Color key or hex
    */
    private ?string $color = null;
    
    /**
     * @var string|null $createdAt Created timestamp (ISO string)
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $description Optional description
    */
    private ?string $description = null;
    
    /**
     * @var string|null $id Tag id
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isGlobal When true, this tag is global and visible to all organizations.
    */
    private ?bool $isGlobal = null;
    
    /**
     * @var bool|null $isSystem Whether an internal domain owns this tag definition
    */
    private ?bool $isSystem = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId Organization id (tenant boundary). Omitted for global tags.
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $slug Slug (immutable)
    */
    private ?string $slug = null;
    
    /**
     * @var string|null $systemOwnerRef Owning internal resource id
    */
    private ?string $systemOwnerRef = null;
    
    /**
     * @var TagResponseDto_systemOwnerType|null $systemOwnerType Internal owner kind for a system-managed tag
    */
    private ?TagResponseDto_systemOwnerType $systemOwnerType = null;
    
    /**
     * @var string|null $updatedAt Updated timestamp (ISO string)
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new TagResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsGlobal(false);
        $this->setIsSystem(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TagResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TagResponseDto {
        return new TagResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. Color key or hex
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the createdAt property value. Created timestamp (ISO string)
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. Optional description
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
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isGlobal' => fn(ParseNode $n) => $o->setIsGlobal($n->getBooleanValue()),
            'isSystem' => fn(ParseNode $n) => $o->setIsSystem($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'systemOwnerRef' => fn(ParseNode $n) => $o->setSystemOwnerRef($n->getStringValue()),
            'systemOwnerType' => fn(ParseNode $n) => $o->setSystemOwnerType($n->getEnumValue(TagResponseDto_systemOwnerType::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Tag id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isGlobal property value. When true, this tag is global and visible to all organizations.
     * @return bool|null
    */
    public function getIsGlobal(): ?bool {
        return $this->isGlobal;
    }

    /**
     * Gets the isSystem property value. Whether an internal domain owns this tag definition
     * @return bool|null
    */
    public function getIsSystem(): ?bool {
        return $this->isSystem;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. Organization id (tenant boundary). Omitted for global tags.
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the slug property value. Slug (immutable)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the systemOwnerRef property value. Owning internal resource id
     * @return string|null
    */
    public function getSystemOwnerRef(): ?string {
        return $this->systemOwnerRef;
    }

    /**
     * Gets the systemOwnerType property value. Internal owner kind for a system-managed tag
     * @return TagResponseDto_systemOwnerType|null
    */
    public function getSystemOwnerType(): ?TagResponseDto_systemOwnerType {
        return $this->systemOwnerType;
    }

    /**
     * Gets the updatedAt property value. Updated timestamp (ISO string)
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isGlobal', $this->getIsGlobal());
        $writer->writeBooleanValue('isSystem', $this->getIsSystem());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeStringValue('systemOwnerRef', $this->getSystemOwnerRef());
        $writer->writeEnumValue('systemOwnerType', $this->getSystemOwnerType());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the color property value. Color key or hex
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the createdAt property value. Created timestamp (ISO string)
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. Optional description
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the id property value. Tag id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isGlobal property value. When true, this tag is global and visible to all organizations.
     * @param bool|null $value Value to set for the isGlobal property.
    */
    public function setIsGlobal(?bool $value): void {
        $this->isGlobal = $value;
    }

    /**
     * Sets the isSystem property value. Whether an internal domain owns this tag definition
     * @param bool|null $value Value to set for the isSystem property.
    */
    public function setIsSystem(?bool $value): void {
        $this->isSystem = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. Organization id (tenant boundary). Omitted for global tags.
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the slug property value. Slug (immutable)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the systemOwnerRef property value. Owning internal resource id
     * @param string|null $value Value to set for the systemOwnerRef property.
    */
    public function setSystemOwnerRef(?string $value): void {
        $this->systemOwnerRef = $value;
    }

    /**
     * Sets the systemOwnerType property value. Internal owner kind for a system-managed tag
     * @param TagResponseDto_systemOwnerType|null $value Value to set for the systemOwnerType property.
    */
    public function setSystemOwnerType(?TagResponseDto_systemOwnerType $value): void {
        $this->systemOwnerType = $value;
    }

    /**
     * Sets the updatedAt property value. Updated timestamp (ISO string)
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
