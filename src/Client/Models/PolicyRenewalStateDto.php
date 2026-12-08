<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyRenewalStateDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activePaymentIntentId The activePaymentIntentId property
    */
    private ?string $activePaymentIntentId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<PolicyRenewalAttemptDto>|null $attempts The attempts property
    */
    private ?array $attempts = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var DateTime|null $forceTriggeredAt The forceTriggeredAt property
    */
    private ?DateTime $forceTriggeredAt = null;
    
    /**
     * @var string|null $forceTriggerReason The forceTriggerReason property
    */
    private ?string $forceTriggerReason = null;
    
    /**
     * @var DateTime|null $lastChargedForExpiration The lastChargedForExpiration property
    */
    private ?DateTime $lastChargedForExpiration = null;
    
    /**
     * @var DateTime|null $lastNoticedForExpiration The lastNoticedForExpiration property
    */
    private ?DateTime $lastNoticedForExpiration = null;
    
    /**
     * @var DateTime|null $nextRetryAt The nextRetryAt property
    */
    private ?DateTime $nextRetryAt = null;
    
    /**
     * @var string|null $renewalCarrierOrderId The renewalCarrierOrderId property
    */
    private ?string $renewalCarrierOrderId = null;
    
    /**
     * @var DateTime|null $renewalChargeAt The renewalChargeAt property
    */
    private ?DateTime $renewalChargeAt = null;
    
    /**
     * @var DateTime|null $renewalQuotedAt The renewalQuotedAt property
    */
    private ?DateTime $renewalQuotedAt = null;
    
    /**
     * @var float|null $renewalQuotedPremium The renewalQuotedPremium property
    */
    private ?float $renewalQuotedPremium = null;
    
    /**
     * @var string|null $renewalQuoteId Renewal quote id
    */
    private ?string $renewalQuoteId = null;
    
    /**
     * @var PolicyRenewalStatus|null $status The status property
    */
    private ?PolicyRenewalStatus $status = null;
    
    /**
     * Instantiates a new PolicyRenewalStateDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyRenewalStateDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyRenewalStateDto {
        return new PolicyRenewalStateDto();
    }

    /**
     * Gets the activePaymentIntentId property value. The activePaymentIntentId property
     * @return string|null
    */
    public function getActivePaymentIntentId(): ?string {
        return $this->activePaymentIntentId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attempts property value. The attempts property
     * @return array<PolicyRenewalAttemptDto>|null
    */
    public function getAttempts(): ?array {
        return $this->attempts;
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
            'activePaymentIntentId' => fn(ParseNode $n) => $o->setActivePaymentIntentId($n->getStringValue()),
            'attempts' => fn(ParseNode $n) => $o->setAttempts($n->getCollectionOfObjectValues([PolicyRenewalAttemptDto::class, 'createFromDiscriminatorValue'])),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'forceTriggeredAt' => fn(ParseNode $n) => $o->setForceTriggeredAt($n->getDateTimeValue()),
            'forceTriggerReason' => fn(ParseNode $n) => $o->setForceTriggerReason($n->getStringValue()),
            'lastChargedForExpiration' => fn(ParseNode $n) => $o->setLastChargedForExpiration($n->getDateTimeValue()),
            'lastNoticedForExpiration' => fn(ParseNode $n) => $o->setLastNoticedForExpiration($n->getDateTimeValue()),
            'nextRetryAt' => fn(ParseNode $n) => $o->setNextRetryAt($n->getDateTimeValue()),
            'renewalCarrierOrderId' => fn(ParseNode $n) => $o->setRenewalCarrierOrderId($n->getStringValue()),
            'renewalChargeAt' => fn(ParseNode $n) => $o->setRenewalChargeAt($n->getDateTimeValue()),
            'renewalQuotedAt' => fn(ParseNode $n) => $o->setRenewalQuotedAt($n->getDateTimeValue()),
            'renewalQuotedPremium' => fn(ParseNode $n) => $o->setRenewalQuotedPremium($n->getFloatValue()),
            'renewalQuoteId' => fn(ParseNode $n) => $o->setRenewalQuoteId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PolicyRenewalStatus::class)),
        ];
    }

    /**
     * Gets the forceTriggeredAt property value. The forceTriggeredAt property
     * @return DateTime|null
    */
    public function getForceTriggeredAt(): ?DateTime {
        return $this->forceTriggeredAt;
    }

    /**
     * Gets the forceTriggerReason property value. The forceTriggerReason property
     * @return string|null
    */
    public function getForceTriggerReason(): ?string {
        return $this->forceTriggerReason;
    }

    /**
     * Gets the lastChargedForExpiration property value. The lastChargedForExpiration property
     * @return DateTime|null
    */
    public function getLastChargedForExpiration(): ?DateTime {
        return $this->lastChargedForExpiration;
    }

    /**
     * Gets the lastNoticedForExpiration property value. The lastNoticedForExpiration property
     * @return DateTime|null
    */
    public function getLastNoticedForExpiration(): ?DateTime {
        return $this->lastNoticedForExpiration;
    }

    /**
     * Gets the nextRetryAt property value. The nextRetryAt property
     * @return DateTime|null
    */
    public function getNextRetryAt(): ?DateTime {
        return $this->nextRetryAt;
    }

    /**
     * Gets the renewalCarrierOrderId property value. The renewalCarrierOrderId property
     * @return string|null
    */
    public function getRenewalCarrierOrderId(): ?string {
        return $this->renewalCarrierOrderId;
    }

    /**
     * Gets the renewalChargeAt property value. The renewalChargeAt property
     * @return DateTime|null
    */
    public function getRenewalChargeAt(): ?DateTime {
        return $this->renewalChargeAt;
    }

    /**
     * Gets the renewalQuotedAt property value. The renewalQuotedAt property
     * @return DateTime|null
    */
    public function getRenewalQuotedAt(): ?DateTime {
        return $this->renewalQuotedAt;
    }

    /**
     * Gets the renewalQuotedPremium property value. The renewalQuotedPremium property
     * @return float|null
    */
    public function getRenewalQuotedPremium(): ?float {
        return $this->renewalQuotedPremium;
    }

    /**
     * Gets the renewalQuoteId property value. Renewal quote id
     * @return string|null
    */
    public function getRenewalQuoteId(): ?string {
        return $this->renewalQuoteId;
    }

    /**
     * Gets the status property value. The status property
     * @return PolicyRenewalStatus|null
    */
    public function getStatus(): ?PolicyRenewalStatus {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('activePaymentIntentId', $this->getActivePaymentIntentId());
        $writer->writeCollectionOfObjectValues('attempts', $this->getAttempts());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeDateTimeValue('forceTriggeredAt', $this->getForceTriggeredAt());
        $writer->writeStringValue('forceTriggerReason', $this->getForceTriggerReason());
        $writer->writeDateTimeValue('lastChargedForExpiration', $this->getLastChargedForExpiration());
        $writer->writeDateTimeValue('lastNoticedForExpiration', $this->getLastNoticedForExpiration());
        $writer->writeDateTimeValue('nextRetryAt', $this->getNextRetryAt());
        $writer->writeStringValue('renewalCarrierOrderId', $this->getRenewalCarrierOrderId());
        $writer->writeDateTimeValue('renewalChargeAt', $this->getRenewalChargeAt());
        $writer->writeDateTimeValue('renewalQuotedAt', $this->getRenewalQuotedAt());
        $writer->writeFloatValue('renewalQuotedPremium', $this->getRenewalQuotedPremium());
        $writer->writeStringValue('renewalQuoteId', $this->getRenewalQuoteId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activePaymentIntentId property value. The activePaymentIntentId property
     * @param string|null $value Value to set for the activePaymentIntentId property.
    */
    public function setActivePaymentIntentId(?string $value): void {
        $this->activePaymentIntentId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the attempts property value. The attempts property
     * @param array<PolicyRenewalAttemptDto>|null $value Value to set for the attempts property.
    */
    public function setAttempts(?array $value): void {
        $this->attempts = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the forceTriggeredAt property value. The forceTriggeredAt property
     * @param DateTime|null $value Value to set for the forceTriggeredAt property.
    */
    public function setForceTriggeredAt(?DateTime $value): void {
        $this->forceTriggeredAt = $value;
    }

    /**
     * Sets the forceTriggerReason property value. The forceTriggerReason property
     * @param string|null $value Value to set for the forceTriggerReason property.
    */
    public function setForceTriggerReason(?string $value): void {
        $this->forceTriggerReason = $value;
    }

    /**
     * Sets the lastChargedForExpiration property value. The lastChargedForExpiration property
     * @param DateTime|null $value Value to set for the lastChargedForExpiration property.
    */
    public function setLastChargedForExpiration(?DateTime $value): void {
        $this->lastChargedForExpiration = $value;
    }

    /**
     * Sets the lastNoticedForExpiration property value. The lastNoticedForExpiration property
     * @param DateTime|null $value Value to set for the lastNoticedForExpiration property.
    */
    public function setLastNoticedForExpiration(?DateTime $value): void {
        $this->lastNoticedForExpiration = $value;
    }

    /**
     * Sets the nextRetryAt property value. The nextRetryAt property
     * @param DateTime|null $value Value to set for the nextRetryAt property.
    */
    public function setNextRetryAt(?DateTime $value): void {
        $this->nextRetryAt = $value;
    }

    /**
     * Sets the renewalCarrierOrderId property value. The renewalCarrierOrderId property
     * @param string|null $value Value to set for the renewalCarrierOrderId property.
    */
    public function setRenewalCarrierOrderId(?string $value): void {
        $this->renewalCarrierOrderId = $value;
    }

    /**
     * Sets the renewalChargeAt property value. The renewalChargeAt property
     * @param DateTime|null $value Value to set for the renewalChargeAt property.
    */
    public function setRenewalChargeAt(?DateTime $value): void {
        $this->renewalChargeAt = $value;
    }

    /**
     * Sets the renewalQuotedAt property value. The renewalQuotedAt property
     * @param DateTime|null $value Value to set for the renewalQuotedAt property.
    */
    public function setRenewalQuotedAt(?DateTime $value): void {
        $this->renewalQuotedAt = $value;
    }

    /**
     * Sets the renewalQuotedPremium property value. The renewalQuotedPremium property
     * @param float|null $value Value to set for the renewalQuotedPremium property.
    */
    public function setRenewalQuotedPremium(?float $value): void {
        $this->renewalQuotedPremium = $value;
    }

    /**
     * Sets the renewalQuoteId property value. Renewal quote id
     * @param string|null $value Value to set for the renewalQuoteId property.
    */
    public function setRenewalQuoteId(?string $value): void {
        $this->renewalQuoteId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PolicyRenewalStatus|null $value Value to set for the status property.
    */
    public function setStatus(?PolicyRenewalStatus $value): void {
        $this->status = $value;
    }

}
