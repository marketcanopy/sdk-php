<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogPostImageUpload implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fileId The fileId property
    */
    private ?string $fileId = null;
    
    /**
     * @var string|null $uploadUrl Presigned PUT; then complete the upload
    */
    private ?string $uploadUrl = null;
    
    /**
     * @var string|null $url The stable public URL the editor inserts once the upload completes
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new BlogPostImageUpload and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogPostImageUpload
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogPostImageUpload {
        return new BlogPostImageUpload();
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
            'uploadUrl' => fn(ParseNode $n) => $o->setUploadUrl($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileId property value. The fileId property
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the uploadUrl property value. Presigned PUT; then complete the upload
     * @return string|null
    */
    public function getUploadUrl(): ?string {
        return $this->uploadUrl;
    }

    /**
     * Gets the url property value. The stable public URL the editor inserts once the upload completes
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeStringValue('uploadUrl', $this->getUploadUrl());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the fileId property value. The fileId property
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the uploadUrl property value. Presigned PUT; then complete the upload
     * @param string|null $value Value to set for the uploadUrl property.
    */
    public function setUploadUrl(?string $value): void {
        $this->uploadUrl = $value;
    }

    /**
     * Sets the url property value. The stable public URL the editor inserts once the upload completes
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
