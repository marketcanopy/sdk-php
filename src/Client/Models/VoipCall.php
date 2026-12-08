<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipCall implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $answeredAt The answeredAt property
    */
    private ?DateTime $answeredAt = null;
    
    /**
     * @var VoipCall_direction|null $direction The direction property
    */
    private ?VoipCall_direction $direction = null;
    
    /**
     * @var float|null $durationSec Total duration in seconds.
    */
    private ?float $durationSec = null;
    
    /**
     * @var DateTime|null $endedAt The endedAt property
    */
    private ?DateTime $endedAt = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $hangupCause Disconnect/hangup cause when the call has ended.
    */
    private ?string $hangupCause = null;
    
    /**
     * @var bool|null $hasRecording Whether a recording exists for this call.
    */
    private ?bool $hasRecording = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var VoipCall_status|null $status The status property
    */
    private ?VoipCall_status $status = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * Instantiates a new VoipCall and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCall
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCall {
        return new VoipCall();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answeredAt property value. The answeredAt property
     * @return DateTime|null
    */
    public function getAnsweredAt(): ?DateTime {
        return $this->answeredAt;
    }

    /**
     * Gets the direction property value. The direction property
     * @return VoipCall_direction|null
    */
    public function getDirection(): ?VoipCall_direction {
        return $this->direction;
    }

    /**
     * Gets the durationSec property value. Total duration in seconds.
     * @return float|null
    */
    public function getDurationSec(): ?float {
        return $this->durationSec;
    }

    /**
     * Gets the endedAt property value. The endedAt property
     * @return DateTime|null
    */
    public function getEndedAt(): ?DateTime {
        return $this->endedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answeredAt' => fn(ParseNode $n) => $o->setAnsweredAt($n->getDateTimeValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(VoipCall_direction::class)),
            'durationSec' => fn(ParseNode $n) => $o->setDurationSec($n->getFloatValue()),
            'endedAt' => fn(ParseNode $n) => $o->setEndedAt($n->getDateTimeValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'hangupCause' => fn(ParseNode $n) => $o->setHangupCause($n->getStringValue()),
            'hasRecording' => fn(ParseNode $n) => $o->setHasRecording($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VoipCall_status::class)),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the hangupCause property value. Disconnect/hangup cause when the call has ended.
     * @return string|null
    */
    public function getHangupCause(): ?string {
        return $this->hangupCause;
    }

    /**
     * Gets the hasRecording property value. Whether a recording exists for this call.
     * @return bool|null
    */
    public function getHasRecording(): ?bool {
        return $this->hasRecording;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return VoipCall_status|null
    */
    public function getStatus(): ?VoipCall_status {
        return $this->status;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('answeredAt', $this->getAnsweredAt());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeFloatValue('durationSec', $this->getDurationSec());
        $writer->writeDateTimeValue('endedAt', $this->getEndedAt());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('hangupCause', $this->getHangupCause());
        $writer->writeBooleanValue('hasRecording', $this->getHasRecording());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('to', $this->getTo());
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
     * Sets the answeredAt property value. The answeredAt property
     * @param DateTime|null $value Value to set for the answeredAt property.
    */
    public function setAnsweredAt(?DateTime $value): void {
        $this->answeredAt = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param VoipCall_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?VoipCall_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the durationSec property value. Total duration in seconds.
     * @param float|null $value Value to set for the durationSec property.
    */
    public function setDurationSec(?float $value): void {
        $this->durationSec = $value;
    }

    /**
     * Sets the endedAt property value. The endedAt property
     * @param DateTime|null $value Value to set for the endedAt property.
    */
    public function setEndedAt(?DateTime $value): void {
        $this->endedAt = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the hangupCause property value. Disconnect/hangup cause when the call has ended.
     * @param string|null $value Value to set for the hangupCause property.
    */
    public function setHangupCause(?string $value): void {
        $this->hangupCause = $value;
    }

    /**
     * Sets the hasRecording property value. Whether a recording exists for this call.
     * @param bool|null $value Value to set for the hasRecording property.
    */
    public function setHasRecording(?bool $value): void {
        $this->hasRecording = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param VoipCall_status|null $value Value to set for the status property.
    */
    public function setStatus(?VoipCall_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

}
