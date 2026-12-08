<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteCarrierException implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $approvedAt When the provider approved (cleared) the exception
    */
    private ?DateTime $approvedAt = null;
    
    /**
     * @var string|null $code Provider error code
    */
    private ?string $code = null;
    
    /**
     * @var string|null $externalQuoteId Provider quote key the exception was raised on (the held quote, which may differ from termOptions financing externalQuoteId)
    */
    private ?string $externalQuoteId = null;
    
    /**
     * @var DateTime|null $raisedAt When the exception was raised
    */
    private ?DateTime $raisedAt = null;
    
    /**
     * @var string|null $reason Human-readable exception reason (e.g. "Lowered APR")
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $referenceId Provider support reference id for the exception
    */
    private ?string $referenceId = null;
    
    /**
     * @var QuoteCarrierException_status|null $status Exception lifecycle. `pending`: held for provider review. `approved`: cleared by the provider; the finance quote should be regenerated or re-pulled.
    */
    private ?QuoteCarrierException_status $status = null;
    
    /**
     * Instantiates a new QuoteCarrierException and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteCarrierException
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteCarrierException {
        return new QuoteCarrierException();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the approvedAt property value. When the provider approved (cleared) the exception
     * @return DateTime|null
    */
    public function getApprovedAt(): ?DateTime {
        return $this->approvedAt;
    }

    /**
     * Gets the code property value. Provider error code
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * Gets the externalQuoteId property value. Provider quote key the exception was raised on (the held quote, which may differ from termOptions financing externalQuoteId)
     * @return string|null
    */
    public function getExternalQuoteId(): ?string {
        return $this->externalQuoteId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'approvedAt' => fn(ParseNode $n) => $o->setApprovedAt($n->getDateTimeValue()),
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'externalQuoteId' => fn(ParseNode $n) => $o->setExternalQuoteId($n->getStringValue()),
            'raisedAt' => fn(ParseNode $n) => $o->setRaisedAt($n->getDateTimeValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'referenceId' => fn(ParseNode $n) => $o->setReferenceId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(QuoteCarrierException_status::class)),
        ];
    }

    /**
     * Gets the raisedAt property value. When the exception was raised
     * @return DateTime|null
    */
    public function getRaisedAt(): ?DateTime {
        return $this->raisedAt;
    }

    /**
     * Gets the reason property value. Human-readable exception reason (e.g. "Lowered APR")
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the referenceId property value. Provider support reference id for the exception
     * @return string|null
    */
    public function getReferenceId(): ?string {
        return $this->referenceId;
    }

    /**
     * Gets the status property value. Exception lifecycle. `pending`: held for provider review. `approved`: cleared by the provider; the finance quote should be regenerated or re-pulled.
     * @return QuoteCarrierException_status|null
    */
    public function getStatus(): ?QuoteCarrierException_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('approvedAt', $this->getApprovedAt());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeStringValue('externalQuoteId', $this->getExternalQuoteId());
        $writer->writeDateTimeValue('raisedAt', $this->getRaisedAt());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('referenceId', $this->getReferenceId());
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
     * Sets the approvedAt property value. When the provider approved (cleared) the exception
     * @param DateTime|null $value Value to set for the approvedAt property.
    */
    public function setApprovedAt(?DateTime $value): void {
        $this->approvedAt = $value;
    }

    /**
     * Sets the code property value. Provider error code
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the externalQuoteId property value. Provider quote key the exception was raised on (the held quote, which may differ from termOptions financing externalQuoteId)
     * @param string|null $value Value to set for the externalQuoteId property.
    */
    public function setExternalQuoteId(?string $value): void {
        $this->externalQuoteId = $value;
    }

    /**
     * Sets the raisedAt property value. When the exception was raised
     * @param DateTime|null $value Value to set for the raisedAt property.
    */
    public function setRaisedAt(?DateTime $value): void {
        $this->raisedAt = $value;
    }

    /**
     * Sets the reason property value. Human-readable exception reason (e.g. "Lowered APR")
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the referenceId property value. Provider support reference id for the exception
     * @param string|null $value Value to set for the referenceId property.
    */
    public function setReferenceId(?string $value): void {
        $this->referenceId = $value;
    }

    /**
     * Sets the status property value. Exception lifecycle. `pending`: held for provider review. `approved`: cleared by the provider; the finance quote should be regenerated or re-pulled.
     * @param QuoteCarrierException_status|null $value Value to set for the status property.
    */
    public function setStatus(?QuoteCarrierException_status $value): void {
        $this->status = $value;
    }

}
