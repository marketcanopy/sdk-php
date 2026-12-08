<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FileResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var FileResponseDto_access|null $access The access property
    */
    private ?FileResponseDto_access $access = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $fileType The fileType property
    */
    private ?string $fileType = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var string|null $location The location property
    */
    private ?string $location = null;
    
    /**
     * @var FileResponseDto_metadata|null $metadata The metadata property
    */
    private ?FileResponseDto_metadata $metadata = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $originalName The originalName property
    */
    private ?string $originalName = null;
    
    /**
     * @var string|null $refId The refId property
    */
    private ?string $refId = null;
    
    /**
     * @var FileResponseDto_refType|null $refType The refType property
    */
    private ?FileResponseDto_refType $refType = null;
    
    /**
     * @var float|null $size The size property
    */
    private ?float $size = null;
    
    /**
     * @var FileResponseDto_status|null $status The status property
    */
    private ?FileResponseDto_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $uploadedBy The uploadedBy property
    */
    private ?string $uploadedBy = null;
    
    /**
     * @var FileResponseDto_uploadType|null $uploadType The uploadType property
    */
    private ?FileResponseDto_uploadType $uploadType = null;
    
    /**
     * Instantiates a new FileResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FileResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FileResponseDto {
        return new FileResponseDto();
    }

    /**
     * Gets the access property value. The access property
     * @return FileResponseDto_access|null
    */
    public function getAccess(): ?FileResponseDto_access {
        return $this->access;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contentType property value. The contentType property
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'access' => fn(ParseNode $n) => $o->setAccess($n->getEnumValue(FileResponseDto_access::class)),
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'fileType' => fn(ParseNode $n) => $o->setFileType($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'location' => fn(ParseNode $n) => $o->setLocation($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([FileResponseDto_metadata::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'originalName' => fn(ParseNode $n) => $o->setOriginalName($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(FileResponseDto_refType::class)),
            'size' => fn(ParseNode $n) => $o->setSize($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(FileResponseDto_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'uploadedBy' => fn(ParseNode $n) => $o->setUploadedBy($n->getStringValue()),
            'uploadType' => fn(ParseNode $n) => $o->setUploadType($n->getEnumValue(FileResponseDto_uploadType::class)),
        ];
    }

    /**
     * Gets the fileType property value. The fileType property
     * @return string|null
    */
    public function getFileType(): ?string {
        return $this->fileType;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the location property value. The location property
     * @return string|null
    */
    public function getLocation(): ?string {
        return $this->location;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return FileResponseDto_metadata|null
    */
    public function getMetadata(): ?FileResponseDto_metadata {
        return $this->metadata;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the originalName property value. The originalName property
     * @return string|null
    */
    public function getOriginalName(): ?string {
        return $this->originalName;
    }

    /**
     * Gets the refId property value. The refId property
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. The refType property
     * @return FileResponseDto_refType|null
    */
    public function getRefType(): ?FileResponseDto_refType {
        return $this->refType;
    }

    /**
     * Gets the size property value. The size property
     * @return float|null
    */
    public function getSize(): ?float {
        return $this->size;
    }

    /**
     * Gets the status property value. The status property
     * @return FileResponseDto_status|null
    */
    public function getStatus(): ?FileResponseDto_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the uploadedBy property value. The uploadedBy property
     * @return string|null
    */
    public function getUploadedBy(): ?string {
        return $this->uploadedBy;
    }

    /**
     * Gets the uploadType property value. The uploadType property
     * @return FileResponseDto_uploadType|null
    */
    public function getUploadType(): ?FileResponseDto_uploadType {
        return $this->uploadType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('access', $this->getAccess());
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('fileType', $this->getFileType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeStringValue('location', $this->getLocation());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('originalName', $this->getOriginalName());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeFloatValue('size', $this->getSize());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('uploadedBy', $this->getUploadedBy());
        $writer->writeEnumValue('uploadType', $this->getUploadType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the access property value. The access property
     * @param FileResponseDto_access|null $value Value to set for the access property.
    */
    public function setAccess(?FileResponseDto_access $value): void {
        $this->access = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the fileType property value. The fileType property
     * @param string|null $value Value to set for the fileType property.
    */
    public function setFileType(?string $value): void {
        $this->fileType = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the location property value. The location property
     * @param string|null $value Value to set for the location property.
    */
    public function setLocation(?string $value): void {
        $this->location = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param FileResponseDto_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?FileResponseDto_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the originalName property value. The originalName property
     * @param string|null $value Value to set for the originalName property.
    */
    public function setOriginalName(?string $value): void {
        $this->originalName = $value;
    }

    /**
     * Sets the refId property value. The refId property
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. The refType property
     * @param FileResponseDto_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?FileResponseDto_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param float|null $value Value to set for the size property.
    */
    public function setSize(?float $value): void {
        $this->size = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param FileResponseDto_status|null $value Value to set for the status property.
    */
    public function setStatus(?FileResponseDto_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the uploadedBy property value. The uploadedBy property
     * @param string|null $value Value to set for the uploadedBy property.
    */
    public function setUploadedBy(?string $value): void {
        $this->uploadedBy = $value;
    }

    /**
     * Sets the uploadType property value. The uploadType property
     * @param FileResponseDto_uploadType|null $value Value to set for the uploadType property.
    */
    public function setUploadType(?FileResponseDto_uploadType $value): void {
        $this->uploadType = $value;
    }

}
