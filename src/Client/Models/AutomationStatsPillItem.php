<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationStatsPillItem implements AdditionalDataHolder, Parsable 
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
     * @var float|null $clickShare pill clicks / total clicks * 100
    */
    private ?float $clickShare = null;
    
    /**
     * @var float|null $conversations The conversations property
    */
    private ?float $conversations = null;
    
    /**
     * @var float|null $outcomes The outcomes property
    */
    private ?float $outcomes = null;
    
    /**
     * @var string|null $pillId The pillId property
    */
    private ?string $pillId = null;
    
    /**
     * Instantiates a new AutomationStatsPillItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationStatsPillItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationStatsPillItem {
        return new AutomationStatsPillItem();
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
     * Gets the clickShare property value. pill clicks / total clicks * 100
     * @return float|null
    */
    public function getClickShare(): ?float {
        return $this->clickShare;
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
            'clickShare' => fn(ParseNode $n) => $o->setClickShare($n->getFloatValue()),
            'conversations' => fn(ParseNode $n) => $o->setConversations($n->getFloatValue()),
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getFloatValue()),
            'pillId' => fn(ParseNode $n) => $o->setPillId($n->getStringValue()),
        ];
    }

    /**
     * Gets the outcomes property value. The outcomes property
     * @return float|null
    */
    public function getOutcomes(): ?float {
        return $this->outcomes;
    }

    /**
     * Gets the pillId property value. The pillId property
     * @return string|null
    */
    public function getPillId(): ?string {
        return $this->pillId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('clicks', $this->getClicks());
        $writer->writeFloatValue('clickShare', $this->getClickShare());
        $writer->writeFloatValue('conversations', $this->getConversations());
        $writer->writeFloatValue('outcomes', $this->getOutcomes());
        $writer->writeStringValue('pillId', $this->getPillId());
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
     * Sets the clickShare property value. pill clicks / total clicks * 100
     * @param float|null $value Value to set for the clickShare property.
    */
    public function setClickShare(?float $value): void {
        $this->clickShare = $value;
    }

    /**
     * Sets the conversations property value. The conversations property
     * @param float|null $value Value to set for the conversations property.
    */
    public function setConversations(?float $value): void {
        $this->conversations = $value;
    }

    /**
     * Sets the outcomes property value. The outcomes property
     * @param float|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?float $value): void {
        $this->outcomes = $value;
    }

    /**
     * Sets the pillId property value. The pillId property
     * @param string|null $value Value to set for the pillId property.
    */
    public function setPillId(?string $value): void {
        $this->pillId = $value;
    }

}
