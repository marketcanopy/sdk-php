<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipTranscriptMetrics implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $endOfTurnMsAvg Average end-of-turn decision delay (ms)
    */
    private ?float $endOfTurnMsAvg = null;
    
    /**
     * @var float|null $ttfbAudioMsAvg Average TTS time-to-first-audio-byte (ms)
    */
    private ?float $ttfbAudioMsAvg = null;
    
    /**
     * @var float|null $ttftMsAvg Average LLM time-to-first-token (ms)
    */
    private ?float $ttftMsAvg = null;
    
    /**
     * @var array<VoipTranscriptMetrics_usage>|null $usage Per-provider/model usage summaries from the session
    */
    private ?array $usage = null;
    
    /**
     * Instantiates a new VoipTranscriptMetrics and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipTranscriptMetrics
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipTranscriptMetrics {
        return new VoipTranscriptMetrics();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endOfTurnMsAvg property value. Average end-of-turn decision delay (ms)
     * @return float|null
    */
    public function getEndOfTurnMsAvg(): ?float {
        return $this->endOfTurnMsAvg;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endOfTurnMsAvg' => fn(ParseNode $n) => $o->setEndOfTurnMsAvg($n->getFloatValue()),
            'ttfbAudioMsAvg' => fn(ParseNode $n) => $o->setTtfbAudioMsAvg($n->getFloatValue()),
            'ttftMsAvg' => fn(ParseNode $n) => $o->setTtftMsAvg($n->getFloatValue()),
            'usage' => fn(ParseNode $n) => $o->setUsage($n->getCollectionOfObjectValues([VoipTranscriptMetrics_usage::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ttfbAudioMsAvg property value. Average TTS time-to-first-audio-byte (ms)
     * @return float|null
    */
    public function getTtfbAudioMsAvg(): ?float {
        return $this->ttfbAudioMsAvg;
    }

    /**
     * Gets the ttftMsAvg property value. Average LLM time-to-first-token (ms)
     * @return float|null
    */
    public function getTtftMsAvg(): ?float {
        return $this->ttftMsAvg;
    }

    /**
     * Gets the usage property value. Per-provider/model usage summaries from the session
     * @return array<VoipTranscriptMetrics_usage>|null
    */
    public function getUsage(): ?array {
        return $this->usage;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('endOfTurnMsAvg', $this->getEndOfTurnMsAvg());
        $writer->writeFloatValue('ttfbAudioMsAvg', $this->getTtfbAudioMsAvg());
        $writer->writeFloatValue('ttftMsAvg', $this->getTtftMsAvg());
        $writer->writeCollectionOfObjectValues('usage', $this->getUsage());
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
     * Sets the endOfTurnMsAvg property value. Average end-of-turn decision delay (ms)
     * @param float|null $value Value to set for the endOfTurnMsAvg property.
    */
    public function setEndOfTurnMsAvg(?float $value): void {
        $this->endOfTurnMsAvg = $value;
    }

    /**
     * Sets the ttfbAudioMsAvg property value. Average TTS time-to-first-audio-byte (ms)
     * @param float|null $value Value to set for the ttfbAudioMsAvg property.
    */
    public function setTtfbAudioMsAvg(?float $value): void {
        $this->ttfbAudioMsAvg = $value;
    }

    /**
     * Sets the ttftMsAvg property value. Average LLM time-to-first-token (ms)
     * @param float|null $value Value to set for the ttftMsAvg property.
    */
    public function setTtftMsAvg(?float $value): void {
        $this->ttftMsAvg = $value;
    }

    /**
     * Sets the usage property value. Per-provider/model usage summaries from the session
     * @param array<VoipTranscriptMetrics_usage>|null $value Value to set for the usage property.
    */
    public function setUsage(?array $value): void {
        $this->usage = $value;
    }

}
