<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationStatsVariantItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $clicks The clicks property
    */
    private ?float $clicks = null;
    
    /**
     * @var float|null $clickThroughRate clicks / impressions * 100
    */
    private ?float $clickThroughRate = null;
    
    /**
     * @var float|null $clickToConversationRate conversations / clicks * 100
    */
    private ?float $clickToConversationRate = null;
    
    /**
     * @var float|null $conversations The conversations property
    */
    private ?float $conversations = null;
    
    /**
     * @var float|null $impressions The impressions property
    */
    private ?float $impressions = null;
    
    /**
     * @var float|null $outcomes The outcomes property
    */
    private ?float $outcomes = null;
    
    /**
     * @var string|null $variant The variant property
    */
    private ?string $variant = null;
    
    /**
     * Instantiates a new AutomationStatsVariantItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationStatsVariantItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationStatsVariantItem {
        return new AutomationStatsVariantItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clicks property value. The clicks property
     * @return float|null
    */
    public function getClicks(): ?float {
        return $this->clicks;
    }

    /**
     * Gets the clickThroughRate property value. clicks / impressions * 100
     * @return float|null
    */
    public function getClickThroughRate(): ?float {
        return $this->clickThroughRate;
    }

    /**
     * Gets the clickToConversationRate property value. conversations / clicks * 100
     * @return float|null
    */
    public function getClickToConversationRate(): ?float {
        return $this->clickToConversationRate;
    }

    /**
     * Gets the conversations property value. The conversations property
     * @return float|null
    */
    public function getConversations(): ?float {
        return $this->conversations;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getFloatValue()),
            'clickThroughRate' => fn(ParseNode $n) => $o->setClickThroughRate($n->getFloatValue()),
            'clickToConversationRate' => fn(ParseNode $n) => $o->setClickToConversationRate($n->getFloatValue()),
            'conversations' => fn(ParseNode $n) => $o->setConversations($n->getFloatValue()),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getFloatValue()),
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getFloatValue()),
            'variant' => fn(ParseNode $n) => $o->setVariant($n->getStringValue()),
        ];
    }

    /**
     * Gets the impressions property value. The impressions property
     * @return float|null
    */
    public function getImpressions(): ?float {
        return $this->impressions;
    }

    /**
     * Gets the outcomes property value. The outcomes property
     * @return float|null
    */
    public function getOutcomes(): ?float {
        return $this->outcomes;
    }

    /**
     * Gets the variant property value. The variant property
     * @return string|null
    */
    public function getVariant(): ?string {
        return $this->variant;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('clicks', $this->getClicks());
        $writer->writeFloatValue('clickThroughRate', $this->getClickThroughRate());
        $writer->writeFloatValue('clickToConversationRate', $this->getClickToConversationRate());
        $writer->writeFloatValue('conversations', $this->getConversations());
        $writer->writeFloatValue('impressions', $this->getImpressions());
        $writer->writeFloatValue('outcomes', $this->getOutcomes());
        $writer->writeStringValue('variant', $this->getVariant());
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
     * Sets the clicks property value. The clicks property
     * @param float|null $value Value to set for the clicks property.
    */
    public function setClicks(?float $value): void {
        $this->clicks = $value;
    }

    /**
     * Sets the clickThroughRate property value. clicks / impressions * 100
     * @param float|null $value Value to set for the clickThroughRate property.
    */
    public function setClickThroughRate(?float $value): void {
        $this->clickThroughRate = $value;
    }

    /**
     * Sets the clickToConversationRate property value. conversations / clicks * 100
     * @param float|null $value Value to set for the clickToConversationRate property.
    */
    public function setClickToConversationRate(?float $value): void {
        $this->clickToConversationRate = $value;
    }

    /**
     * Sets the conversations property value. The conversations property
     * @param float|null $value Value to set for the conversations property.
    */
    public function setConversations(?float $value): void {
        $this->conversations = $value;
    }

    /**
     * Sets the impressions property value. The impressions property
     * @param float|null $value Value to set for the impressions property.
    */
    public function setImpressions(?float $value): void {
        $this->impressions = $value;
    }

    /**
     * Sets the outcomes property value. The outcomes property
     * @param float|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?float $value): void {
        $this->outcomes = $value;
    }

    /**
     * Sets the variant property value. The variant property
     * @param string|null $value Value to set for the variant property.
    */
    public function setVariant(?string $value): void {
        $this->variant = $value;
    }

}
