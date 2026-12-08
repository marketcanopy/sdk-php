<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsagePositionResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activeOrganizationId The one validated active organization
    */
    private ?string $activeOrganizationId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UsagePositionResponseDto_attributionScope|null $attributionScope Whose consumption and money the meter, cost and brand figures cover. A child brand sees its own; only the billing root sees the family split. Allowance figures always describe the root pool.
    */
    private ?UsagePositionResponseDto_attributionScope $attributionScope = null;
    
    /**
     * @var string|null $billingOrganizationId Organization that pays, resolved server-side
    */
    private ?string $billingOrganizationId = null;
    
    /**
     * @var array<UsageBrandAttributionDto>|null $brands The same period split by brand; sums to the root total
    */
    private ?array $brands = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var UsageExtraUsagePositionDto|null $extraUsage Members' AI usage past their seats this month, largest first. Absent for a child brand.
    */
    private ?UsageExtraUsagePositionDto $extraUsage = null;
    
    /**
     * @var array<UsageMeterPositionDto>|null $meters The meters property
    */
    private ?array $meters = null;
    
    /**
     * @var string|null $periodEnd The periodEnd property
    */
    private ?string $periodEnd = null;
    
    /**
     * @var string|null $periodId The periodId property
    */
    private ?string $periodId = null;
    
    /**
     * @var string|null $periodStart The periodStart property
    */
    private ?string $periodStart = null;
    
    /**
     * @var string|null $periodStatus The periodStatus property
    */
    private ?string $periodStatus = null;
    
    /**
     * @var array<UsageServicePositionDto>|null $services The same charges grouped by service label, largest first; sums to the total
    */
    private ?array $services = null;
    
    /**
     * @var float|null $totalCustomerChargeMinor Sum of every meter, in minor units
    */
    private ?float $totalCustomerChargeMinor = null;
    
    /**
     * @var float|null $unattributedLineCount Lines with no recorded brand, counted under the billing root. Zero once the attribution backfill has run.
    */
    private ?float $unattributedLineCount = null;
    
    /**
     * Instantiates a new UsagePositionResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsagePositionResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsagePositionResponseDto {
        return new UsagePositionResponseDto();
    }

    /**
     * Gets the activeOrganizationId property value. The one validated active organization
     * @return string|null
    */
    public function getActiveOrganizationId(): ?string {
        return $this->activeOrganizationId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attributionScope property value. Whose consumption and money the meter, cost and brand figures cover. A child brand sees its own; only the billing root sees the family split. Allowance figures always describe the root pool.
     * @return UsagePositionResponseDto_attributionScope|null
    */
    public function getAttributionScope(): ?UsagePositionResponseDto_attributionScope {
        return $this->attributionScope;
    }

    /**
     * Gets the billingOrganizationId property value. Organization that pays, resolved server-side
     * @return string|null
    */
    public function getBillingOrganizationId(): ?string {
        return $this->billingOrganizationId;
    }

    /**
     * Gets the brands property value. The same period split by brand; sums to the root total
     * @return array<UsageBrandAttributionDto>|null
    */
    public function getBrands(): ?array {
        return $this->brands;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the extraUsage property value. Members' AI usage past their seats this month, largest first. Absent for a child brand.
     * @return UsageExtraUsagePositionDto|null
    */
    public function getExtraUsage(): ?UsageExtraUsagePositionDto {
        return $this->extraUsage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activeOrganizationId' => fn(ParseNode $n) => $o->setActiveOrganizationId($n->getStringValue()),
            'attributionScope' => fn(ParseNode $n) => $o->setAttributionScope($n->getEnumValue(UsagePositionResponseDto_attributionScope::class)),
            'billingOrganizationId' => fn(ParseNode $n) => $o->setBillingOrganizationId($n->getStringValue()),
            'brands' => fn(ParseNode $n) => $o->setBrands($n->getCollectionOfObjectValues([UsageBrandAttributionDto::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'extraUsage' => fn(ParseNode $n) => $o->setExtraUsage($n->getObjectValue([UsageExtraUsagePositionDto::class, 'createFromDiscriminatorValue'])),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([UsageMeterPositionDto::class, 'createFromDiscriminatorValue'])),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getStringValue()),
            'periodId' => fn(ParseNode $n) => $o->setPeriodId($n->getStringValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getStringValue()),
            'periodStatus' => fn(ParseNode $n) => $o->setPeriodStatus($n->getStringValue()),
            'services' => fn(ParseNode $n) => $o->setServices($n->getCollectionOfObjectValues([UsageServicePositionDto::class, 'createFromDiscriminatorValue'])),
            'totalCustomerChargeMinor' => fn(ParseNode $n) => $o->setTotalCustomerChargeMinor($n->getFloatValue()),
            'unattributedLineCount' => fn(ParseNode $n) => $o->setUnattributedLineCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the meters property value. The meters property
     * @return array<UsageMeterPositionDto>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the periodEnd property value. The periodEnd property
     * @return string|null
    */
    public function getPeriodEnd(): ?string {
        return $this->periodEnd;
    }

    /**
     * Gets the periodId property value. The periodId property
     * @return string|null
    */
    public function getPeriodId(): ?string {
        return $this->periodId;
    }

    /**
     * Gets the periodStart property value. The periodStart property
     * @return string|null
    */
    public function getPeriodStart(): ?string {
        return $this->periodStart;
    }

    /**
     * Gets the periodStatus property value. The periodStatus property
     * @return string|null
    */
    public function getPeriodStatus(): ?string {
        return $this->periodStatus;
    }

    /**
     * Gets the services property value. The same charges grouped by service label, largest first; sums to the total
     * @return array<UsageServicePositionDto>|null
    */
    public function getServices(): ?array {
        return $this->services;
    }

    /**
     * Gets the totalCustomerChargeMinor property value. Sum of every meter, in minor units
     * @return float|null
    */
    public function getTotalCustomerChargeMinor(): ?float {
        return $this->totalCustomerChargeMinor;
    }

    /**
     * Gets the unattributedLineCount property value. Lines with no recorded brand, counted under the billing root. Zero once the attribution backfill has run.
     * @return float|null
    */
    public function getUnattributedLineCount(): ?float {
        return $this->unattributedLineCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('activeOrganizationId', $this->getActiveOrganizationId());
        $writer->writeEnumValue('attributionScope', $this->getAttributionScope());
        $writer->writeStringValue('billingOrganizationId', $this->getBillingOrganizationId());
        $writer->writeCollectionOfObjectValues('brands', $this->getBrands());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('extraUsage', $this->getExtraUsage());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeStringValue('periodEnd', $this->getPeriodEnd());
        $writer->writeStringValue('periodId', $this->getPeriodId());
        $writer->writeStringValue('periodStart', $this->getPeriodStart());
        $writer->writeStringValue('periodStatus', $this->getPeriodStatus());
        $writer->writeCollectionOfObjectValues('services', $this->getServices());
        $writer->writeFloatValue('totalCustomerChargeMinor', $this->getTotalCustomerChargeMinor());
        $writer->writeFloatValue('unattributedLineCount', $this->getUnattributedLineCount());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activeOrganizationId property value. The one validated active organization
     * @param string|null $value Value to set for the activeOrganizationId property.
    */
    public function setActiveOrganizationId(?string $value): void {
        $this->activeOrganizationId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the attributionScope property value. Whose consumption and money the meter, cost and brand figures cover. A child brand sees its own; only the billing root sees the family split. Allowance figures always describe the root pool.
     * @param UsagePositionResponseDto_attributionScope|null $value Value to set for the attributionScope property.
    */
    public function setAttributionScope(?UsagePositionResponseDto_attributionScope $value): void {
        $this->attributionScope = $value;
    }

    /**
     * Sets the billingOrganizationId property value. Organization that pays, resolved server-side
     * @param string|null $value Value to set for the billingOrganizationId property.
    */
    public function setBillingOrganizationId(?string $value): void {
        $this->billingOrganizationId = $value;
    }

    /**
     * Sets the brands property value. The same period split by brand; sums to the root total
     * @param array<UsageBrandAttributionDto>|null $value Value to set for the brands property.
    */
    public function setBrands(?array $value): void {
        $this->brands = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the extraUsage property value. Members' AI usage past their seats this month, largest first. Absent for a child brand.
     * @param UsageExtraUsagePositionDto|null $value Value to set for the extraUsage property.
    */
    public function setExtraUsage(?UsageExtraUsagePositionDto $value): void {
        $this->extraUsage = $value;
    }

    /**
     * Sets the meters property value. The meters property
     * @param array<UsageMeterPositionDto>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the periodEnd property value. The periodEnd property
     * @param string|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?string $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodId property value. The periodId property
     * @param string|null $value Value to set for the periodId property.
    */
    public function setPeriodId(?string $value): void {
        $this->periodId = $value;
    }

    /**
     * Sets the periodStart property value. The periodStart property
     * @param string|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?string $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the periodStatus property value. The periodStatus property
     * @param string|null $value Value to set for the periodStatus property.
    */
    public function setPeriodStatus(?string $value): void {
        $this->periodStatus = $value;
    }

    /**
     * Sets the services property value. The same charges grouped by service label, largest first; sums to the total
     * @param array<UsageServicePositionDto>|null $value Value to set for the services property.
    */
    public function setServices(?array $value): void {
        $this->services = $value;
    }

    /**
     * Sets the totalCustomerChargeMinor property value. Sum of every meter, in minor units
     * @param float|null $value Value to set for the totalCustomerChargeMinor property.
    */
    public function setTotalCustomerChargeMinor(?float $value): void {
        $this->totalCustomerChargeMinor = $value;
    }

    /**
     * Sets the unattributedLineCount property value. Lines with no recorded brand, counted under the billing root. Zero once the attribution backfill has run.
     * @param float|null $value Value to set for the unattributedLineCount property.
    */
    public function setUnattributedLineCount(?float $value): void {
        $this->unattributedLineCount = $value;
    }

}
