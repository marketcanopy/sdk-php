<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationMessageChannelMetadata implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $deliveredAt The deliveredAt property
    */
    private ?string $deliveredAt = null;
    
    /**
     * @var string|null $errorCode The errorCode property
    */
    private ?string $errorCode = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $failedAt The failedAt property
    */
    private ?string $failedAt = null;
    
    /**
     * @var array<ConversationMessageMediaUrl>|null $mediaUrls Non-Twilio media URLs only. Twilio inbound MMS URLs are stored server-side and omitted here (ADR-0034).
    */
    private ?array $mediaUrls = null;
    
    /**
     * @var string|null $providerMessageId Twilio MessageSid when known (omitted while status is pending)
    */
    private ?string $providerMessageId = null;
    
    /**
     * @var string|null $sentAt The sentAt property
    */
    private ?string $sentAt = null;
    
    /**
     * @var ConversationMessageChannelMetadata_status|null $status The status property
    */
    private ?ConversationMessageChannelMetadata_status $status = null;
    
    /**
     * @var ConversationMessageVoiceMetadata|null $voice Live-chat voice transcription state.
    */
    private ?ConversationMessageVoiceMetadata $voice = null;
    
    /**
     * Instantiates a new ConversationMessageChannelMetadata and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationMessageChannelMetadata
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationMessageChannelMetadata {
        return new ConversationMessageChannelMetadata();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the deliveredAt property value. The deliveredAt property
     * @return string|null
    */
    public function getDeliveredAt(): ?string {
        return $this->deliveredAt;
    }

    /**
     * Gets the errorCode property value. The errorCode property
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->errorCode;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the failedAt property value. The failedAt property
     * @return string|null
    */
    public function getFailedAt(): ?string {
        return $this->failedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getStringValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'failedAt' => fn(ParseNode $n) => $o->setFailedAt($n->getStringValue()),
            'mediaUrls' => fn(ParseNode $n) => $o->setMediaUrls($n->getCollectionOfObjectValues([ConversationMessageMediaUrl::class, 'createFromDiscriminatorValue'])),
            'providerMessageId' => fn(ParseNode $n) => $o->setProviderMessageId($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationMessageChannelMetadata_status::class)),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getObjectValue([ConversationMessageVoiceMetadata::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the mediaUrls property value. Non-Twilio media URLs only. Twilio inbound MMS URLs are stored server-side and omitted here (ADR-0034).
     * @return array<ConversationMessageMediaUrl>|null
    */
    public function getMediaUrls(): ?array {
        return $this->mediaUrls;
    }

    /**
     * Gets the providerMessageId property value. Twilio MessageSid when known (omitted while status is pending)
     * @return string|null
    */
    public function getProviderMessageId(): ?string {
        return $this->providerMessageId;
    }

    /**
     * Gets the sentAt property value. The sentAt property
     * @return string|null
    */
    public function getSentAt(): ?string {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationMessageChannelMetadata_status|null
    */
    public function getStatus(): ?ConversationMessageChannelMetadata_status {
        return $this->status;
    }

    /**
     * Gets the voice property value. Live-chat voice transcription state.
     * @return ConversationMessageVoiceMetadata|null
    */
    public function getVoice(): ?ConversationMessageVoiceMetadata {
        return $this->voice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('failedAt', $this->getFailedAt());
        $writer->writeCollectionOfObjectValues('mediaUrls', $this->getMediaUrls());
        $writer->writeStringValue('providerMessageId', $this->getProviderMessageId());
        $writer->writeStringValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('voice', $this->getVoice());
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
     * Sets the deliveredAt property value. The deliveredAt property
     * @param string|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?string $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the errorCode property value. The errorCode property
     * @param string|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?string $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the failedAt property value. The failedAt property
     * @param string|null $value Value to set for the failedAt property.
    */
    public function setFailedAt(?string $value): void {
        $this->failedAt = $value;
    }

    /**
     * Sets the mediaUrls property value. Non-Twilio media URLs only. Twilio inbound MMS URLs are stored server-side and omitted here (ADR-0034).
     * @param array<ConversationMessageMediaUrl>|null $value Value to set for the mediaUrls property.
    */
    public function setMediaUrls(?array $value): void {
        $this->mediaUrls = $value;
    }

    /**
     * Sets the providerMessageId property value. Twilio MessageSid when known (omitted while status is pending)
     * @param string|null $value Value to set for the providerMessageId property.
    */
    public function setProviderMessageId(?string $value): void {
        $this->providerMessageId = $value;
    }

    /**
     * Sets the sentAt property value. The sentAt property
     * @param string|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?string $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationMessageChannelMetadata_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationMessageChannelMetadata_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the voice property value. Live-chat voice transcription state.
     * @param ConversationMessageVoiceMetadata|null $value Value to set for the voice property.
    */
    public function setVoice(?ConversationMessageVoiceMetadata $value): void {
        $this->voice = $value;
    }

}
