<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductCategory implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt When this record was archived
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this record
    */
    private ?string $archivedBy = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var ProductCategory_createdVia|null $createdVia How this category was created. If omitted, treat as manually created.
    */
    private ?ProductCategory_createdVia $createdVia = null;
    
    /**
     * @var ObjectId|null $createdViaCarrierId Carrier ID that created this category (only when createdVia=carrier_sync).
    */
    private ?ObjectId $createdViaCarrierId = null;
    
    /**
     * @var string|null $createdViaProviderKey Carrier sync provider key that created this category (only when createdVia=carrier_sync).
    */
    private ?string $createdViaProviderKey = null;
    
    /**
     * @var string|null $description Optional description
    */
    private ?string $description = null;
    
    /**
     * @var string|null $displayName Display name
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var ProductCategory_lineOfBusiness|null $lineOfBusiness The lineOfBusiness property
    */
    private ?ProductCategory_lineOfBusiness $lineOfBusiness = null;
    
    /**
     * @var string|null $name Name
    */
    private ?string $name = null;
    
    /**
     * @var string|null $slug URL-friendly unique identifier (kebab-case)
    */
    private ?string $slug = null;
    
    /**
     * @var ProductCategory_status|null $status The status property
    */
    private ?ProductCategory_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new ProductCategory and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new ProductCategory_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductCategory
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductCategory {
        return new ProductCategory();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. When this record was archived
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this record
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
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
     * Gets the createdVia property value. How this category was created. If omitted, treat as manually created.
     * @return ProductCategory_createdVia|null
    */
    public function getCreatedVia(): ?ProductCategory_createdVia {
        return $this->createdVia;
    }

    /**
     * Gets the createdViaCarrierId property value. Carrier ID that created this category (only when createdVia=carrier_sync).
     * @return ObjectId|null
    */
    public function getCreatedViaCarrierId(): ?ObjectId {
        return $this->createdViaCarrierId;
    }

    /**
     * Gets the createdViaProviderKey property value. Carrier sync provider key that created this category (only when createdVia=carrier_sync).
     * @return string|null
    */
    public function getCreatedViaProviderKey(): ?string {
        return $this->createdViaProviderKey;
    }

    /**
     * Gets the description property value. Optional description
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displayName property value. Display name
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'createdVia' => fn(ParseNode $n) => $o->setCreatedVia($n->getEnumValue(ProductCategory_createdVia::class)),
            'createdViaCarrierId' => fn(ParseNode $n) => $o->setCreatedViaCarrierId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'createdViaProviderKey' => fn(ParseNode $n) => $o->setCreatedViaProviderKey($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lineOfBusiness' => fn(ParseNode $n) => $o->setLineOfBusiness($n->getEnumValue(ProductCategory_lineOfBusiness::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ProductCategory_status::class)),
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
     * Gets the lineOfBusiness property value. The lineOfBusiness property
     * @return ProductCategory_lineOfBusiness|null
    */
    public function getLineOfBusiness(): ?ProductCategory_lineOfBusiness {
        return $this->lineOfBusiness;
    }

    /**
     * Gets the name property value. Name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the slug property value. URL-friendly unique identifier (kebab-case)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return ProductCategory_status|null
    */
    public function getStatus(): ?ProductCategory_status {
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
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeEnumValue('createdVia', $this->getCreatedVia());
        $writer->writeObjectValue('createdViaCarrierId', $this->getCreatedViaCarrierId());
        $writer->writeStringValue('createdViaProviderKey', $this->getCreatedViaProviderKey());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('lineOfBusiness', $this->getLineOfBusiness());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('slug', $this->getSlug());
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
     * Sets the archivedAt property value. When this record was archived
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this record
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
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
     * Sets the createdVia property value. How this category was created. If omitted, treat as manually created.
     * @param ProductCategory_createdVia|null $value Value to set for the createdVia property.
    */
    public function setCreatedVia(?ProductCategory_createdVia $value): void {
        $this->createdVia = $value;
    }

    /**
     * Sets the createdViaCarrierId property value. Carrier ID that created this category (only when createdVia=carrier_sync).
     * @param ObjectId|null $value Value to set for the createdViaCarrierId property.
    */
    public function setCreatedViaCarrierId(?ObjectId $value): void {
        $this->createdViaCarrierId = $value;
    }

    /**
     * Sets the createdViaProviderKey property value. Carrier sync provider key that created this category (only when createdVia=carrier_sync).
     * @param string|null $value Value to set for the createdViaProviderKey property.
    */
    public function setCreatedViaProviderKey(?string $value): void {
        $this->createdViaProviderKey = $value;
    }

    /**
     * Sets the description property value. Optional description
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displayName property value. Display name
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lineOfBusiness property value. The lineOfBusiness property
     * @param ProductCategory_lineOfBusiness|null $value Value to set for the lineOfBusiness property.
    */
    public function setLineOfBusiness(?ProductCategory_lineOfBusiness $value): void {
        $this->lineOfBusiness = $value;
    }

    /**
     * Sets the name property value. Name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the slug property value. URL-friendly unique identifier (kebab-case)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ProductCategory_status|null $value Value to set for the status property.
    */
    public function setStatus(?ProductCategory_status $value): void {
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
