<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyRenewalAttemptDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at The at property
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $declineCode The declineCode property
    */
    private ?string $declineCode = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var PolicyRenewalAttemptOutcome|null $outcome The outcome property
    */
    private ?PolicyRenewalAttemptOutcome $outcome = null;
    
    /**
     * @var string|null $paymentIntentId The paymentIntentId property
    */
    private ?string $paymentIntentId = null;
    
    /**
     * Instantiates a new PolicyRenewalAttemptDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyRenewalAttemptDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyRenewalAttemptDto {
        return new PolicyRenewalAttemptDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the declineCode property value. The declineCode property
     * @return string|null
    */
    public function getDeclineCode(): ?string {
        return $this->declineCode;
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
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'declineCode' => fn(ParseNode $n) => $o->setDeclineCode($n->getStringValue()),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(PolicyRenewalAttemptOutcome::class)),
            'paymentIntentId' => fn(ParseNode $n) => $o->setPaymentIntentId($n->getStringValue()),
        ];
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return PolicyRenewalAttemptOutcome|null
    */
    public function getOutcome(): ?PolicyRenewalAttemptOutcome {
        return $this->outcome;
    }

    /**
     * Gets the paymentIntentId property value. The paymentIntentId property
     * @return string|null
    */
    public function getPaymentIntentId(): ?string {
        return $this->paymentIntentId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('declineCode', $this->getDeclineCode());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeStringValue('paymentIntentId', $this->getPaymentIntentId());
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
     * Sets the at property value. The at property
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the declineCode property value. The declineCode property
     * @param string|null $value Value to set for the declineCode property.
    */
    public function setDeclineCode(?string $value): void {
        $this->declineCode = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param PolicyRenewalAttemptOutcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?PolicyRenewalAttemptOutcome $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the paymentIntentId property value. The paymentIntentId property
     * @param string|null $value Value to set for the paymentIntentId property.
    */
    public function setPaymentIntentId(?string $value): void {
        $this->paymentIntentId = $value;
    }

}
