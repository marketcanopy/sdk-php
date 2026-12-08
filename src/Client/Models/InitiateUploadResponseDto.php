<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InitiateUploadResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fileId File ID for tracking
    */
    private ?string $fileId = null;
    
    /**
     * @var array<UploadPartDto>|null $parts Presigned URLs for each part
    */
    private ?array $parts = null;
    
    /**
     * @var float|null $partSize Size of each part in bytes
    */
    private ?float $partSize = null;
    
    /**
     * @var string|null $uploadId S3 upload ID for multipart upload
    */
    private ?string $uploadId = null;
    
    /**
     * @var InitiateUploadResponseDto_uploadType|null $uploadType Upload strategy selected
    */
    private ?InitiateUploadResponseDto_uploadType $uploadType = null;
    
    /**
     * @var string|null $uploadUrl Presigned URL for simple upload (size <= threshold)
    */
    private ?string $uploadUrl = null;
    
    /**
     * Instantiates a new InitiateUploadResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InitiateUploadResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InitiateUploadResponseDto {
        return new InitiateUploadResponseDto();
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
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'parts' => fn(ParseNode $n) => $o->setParts($n->getCollectionOfObjectValues([UploadPartDto::class, 'createFromDiscriminatorValue'])),
            'partSize' => fn(ParseNode $n) => $o->setPartSize($n->getFloatValue()),
            'uploadId' => fn(ParseNode $n) => $o->setUploadId($n->getStringValue()),
            'uploadType' => fn(ParseNode $n) => $o->setUploadType($n->getEnumValue(InitiateUploadResponseDto_uploadType::class)),
            'uploadUrl' => fn(ParseNode $n) => $o->setUploadUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileId property value. File ID for tracking
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the parts property value. Presigned URLs for each part
     * @return array<UploadPartDto>|null
    */
    public function getParts(): ?array {
        return $this->parts;
    }

    /**
     * Gets the partSize property value. Size of each part in bytes
     * @return float|null
    */
    public function getPartSize(): ?float {
        return $this->partSize;
    }

    /**
     * Gets the uploadId property value. S3 upload ID for multipart upload
     * @return string|null
    */
    public function getUploadId(): ?string {
        return $this->uploadId;
    }

    /**
     * Gets the uploadType property value. Upload strategy selected
     * @return InitiateUploadResponseDto_uploadType|null
    */
    public function getUploadType(): ?InitiateUploadResponseDto_uploadType {
        return $this->uploadType;
    }

    /**
     * Gets the uploadUrl property value. Presigned URL for simple upload (size <= threshold)
     * @return string|null
    */
    public function getUploadUrl(): ?string {
        return $this->uploadUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeCollectionOfObjectValues('parts', $this->getParts());
        $writer->writeFloatValue('partSize', $this->getPartSize());
        $writer->writeStringValue('uploadId', $this->getUploadId());
        $writer->writeEnumValue('uploadType', $this->getUploadType());
        $writer->writeStringValue('uploadUrl', $this->getUploadUrl());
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
     * Sets the fileId property value. File ID for tracking
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the parts property value. Presigned URLs for each part
     * @param array<UploadPartDto>|null $value Value to set for the parts property.
    */
    public function setParts(?array $value): void {
        $this->parts = $value;
    }

    /**
     * Sets the partSize property value. Size of each part in bytes
     * @param float|null $value Value to set for the partSize property.
    */
    public function setPartSize(?float $value): void {
        $this->partSize = $value;
    }

    /**
     * Sets the uploadId property value. S3 upload ID for multipart upload
     * @param string|null $value Value to set for the uploadId property.
    */
    public function setUploadId(?string $value): void {
        $this->uploadId = $value;
    }

    /**
     * Sets the uploadType property value. Upload strategy selected
     * @param InitiateUploadResponseDto_uploadType|null $value Value to set for the uploadType property.
    */
    public function setUploadType(?InitiateUploadResponseDto_uploadType $value): void {
        $this->uploadType = $value;
    }

    /**
     * Sets the uploadUrl property value. Presigned URL for simple upload (size <= threshold)
     * @param string|null $value Value to set for the uploadUrl property.
    */
    public function setUploadUrl(?string $value): void {
        $this->uploadUrl = $value;
    }

}
