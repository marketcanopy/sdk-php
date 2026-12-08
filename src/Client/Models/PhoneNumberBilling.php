<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberBilling implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberBilling_billingStatus|null $billingStatus `past_due` while its billing run is unpaid; `suspended` once the grace ends (no calls, no texts)
    */
    private ?PhoneNumberBilling_billingStatus $billingStatus = null;
    
    /**
     * @var PhoneNumberBilling_funding|null $funding Who pays the number each month
    */
    private ?PhoneNumberBilling_funding $funding = null;
    
    /**
     * @var DateTime|null $lastBilledAt When a billing run last billed it
    */
    private ?DateTime $lastBilledAt = null;
    
    /**
     * @var float|null $monthlyPrice The monthly price agreed at acquisition, in dollars
    */
    private ?float $monthlyPrice = null;
    
    /**
     * @var DateTime|null $nextBillDate The billing run that bills it next
    */
    private ?DateTime $nextBillDate = null;
    
    /**
     * Instantiates a new PhoneNumberBilling and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberBilling
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberBilling {
        return new PhoneNumberBilling();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billingStatus property value. `past_due` while its billing run is unpaid; `suspended` once the grace ends (no calls, no texts)
     * @return PhoneNumberBilling_billingStatus|null
    */
    public function getBillingStatus(): ?PhoneNumberBilling_billingStatus {
        return $this->billingStatus;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billingStatus' => fn(ParseNode $n) => $o->setBillingStatus($n->getEnumValue(PhoneNumberBilling_billingStatus::class)),
            'funding' => fn(ParseNode $n) => $o->setFunding($n->getEnumValue(PhoneNumberBilling_funding::class)),
            'lastBilledAt' => fn(ParseNode $n) => $o->setLastBilledAt($n->getDateTimeValue()),
            'monthlyPrice' => fn(ParseNode $n) => $o->setMonthlyPrice($n->getFloatValue()),
            'nextBillDate' => fn(ParseNode $n) => $o->setNextBillDate($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the funding property value. Who pays the number each month
     * @return PhoneNumberBilling_funding|null
    */
    public function getFunding(): ?PhoneNumberBilling_funding {
        return $this->funding;
    }

    /**
     * Gets the lastBilledAt property value. When a billing run last billed it
     * @return DateTime|null
    */
    public function getLastBilledAt(): ?DateTime {
        return $this->lastBilledAt;
    }

    /**
     * Gets the monthlyPrice property value. The monthly price agreed at acquisition, in dollars
     * @return float|null
    */
    public function getMonthlyPrice(): ?float {
        return $this->monthlyPrice;
    }

    /**
     * Gets the nextBillDate property value. The billing run that bills it next
     * @return DateTime|null
    */
    public function getNextBillDate(): ?DateTime {
        return $this->nextBillDate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('billingStatus', $this->getBillingStatus());
        $writer->writeEnumValue('funding', $this->getFunding());
        $writer->writeDateTimeValue('lastBilledAt', $this->getLastBilledAt());
        $writer->writeFloatValue('monthlyPrice', $this->getMonthlyPrice());
        $writer->writeDateTimeValue('nextBillDate', $this->getNextBillDate());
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
     * Sets the billingStatus property value. `past_due` while its billing run is unpaid; `suspended` once the grace ends (no calls, no texts)
     * @param PhoneNumberBilling_billingStatus|null $value Value to set for the billingStatus property.
    */
    public function setBillingStatus(?PhoneNumberBilling_billingStatus $value): void {
        $this->billingStatus = $value;
    }

    /**
     * Sets the funding property value. Who pays the number each month
     * @param PhoneNumberBilling_funding|null $value Value to set for the funding property.
    */
    public function setFunding(?PhoneNumberBilling_funding $value): void {
        $this->funding = $value;
    }

    /**
     * Sets the lastBilledAt property value. When a billing run last billed it
     * @param DateTime|null $value Value to set for the lastBilledAt property.
    */
    public function setLastBilledAt(?DateTime $value): void {
        $this->lastBilledAt = $value;
    }

    /**
     * Sets the monthlyPrice property value. The monthly price agreed at acquisition, in dollars
     * @param float|null $value Value to set for the monthlyPrice property.
    */
    public function setMonthlyPrice(?float $value): void {
        $this->monthlyPrice = $value;
    }

    /**
     * Sets the nextBillDate property value. The billing run that bills it next
     * @param DateTime|null $value Value to set for the nextBillDate property.
    */
    public function setNextBillDate(?DateTime $value): void {
        $this->nextBillDate = $value;
    }

}
