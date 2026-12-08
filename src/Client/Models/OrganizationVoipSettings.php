<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationVoipSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoRecordCalls When true, inbound/outbound VoIP calls are auto-recorded to storage. Per-call `dial` verbs can also request recording independently of this flag.
    */
    private ?bool $autoRecordCalls = null;
    
    /**
     * @var OrganizationCallParkSettings|null $callPark The callPark property
    */
    private ?OrganizationCallParkSettings $callPark = null;
    
    /**
     * @var OrganizationVoipSettings_callProvider|null $callProvider Which voice stack carries this organization's client-placed calls ("twilio" or "freeswitch"). Authoritative for the provider stamped on dialer/initiate CDRs when set; when unset the client's own declaration decides (the softphone build knows which SDK it dials with), falling back to the registry default. Ops-managed — deliberately absent from the tenant self-service update DTO, because flipping it on an org whose media stack is not provisioned would mis-record every call.
    */
    private ?OrganizationVoipSettings_callProvider $callProvider = null;
    
    /**
     * @var bool|null $cnamEnabled When true, PSTN calls in this organization get a carrier CNAM (caller name) lookup, funded by the seat entitlement, the included allowance, or the prepaid balance (ADR 0273). Off by default; the platform-wide VOIP_CNAM_ENABLED switch must also be on.
    */
    private ?bool $cnamEnabled = null;
    
    /**
     * @var string|null $defaultCallerId Default outbound caller-ID number (ref: PhoneNumber) for VoIP calls when a dialing endpoint has no caller-ID number of its own. Re-validated as org-owned at call time.
    */
    private ?string $defaultCallerId = null;
    
    /**
     * @var bool|null $deviceCapture When false, people in this organization cannot record a meeting on their own phone for AI notes (platform-api ADR 0662). On by default; an absent value reads as on. The recording notifies nobody in the meeting, so an administrator may turn it off.
    */
    private ?bool $deviceCapture = null;
    
    /**
     * @var bool|null $internationalCallingEnabled Whether this organization may place international calls at all (#1651). The first of three gates, ahead of the plan entitlement and the prepaid balance: off means every international leg is refused outright, on every origination path including SIP trunking. Off by default, and ABSENT reads as off, so a new signup cannot dial international immediately and a compromised extension or SIP credential cannot either. Admin-granted — deliberately absent from the tenant self-service update DTO, like `callProvider` below, because it is an abuse and money control rather than a customer preference.
    */
    private ?bool $internationalCallingEnabled = null;
    
    /**
     * @var bool|null $meetingNotes When true, meetings and calls in this organization can have AI notes taken (platform-api ADR 0352). Notes imply transcription: turning notes on starts transcription if it is not already running. Off by default; while off, the note taker never runs and the control is withheld.
    */
    private ?bool $meetingNotes = null;
    
    /**
     * @var bool|null $meetingNotesRecapToParticipants When true, a finished meeting note's recap email is sent to the organization's own participants as well as to the person who enabled notes (platform-api ADR 0352 decision 8). Off by default — a note is a durable, shareable artifact and who receives it is a deliberate choice.
    */
    private ?bool $meetingNotesRecapToParticipants = null;
    
    /**
     * @var bool|null $meetingTranscription When true, meetings in this organization can be transcribed: a recording auto-starts transcription, and moderators get the standalone Start transcription control (ADR 0220, amended 2026-08-25). Off by default; while off, transcription never runs and the control is withheld.
    */
    private ?bool $meetingTranscription = null;
    
    /**
     * @var string|null $webhookSigningSecret Secret used to HMAC-sign outbound customer-webhook control requests (sha256 over `${timestamp}.${body}`, sent as X-Webhook-Signature). When unset, control requests are sent unsigned.
    */
    private ?string $webhookSigningSecret = null;
    
    /**
     * Instantiates a new OrganizationVoipSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoRecordCalls(false);
        $this->setCnamEnabled(false);
        $this->setDeviceCapture(true);
        $this->setInternationalCallingEnabled(false);
        $this->setMeetingNotes(false);
        $this->setMeetingNotesRecapToParticipants(false);
        $this->setMeetingTranscription(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationVoipSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationVoipSettings {
        return new OrganizationVoipSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoRecordCalls property value. When true, inbound/outbound VoIP calls are auto-recorded to storage. Per-call `dial` verbs can also request recording independently of this flag.
     * @return bool|null
    */
    public function getAutoRecordCalls(): ?bool {
        return $this->autoRecordCalls;
    }

    /**
     * Gets the callPark property value. The callPark property
     * @return OrganizationCallParkSettings|null
    */
    public function getCallPark(): ?OrganizationCallParkSettings {
        return $this->callPark;
    }

    /**
     * Gets the callProvider property value. Which voice stack carries this organization's client-placed calls ("twilio" or "freeswitch"). Authoritative for the provider stamped on dialer/initiate CDRs when set; when unset the client's own declaration decides (the softphone build knows which SDK it dials with), falling back to the registry default. Ops-managed — deliberately absent from the tenant self-service update DTO, because flipping it on an org whose media stack is not provisioned would mis-record every call.
     * @return OrganizationVoipSettings_callProvider|null
    */
    public function getCallProvider(): ?OrganizationVoipSettings_callProvider {
        return $this->callProvider;
    }

    /**
     * Gets the cnamEnabled property value. When true, PSTN calls in this organization get a carrier CNAM (caller name) lookup, funded by the seat entitlement, the included allowance, or the prepaid balance (ADR 0273). Off by default; the platform-wide VOIP_CNAM_ENABLED switch must also be on.
     * @return bool|null
    */
    public function getCnamEnabled(): ?bool {
        return $this->cnamEnabled;
    }

    /**
     * Gets the defaultCallerId property value. Default outbound caller-ID number (ref: PhoneNumber) for VoIP calls when a dialing endpoint has no caller-ID number of its own. Re-validated as org-owned at call time.
     * @return string|null
    */
    public function getDefaultCallerId(): ?string {
        return $this->defaultCallerId;
    }

    /**
     * Gets the deviceCapture property value. When false, people in this organization cannot record a meeting on their own phone for AI notes (platform-api ADR 0662). On by default; an absent value reads as on. The recording notifies nobody in the meeting, so an administrator may turn it off.
     * @return bool|null
    */
    public function getDeviceCapture(): ?bool {
        return $this->deviceCapture;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoRecordCalls' => fn(ParseNode $n) => $o->setAutoRecordCalls($n->getBooleanValue()),
            'callPark' => fn(ParseNode $n) => $o->setCallPark($n->getObjectValue([OrganizationCallParkSettings::class, 'createFromDiscriminatorValue'])),
            'callProvider' => fn(ParseNode $n) => $o->setCallProvider($n->getEnumValue(OrganizationVoipSettings_callProvider::class)),
            'cnamEnabled' => fn(ParseNode $n) => $o->setCnamEnabled($n->getBooleanValue()),
            'defaultCallerId' => fn(ParseNode $n) => $o->setDefaultCallerId($n->getStringValue()),
            'deviceCapture' => fn(ParseNode $n) => $o->setDeviceCapture($n->getBooleanValue()),
            'internationalCallingEnabled' => fn(ParseNode $n) => $o->setInternationalCallingEnabled($n->getBooleanValue()),
            'meetingNotes' => fn(ParseNode $n) => $o->setMeetingNotes($n->getBooleanValue()),
            'meetingNotesRecapToParticipants' => fn(ParseNode $n) => $o->setMeetingNotesRecapToParticipants($n->getBooleanValue()),
            'meetingTranscription' => fn(ParseNode $n) => $o->setMeetingTranscription($n->getBooleanValue()),
            'webhookSigningSecret' => fn(ParseNode $n) => $o->setWebhookSigningSecret($n->getStringValue()),
        ];
    }

    /**
     * Gets the internationalCallingEnabled property value. Whether this organization may place international calls at all (#1651). The first of three gates, ahead of the plan entitlement and the prepaid balance: off means every international leg is refused outright, on every origination path including SIP trunking. Off by default, and ABSENT reads as off, so a new signup cannot dial international immediately and a compromised extension or SIP credential cannot either. Admin-granted — deliberately absent from the tenant self-service update DTO, like `callProvider` below, because it is an abuse and money control rather than a customer preference.
     * @return bool|null
    */
    public function getInternationalCallingEnabled(): ?bool {
        return $this->internationalCallingEnabled;
    }

    /**
     * Gets the meetingNotes property value. When true, meetings and calls in this organization can have AI notes taken (platform-api ADR 0352). Notes imply transcription: turning notes on starts transcription if it is not already running. Off by default; while off, the note taker never runs and the control is withheld.
     * @return bool|null
    */
    public function getMeetingNotes(): ?bool {
        return $this->meetingNotes;
    }

    /**
     * Gets the meetingNotesRecapToParticipants property value. When true, a finished meeting note's recap email is sent to the organization's own participants as well as to the person who enabled notes (platform-api ADR 0352 decision 8). Off by default — a note is a durable, shareable artifact and who receives it is a deliberate choice.
     * @return bool|null
    */
    public function getMeetingNotesRecapToParticipants(): ?bool {
        return $this->meetingNotesRecapToParticipants;
    }

    /**
     * Gets the meetingTranscription property value. When true, meetings in this organization can be transcribed: a recording auto-starts transcription, and moderators get the standalone Start transcription control (ADR 0220, amended 2026-08-25). Off by default; while off, transcription never runs and the control is withheld.
     * @return bool|null
    */
    public function getMeetingTranscription(): ?bool {
        return $this->meetingTranscription;
    }

    /**
     * Gets the webhookSigningSecret property value. Secret used to HMAC-sign outbound customer-webhook control requests (sha256 over `${timestamp}.${body}`, sent as X-Webhook-Signature). When unset, control requests are sent unsigned.
     * @return string|null
    */
    public function getWebhookSigningSecret(): ?string {
        return $this->webhookSigningSecret;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoRecordCalls', $this->getAutoRecordCalls());
        $writer->writeObjectValue('callPark', $this->getCallPark());
        $writer->writeEnumValue('callProvider', $this->getCallProvider());
        $writer->writeBooleanValue('cnamEnabled', $this->getCnamEnabled());
        $writer->writeStringValue('defaultCallerId', $this->getDefaultCallerId());
        $writer->writeBooleanValue('deviceCapture', $this->getDeviceCapture());
        $writer->writeBooleanValue('internationalCallingEnabled', $this->getInternationalCallingEnabled());
        $writer->writeBooleanValue('meetingNotes', $this->getMeetingNotes());
        $writer->writeBooleanValue('meetingNotesRecapToParticipants', $this->getMeetingNotesRecapToParticipants());
        $writer->writeBooleanValue('meetingTranscription', $this->getMeetingTranscription());
        $writer->writeStringValue('webhookSigningSecret', $this->getWebhookSigningSecret());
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
     * Sets the autoRecordCalls property value. When true, inbound/outbound VoIP calls are auto-recorded to storage. Per-call `dial` verbs can also request recording independently of this flag.
     * @param bool|null $value Value to set for the autoRecordCalls property.
    */
    public function setAutoRecordCalls(?bool $value): void {
        $this->autoRecordCalls = $value;
    }

    /**
     * Sets the callPark property value. The callPark property
     * @param OrganizationCallParkSettings|null $value Value to set for the callPark property.
    */
    public function setCallPark(?OrganizationCallParkSettings $value): void {
        $this->callPark = $value;
    }

    /**
     * Sets the callProvider property value. Which voice stack carries this organization's client-placed calls ("twilio" or "freeswitch"). Authoritative for the provider stamped on dialer/initiate CDRs when set; when unset the client's own declaration decides (the softphone build knows which SDK it dials with), falling back to the registry default. Ops-managed — deliberately absent from the tenant self-service update DTO, because flipping it on an org whose media stack is not provisioned would mis-record every call.
     * @param OrganizationVoipSettings_callProvider|null $value Value to set for the callProvider property.
    */
    public function setCallProvider(?OrganizationVoipSettings_callProvider $value): void {
        $this->callProvider = $value;
    }

    /**
     * Sets the cnamEnabled property value. When true, PSTN calls in this organization get a carrier CNAM (caller name) lookup, funded by the seat entitlement, the included allowance, or the prepaid balance (ADR 0273). Off by default; the platform-wide VOIP_CNAM_ENABLED switch must also be on.
     * @param bool|null $value Value to set for the cnamEnabled property.
    */
    public function setCnamEnabled(?bool $value): void {
        $this->cnamEnabled = $value;
    }

    /**
     * Sets the defaultCallerId property value. Default outbound caller-ID number (ref: PhoneNumber) for VoIP calls when a dialing endpoint has no caller-ID number of its own. Re-validated as org-owned at call time.
     * @param string|null $value Value to set for the defaultCallerId property.
    */
    public function setDefaultCallerId(?string $value): void {
        $this->defaultCallerId = $value;
    }

    /**
     * Sets the deviceCapture property value. When false, people in this organization cannot record a meeting on their own phone for AI notes (platform-api ADR 0662). On by default; an absent value reads as on. The recording notifies nobody in the meeting, so an administrator may turn it off.
     * @param bool|null $value Value to set for the deviceCapture property.
    */
    public function setDeviceCapture(?bool $value): void {
        $this->deviceCapture = $value;
    }

    /**
     * Sets the internationalCallingEnabled property value. Whether this organization may place international calls at all (#1651). The first of three gates, ahead of the plan entitlement and the prepaid balance: off means every international leg is refused outright, on every origination path including SIP trunking. Off by default, and ABSENT reads as off, so a new signup cannot dial international immediately and a compromised extension or SIP credential cannot either. Admin-granted — deliberately absent from the tenant self-service update DTO, like `callProvider` below, because it is an abuse and money control rather than a customer preference.
     * @param bool|null $value Value to set for the internationalCallingEnabled property.
    */
    public function setInternationalCallingEnabled(?bool $value): void {
        $this->internationalCallingEnabled = $value;
    }

    /**
     * Sets the meetingNotes property value. When true, meetings and calls in this organization can have AI notes taken (platform-api ADR 0352). Notes imply transcription: turning notes on starts transcription if it is not already running. Off by default; while off, the note taker never runs and the control is withheld.
     * @param bool|null $value Value to set for the meetingNotes property.
    */
    public function setMeetingNotes(?bool $value): void {
        $this->meetingNotes = $value;
    }

    /**
     * Sets the meetingNotesRecapToParticipants property value. When true, a finished meeting note's recap email is sent to the organization's own participants as well as to the person who enabled notes (platform-api ADR 0352 decision 8). Off by default — a note is a durable, shareable artifact and who receives it is a deliberate choice.
     * @param bool|null $value Value to set for the meetingNotesRecapToParticipants property.
    */
    public function setMeetingNotesRecapToParticipants(?bool $value): void {
        $this->meetingNotesRecapToParticipants = $value;
    }

    /**
     * Sets the meetingTranscription property value. When true, meetings in this organization can be transcribed: a recording auto-starts transcription, and moderators get the standalone Start transcription control (ADR 0220, amended 2026-08-25). Off by default; while off, transcription never runs and the control is withheld.
     * @param bool|null $value Value to set for the meetingTranscription property.
    */
    public function setMeetingTranscription(?bool $value): void {
        $this->meetingTranscription = $value;
    }

    /**
     * Sets the webhookSigningSecret property value. Secret used to HMAC-sign outbound customer-webhook control requests (sha256 over `${timestamp}.${body}`, sent as X-Webhook-Signature). When unset, control requests are sent unsigned.
     * @param string|null $value Value to set for the webhookSigningSecret property.
    */
    public function setWebhookSigningSecret(?string $value): void {
        $this->webhookSigningSecret = $value;
    }

}
