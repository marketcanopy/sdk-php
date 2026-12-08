<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QueueFactsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $abandoned The abandoned property
    */
    private ?float $abandoned = null;
    
    /**
     * @var RateDto|null $abandonRate The abandonRate property
    */
    private ?RateDto $abandonRate = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $answered The answered property
    */
    private ?float $answered = null;
    
    /**
     * @var DistributionSummaryDto|null $holdSeconds The holdSeconds property
    */
    private ?DistributionSummaryDto $holdSeconds = null;
    
    /**
     * @var float|null $offered The offered property
    */
    private ?float $offered = null;
    
    /**
     * @var string|null $queueId The queueId property
    */
    private ?string $queueId = null;
    
    /**
     * @var string|null $queueName The queueName property
    */
    private ?string $queueName = null;
    
    /**
     * @var DistributionSummaryDto|null $talkTimeSeconds The talkTimeSeconds property
    */
    private ?DistributionSummaryDto $talkTimeSeconds = null;
    
    /**
     * @var DistributionSummaryDto|null $waitSeconds The waitSeconds property
    */
    private ?DistributionSummaryDto $waitSeconds = null;
    
    /**
     * Instantiates a new QueueFactsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QueueFactsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QueueFactsDto {
        return new QueueFactsDto();
    }

    /**
     * Gets the abandoned property value. The abandoned property
     * @return float|null
    */
    public function getAbandoned(): ?float {
        return $this->abandoned;
    }

    /**
     * Gets the abandonRate property value. The abandonRate property
     * @return RateDto|null
    */
    public function getAbandonRate(): ?RateDto {
        return $this->abandonRate;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'abandoned' => fn(ParseNode $n) => $o->setAbandoned($n->getFloatValue()),
            'abandonRate' => fn(ParseNode $n) => $o->setAbandonRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'answered' => fn(ParseNode $n) => $o->setAnswered($n->getFloatValue()),
            'holdSeconds' => fn(ParseNode $n) => $o->setHoldSeconds($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
            'offered' => fn(ParseNode $n) => $o->setOffered($n->getFloatValue()),
            'queueId' => fn(ParseNode $n) => $o->setQueueId($n->getStringValue()),
            'queueName' => fn(ParseNode $n) => $o->setQueueName($n->getStringValue()),
            'talkTimeSeconds' => fn(ParseNode $n) => $o->setTalkTimeSeconds($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
            'waitSeconds' => fn(ParseNode $n) => $o->setWaitSeconds($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the holdSeconds property value. The holdSeconds property
     * @return DistributionSummaryDto|null
    */
    public function getHoldSeconds(): ?DistributionSummaryDto {
        return $this->holdSeconds;
    }

    /**
     * Gets the offered property value. The offered property
     * @return float|null
    */
    public function getOffered(): ?float {
        return $this->offered;
    }

    /**
     * Gets the queueId property value. The queueId property
     * @return string|null
    */
    public function getQueueId(): ?string {
        return $this->queueId;
    }

    /**
     * Gets the queueName property value. The queueName property
     * @return string|null
    */
    public function getQueueName(): ?string {
        return $this->queueName;
    }

    /**
     * Gets the talkTimeSeconds property value. The talkTimeSeconds property
     * @return DistributionSummaryDto|null
    */
    public function getTalkTimeSeconds(): ?DistributionSummaryDto {
        return $this->talkTimeSeconds;
    }

    /**
     * Gets the waitSeconds property value. The waitSeconds property
     * @return DistributionSummaryDto|null
    */
    public function getWaitSeconds(): ?DistributionSummaryDto {
        return $this->waitSeconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('abandoned', $this->getAbandoned());
        $writer->writeObjectValue('abandonRate', $this->getAbandonRate());
        $writer->writeFloatValue('answered', $this->getAnswered());
        $writer->writeObjectValue('holdSeconds', $this->getHoldSeconds());
        $writer->writeFloatValue('offered', $this->getOffered());
        $writer->writeStringValue('queueId', $this->getQueueId());
        $writer->writeStringValue('queueName', $this->getQueueName());
        $writer->writeObjectValue('talkTimeSeconds', $this->getTalkTimeSeconds());
        $writer->writeObjectValue('waitSeconds', $this->getWaitSeconds());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the abandoned property value. The abandoned property
     * @param float|null $value Value to set for the abandoned property.
    */
    public function setAbandoned(?float $value): void {
        $this->abandoned = $value;
    }

    /**
     * Sets the abandonRate property value. The abandonRate property
     * @param RateDto|null $value Value to set for the abandonRate property.
    */
    public function setAbandonRate(?RateDto $value): void {
        $this->abandonRate = $value;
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
     * Sets the holdSeconds property value. The holdSeconds property
     * @param DistributionSummaryDto|null $value Value to set for the holdSeconds property.
    */
    public function setHoldSeconds(?DistributionSummaryDto $value): void {
        $this->holdSeconds = $value;
    }

    /**
     * Sets the offered property value. The offered property
     * @param float|null $value Value to set for the offered property.
    */
    public function setOffered(?float $value): void {
        $this->offered = $value;
    }

    /**
     * Sets the queueId property value. The queueId property
     * @param string|null $value Value to set for the queueId property.
    */
    public function setQueueId(?string $value): void {
        $this->queueId = $value;
    }

    /**
     * Sets the queueName property value. The queueName property
     * @param string|null $value Value to set for the queueName property.
    */
    public function setQueueName(?string $value): void {
        $this->queueName = $value;
    }

    /**
     * Sets the talkTimeSeconds property value. The talkTimeSeconds property
     * @param DistributionSummaryDto|null $value Value to set for the talkTimeSeconds property.
    */
    public function setTalkTimeSeconds(?DistributionSummaryDto $value): void {
        $this->talkTimeSeconds = $value;
    }

    /**
     * Sets the waitSeconds property value. The waitSeconds property
     * @param DistributionSummaryDto|null $value Value to set for the waitSeconds property.
    */
    public function setWaitSeconds(?DistributionSummaryDto $value): void {
        $this->waitSeconds = $value;
    }

}
