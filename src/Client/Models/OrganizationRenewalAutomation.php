<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationRenewalAutomation implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoCancel When true, terminally failed cycles are auto-canceled with the carrier. When false, they enter cancellation_pending for admin review.
    */
    private ?bool $autoCancel = null;
    
    /**
     * @var bool|null $autoCharge When true, the renewal engine will attempt off-session charges for this org. When false, due cycles park as awaiting_approval until an admin acts.
    */
    private ?bool $autoCharge = null;
    
    /**
     * @var float|null $billingLeadDays Days before policy expirationDate that the off-session charge should be attempted.
    */
    private ?float $billingLeadDays = null;
    
    /**
     * @var float|null $noticeLeadDays Days before chargeAt that the renewal notice should be sent. Set to 0 to skip the notice email entirely.
    */
    private ?float $noticeLeadDays = null;
    
    /**
     * Instantiates a new OrganizationRenewalAutomation and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoCancel(false);
        $this->setAutoCharge(false);
        $this->setBillingLeadDays(60);
        $this->setNoticeLeadDays(14);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationRenewalAutomation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationRenewalAutomation {
        return new OrganizationRenewalAutomation();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoCancel property value. When true, terminally failed cycles are auto-canceled with the carrier. When false, they enter cancellation_pending for admin review.
     * @return bool|null
    */
    public function getAutoCancel(): ?bool {
        return $this->autoCancel;
    }

    /**
     * Gets the autoCharge property value. When true, the renewal engine will attempt off-session charges for this org. When false, due cycles park as awaiting_approval until an admin acts.
     * @return bool|null
    */
    public function getAutoCharge(): ?bool {
        return $this->autoCharge;
    }

    /**
     * Gets the billingLeadDays property value. Days before policy expirationDate that the off-session charge should be attempted.
     * @return float|null
    */
    public function getBillingLeadDays(): ?float {
        return $this->billingLeadDays;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoCancel' => fn(ParseNode $n) => $o->setAutoCancel($n->getBooleanValue()),
            'autoCharge' => fn(ParseNode $n) => $o->setAutoCharge($n->getBooleanValue()),
            'billingLeadDays' => fn(ParseNode $n) => $o->setBillingLeadDays($n->getFloatValue()),
            'noticeLeadDays' => fn(ParseNode $n) => $o->setNoticeLeadDays($n->getFloatValue()),
        ];
    }

    /**
     * Gets the noticeLeadDays property value. Days before chargeAt that the renewal notice should be sent. Set to 0 to skip the notice email entirely.
     * @return float|null
    */
    public function getNoticeLeadDays(): ?float {
        return $this->noticeLeadDays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoCancel', $this->getAutoCancel());
        $writer->writeBooleanValue('autoCharge', $this->getAutoCharge());
        $writer->writeFloatValue('billingLeadDays', $this->getBillingLeadDays());
        $writer->writeFloatValue('noticeLeadDays', $this->getNoticeLeadDays());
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
     * Sets the autoCancel property value. When true, terminally failed cycles are auto-canceled with the carrier. When false, they enter cancellation_pending for admin review.
     * @param bool|null $value Value to set for the autoCancel property.
    */
    public function setAutoCancel(?bool $value): void {
        $this->autoCancel = $value;
    }

    /**
     * Sets the autoCharge property value. When true, the renewal engine will attempt off-session charges for this org. When false, due cycles park as awaiting_approval until an admin acts.
     * @param bool|null $value Value to set for the autoCharge property.
    */
    public function setAutoCharge(?bool $value): void {
        $this->autoCharge = $value;
    }

    /**
     * Sets the billingLeadDays property value. Days before policy expirationDate that the off-session charge should be attempted.
     * @param float|null $value Value to set for the billingLeadDays property.
    */
    public function setBillingLeadDays(?float $value): void {
        $this->billingLeadDays = $value;
    }

    /**
     * Sets the noticeLeadDays property value. Days before chargeAt that the renewal notice should be sent. Set to 0 to skip the notice email entirely.
     * @param float|null $value Value to set for the noticeLeadDays property.
    */
    public function setNoticeLeadDays(?float $value): void {
        $this->noticeLeadDays = $value;
    }

}
