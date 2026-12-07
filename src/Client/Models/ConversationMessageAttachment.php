<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationMessageAttachment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contentType The contentType property
    */
    private ?string $contentType = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var string|null $fileId Platform File id when media was copied to private storage.
    */
    private ?string $fileId = null;
    
    /**
     * @var string|null $filename The filename property
    */
    private ?string $filename = null;
    
    /**
     * @var DateTime|null $linkExpiresAt When the download link this file went out as stops working. Set only on a file of an outbound text sent as a link, not as media.
    */
    private ?DateTime $linkExpiresAt = null;
    
    /**
     * @var float|null $size The size property
    */
    private ?float $size = null;
    
    /**
     * @var string|null $sourceUrl Stored server-side for async inbound MMS copy (ADR-0034). Omitted from API and realtime payloads — Twilio media URLs are credential-gated and include account identifiers.
    */
    private ?string $sourceUrl = null;
    
    /**
     * @var ConversationMessageAttachment_status|null $status The status property
    */
    private ?ConversationMessageAttachment_status $status = null;
    
    /**
     * @var string|null $url Present only when ready and not backed by a platform File (no fileId). When fileId is set (inbound copy per ADR-0034, outbound MMS per ADR-0035), the stored presigned URL is server-only — use GET /v1/files/:fileId/download-url for display.
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new ConversationMessageAttachment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationMessageAttachment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationMessageAttachment {
        return new ConversationMessageAttachment();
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
     * Gets the failureReason property value. The failureReason property
     * @return string|null
    */
    public function getFailureReason(): ?string {
        return $this->failureReason;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contentType' => fn(ParseNode $n) => $o->setContentType($n->getStringValue()),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'filename' => fn(ParseNode $n) => $o->setFilename($n->getStringValue()),
            'linkExpiresAt' => fn(ParseNode $n) => $o->setLinkExpiresAt($n->getDateTimeValue()),
            'size' => fn(ParseNode $n) => $o->setSize($n->getFloatValue()),
            'sourceUrl' => fn(ParseNode $n) => $o->setSourceUrl($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationMessageAttachment_status::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileId property value. Platform File id when media was copied to private storage.
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the filename property value. The filename property
     * @return string|null
    */
    public function getFilename(): ?string {
        return $this->filename;
    }

    /**
     * Gets the linkExpiresAt property value. When the download link this file went out as stops working. Set only on a file of an outbound text sent as a link, not as media.
     * @return DateTime|null
    */
    public function getLinkExpiresAt(): ?DateTime {
        return $this->linkExpiresAt;
    }

    /**
     * Gets the size property value. The size property
     * @return float|null
    */
    public function getSize(): ?float {
        return $this->size;
    }

    /**
     * Gets the sourceUrl property value. Stored server-side for async inbound MMS copy (ADR-0034). Omitted from API and realtime payloads — Twilio media URLs are credential-gated and include account identifiers.
     * @return string|null
    */
    public function getSourceUrl(): ?string {
        return $this->sourceUrl;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationMessageAttachment_status|null
    */
    public function getStatus(): ?ConversationMessageAttachment_status {
        return $this->status;
    }

    /**
     * Gets the url property value. Present only when ready and not backed by a platform File (no fileId). When fileId is set (inbound copy per ADR-0034, outbound MMS per ADR-0035), the stored presigned URL is server-only — use GET /v1/files/:fileId/download-url for display.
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
        $writer->writeStringValue('contentType', $this->getContentType());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeStringValue('filename', $this->getFilename());
        $writer->writeDateTimeValue('linkExpiresAt', $this->getLinkExpiresAt());
        $writer->writeFloatValue('size', $this->getSize());
        $writer->writeStringValue('sourceUrl', $this->getSourceUrl());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the contentType property value. The contentType property
     * @param string|null $value Value to set for the contentType property.
    */
    public function setContentType(?string $value): void {
        $this->contentType = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the fileId property value. Platform File id when media was copied to private storage.
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the filename property value. The filename property
     * @param string|null $value Value to set for the filename property.
    */
    public function setFilename(?string $value): void {
        $this->filename = $value;
    }

    /**
     * Sets the linkExpiresAt property value. When the download link this file went out as stops working. Set only on a file of an outbound text sent as a link, not as media.
     * @param DateTime|null $value Value to set for the linkExpiresAt property.
    */
    public function setLinkExpiresAt(?DateTime $value): void {
        $this->linkExpiresAt = $value;
    }

    /**
     * Sets the size property value. The size property
     * @param float|null $value Value to set for the size property.
    */
    public function setSize(?float $value): void {
        $this->size = $value;
    }

    /**
     * Sets the sourceUrl property value. Stored server-side for async inbound MMS copy (ADR-0034). Omitted from API and realtime payloads — Twilio media URLs are credential-gated and include account identifiers.
     * @param string|null $value Value to set for the sourceUrl property.
    */
    public function setSourceUrl(?string $value): void {
        $this->sourceUrl = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationMessageAttachment_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationMessageAttachment_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the url property value. Present only when ready and not backed by a platform File (no fileId). When fileId is set (inbound copy per ADR-0034, outbound MMS per ADR-0035), the stored presigned URL is server-only — use GET /v1/files/:fileId/download-url for display.
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
