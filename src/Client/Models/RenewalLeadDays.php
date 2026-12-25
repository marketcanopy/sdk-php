<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RenewalLeadDays implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $billingLeadDays Days before the policy expiration date that the renewal is charged. Unset inherits from the template, then the organization.
    */
    private ?float $billingLeadDays = null;
    
    /**
     * @var float|null $carrierCancelNoticeDays Days before the policy expiration date by which the carrier must be told to cancel a policy that is not renewing (its notice to the obligee). Unset inherits from the template; with neither, there is no such deadline.
    */
    private ?float $carrierCancelNoticeDays = null;
    
    /**
     * @var float|null $declineRetryLimit How many times a declined renewal card is charged again (1, 3 and 7 days after each decline), counting every declined attempt for the term; 0 retries none. Never on or after the day the carrier must be told to cancel. Unset inherits from the template, then 3.
    */
    private ?float $declineRetryLimit = null;
    
    /**
     * @var float|null $noticeLeadDays Days before the charge that the renewal notice is sent (0 sends none). Unset inherits from the template, then the organization.
    */
    private ?float $noticeLeadDays = null;
    
    /**
     * @var float|null $payByLeadDays Days before the policy expiration date that a customer with no card on file is asked to pay by, in the renewal reminder. Unset inherits from the template, then uses the charge day (billingLeadDays).
    */
    private ?float $payByLeadDays = null;
    
    /**
     * Instantiates a new RenewalLeadDays and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RenewalLeadDays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RenewalLeadDays {
        return new RenewalLeadDays();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billingLeadDays property value. Days before the policy expiration date that the renewal is charged. Unset inherits from the template, then the organization.
     * @return float|null
    */
    public function getBillingLeadDays(): ?float {
        return $this->billingLeadDays;
    }

    /**
     * Gets the carrierCancelNoticeDays property value. Days before the policy expiration date by which the carrier must be told to cancel a policy that is not renewing (its notice to the obligee). Unset inherits from the template; with neither, there is no such deadline.
     * @return float|null
    */
    public function getCarrierCancelNoticeDays(): ?float {
        return $this->carrierCancelNoticeDays;
    }

    /**
     * Gets the declineRetryLimit property value. How many times a declined renewal card is charged again (1, 3 and 7 days after each decline), counting every declined attempt for the term; 0 retries none. Never on or after the day the carrier must be told to cancel. Unset inherits from the template, then 3.
     * @return float|null
    */
    public function getDeclineRetryLimit(): ?float {
        return $this->declineRetryLimit;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billingLeadDays' => fn(ParseNode $n) => $o->setBillingLeadDays($n->getFloatValue()),
            'carrierCancelNoticeDays' => fn(ParseNode $n) => $o->setCarrierCancelNoticeDays($n->getFloatValue()),
            'declineRetryLimit' => fn(ParseNode $n) => $o->setDeclineRetryLimit($n->getFloatValue()),
            'noticeLeadDays' => fn(ParseNode $n) => $o->setNoticeLeadDays($n->getFloatValue()),
            'payByLeadDays' => fn(ParseNode $n) => $o->setPayByLeadDays($n->getFloatValue()),
        ];
    }

    /**
     * Gets the noticeLeadDays property value. Days before the charge that the renewal notice is sent (0 sends none). Unset inherits from the template, then the organization.
     * @return float|null
    */
    public function getNoticeLeadDays(): ?float {
        return $this->noticeLeadDays;
    }

    /**
     * Gets the payByLeadDays property value. Days before the policy expiration date that a customer with no card on file is asked to pay by, in the renewal reminder. Unset inherits from the template, then uses the charge day (billingLeadDays).
     * @return float|null
    */
    public function getPayByLeadDays(): ?float {
        return $this->payByLeadDays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('billingLeadDays', $this->getBillingLeadDays());
        $writer->writeFloatValue('carrierCancelNoticeDays', $this->getCarrierCancelNoticeDays());
        $writer->writeFloatValue('declineRetryLimit', $this->getDeclineRetryLimit());
        $writer->writeFloatValue('noticeLeadDays', $this->getNoticeLeadDays());
        $writer->writeFloatValue('payByLeadDays', $this->getPayByLeadDays());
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
     * Sets the billingLeadDays property value. Days before the policy expiration date that the renewal is charged. Unset inherits from the template, then the organization.
     * @param float|null $value Value to set for the billingLeadDays property.
    */
    public function setBillingLeadDays(?float $value): void {
        $this->billingLeadDays = $value;
    }

    /**
     * Sets the carrierCancelNoticeDays property value. Days before the policy expiration date by which the carrier must be told to cancel a policy that is not renewing (its notice to the obligee). Unset inherits from the template; with neither, there is no such deadline.
     * @param float|null $value Value to set for the carrierCancelNoticeDays property.
    */
    public function setCarrierCancelNoticeDays(?float $value): void {
        $this->carrierCancelNoticeDays = $value;
    }

    /**
     * Sets the declineRetryLimit property value. How many times a declined renewal card is charged again (1, 3 and 7 days after each decline), counting every declined attempt for the term; 0 retries none. Never on or after the day the carrier must be told to cancel. Unset inherits from the template, then 3.
     * @param float|null $value Value to set for the declineRetryLimit property.
    */
    public function setDeclineRetryLimit(?float $value): void {
        $this->declineRetryLimit = $value;
    }

    /**
     * Sets the noticeLeadDays property value. Days before the charge that the renewal notice is sent (0 sends none). Unset inherits from the template, then the organization.
     * @param float|null $value Value to set for the noticeLeadDays property.
    */
    public function setNoticeLeadDays(?float $value): void {
        $this->noticeLeadDays = $value;
    }

    /**
     * Sets the payByLeadDays property value. Days before the policy expiration date that a customer with no card on file is asked to pay by, in the renewal reminder. Unset inherits from the template, then uses the charge day (billingLeadDays).
     * @param float|null $value Value to set for the payByLeadDays property.
    */
    public function setPayByLeadDays(?float $value): void {
        $this->payByLeadDays = $value;
    }

}
