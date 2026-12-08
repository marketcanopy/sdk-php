<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentTransactionDispute implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Disputed amount in the smallest currency unit (cents)
    */
    private ?float $amount = null;
    
    /**
     * @var DateTime|null $closedAt When the dispute reached a terminal state (won/lost/closed)
    */
    private ?DateTime $closedAt = null;
    
    /**
     * @var string|null $currency ISO currency code (uppercase)
    */
    private ?string $currency = null;
    
    /**
     * @var DateTime|null $openedAt When the dispute was opened
    */
    private ?DateTime $openedAt = null;
    
    /**
     * @var string|null $providerDisputeId Provider dispute id (e.g. Stripe `dp_...`)
    */
    private ?string $providerDisputeId = null;
    
    /**
     * @var string|null $reason Provider dispute reason verbatim (e.g. fraudulent)
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $status Provider dispute status verbatim (e.g. needs_response, under_review, won, lost)
    */
    private ?string $status = null;
    
    /**
     * Instantiates a new PaymentTransactionDispute and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentTransactionDispute
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentTransactionDispute {
        return new PaymentTransactionDispute();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Disputed amount in the smallest currency unit (cents)
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the closedAt property value. When the dispute reached a terminal state (won/lost/closed)
     * @return DateTime|null
    */
    public function getClosedAt(): ?DateTime {
        return $this->closedAt;
    }

    /**
     * Gets the currency property value. ISO currency code (uppercase)
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'closedAt' => fn(ParseNode $n) => $o->setClosedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'openedAt' => fn(ParseNode $n) => $o->setOpenedAt($n->getDateTimeValue()),
            'providerDisputeId' => fn(ParseNode $n) => $o->setProviderDisputeId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
        ];
    }

    /**
     * Gets the openedAt property value. When the dispute was opened
     * @return DateTime|null
    */
    public function getOpenedAt(): ?DateTime {
        return $this->openedAt;
    }

    /**
     * Gets the providerDisputeId property value. Provider dispute id (e.g. Stripe `dp_...`)
     * @return string|null
    */
    public function getProviderDisputeId(): ?string {
        return $this->providerDisputeId;
    }

    /**
     * Gets the reason property value. Provider dispute reason verbatim (e.g. fraudulent)
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the status property value. Provider dispute status verbatim (e.g. needs_response, under_review, won, lost)
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeDateTimeValue('closedAt', $this->getClosedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeDateTimeValue('openedAt', $this->getOpenedAt());
        $writer->writeStringValue('providerDisputeId', $this->getProviderDisputeId());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('status', $this->getStatus());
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
     * Sets the amount property value. Disputed amount in the smallest currency unit (cents)
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the closedAt property value. When the dispute reached a terminal state (won/lost/closed)
     * @param DateTime|null $value Value to set for the closedAt property.
    */
    public function setClosedAt(?DateTime $value): void {
        $this->closedAt = $value;
    }

    /**
     * Sets the currency property value. ISO currency code (uppercase)
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the openedAt property value. When the dispute was opened
     * @param DateTime|null $value Value to set for the openedAt property.
    */
    public function setOpenedAt(?DateTime $value): void {
        $this->openedAt = $value;
    }

    /**
     * Sets the providerDisputeId property value. Provider dispute id (e.g. Stripe `dp_...`)
     * @param string|null $value Value to set for the providerDisputeId property.
    */
    public function setProviderDisputeId(?string $value): void {
        $this->providerDisputeId = $value;
    }

    /**
     * Sets the reason property value. Provider dispute reason verbatim (e.g. fraudulent)
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the status property value. Provider dispute status verbatim (e.g. needs_response, under_review, won, lost)
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

}
