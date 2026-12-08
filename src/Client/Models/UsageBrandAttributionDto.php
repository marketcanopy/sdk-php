<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageBrandAttributionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UsageBrandAttributionDto_consumedQuantityByMeter|null $consumedQuantityByMeter Consumed quantity per meter for this brand
    */
    private ?UsageBrandAttributionDto_consumedQuantityByMeter $consumedQuantityByMeter = null;
    
    /**
     * @var float|null $customerChargeMinor This brand's share of the cost, in minor units
    */
    private ?float $customerChargeMinor = null;
    
    /**
     * @var bool|null $isBillingRoot True for the billing root itself
    */
    private ?bool $isBillingRoot = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * Instantiates a new UsageBrandAttributionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageBrandAttributionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageBrandAttributionDto {
        return new UsageBrandAttributionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consumedQuantityByMeter property value. Consumed quantity per meter for this brand
     * @return UsageBrandAttributionDto_consumedQuantityByMeter|null
    */
    public function getConsumedQuantityByMeter(): ?UsageBrandAttributionDto_consumedQuantityByMeter {
        return $this->consumedQuantityByMeter;
    }

    /**
     * Gets the customerChargeMinor property value. This brand's share of the cost, in minor units
     * @return float|null
    */
    public function getCustomerChargeMinor(): ?float {
        return $this->customerChargeMinor;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'consumedQuantityByMeter' => fn(ParseNode $n) => $o->setConsumedQuantityByMeter($n->getObjectValue([UsageBrandAttributionDto_consumedQuantityByMeter::class, 'createFromDiscriminatorValue'])),
            'customerChargeMinor' => fn(ParseNode $n) => $o->setCustomerChargeMinor($n->getFloatValue()),
            'isBillingRoot' => fn(ParseNode $n) => $o->setIsBillingRoot($n->getBooleanValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
        ];
    }

    /**
     * Gets the isBillingRoot property value. True for the billing root itself
     * @return bool|null
    */
    public function getIsBillingRoot(): ?bool {
        return $this->isBillingRoot;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('consumedQuantityByMeter', $this->getConsumedQuantityByMeter());
        $writer->writeFloatValue('customerChargeMinor', $this->getCustomerChargeMinor());
        $writer->writeBooleanValue('isBillingRoot', $this->getIsBillingRoot());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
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
     * Sets the consumedQuantityByMeter property value. Consumed quantity per meter for this brand
     * @param UsageBrandAttributionDto_consumedQuantityByMeter|null $value Value to set for the consumedQuantityByMeter property.
    */
    public function setConsumedQuantityByMeter(?UsageBrandAttributionDto_consumedQuantityByMeter $value): void {
        $this->consumedQuantityByMeter = $value;
    }

    /**
     * Sets the customerChargeMinor property value. This brand's share of the cost, in minor units
     * @param float|null $value Value to set for the customerChargeMinor property.
    */
    public function setCustomerChargeMinor(?float $value): void {
        $this->customerChargeMinor = $value;
    }

    /**
     * Sets the isBillingRoot property value. True for the billing root itself
     * @param bool|null $value Value to set for the isBillingRoot property.
    */
    public function setIsBillingRoot(?bool $value): void {
        $this->isBillingRoot = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

}
