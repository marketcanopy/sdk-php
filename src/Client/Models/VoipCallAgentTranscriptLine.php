<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipCallAgentTranscriptLine implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $at The at property
    */
    private ?string $at = null;
    
    /**
     * @var VoipCallAgentTranscriptLine_audience|null $audience `owner` on the agent's answer to a private Instruct in a meeting: shown to the owner, never spoken in the room
    */
    private ?VoipCallAgentTranscriptLine_audience $audience = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $language ISO 639-1 language the line was spoken in
    */
    private ?string $language = null;
    
    /**
     * @var VoipCallAgentTranscriptLine_speaker|null $speaker The speaker property
    */
    private ?VoipCallAgentTranscriptLine_speaker $speaker = null;
    
    /**
     * @var string|null $speakerName Who spoke, when the line names a person
    */
    private ?string $speakerName = null;
    
    /**
     * @var float|null $startMs Offset from the agent joining, in ms
    */
    private ?float $startMs = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * @var string|null $translation The line in the owner's language, when it was spoken in another
    */
    private ?string $translation = null;
    
    /**
     * Instantiates a new VoipCallAgentTranscriptLine and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCallAgentTranscriptLine
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCallAgentTranscriptLine {
        return new VoipCallAgentTranscriptLine();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return string|null
    */
    public function getAt(): ?string {
        return $this->at;
    }

    /**
     * Gets the audience property value. `owner` on the agent's answer to a private Instruct in a meeting: shown to the owner, never spoken in the room
     * @return VoipCallAgentTranscriptLine_audience|null
    */
    public function getAudience(): ?VoipCallAgentTranscriptLine_audience {
        return $this->audience;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getStringValue()),
            'audience' => fn(ParseNode $n) => $o->setAudience($n->getEnumValue(VoipCallAgentTranscriptLine_audience::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'speaker' => fn(ParseNode $n) => $o->setSpeaker($n->getEnumValue(VoipCallAgentTranscriptLine_speaker::class)),
            'speakerName' => fn(ParseNode $n) => $o->setSpeakerName($n->getStringValue()),
            'startMs' => fn(ParseNode $n) => $o->setStartMs($n->getFloatValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'translation' => fn(ParseNode $n) => $o->setTranslation($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the language property value. ISO 639-1 language the line was spoken in
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the speaker property value. The speaker property
     * @return VoipCallAgentTranscriptLine_speaker|null
    */
    public function getSpeaker(): ?VoipCallAgentTranscriptLine_speaker {
        return $this->speaker;
    }

    /**
     * Gets the speakerName property value. Who spoke, when the line names a person
     * @return string|null
    */
    public function getSpeakerName(): ?string {
        return $this->speakerName;
    }

    /**
     * Gets the startMs property value. Offset from the agent joining, in ms
     * @return float|null
    */
    public function getStartMs(): ?float {
        return $this->startMs;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the translation property value. The line in the owner's language, when it was spoken in another
     * @return string|null
    */
    public function getTranslation(): ?string {
        return $this->translation;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('at', $this->getAt());
        $writer->writeEnumValue('audience', $this->getAudience());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeEnumValue('speaker', $this->getSpeaker());
        $writer->writeStringValue('speakerName', $this->getSpeakerName());
        $writer->writeFloatValue('startMs', $this->getStartMs());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeStringValue('translation', $this->getTranslation());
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
     * Sets the at property value. The at property
     * @param string|null $value Value to set for the at property.
    */
    public function setAt(?string $value): void {
        $this->at = $value;
    }

    /**
     * Sets the audience property value. `owner` on the agent's answer to a private Instruct in a meeting: shown to the owner, never spoken in the room
     * @param VoipCallAgentTranscriptLine_audience|null $value Value to set for the audience property.
    */
    public function setAudience(?VoipCallAgentTranscriptLine_audience $value): void {
        $this->audience = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the language property value. ISO 639-1 language the line was spoken in
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the speaker property value. The speaker property
     * @param VoipCallAgentTranscriptLine_speaker|null $value Value to set for the speaker property.
    */
    public function setSpeaker(?VoipCallAgentTranscriptLine_speaker $value): void {
        $this->speaker = $value;
    }

    /**
     * Sets the speakerName property value. Who spoke, when the line names a person
     * @param string|null $value Value to set for the speakerName property.
    */
    public function setSpeakerName(?string $value): void {
        $this->speakerName = $value;
    }

    /**
     * Sets the startMs property value. Offset from the agent joining, in ms
     * @param float|null $value Value to set for the startMs property.
    */
    public function setStartMs(?float $value): void {
        $this->startMs = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the translation property value. The line in the owner's language, when it was spoken in another
     * @param string|null $value Value to set for the translation property.
    */
    public function setTranslation(?string $value): void {
        $this->translation = $value;
    }

}
