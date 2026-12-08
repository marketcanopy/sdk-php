<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallVolumeFactsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $answered The answered property
    */
    private ?float $answered = null;
    
    /**
     * @var RateDto|null $answerRate The answerRate property
    */
    private ?RateDto $answerRate = null;
    
    /**
     * @var float|null $inbound The inbound property
    */
    private ?float $inbound = null;
    
    /**
     * @var float|null $outbound The outbound property
    */
    private ?float $outbound = null;
    
    /**
     * @var DistributionSummaryDto|null $talkTimeSeconds The talkTimeSeconds property
    */
    private ?DistributionSummaryDto $talkTimeSeconds = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new CallVolumeFactsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallVolumeFactsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallVolumeFactsDto {
        return new CallVolumeFactsDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answered property value. The answered property
     * @return float|null
    */
    public function getAnswered(): ?float {
        return $this->answered;
    }

    /**
     * Gets the answerRate property value. The answerRate property
     * @return RateDto|null
    */
    public function getAnswerRate(): ?RateDto {
        return $this->answerRate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answered' => fn(ParseNode $n) => $o->setAnswered($n->getFloatValue()),
            'answerRate' => fn(ParseNode $n) => $o->setAnswerRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'inbound' => fn(ParseNode $n) => $o->setInbound($n->getFloatValue()),
            'outbound' => fn(ParseNode $n) => $o->setOutbound($n->getFloatValue()),
            'talkTimeSeconds' => fn(ParseNode $n) => $o->setTalkTimeSeconds($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the inbound property value. The inbound property
     * @return float|null
    */
    public function getInbound(): ?float {
        return $this->inbound;
    }

    /**
     * Gets the outbound property value. The outbound property
     * @return float|null
    */
    public function getOutbound(): ?float {
        return $this->outbound;
    }

    /**
     * Gets the talkTimeSeconds property value. The talkTimeSeconds property
     * @return DistributionSummaryDto|null
    */
    public function getTalkTimeSeconds(): ?DistributionSummaryDto {
        return $this->talkTimeSeconds;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('answered', $this->getAnswered());
        $writer->writeObjectValue('answerRate', $this->getAnswerRate());
        $writer->writeFloatValue('inbound', $this->getInbound());
        $writer->writeFloatValue('outbound', $this->getOutbound());
        $writer->writeObjectValue('talkTimeSeconds', $this->getTalkTimeSeconds());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the answered property value. The answered property
     * @param float|null $value Value to set for the answered property.
    */
    public function setAnswered(?float $value): void {
        $this->answered = $value;
    }

    /**
     * Sets the answerRate property value. The answerRate property
     * @param RateDto|null $value Value to set for the answerRate property.
    */
    public function setAnswerRate(?RateDto $value): void {
        $this->answerRate = $value;
    }

    /**
     * Sets the inbound property value. The inbound property
     * @param float|null $value Value to set for the inbound property.
    */
    public function setInbound(?float $value): void {
        $this->inbound = $value;
    }

    /**
     * Sets the outbound property value. The outbound property
     * @param float|null $value Value to set for the outbound property.
    */
    public function setOutbound(?float $value): void {
        $this->outbound = $value;
    }

    /**
     * Sets the talkTimeSeconds property value. The talkTimeSeconds property
     * @param DistributionSummaryDto|null $value Value to set for the talkTimeSeconds property.
    */
    public function setTalkTimeSeconds(?DistributionSummaryDto $value): void {
        $this->talkTimeSeconds = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
