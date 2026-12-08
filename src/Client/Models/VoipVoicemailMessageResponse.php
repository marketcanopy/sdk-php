<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipVoicemailMessageResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $cdrRef CDR id of the call that left this message
    */
    private ?string $cdrRef = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var float|null $durationSec Recorded message length in seconds
    */
    private ?float $durationSec = null;
    
    /**
     * @var string|null $fromName Caller display name when known
    */
    private ?string $fromName = null;
    
    /**
     * @var string|null $fromNumber Caller number (E.164 when known)
    */
    private ?string $fromNumber = null;
    
    /**
     * @var string|null $id Voicemail message id
    */
    private ?string $id = null;
    
    /**
     * @var string|null $organizationId Owning organization id
    */
    private ?string $organizationId = null;
    
    /**
     * @var bool|null $read The read property
    */
    private ?bool $read = null;
    
    /**
     * @var VoipVoicemailTranscript|null $transcript Transcript of the recording, when the user transcribes. Absent on rows recorded before transcription existed.
    */
    private ?VoipVoicemailTranscript $transcript = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $userRef User whose voicemail this message was left in
    */
    private ?string $userRef = null;
    
    /**
     * Instantiates a new VoipVoicemailMessageResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipVoicemailMessageResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipVoicemailMessageResponse {
        return new VoipVoicemailMessageResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the cdrRef property value. CDR id of the call that left this message
     * @return string|null
    */
    public function getCdrRef(): ?string {
        return $this->cdrRef;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the durationSec property value. Recorded message length in seconds
     * @return float|null
    */
    public function getDurationSec(): ?float {
        return $this->durationSec;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cdrRef' => fn(ParseNode $n) => $o->setCdrRef($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'durationSec' => fn(ParseNode $n) => $o->setDurationSec($n->getFloatValue()),
            'fromName' => fn(ParseNode $n) => $o->setFromName($n->getStringValue()),
            'fromNumber' => fn(ParseNode $n) => $o->setFromNumber($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'read' => fn(ParseNode $n) => $o->setRead($n->getBooleanValue()),
            'transcript' => fn(ParseNode $n) => $o->setTranscript($n->getObjectValue([VoipVoicemailTranscript::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'userRef' => fn(ParseNode $n) => $o->setUserRef($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromName property value. Caller display name when known
     * @return string|null
    */
    public function getFromName(): ?string {
        return $this->fromName;
    }

    /**
     * Gets the fromNumber property value. Caller number (E.164 when known)
     * @return string|null
    */
    public function getFromNumber(): ?string {
        return $this->fromNumber;
    }

    /**
     * Gets the id property value. Voicemail message id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the organizationId property value. Owning organization id
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the read property value. The read property
     * @return bool|null
    */
    public function getRead(): ?bool {
        return $this->read;
    }

    /**
     * Gets the transcript property value. Transcript of the recording, when the user transcribes. Absent on rows recorded before transcription existed.
     * @return VoipVoicemailTranscript|null
    */
    public function getTranscript(): ?VoipVoicemailTranscript {
        return $this->transcript;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the userRef property value. User whose voicemail this message was left in
     * @return string|null
    */
    public function getUserRef(): ?string {
        return $this->userRef;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('cdrRef', $this->getCdrRef());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('durationSec', $this->getDurationSec());
        $writer->writeStringValue('fromName', $this->getFromName());
        $writer->writeStringValue('fromNumber', $this->getFromNumber());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeBooleanValue('read', $this->getRead());
        $writer->writeObjectValue('transcript', $this->getTranscript());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('userRef', $this->getUserRef());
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
     * Sets the cdrRef property value. CDR id of the call that left this message
     * @param string|null $value Value to set for the cdrRef property.
    */
    public function setCdrRef(?string $value): void {
        $this->cdrRef = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the durationSec property value. Recorded message length in seconds
     * @param float|null $value Value to set for the durationSec property.
    */
    public function setDurationSec(?float $value): void {
        $this->durationSec = $value;
    }

    /**
     * Sets the fromName property value. Caller display name when known
     * @param string|null $value Value to set for the fromName property.
    */
    public function setFromName(?string $value): void {
        $this->fromName = $value;
    }

    /**
     * Sets the fromNumber property value. Caller number (E.164 when known)
     * @param string|null $value Value to set for the fromNumber property.
    */
    public function setFromNumber(?string $value): void {
        $this->fromNumber = $value;
    }

    /**
     * Sets the id property value. Voicemail message id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organizationId property value. Owning organization id
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the read property value. The read property
     * @param bool|null $value Value to set for the read property.
    */
    public function setRead(?bool $value): void {
        $this->read = $value;
    }

    /**
     * Sets the transcript property value. Transcript of the recording, when the user transcribes. Absent on rows recorded before transcription existed.
     * @param VoipVoicemailTranscript|null $value Value to set for the transcript property.
    */
    public function setTranscript(?VoipVoicemailTranscript $value): void {
        $this->transcript = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the userRef property value. User whose voicemail this message was left in
     * @param string|null $value Value to set for the userRef property.
    */
    public function setUserRef(?string $value): void {
        $this->userRef = $value;
    }

}
