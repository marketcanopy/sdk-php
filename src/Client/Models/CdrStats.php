<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrStats implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<CdrStatsBreakdownItem>|null $breakdown The breakdown property
    */
    private ?array $breakdown = null;
    
    /**
     * @var array<CdrStatsEntityTypeItem>|null $byEntityType The byEntityType property
    */
    private ?array $byEntityType = null;
    
    /**
     * @var array<CdrStatsHourItem>|null $byHour The byHour property
    */
    private ?array $byHour = null;
    
    /**
     * @var array<CdrStatsStatusItem>|null $byStatus The byStatus property
    */
    private ?array $byStatus = null;
    
    /**
     * @var array<CdrStatsUserItem>|null $byUser The byUser property
    */
    private ?array $byUser = null;
    
    /**
     * @var CdrStatsSummary|null $summary The summary property
    */
    private ?CdrStatsSummary $summary = null;
    
    /**
     * Instantiates a new CdrStats and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrStats
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrStats {
        return new CdrStats();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the breakdown property value. The breakdown property
     * @return array<CdrStatsBreakdownItem>|null
    */
    public function getBreakdown(): ?array {
        return $this->breakdown;
    }

    /**
     * Gets the byEntityType property value. The byEntityType property
     * @return array<CdrStatsEntityTypeItem>|null
    */
    public function getByEntityType(): ?array {
        return $this->byEntityType;
    }

    /**
     * Gets the byHour property value. The byHour property
     * @return array<CdrStatsHourItem>|null
    */
    public function getByHour(): ?array {
        return $this->byHour;
    }

    /**
     * Gets the byStatus property value. The byStatus property
     * @return array<CdrStatsStatusItem>|null
    */
    public function getByStatus(): ?array {
        return $this->byStatus;
    }

    /**
     * Gets the byUser property value. The byUser property
     * @return array<CdrStatsUserItem>|null
    */
    public function getByUser(): ?array {
        return $this->byUser;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breakdown' => fn(ParseNode $n) => $o->setBreakdown($n->getCollectionOfObjectValues([CdrStatsBreakdownItem::class, 'createFromDiscriminatorValue'])),
            'byEntityType' => fn(ParseNode $n) => $o->setByEntityType($n->getCollectionOfObjectValues([CdrStatsEntityTypeItem::class, 'createFromDiscriminatorValue'])),
            'byHour' => fn(ParseNode $n) => $o->setByHour($n->getCollectionOfObjectValues([CdrStatsHourItem::class, 'createFromDiscriminatorValue'])),
            'byStatus' => fn(ParseNode $n) => $o->setByStatus($n->getCollectionOfObjectValues([CdrStatsStatusItem::class, 'createFromDiscriminatorValue'])),
            'byUser' => fn(ParseNode $n) => $o->setByUser($n->getCollectionOfObjectValues([CdrStatsUserItem::class, 'createFromDiscriminatorValue'])),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([CdrStatsSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the summary property value. The summary property
     * @return CdrStatsSummary|null
    */
    public function getSummary(): ?CdrStatsSummary {
        return $this->summary;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('breakdown', $this->getBreakdown());
        $writer->writeCollectionOfObjectValues('byEntityType', $this->getByEntityType());
        $writer->writeCollectionOfObjectValues('byHour', $this->getByHour());
        $writer->writeCollectionOfObjectValues('byStatus', $this->getByStatus());
        $writer->writeCollectionOfObjectValues('byUser', $this->getByUser());
        $writer->writeObjectValue('summary', $this->getSummary());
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
     * Sets the breakdown property value. The breakdown property
     * @param array<CdrStatsBreakdownItem>|null $value Value to set for the breakdown property.
    */
    public function setBreakdown(?array $value): void {
        $this->breakdown = $value;
    }

    /**
     * Sets the byEntityType property value. The byEntityType property
     * @param array<CdrStatsEntityTypeItem>|null $value Value to set for the byEntityType property.
    */
    public function setByEntityType(?array $value): void {
        $this->byEntityType = $value;
    }

    /**
     * Sets the byHour property value. The byHour property
     * @param array<CdrStatsHourItem>|null $value Value to set for the byHour property.
    */
    public function setByHour(?array $value): void {
        $this->byHour = $value;
    }

    /**
     * Sets the byStatus property value. The byStatus property
     * @param array<CdrStatsStatusItem>|null $value Value to set for the byStatus property.
    */
    public function setByStatus(?array $value): void {
        $this->byStatus = $value;
    }

    /**
     * Sets the byUser property value. The byUser property
     * @param array<CdrStatsUserItem>|null $value Value to set for the byUser property.
    */
    public function setByUser(?array $value): void {
        $this->byUser = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param CdrStatsSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?CdrStatsSummary $value): void {
        $this->summary = $value;
    }

}
