<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationWidgetStats implements AdditionalDataHolder, Parsable 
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
     * @var array<AutomationStatsRuleItem>|null $byRule The byRule property
    */
    private ?array $byRule = null;
    
    /**
     * @var AutomationStatsSummary|null $summary The summary property
    */
    private ?AutomationStatsSummary $summary = null;
    
    /**
     * Instantiates a new AutomationWidgetStats and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationWidgetStats
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationWidgetStats {
        return new AutomationWidgetStats();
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
     * Gets the byRule property value. The byRule property
     * @return array<AutomationStatsRuleItem>|null
    */
    public function getByRule(): ?array {
        return $this->byRule;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breakdown' => fn(ParseNode $n) => $o->setBreakdown($n->getCollectionOfObjectValues([AutomationStatsBreakdownItem::class, 'createFromDiscriminatorValue'])),
            'byRule' => fn(ParseNode $n) => $o->setByRule($n->getCollectionOfObjectValues([AutomationStatsRuleItem::class, 'createFromDiscriminatorValue'])),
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
        $writer->writeCollectionOfObjectValues('byRule', $this->getByRule());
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
     * Sets the byRule property value. The byRule property
     * @param array<AutomationStatsRuleItem>|null $value Value to set for the byRule property.
    */
    public function setByRule(?array $value): void {
        $this->byRule = $value;
    }

    /**
     * Sets the summary property value. The summary property
     * @param AutomationStatsSummary|null $value Value to set for the summary property.
    */
    public function setSummary(?AutomationStatsSummary $value): void {
        $this->summary = $value;
    }

}
