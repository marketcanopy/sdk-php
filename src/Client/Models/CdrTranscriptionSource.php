<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrTranscriptionSource implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentName The added agent, for a `call-agent` source
    */
    private ?string $agentName = null;
    
    /**
     * @var float|null $confidence Provider confidence in the range 0..1
    */
    private ?float $confidence = null;
    
    /**
     * @var CdrTranscriptionSource_kind|null $kind The kind property
    */
    private ?CdrTranscriptionSource_kind $kind = null;
    
    /**
     * @var string|null $language Language code requested
    */
    private ?string $language = null;
    
    /**
     * @var array<VoipCallAgentTranscriptLine>|null $lines Lines with their speaker, language and translation. Present for a `call-agent` source: what the agent added to the call heard and said, translated into the language of the person who added it.
    */
    private ?array $lines = null;
    
    /**
     * @var string|null $model Speech-to-text model used
    */
    private ?string $model = null;
    
    /**
     * @var string|null $provider Speech-to-text provider used
    */
    private ?string $provider = null;
    
    /**
     * @var array<VoipTranscriptSegment>|null $segments Turn-by-turn segments. Present for a multi-speaker source such as an agent call.
    */
    private ?array $segments = null;
    
    /**
     * @var CdrTranscriptionSource_status|null $status The status property
    */
    private ?CdrTranscriptionSource_status $status = null;
    
    /**
     * @var string|null $summary Post-call summary, when one exists
    */
    private ?string $summary = null;
    
    /**
     * @var string|null $text Flat transcript text. Present for a single-speaker source such as a voicemail.
    */
    private ?string $text = null;
    
    /**
     * @var DateTime|null $transcribedAt When the transcription was produced
    */
    private ?DateTime $transcribedAt = null;
    
    /**
     * @var string|null $translatedTo The language the lines were translated into (ISO 639-1), for a `call-agent` source
    */
    private ?string $translatedTo = null;
    
    /**
     * Instantiates a new CdrTranscriptionSource and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrTranscriptionSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrTranscriptionSource {
        return new CdrTranscriptionSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentName property value. The added agent, for a `call-agent` source
     * @return string|null
    */
    public function getAgentName(): ?string {
        return $this->agentName;
    }

    /**
     * Gets the confidence property value. Provider confidence in the range 0..1
     * @return float|null
    */
    public function getConfidence(): ?float {
        return $this->confidence;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentName' => fn(ParseNode $n) => $o->setAgentName($n->getStringValue()),
            'confidence' => fn(ParseNode $n) => $o->setConfidence($n->getFloatValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(CdrTranscriptionSource_kind::class)),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'lines' => fn(ParseNode $n) => $o->setLines($n->getCollectionOfObjectValues([VoipCallAgentTranscriptLine::class, 'createFromDiscriminatorValue'])),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'segments' => fn(ParseNode $n) => $o->setSegments($n->getCollectionOfObjectValues([VoipTranscriptSegment::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CdrTranscriptionSource_status::class)),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'transcribedAt' => fn(ParseNode $n) => $o->setTranscribedAt($n->getDateTimeValue()),
            'translatedTo' => fn(ParseNode $n) => $o->setTranslatedTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return CdrTranscriptionSource_kind|null
    */
    public function getKind(): ?CdrTranscriptionSource_kind {
        return $this->kind;
    }

    /**
     * Gets the language property value. Language code requested
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the lines property value. Lines with their speaker, language and translation. Present for a `call-agent` source: what the agent added to the call heard and said, translated into the language of the person who added it.
     * @return array<VoipCallAgentTranscriptLine>|null
    */
    public function getLines(): ?array {
        return $this->lines;
    }

    /**
     * Gets the model property value. Speech-to-text model used
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the provider property value. Speech-to-text provider used
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the segments property value. Turn-by-turn segments. Present for a multi-speaker source such as an agent call.
     * @return array<VoipTranscriptSegment>|null
    */
    public function getSegments(): ?array {
        return $this->segments;
    }

    /**
     * Gets the status property value. The status property
     * @return CdrTranscriptionSource_status|null
    */
    public function getStatus(): ?CdrTranscriptionSource_status {
        return $this->status;
    }

    /**
     * Gets the summary property value. Post-call summary, when one exists
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the text property value. Flat transcript text. Present for a single-speaker source such as a voicemail.
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the transcribedAt property value. When the transcription was produced
     * @return DateTime|null
    */
    public function getTranscribedAt(): ?DateTime {
        return $this->transcribedAt;
    }

    /**
     * Gets the translatedTo property value. The language the lines were translated into (ISO 639-1), for a `call-agent` source
     * @return string|null
    */
    public function getTranslatedTo(): ?string {
        return $this->translatedTo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('agentName', $this->getAgentName());
        $writer->writeFloatValue('confidence', $this->getConfidence());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeCollectionOfObjectValues('lines', $this->getLines());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeCollectionOfObjectValues('segments', $this->getSegments());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeDateTimeValue('transcribedAt', $this->getTranscribedAt());
        $writer->writeStringValue('translatedTo', $this->getTranslatedTo());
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
     * Sets the agentName property value. The added agent, for a `call-agent` source
     * @param string|null $value Value to set for the agentName property.
    */
    public function setAgentName(?string $value): void {
        $this->agentName = $value;
    }

    /**
     * Sets the confidence property value. Provider confidence in the range 0..1
     * @param float|null $value Value to set for the confidence property.
    */
    public function setConfidence(?float $value): void {
        $this->confidence = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param CdrTranscriptionSource_kind|null $value Value to set for the kind property.
    */
    public function setKind(?CdrTranscriptionSource_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the language property value. Language code requested
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the lines property value. Lines with their speaker, language and translation. Present for a `call-agent` source: what the agent added to the call heard and said, translated into the language of the person who added it.
     * @param array<VoipCallAgentTranscriptLine>|null $value Value to set for the lines property.
    */
    public function setLines(?array $value): void {
        $this->lines = $value;
    }

    /**
     * Sets the model property value. Speech-to-text model used
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the provider property value. Speech-to-text provider used
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the segments property value. Turn-by-turn segments. Present for a multi-speaker source such as an agent call.
     * @param array<VoipTranscriptSegment>|null $value Value to set for the segments property.
    */
    public function setSegments(?array $value): void {
        $this->segments = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CdrTranscriptionSource_status|null $value Value to set for the status property.
    */
    public function setStatus(?CdrTranscriptionSource_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the summary property value. Post-call summary, when one exists
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the text property value. Flat transcript text. Present for a single-speaker source such as a voicemail.
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the transcribedAt property value. When the transcription was produced
     * @param DateTime|null $value Value to set for the transcribedAt property.
    */
    public function setTranscribedAt(?DateTime $value): void {
        $this->transcribedAt = $value;
    }

    /**
     * Sets the translatedTo property value. The language the lines were translated into (ISO 639-1), for a `call-agent` source
     * @param string|null $value Value to set for the translatedTo property.
    */
    public function setTranslatedTo(?string $value): void {
        $this->translatedTo = $value;
    }

}
