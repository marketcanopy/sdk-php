<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteHostingResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteHostingBillingResponse|null $billing The billing property
    */
    private ?SiteHostingBillingResponse $billing = null;
    
    /**
     * @var SiteHostingResponse_edition|null $edition The edition property
    */
    private ?SiteHostingResponse_edition $edition = null;
    
    /**
     * @var DateTime|null $hostnamesReleasedAt The hostnamesReleasedAt property
    */
    private ?DateTime $hostnamesReleasedAt = null;
    
    /**
     * @var SiteHostingMaintenanceResponse|null $maintenance The maintenance property
    */
    private ?SiteHostingMaintenanceResponse $maintenance = null;
    
    /**
     * @var SiteHostingParkedResponse|null $parked The parked property
    */
    private ?SiteHostingParkedResponse $parked = null;
    
    /**
     * @var SiteHostingSuspensionResponse|null $suspension The suspension property
    */
    private ?SiteHostingSuspensionResponse $suspension = null;
    
    /**
     * @var SiteHostingUsageHoldResponse|null $usageHold The usageHold property
    */
    private ?SiteHostingUsageHoldResponse $usageHold = null;
    
    /**
     * Instantiates a new SiteHostingResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteHostingResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteHostingResponse {
        return new SiteHostingResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billing property value. The billing property
     * @return SiteHostingBillingResponse|null
    */
    public function getBilling(): ?SiteHostingBillingResponse {
        return $this->billing;
    }

    /**
     * Gets the edition property value. The edition property
     * @return SiteHostingResponse_edition|null
    */
    public function getEdition(): ?SiteHostingResponse_edition {
        return $this->edition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billing' => fn(ParseNode $n) => $o->setBilling($n->getObjectValue([SiteHostingBillingResponse::class, 'createFromDiscriminatorValue'])),
            'edition' => fn(ParseNode $n) => $o->setEdition($n->getEnumValue(SiteHostingResponse_edition::class)),
            'hostnamesReleasedAt' => fn(ParseNode $n) => $o->setHostnamesReleasedAt($n->getDateTimeValue()),
            'maintenance' => fn(ParseNode $n) => $o->setMaintenance($n->getObjectValue([SiteHostingMaintenanceResponse::class, 'createFromDiscriminatorValue'])),
            'parked' => fn(ParseNode $n) => $o->setParked($n->getObjectValue([SiteHostingParkedResponse::class, 'createFromDiscriminatorValue'])),
            'suspension' => fn(ParseNode $n) => $o->setSuspension($n->getObjectValue([SiteHostingSuspensionResponse::class, 'createFromDiscriminatorValue'])),
            'usageHold' => fn(ParseNode $n) => $o->setUsageHold($n->getObjectValue([SiteHostingUsageHoldResponse::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the hostnamesReleasedAt property value. The hostnamesReleasedAt property
     * @return DateTime|null
    */
    public function getHostnamesReleasedAt(): ?DateTime {
        return $this->hostnamesReleasedAt;
    }

    /**
     * Gets the maintenance property value. The maintenance property
     * @return SiteHostingMaintenanceResponse|null
    */
    public function getMaintenance(): ?SiteHostingMaintenanceResponse {
        return $this->maintenance;
    }

    /**
     * Gets the parked property value. The parked property
     * @return SiteHostingParkedResponse|null
    */
    public function getParked(): ?SiteHostingParkedResponse {
        return $this->parked;
    }

    /**
     * Gets the suspension property value. The suspension property
     * @return SiteHostingSuspensionResponse|null
    */
    public function getSuspension(): ?SiteHostingSuspensionResponse {
        return $this->suspension;
    }

    /**
     * Gets the usageHold property value. The usageHold property
     * @return SiteHostingUsageHoldResponse|null
    */
    public function getUsageHold(): ?SiteHostingUsageHoldResponse {
        return $this->usageHold;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('billing', $this->getBilling());
        $writer->writeEnumValue('edition', $this->getEdition());
        $writer->writeDateTimeValue('hostnamesReleasedAt', $this->getHostnamesReleasedAt());
        $writer->writeObjectValue('maintenance', $this->getMaintenance());
        $writer->writeObjectValue('parked', $this->getParked());
        $writer->writeObjectValue('suspension', $this->getSuspension());
        $writer->writeObjectValue('usageHold', $this->getUsageHold());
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
     * Sets the billing property value. The billing property
     * @param SiteHostingBillingResponse|null $value Value to set for the billing property.
    */
    public function setBilling(?SiteHostingBillingResponse $value): void {
        $this->billing = $value;
    }

    /**
     * Sets the edition property value. The edition property
     * @param SiteHostingResponse_edition|null $value Value to set for the edition property.
    */
    public function setEdition(?SiteHostingResponse_edition $value): void {
        $this->edition = $value;
    }

    /**
     * Sets the hostnamesReleasedAt property value. The hostnamesReleasedAt property
     * @param DateTime|null $value Value to set for the hostnamesReleasedAt property.
    */
    public function setHostnamesReleasedAt(?DateTime $value): void {
        $this->hostnamesReleasedAt = $value;
    }

    /**
     * Sets the maintenance property value. The maintenance property
     * @param SiteHostingMaintenanceResponse|null $value Value to set for the maintenance property.
    */
    public function setMaintenance(?SiteHostingMaintenanceResponse $value): void {
        $this->maintenance = $value;
    }

    /**
     * Sets the parked property value. The parked property
     * @param SiteHostingParkedResponse|null $value Value to set for the parked property.
    */
    public function setParked(?SiteHostingParkedResponse $value): void {
        $this->parked = $value;
    }

    /**
     * Sets the suspension property value. The suspension property
     * @param SiteHostingSuspensionResponse|null $value Value to set for the suspension property.
    */
    public function setSuspension(?SiteHostingSuspensionResponse $value): void {
        $this->suspension = $value;
    }

    /**
     * Sets the usageHold property value. The usageHold property
     * @param SiteHostingUsageHoldResponse|null $value Value to set for the usageHold property.
    */
    public function setUsageHold(?SiteHostingUsageHoldResponse $value): void {
        $this->usageHold = $value;
    }

}
