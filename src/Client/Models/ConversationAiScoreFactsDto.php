<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationAiScoreFactsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $average Mean, 1 to 5
    */
    private ?float $average = null;
    
    /**
     * @var RateDto|null $satisfiedRate Scores of 4 or 5 over scored
    */
    private ?RateDto $satisfiedRate = null;
    
    /**
     * @var float|null $scored Conversations the AI scored
    */
    private ?float $scored = null;
    
    /**
     * Instantiates a new ConversationAiScoreFactsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationAiScoreFactsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationAiScoreFactsDto {
        return new ConversationAiScoreFactsDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the average property value. Mean, 1 to 5
     * @return float|null
    */
    public function getAverage(): ?float {
        return $this->average;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'average' => fn(ParseNode $n) => $o->setAverage($n->getFloatValue()),
            'satisfiedRate' => fn(ParseNode $n) => $o->setSatisfiedRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'scored' => fn(ParseNode $n) => $o->setScored($n->getFloatValue()),
        ];
    }

    /**
     * Gets the satisfiedRate property value. Scores of 4 or 5 over scored
     * @return RateDto|null
    */
    public function getSatisfiedRate(): ?RateDto {
        return $this->satisfiedRate;
    }

    /**
     * Gets the scored property value. Conversations the AI scored
     * @return float|null
    */
    public function getScored(): ?float {
        return $this->scored;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('average', $this->getAverage());
        $writer->writeObjectValue('satisfiedRate', $this->getSatisfiedRate());
        $writer->writeFloatValue('scored', $this->getScored());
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
     * Sets the average property value. Mean, 1 to 5
     * @param float|null $value Value to set for the average property.
    */
    public function setAverage(?float $value): void {
        $this->average = $value;
    }

    /**
     * Sets the satisfiedRate property value. Scores of 4 or 5 over scored
     * @param RateDto|null $value Value to set for the satisfiedRate property.
    */
    public function setSatisfiedRate(?RateDto $value): void {
        $this->satisfiedRate = $value;
    }

    /**
     * Sets the scored property value. Conversations the AI scored
     * @param float|null $value Value to set for the scored property.
    */
    public function setScored(?float $value): void {
        $this->scored = $value;
    }

}
