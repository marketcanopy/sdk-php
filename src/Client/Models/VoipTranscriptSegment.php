<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipTranscriptSegment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $endMs Segment end offset from call start (ms)
    */
    private ?float $endMs = null;
    
    /**
     * @var string|null $participantId Conference participant this segment is attributed to (ADR 0220). Only the per-track meeting feed can attribute utterances this precisely; call-mode segments carry role only.
    */
    private ?string $participantId = null;
    
    /**
     * @var VoipTranscriptSegment_role|null $role The role property
    */
    private ?VoipTranscriptSegment_role $role = null;
    
    /**
     * @var string|null $speakerName Display name of the speaker at transcription time (ADR 0220). A snapshot, not a reference — renames after the meeting do not rewrite the transcript.
    */
    private ?string $speakerName = null;
    
    /**
     * @var float|null $startMs Segment start offset from call start (ms)
    */
    private ?float $startMs = null;
    
    /**
     * @var string|null $text Transcribed text for this segment
    */
    private ?string $text = null;
    
    /**
     * Instantiates a new VoipTranscriptSegment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipTranscriptSegment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipTranscriptSegment {
        return new VoipTranscriptSegment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endMs property value. Segment end offset from call start (ms)
     * @return float|null
    */
    public function getEndMs(): ?float {
        return $this->endMs;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endMs' => fn(ParseNode $n) => $o->setEndMs($n->getFloatValue()),
            'participantId' => fn(ParseNode $n) => $o->setParticipantId($n->getStringValue()),
            'role' => fn(ParseNode $n) => $o->setRole($n->getEnumValue(VoipTranscriptSegment_role::class)),
            'speakerName' => fn(ParseNode $n) => $o->setSpeakerName($n->getStringValue()),
            'startMs' => fn(ParseNode $n) => $o->setStartMs($n->getFloatValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
        ];
    }

    /**
     * Gets the participantId property value. Conference participant this segment is attributed to (ADR 0220). Only the per-track meeting feed can attribute utterances this precisely; call-mode segments carry role only.
     * @return string|null
    */
    public function getParticipantId(): ?string {
        return $this->participantId;
    }

    /**
     * Gets the role property value. The role property
     * @return VoipTranscriptSegment_role|null
    */
    public function getRole(): ?VoipTranscriptSegment_role {
        return $this->role;
    }

    /**
     * Gets the speakerName property value. Display name of the speaker at transcription time (ADR 0220). A snapshot, not a reference — renames after the meeting do not rewrite the transcript.
     * @return string|null
    */
    public function getSpeakerName(): ?string {
        return $this->speakerName;
    }

    /**
     * Gets the startMs property value. Segment start offset from call start (ms)
     * @return float|null
    */
    public function getStartMs(): ?float {
        return $this->startMs;
    }

    /**
     * Gets the text property value. Transcribed text for this segment
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('endMs', $this->getEndMs());
        $writer->writeStringValue('participantId', $this->getParticipantId());
        $writer->writeEnumValue('role', $this->getRole());
        $writer->writeStringValue('speakerName', $this->getSpeakerName());
        $writer->writeFloatValue('startMs', $this->getStartMs());
        $writer->writeStringValue('text', $this->getText());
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
     * Sets the endMs property value. Segment end offset from call start (ms)
     * @param float|null $value Value to set for the endMs property.
    */
    public function setEndMs(?float $value): void {
        $this->endMs = $value;
    }

    /**
     * Sets the participantId property value. Conference participant this segment is attributed to (ADR 0220). Only the per-track meeting feed can attribute utterances this precisely; call-mode segments carry role only.
     * @param string|null $value Value to set for the participantId property.
    */
    public function setParticipantId(?string $value): void {
        $this->participantId = $value;
    }

    /**
     * Sets the role property value. The role property
     * @param VoipTranscriptSegment_role|null $value Value to set for the role property.
    */
    public function setRole(?VoipTranscriptSegment_role $value): void {
        $this->role = $value;
    }

    /**
     * Sets the speakerName property value. Display name of the speaker at transcription time (ADR 0220). A snapshot, not a reference — renames after the meeting do not rewrite the transcript.
     * @param string|null $value Value to set for the speakerName property.
    */
    public function setSpeakerName(?string $value): void {
        $this->speakerName = $value;
    }

    /**
     * Sets the startMs property value. Segment start offset from call start (ms)
     * @param float|null $value Value to set for the startMs property.
    */
    public function setStartMs(?float $value): void {
        $this->startMs = $value;
    }

    /**
     * Sets the text property value. Transcribed text for this segment
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

}
