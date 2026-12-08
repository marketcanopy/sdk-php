<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageExtraUsagePositionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<UsageExtraUsageMemberDto>|null $members The members property
    */
    private ?array $members = null;
    
    /**
     * @var string|null $monthStart The monthStart property
    */
    private ?string $monthStart = null;
    
    /**
     * @var float|null $spentMinor Minor currency units
    */
    private ?float $spentMinor = null;
    
    /**
     * Instantiates a new UsageExtraUsagePositionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageExtraUsagePositionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageExtraUsagePositionDto {
        return new UsageExtraUsagePositionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'members' => fn(ParseNode $n) => $o->setMembers($n->getCollectionOfObjectValues([UsageExtraUsageMemberDto::class, 'createFromDiscriminatorValue'])),
            'monthStart' => fn(ParseNode $n) => $o->setMonthStart($n->getStringValue()),
            'spentMinor' => fn(ParseNode $n) => $o->setSpentMinor($n->getFloatValue()),
        ];
    }

    /**
     * Gets the members property value. The members property
     * @return array<UsageExtraUsageMemberDto>|null
    */
    public function getMembers(): ?array {
        return $this->members;
    }

    /**
     * Gets the monthStart property value. The monthStart property
     * @return string|null
    */
    public function getMonthStart(): ?string {
        return $this->monthStart;
    }

    /**
     * Gets the spentMinor property value. Minor currency units
     * @return float|null
    */
    public function getSpentMinor(): ?float {
        return $this->spentMinor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('members', $this->getMembers());
        $writer->writeStringValue('monthStart', $this->getMonthStart());
        $writer->writeFloatValue('spentMinor', $this->getSpentMinor());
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
     * Sets the members property value. The members property
     * @param array<UsageExtraUsageMemberDto>|null $value Value to set for the members property.
    */
    public function setMembers(?array $value): void {
        $this->members = $value;
    }

    /**
     * Sets the monthStart property value. The monthStart property
     * @param string|null $value Value to set for the monthStart property.
    */
    public function setMonthStart(?string $value): void {
        $this->monthStart = $value;
    }

    /**
     * Sets the spentMinor property value. Minor currency units
     * @param float|null $value Value to set for the spentMinor property.
    */
    public function setSpentMinor(?float $value): void {
        $this->spentMinor = $value;
    }

}
