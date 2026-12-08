<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationStatsBreakdownItem implements AdditionalDataHolder, Parsable 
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
     * @var float|null $conversations The conversations property
    */
    private ?float $conversations = null;
    
    /**
     * @var float|null $impressions The impressions property
    */
    private ?float $impressions = null;
    
    /**
     * @var string|null $key Bucket key (YYYY-MM-DD, YYYY-Www, or YYYY-MM by groupBy)
    */
    private ?string $key = null;
    
    /**
     * @var float|null $outcomes The outcomes property
    */
    private ?float $outcomes = null;
    
    /**
     * Instantiates a new AutomationStatsBreakdownItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationStatsBreakdownItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationStatsBreakdownItem {
        return new AutomationStatsBreakdownItem();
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
            'conversations' => fn(ParseNode $n) => $o->setConversations($n->getFloatValue()),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getFloatValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getFloatValue()),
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
     * Gets the key property value. Bucket key (YYYY-MM-DD, YYYY-Www, or YYYY-MM by groupBy)
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the outcomes property value. The outcomes property
     * @return float|null
    */
    public function getOutcomes(): ?float {
        return $this->outcomes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('clicks', $this->getClicks());
        $writer->writeFloatValue('conversations', $this->getConversations());
        $writer->writeFloatValue('impressions', $this->getImpressions());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeFloatValue('outcomes', $this->getOutcomes());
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
     * Sets the key property value. Bucket key (YYYY-MM-DD, YYYY-Www, or YYYY-MM by groupBy)
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the outcomes property value. The outcomes property
     * @param float|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?float $value): void {
        $this->outcomes = $value;
    }

}
