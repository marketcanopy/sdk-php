<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class VoipTranscriptAssist implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<VoipTranscriptAssistIntent>|null $intents The intents property
    */
    private ?array $intents = null;
    
    /**
     * @var string|null $nextBestAction Suggested next best action for the agent
    */
    private ?string $nextBestAction = null;
    
    /**
     * @var float|null $segmentCount Segment count this snapshot was computed over
    */
    private ?float $segmentCount = null;
    
    /**
     * @var float|null $sentimentScore Latest sentiment score in 0..100 (higher is more positive)
    */
    private ?float $sentimentScore = null;
    
    /**
     * @var array<float>|null $sentimentSeries Sentiment score per assist pass, oldest first (trend line)
    */
    private ?array $sentimentSeries = null;
    
    /**
     * @var string|null $summary Running summary of the call so far
    */
    private ?string $summary = null;
    
    /**
     * @var DateTime|null $updatedAt When the snapshot was produced
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new VoipTranscriptAssist and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipTranscriptAssist
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipTranscriptAssist {
        return new VoipTranscriptAssist();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'intents' => fn(ParseNode $n) => $o->setIntents($n->getCollectionOfObjectValues([VoipTranscriptAssistIntent::class, 'createFromDiscriminatorValue'])),
            'nextBestAction' => fn(ParseNode $n) => $o->setNextBestAction($n->getStringValue()),
            'segmentCount' => fn(ParseNode $n) => $o->setSegmentCount($n->getFloatValue()),
            'sentimentScore' => fn(ParseNode $n) => $o->setSentimentScore($n->getFloatValue()),
            'sentimentSeries' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setSentimentSeries($val);
            },
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the intents property value. The intents property
     * @return array<VoipTranscriptAssistIntent>|null
    */
    public function getIntents(): ?array {
        return $this->intents;
    }

    /**
     * Gets the nextBestAction property value. Suggested next best action for the agent
     * @return string|null
    */
    public function getNextBestAction(): ?string {
        return $this->nextBestAction;
    }

    /**
     * Gets the segmentCount property value. Segment count this snapshot was computed over
     * @return float|null
    */
    public function getSegmentCount(): ?float {
        return $this->segmentCount;
    }

    /**
     * Gets the sentimentScore property value. Latest sentiment score in 0..100 (higher is more positive)
     * @return float|null
    */
    public function getSentimentScore(): ?float {
        return $this->sentimentScore;
    }

    /**
     * Gets the sentimentSeries property value. Sentiment score per assist pass, oldest first (trend line)
     * @return array<float>|null
    */
    public function getSentimentSeries(): ?array {
        return $this->sentimentSeries;
    }

    /**
     * Gets the summary property value. Running summary of the call so far
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the updatedAt property value. When the snapshot was produced
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('intents', $this->getIntents());
        $writer->writeStringValue('nextBestAction', $this->getNextBestAction());
        $writer->writeFloatValue('segmentCount', $this->getSegmentCount());
        $writer->writeFloatValue('sentimentScore', $this->getSentimentScore());
        $writer->writeCollectionOfPrimitiveValues('sentimentSeries', $this->getSentimentSeries());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the intents property value. The intents property
     * @param array<VoipTranscriptAssistIntent>|null $value Value to set for the intents property.
    */
    public function setIntents(?array $value): void {
        $this->intents = $value;
    }

    /**
     * Sets the nextBestAction property value. Suggested next best action for the agent
     * @param string|null $value Value to set for the nextBestAction property.
    */
    public function setNextBestAction(?string $value): void {
        $this->nextBestAction = $value;
    }

    /**
     * Sets the segmentCount property value. Segment count this snapshot was computed over
     * @param float|null $value Value to set for the segmentCount property.
    */
    public function setSegmentCount(?float $value): void {
        $this->segmentCount = $value;
    }

    /**
     * Sets the sentimentScore property value. Latest sentiment score in 0..100 (higher is more positive)
     * @param float|null $value Value to set for the sentimentScore property.
    */
    public function setSentimentScore(?float $value): void {
        $this->sentimentScore = $value;
    }

    /**
     * Sets the sentimentSeries property value. Sentiment score per assist pass, oldest first (trend line)
     * @param array<float>|null $value Value to set for the sentimentSeries property.
    */
    public function setSentimentSeries(?array $value): void {
        $this->sentimentSeries = $value;
    }

    /**
     * Sets the summary property value. Running summary of the call so far
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the updatedAt property value. When the snapshot was produced
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
