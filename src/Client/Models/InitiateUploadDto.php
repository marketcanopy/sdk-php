<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InitiateUploadDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var InitiateUploadDto_access|null $access Whether the file should be stored as public or private
    */
    private ?InitiateUploadDto_access $access = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contentType MIME content type
    */
    private ?string $contentType = null;
    
    /**
     * @var string|null $fileType Optional file classification (e.g. "policy_documents")
    */
    private ?string $fileType = null;
    
    /**
     * @var InitiateUploadDto_metadata|null $metadata Additional metadata to store with the file
    */
    private ?InitiateUploadDto_metadata $metadata = null;
    
    /**
     * @var string|null $originalName Original filename
    */
    private ?string $originalName = null;
    
    /**
     * @var string|null $refId Reference entity ID (e.g. application ID)
    */
    private ?string $refId = null;
    
    /**
     * @var InitiateUploadDto_refType|null $refType Reference entity type
    */
    private ?InitiateUploadDto_refType $refType = null;
    
    /**
     * @var float|null $size File size in bytes
    */
    private ?float $size = null;
    
    /**
     * Instantiates a new InitiateUploadDto and sets the default values.
    */
    public function __construct() {
        $this->setAccess(new InitiateUploadDto_access('private'));
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InitiateUploadDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InitiateUploadDto {
        return new InitiateUploadDto();
    }

    /**
     * Gets the access property value. Whether the file should be stored as public or private
     * @return InitiateUploadDto_access|null
    */
    public function getAccess(): ?InitiateUploadDto_access {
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
     * Gets the contentType property value. MIME content type
     * @return string|null
    */
    public function getContentType(): ?string {
        return $this->contentType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'access' => fn(ParseNode $n) => $o->setAccess($n->getEnumValue(InitiateUploadDto_access::class)),
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'fileType' => fn(ParseNode $n) => $o->setFileType($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([InitiateUploadDto_metadata::class, 'createFromDiscriminatorValue'])),
            'originalName' => fn(ParseNode $n) => $o->setOriginalName($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(InitiateUploadDto_refType::class)),
            'size' => fn(ParseNode $n) => $o->setSize($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fileType property value. Optional file classification (e.g. "policy_documents")
     * @return string|null
    */
    public function getFileType(): ?string {
        return $this->fileType;
    }

    /**
     * Gets the metadata property value. Additional metadata to store with the file
     * @return InitiateUploadDto_metadata|null
    */
    public function getMetadata(): ?InitiateUploadDto_metadata {
        return $this->metadata;
    }

    /**
     * Gets the originalName property value. Original filename
     * @return string|null
    */
    public function getOriginalName(): ?string {
        return $this->originalName;
    }

    /**
     * Gets the refId property value. Reference entity ID (e.g. application ID)
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Reference entity type
     * @return InitiateUploadDto_refType|null
    */
    public function getRefType(): ?InitiateUploadDto_refType {
        return $this->refType;
    }

    /**
     * Gets the size property value. File size in bytes
     * @return float|null
    */
    public function getSize(): ?float {
        return $this->size;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('access', $this->getAccess());
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeStringValue('fileType', $this->getFileType());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('originalName', $this->getOriginalName());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeFloatValue('size', $this->getSize());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the access property value. Whether the file should be stored as public or private
     * @param InitiateUploadDto_access|null $value Value to set for the access property.
    */
    public function setAccess(?InitiateUploadDto_access $value): void {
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
     * Sets the contentType property value. MIME content type
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the fileType property value. Optional file classification (e.g. "policy_documents")
     * @param string|null $value Value to set for the fileType property.
    */
    public function setFileType(?string $value): void {
        $this->fileType = $value;
    }

    /**
     * Sets the metadata property value. Additional metadata to store with the file
     * @param InitiateUploadDto_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?InitiateUploadDto_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the originalName property value. Original filename
     * @param string|null $value Value to set for the originalName property.
    */
    public function setOriginalName(?string $value): void {
        $this->originalName = $value;
    }

    /**
     * Sets the refId property value. Reference entity ID (e.g. application ID)
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Reference entity type
     * @param InitiateUploadDto_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?InitiateUploadDto_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the size property value. File size in bytes
     * @param float|null $value Value to set for the size property.
    */
    public function setSize(?float $value): void {
        $this->size = $value;
    }

}
