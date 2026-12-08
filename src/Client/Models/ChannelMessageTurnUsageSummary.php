<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageTurnUsageSummary implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $costUsd The costUsd property
    */
    private ?float $costUsd = null;
    
    /**
     * @var float|null $inputTokens The inputTokens property
    */
    private ?float $inputTokens = null;
    
    /**
     * @var float|null $outputTokens The outputTokens property
    */
    private ?float $outputTokens = null;
    
    /**
     * Instantiates a new ChannelMessageTurnUsageSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageTurnUsageSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageTurnUsageSummary {
        return new ChannelMessageTurnUsageSummary();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the costUsd property value. The costUsd property
     * @return float|null
    */
    public function getCostUsd(): ?float {
        return $this->costUsd;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'costUsd' => fn(ParseNode $n) => $o->setCostUsd($n->getFloatValue()),
            'inputTokens' => fn(ParseNode $n) => $o->setInputTokens($n->getFloatValue()),
            'outputTokens' => fn(ParseNode $n) => $o->setOutputTokens($n->getFloatValue()),
        ];
    }

    /**
     * Gets the inputTokens property value. The inputTokens property
     * @return float|null
    */
    public function getInputTokens(): ?float {
        return $this->inputTokens;
    }

    /**
     * Gets the outputTokens property value. The outputTokens property
     * @return float|null
    */
    public function getOutputTokens(): ?float {
        return $this->outputTokens;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('costUsd', $this->getCostUsd());
        $writer->writeFloatValue('inputTokens', $this->getInputTokens());
        $writer->writeFloatValue('outputTokens', $this->getOutputTokens());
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
     * Sets the costUsd property value. The costUsd property
     * @param float|null $value Value to set for the costUsd property.
    */
    public function setCostUsd(?float $value): void {
        $this->costUsd = $value;
    }

    /**
     * Sets the inputTokens property value. The inputTokens property
     * @param float|null $value Value to set for the inputTokens property.
    */
    public function setInputTokens(?float $value): void {
        $this->inputTokens = $value;
    }

    /**
     * Sets the outputTokens property value. The outputTokens property
     * @param float|null $value Value to set for the outputTokens property.
    */
    public function setOutputTokens(?float $value): void {
        $this->outputTokens = $value;
    }

}
