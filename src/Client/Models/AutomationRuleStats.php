<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationRuleStats implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AutomationStatsBreakdownItem>|null $breakdown The breakdown property
    */
    private ?array $breakdown = null;
    
    /**
     * @var array<AutomationStatsOutcomeItem>|null $byOutcome The byOutcome property
    */
    private ?array $byOutcome = null;
    
    /**
     * @var array<AutomationStatsPillItem>|null $byPill The byPill property
    */
    private ?array $byPill = null;
    
    /**
     * @var array<AutomationStatsVariantItem>|null $byVariant The byVariant property
    */
    private ?array $byVariant = null;
    
    /**
     * @var AutomationStatsSummary|null $summary The summary property
    */
    private ?AutomationStatsSummary $summary = null;
    
    /**
     * Instantiates a new AutomationRuleStats and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationRuleStats
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationRuleStats {
        return new AutomationRuleStats();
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
     * @return array<AutomationStatsBreakdownItem>|null
    */
    public function getBreakdown(): ?array {
        return $this->breakdown;
    }

    /**
     * Gets the byOutcome property value. The byOutcome property
     * @return array<AutomationStatsOutcomeItem>|null
    */
    public function getByOutcome(): ?array {
        return $this->byOutcome;
    }

    /**
     * Gets the byPill property value. The byPill property
     * @return array<AutomationStatsPillItem>|null
    */
    public function getByPill(): ?array {
        return $this->byPill;
    }

    /**
     * Gets the byVariant property value. The byVariant property
     * @return array<AutomationStatsVariantItem>|null
    */
    public function getByVariant(): ?array {
        return $this->byVariant;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breakdown' => fn(ParseNode $n) => $o->setBreakdown($n->getCollectionOfObjectValues([AutomationStatsBreakdownItem::class, 'createFromDiscriminatorValue'])),
            'byOutcome' => fn(ParseNode $n) => $o->setByOutcome($n->getCollectionOfObjectValues([AutomationStatsOutcomeItem::class, 'createFromDiscriminatorValue'])),
            'byPill' => fn(ParseNode $n) => $o->setByPill($n->getCollectionOfObjectValues([AutomationStatsPillItem::class, 'createFromDiscriminatorValue'])),
            'byVariant' => fn(ParseNode $n) => $o->setByVariant($n->getCollectionOfObjectValues([AutomationStatsVariantItem::class, 'createFromDiscriminatorValue'])),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getObjectValue([AutomationStatsSummary::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the summary property value. The summary property
     * @return AutomationStatsSummary|null
    */
    public function getSummary(): ?AutomationStatsSummary {
        return $this->summary;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('breakdown', $this->getBreakdown());
        $writer->writeCollectionOfObjectValues('byOutcome', $this->getByOutcome());
        $writer->writeCollectionOfObjectValues('byPill', $this->getByPill());
        $writer->writeCollectionOfObjectValues('byVariant', $this->getByVariant());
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
     * @param array<AutomationStatsBreakdownItem>|null $value Value to set for the breakdown property.
    */
    public function setBreakdown(?array $value): void {
        $this->breakdown = $value;
    }

    /**
     * Sets the byOutcome property value. The byOutcome property
     * @param array<AutomationStatsOutcomeItem>|null $value Value to set for the byOutcome property.
    */
    public function setByOutcome(?array $value): void {
        $this->byOutcome = $value;
    }

    /**
     * Sets the byPill property value. The byPill property
     * @param array<AutomationStatsPillItem>|null $value Value to set for the byPill property.
    */
    public function setByPill(?array $value): void {
        $this->byPill = $value;
    }

    /**
     * Sets the byVariant property value. The byVariant property
     * @param array<AutomationStatsVariantItem>|null $value Value to set for the byVariant property.
    */
    public function setByVariant(?array $value): void {
        $this->byVariant = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param AutomationStatsSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?AutomationStatsSummary $value): void {
        $this->summary = $value;
    }

}
