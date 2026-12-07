<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AttemptHistoryEntry implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $attemptedAt The attemptedAt property
    */
    private ?DateTime $attemptedAt = null;
    
    /**
     * @var string|null $errorCode The errorCode property
    */
    private ?string $errorCode = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var string|null $outboundCorrelationId The outboundCorrelationId property
    */
    private ?string $outboundCorrelationId = null;
    
    /**
     * @var string|null $providerMessageId The providerMessageId property
    */
    private ?string $providerMessageId = null;
    
    /**
     * @var AttemptHistoryEntry_status|null $status The status property
    */
    private ?AttemptHistoryEntry_status $status = null;
    
    /**
     * Instantiates a new AttemptHistoryEntry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AttemptHistoryEntry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AttemptHistoryEntry {
        return new AttemptHistoryEntry();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attemptedAt property value. The attemptedAt property
     * @return DateTime|null
    */
    public function getAttemptedAt(): ?DateTime {
        return $this->attemptedAt;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attemptedAt' => fn(ParseNode $n) => $o->setAttemptedAt($n->getDateTimeValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'outboundCorrelationId' => fn(ParseNode $n) => $o->setOutboundCorrelationId($n->getStringValue()),
            'providerMessageId' => fn(ParseNode $n) => $o->setProviderMessageId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AttemptHistoryEntry_status::class)),
        ];
    }

    /**
     * Gets the outboundCorrelationId property value. The outboundCorrelationId property
     * @return string|null
    */
    public function getOutboundCorrelationId(): ?string {
        return $this->outboundCorrelationId;
    }

    /**
     * Gets the providerMessageId property value. The providerMessageId property
     * @return string|null
    */
    public function getProviderMessageId(): ?string {
        return $this->providerMessageId;
    }

    /**
     * Gets the status property value. The status property
     * @return AttemptHistoryEntry_status|null
    */
    public function getStatus(): ?AttemptHistoryEntry_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('attemptedAt', $this->getAttemptedAt());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeStringValue('outboundCorrelationId', $this->getOutboundCorrelationId());
        $writer->writeStringValue('providerMessageId', $this->getProviderMessageId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the attemptedAt property value. The attemptedAt property
     * @param DateTime|null $value Value to set for the attemptedAt property.
    */
    public function setAttemptedAt(?DateTime $value): void {
        $this->attemptedAt = $value;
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
     * Sets the outboundCorrelationId property value. The outboundCorrelationId property
     * @param string|null $value Value to set for the outboundCorrelationId property.
    */
    public function setOutboundCorrelationId(?string $value): void {
        $this->outboundCorrelationId = $value;
    }

    /**
     * Sets the providerMessageId property value. The providerMessageId property
     * @param string|null $value Value to set for the providerMessageId property.
    */
    public function setProviderMessageId(?string $value): void {
        $this->providerMessageId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AttemptHistoryEntry_status|null $value Value to set for the status property.
    */
    public function setStatus(?AttemptHistoryEntry_status $value): void {
        $this->status = $value;
    }

}
