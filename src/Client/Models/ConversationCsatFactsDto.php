<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCsatFactsDto implements AdditionalDataHolder, Parsable 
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
     * @var RateDto|null $responseRate Answers over closed conversations
    */
    private ?RateDto $responseRate = null;
    
    /**
     * @var float|null $responses Survey answers. The average denominator.
    */
    private ?float $responses = null;
    
    /**
     * @var RateDto|null $satisfiedRate Ratings of 4 or 5 over answers
    */
    private ?RateDto $satisfiedRate = null;
    
    /**
     * Instantiates a new ConversationCsatFactsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCsatFactsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCsatFactsDto {
        return new ConversationCsatFactsDto();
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
            'responseRate' => fn(ParseNode $n) => $o->setResponseRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'responses' => fn(ParseNode $n) => $o->setResponses($n->getFloatValue()),
            'satisfiedRate' => fn(ParseNode $n) => $o->setSatisfiedRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the responseRate property value. Answers over closed conversations
     * @return RateDto|null
    */
    public function getResponseRate(): ?RateDto {
        return $this->responseRate;
    }

    /**
     * Gets the responses property value. Survey answers. The average denominator.
     * @return float|null
    */
    public function getResponses(): ?float {
        return $this->responses;
    }

    /**
     * Gets the satisfiedRate property value. Ratings of 4 or 5 over answers
     * @return RateDto|null
    */
    public function getSatisfiedRate(): ?RateDto {
        return $this->satisfiedRate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('average', $this->getAverage());
        $writer->writeObjectValue('responseRate', $this->getResponseRate());
        $writer->writeFloatValue('responses', $this->getResponses());
        $writer->writeObjectValue('satisfiedRate', $this->getSatisfiedRate());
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
     * Sets the responseRate property value. Answers over closed conversations
     * @param RateDto|null $value Value to set for the responseRate property.
    */
    public function setResponseRate(?RateDto $value): void {
        $this->responseRate = $value;
    }

    /**
     * Sets the responses property value. Survey answers. The average denominator.
     * @param float|null $value Value to set for the responses property.
    */
    public function setResponses(?float $value): void {
        $this->responses = $value;
    }

    /**
     * Sets the satisfiedRate property value. Ratings of 4 or 5 over answers
     * @param RateDto|null $value Value to set for the satisfiedRate property.
    */
    public function setSatisfiedRate(?RateDto $value): void {
        $this->satisfiedRate = $value;
    }

}
