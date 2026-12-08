<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCarrierLeg implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $billSeconds Answered (billable) seconds on the carrier leg
    */
    private ?float $billSeconds = null;
    
    /**
     * @var CdrCarrierLeg_callStats|null $callStats Full FreeSWITCH callStats object (RTP quality when media flowed)
    */
    private ?CdrCarrierLeg_callStats $callStats = null;
    
    /**
     * @var string|null $codec Negotiated codec (rtp_use_codec_string)
    */
    private ?string $codec = null;
    
    /**
     * @var string|null $hangupCause FreeSWITCH hangup cause
    */
    private ?string $hangupCause = null;
    
    /**
     * @var string|null $hangupDisposition SIP hangup disposition (sip_hangup_disposition)
    */
    private ?string $hangupDisposition = null;
    
    /**
     * @var string|null $inviteFailurePhrase Carrier INVITE failure phrase (sip_invite_failure_phrase)
    */
    private ?string $inviteFailurePhrase = null;
    
    /**
     * @var string|null $inviteFailureStatus Carrier INVITE failure status (sip_invite_failure_status)
    */
    private ?string $inviteFailureStatus = null;
    
    /**
     * @var float|null $q850 Q.850 cause code (hangup_cause_q850)
    */
    private ?float $q850 = null;
    
    /**
     * @var string|null $sipCallId Carrier leg SIP Call-ID
    */
    private ?string $sipCallId = null;
    
    /**
     * @var string|null $target Carrier target actually dialed (sip_req_uri / sip_to_host)
    */
    private ?string $target = null;
    
    /**
     * Instantiates a new CdrCarrierLeg and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCarrierLeg
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCarrierLeg {
        return new CdrCarrierLeg();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billSeconds property value. Answered (billable) seconds on the carrier leg
     * @return float|null
    */
    public function getBillSeconds(): ?float {
        return $this->billSeconds;
    }

    /**
     * Gets the callStats property value. Full FreeSWITCH callStats object (RTP quality when media flowed)
     * @return CdrCarrierLeg_callStats|null
    */
    public function getCallStats(): ?CdrCarrierLeg_callStats {
        return $this->callStats;
    }

    /**
     * Gets the codec property value. Negotiated codec (rtp_use_codec_string)
     * @return string|null
    */
    public function getCodec(): ?string {
        return $this->codec;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billSeconds' => fn(ParseNode $n) => $o->setBillSeconds($n->getFloatValue()),
            'callStats' => fn(ParseNode $n) => $o->setCallStats($n->getObjectValue([CdrCarrierLeg_callStats::class, 'createFromDiscriminatorValue'])),
            'codec' => fn(ParseNode $n) => $o->setCodec($n->getStringValue()),
            'hangupCause' => fn(ParseNode $n) => $o->setHangupCause($n->getStringValue()),
            'hangupDisposition' => fn(ParseNode $n) => $o->setHangupDisposition($n->getStringValue()),
            'inviteFailurePhrase' => fn(ParseNode $n) => $o->setInviteFailurePhrase($n->getStringValue()),
            'inviteFailureStatus' => fn(ParseNode $n) => $o->setInviteFailureStatus($n->getStringValue()),
            'q850' => fn(ParseNode $n) => $o->setQ850($n->getFloatValue()),
            'sipCallId' => fn(ParseNode $n) => $o->setSipCallId($n->getStringValue()),
            'target' => fn(ParseNode $n) => $o->setTarget($n->getStringValue()),
        ];
    }

    /**
     * Gets the hangupCause property value. FreeSWITCH hangup cause
     * @return string|null
    */
    public function getHangupCause(): ?string {
        return $this->hangupCause;
    }

    /**
     * Gets the hangupDisposition property value. SIP hangup disposition (sip_hangup_disposition)
     * @return string|null
    */
    public function getHangupDisposition(): ?string {
        return $this->hangupDisposition;
    }

    /**
     * Gets the inviteFailurePhrase property value. Carrier INVITE failure phrase (sip_invite_failure_phrase)
     * @return string|null
    */
    public function getInviteFailurePhrase(): ?string {
        return $this->inviteFailurePhrase;
    }

    /**
     * Gets the inviteFailureStatus property value. Carrier INVITE failure status (sip_invite_failure_status)
     * @return string|null
    */
    public function getInviteFailureStatus(): ?string {
        return $this->inviteFailureStatus;
    }

    /**
     * Gets the q850 property value. Q.850 cause code (hangup_cause_q850)
     * @return float|null
    */
    public function getQ850(): ?float {
        return $this->q850;
    }

    /**
     * Gets the sipCallId property value. Carrier leg SIP Call-ID
     * @return string|null
    */
    public function getSipCallId(): ?string {
        return $this->sipCallId;
    }

    /**
     * Gets the target property value. Carrier target actually dialed (sip_req_uri / sip_to_host)
     * @return string|null
    */
    public function getTarget(): ?string {
        return $this->target;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('billSeconds', $this->getBillSeconds());
        $writer->writeObjectValue('callStats', $this->getCallStats());
        $writer->writeStringValue('codec', $this->getCodec());
        $writer->writeStringValue('hangupCause', $this->getHangupCause());
        $writer->writeStringValue('hangupDisposition', $this->getHangupDisposition());
        $writer->writeStringValue('inviteFailurePhrase', $this->getInviteFailurePhrase());
        $writer->writeStringValue('inviteFailureStatus', $this->getInviteFailureStatus());
        $writer->writeFloatValue('q850', $this->getQ850());
        $writer->writeStringValue('sipCallId', $this->getSipCallId());
        $writer->writeStringValue('target', $this->getTarget());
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
     * Sets the billSeconds property value. Answered (billable) seconds on the carrier leg
     * @param float|null $value Value to set for the billSeconds property.
    */
    public function setBillSeconds(?float $value): void {
        $this->billSeconds = $value;
    }

    /**
     * Sets the callStats property value. Full FreeSWITCH callStats object (RTP quality when media flowed)
     * @param CdrCarrierLeg_callStats|null $value Value to set for the callStats property.
    */
    public function setCallStats(?CdrCarrierLeg_callStats $value): void {
        $this->callStats = $value;
    }

    /**
     * Sets the codec property value. Negotiated codec (rtp_use_codec_string)
     * @param string|null $value Value to set for the codec property.
    */
    public function setCodec(?string $value): void {
        $this->codec = $value;
    }

    /**
     * Sets the hangupCause property value. FreeSWITCH hangup cause
     * @param string|null $value Value to set for the hangupCause property.
    */
    public function setHangupCause(?string $value): void {
        $this->hangupCause = $value;
    }

    /**
     * Sets the hangupDisposition property value. SIP hangup disposition (sip_hangup_disposition)
     * @param string|null $value Value to set for the hangupDisposition property.
    */
    public function setHangupDisposition(?string $value): void {
        $this->hangupDisposition = $value;
    }

    /**
     * Sets the inviteFailurePhrase property value. Carrier INVITE failure phrase (sip_invite_failure_phrase)
     * @param string|null $value Value to set for the inviteFailurePhrase property.
    */
    public function setInviteFailurePhrase(?string $value): void {
        $this->inviteFailurePhrase = $value;
    }

    /**
     * Sets the inviteFailureStatus property value. Carrier INVITE failure status (sip_invite_failure_status)
     * @param string|null $value Value to set for the inviteFailureStatus property.
    */
    public function setInviteFailureStatus(?string $value): void {
        $this->inviteFailureStatus = $value;
    }

    /**
     * Sets the q850 property value. Q.850 cause code (hangup_cause_q850)
     * @param float|null $value Value to set for the q850 property.
    */
    public function setQ850(?float $value): void {
        $this->q850 = $value;
    }

    /**
     * Sets the sipCallId property value. Carrier leg SIP Call-ID
     * @param string|null $value Value to set for the sipCallId property.
    */
    public function setSipCallId(?string $value): void {
        $this->sipCallId = $value;
    }

    /**
     * Sets the target property value. Carrier target actually dialed (sip_req_uri / sip_to_host)
     * @param string|null $value Value to set for the target property.
    */
    public function setTarget(?string $value): void {
        $this->target = $value;
    }

}
