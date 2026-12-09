<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CdrVoipMeta implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentRef Agent id (ObjectId as string) the call was bridged to when destinationType is "agent" (KAN-267)
    */
    private ?string $agentRef = null;
    
    /**
     * @var DateTime|null $agentSessionEndedAt AI session ended while its customer leg may still need termination.
    */
    private ?DateTime $agentSessionEndedAt = null;
    
    /**
     * @var string|null $batchRef VoipAgentBatch id (ObjectId as string) this outbound agent call belongs to when it was placed as part of a batch dial (KAN-271). Batch status aggregates call outcomes by querying CDRs on this key.
    */
    private ?string $batchRef = null;
    
    /**
     * @var float|null $billableSeconds Billable duration in seconds; phase 1 mirrors talk time until rating lands
    */
    private ?float $billableSeconds = null;
    
    /**
     * @var CdrVoipMeta_billingMode|null $billingMode How the call was billed at pre-call approval (KAN-409): entitlement-`covered` (no debit) or `metered` (debited from prepaid credit at finalize).
    */
    private ?CdrVoipMeta_billingMode $billingMode = null;
    
    /**
     * @var string|null $callbackRef VoipQueueCallback id (ObjectId as string) this outbound call works, stamped by `POST /v1/calls/initiate` with `callbackId` (ADR 0382). CDR finalize records the call as an attempt on that callback.
    */
    private ?string $callbackRef = null;
    
    /**
     * @var CdrVoipMeta_callClass|null $callClass Derived call class for rating and reporting
    */
    private ?CdrVoipMeta_callClass $callClass = null;
    
    /**
     * @var CdrVoipCallerIdSelection|null $callerIdSelection Why the number on `from.e164` was presented on an outbound call (#1737): which configuration won, which contract type produced it, and — for a pool — whether area-code matching fired.
    */
    private ?CdrVoipCallerIdSelection $callerIdSelection = null;
    
    /**
     * @var string|null $callUuid FreeSWITCH channel UUID (Caller-Unique-ID) for this call
    */
    private ?string $callUuid = null;
    
    /**
     * @var string|null $carrierProviderId Provider catalog id (ObjectId as string) for the carrier trunk
    */
    private ?string $carrierProviderId = null;
    
    /**
     * @var string|null $carrierTrunkRef Selected VoipCarrierTrunk id (ObjectId as string) for PSTN termination
    */
    private ?string $carrierTrunkRef = null;
    
    /**
     * @var string|null $clientRef Opaque token the originating softphone minted for its own outbound INVITE (`X-Voip-Client-Ref`), stamped here at call setup. Lets that client resolve this row by exact match when the CDR id could not be echoed back to it over SIP. Not an authorization value.
    */
    private ?string $clientRef = null;
    
    /**
     * @var CdrCnamMeta|null $cnam Carrier CNAM lookup outcome (ADR 0273). The resolved name itself is on the PSTN party (`from.name` inbound, `to.name` outbound); this carries status, funding and provider.
    */
    private ?CdrCnamMeta $cnam = null;
    
    /**
     * @var CdrVoipMeta_correlationRole|null $correlationRole Which tenant-side record this row is for when one hosted on-net call has a caller outbound CDR and a destination inbound CDR.
    */
    private ?CdrVoipMeta_correlationRole $correlationRole = null;
    
    /**
     * @var bool|null $costSettled Set once a metered call has been debited from the prepaid balance (KAN-409). Idempotency guard so a duplicate finalize never double-debits.
    */
    private ?bool $costSettled = null;
    
    /**
     * @var float|null $csat The caller's answer to the queue's keypad survey after the agent hung up, 1 to 5 (ADR 0676 decision 4). Absent when no survey was answered.
    */
    private ?float $csat = null;
    
    /**
     * @var string|null $destinationType Resolved routing destination type (VoipDestination.type)
    */
    private ?string $destinationType = null;
    
    /**
     * @var string|null $destinationUserRef Dialed User id (ObjectId as string) when the caller dialed a user directly rather than via an extension or a DID. Distinct from `userRef`, which is the user who PLACED the call — on a user-to-user call both are set and they are different people. Lets the initial-verb resolver re-derive `{ type: "user", ref }` at call start, so a direct dial rings and falls back to voicemail exactly like dialing that user's extension.
    */
    private ?string $destinationUserRef = null;
    
    /**
     * @var bool|null $emergencyCall Set when the dialed number was an emergency short code (911/933/112) routed through the normal domestic trunk (interim, pre-E911).
    */
    private ?bool $emergencyCall = null;
    
    /**
     * @var string|null $endpointRef VoipEndpoint id (ObjectId as string) for the originating or terminating device
    */
    private ?string $endpointRef = null;
    
    /**
     * @var string|null $extensionRef VoipExtension id (ObjectId as string) matched by a dial-by-extension call (KAN-295); lets the initial-verb resolver re-derive the extension's destination at call start.
    */
    private ?string $extensionRef = null;
    
    /**
     * @var float|null $holdCount How many times the call-center agent placed this call on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
    */
    private ?float $holdCount = null;
    
    /**
     * @var float|null $holdSec Total seconds this call spent on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
    */
    private ?float $holdSec = null;
    
    /**
     * @var string|null $linkedCdrRef Counterpart CDR id for a dual-record hosted on-net call. The referenced row can belong to the other tenant; the id is correlation metadata, never authorization.
    */
    private ?string $linkedCdrRef = null;
    
    /**
     * @var ObjectId|null $linkedOrganizationRef Organization that owns linkedCdrRef. Stored with the link so every cross-tenant correlation read can remain tenant-fenced.
    */
    private ?ObjectId $linkedOrganizationRef = null;
    
    /**
     * @var string|null $mediaServerIp Media server / network source address of the call
    */
    private ?string $mediaServerIp = null;
    
    /**
     * @var string|null $onNetForwardedToCdrRef Downstream hop of a chained hosted on-net call: the CDR this on-net-destination row handed the call on to. Correlation metadata, never authorization; linkedCdrRef keeps the upstream link.
    */
    private ?string $onNetForwardedToCdrRef = null;
    
    /**
     * @var ObjectId|null $onNetForwardedToOrganizationRef Organization that owns onNetForwardedToCdrRef, stored with it so the chain walk stays tenant-fenced.
    */
    private ?ObjectId $onNetForwardedToOrganizationRef = null;
    
    /**
     * @var bool|null $originationRejected Stable marker that provider callbacks must preserve this pre-bridge rejection as failed while adding teardown evidence.
    */
    private ?bool $originationRejected = null;
    
    /**
     * @var string|null $phoneNumberRef Inbound PhoneNumber id (ObjectId as string) that received the call
    */
    private ?string $phoneNumberRef = null;
    
    /**
     * @var CdrVoipQuality|null $quality RTP call quality for this leg, normalized from the FreeSWITCH `callStats` block on the mod_json_cdr payload (KAN-466).
    */
    private ?CdrVoipQuality $quality = null;
    
    /**
     * @var string|null $queueAgentUserRef User id (ObjectId as string) of the call-center agent who served the queue call, set at end-of-call finalize once a serving agent is known.
    */
    private ?string $queueAgentUserRef = null;
    
    /**
     * @var string|null $queueRef VoipQueue id (ObjectId as string) that served this call; set when the caller joined a call-center queue.
    */
    private ?string $queueRef = null;
    
    /**
     * @var CdrVoipRecording|null $recording Call-recording metadata (path in storage, duration, start time) when the call was recorded via org auto-record or a per-call dial request.
    */
    private ?CdrVoipRecording $recording = null;
    
    /**
     * @var string|null $regionName Resolved media-server region name used for trunk selection
    */
    private ?string $regionName = null;
    
    /**
     * @var array<string>|null $routePath Ordered destination hops actually taken (e.g. schedule → menu(2) → endpoint)
    */
    private ?array $routePath = null;
    
    /**
     * @var string|null $sipProfile Sofia SIP profile the call arrived on
    */
    private ?string $sipProfile = null;
    
    /**
     * @var string|null $sipTrunkRef Customer SIP trunk id (ObjectId as string); writer lands in F5 — field may precede it
    */
    private ?string $sipTrunkRef = null;
    
    /**
     * @var string|null $staffingAgreementRef Staffing agreement id (ObjectId as string) the agent answered this queue call under (ADR 0373 decision 12). Set once, on the winning answered agent leg only, from the agreement active at answer; a later revocation does not rewrite it.
    */
    private ?string $staffingAgreementRef = null;
    
    /**
     * @var string|null $status VoIP-specific call-setup status
    */
    private ?string $status = null;
    
    /**
     * @var string|null $transcriptRef Post-call transcript id (ObjectId as string) for an AI agent call (KAN-272)
    */
    private ?string $transcriptRef = null;
    
    /**
     * @var CdrVoipTransfer|null $transfer Transfer record written when the caller was handed off: by an AI agent to a configured transfer destination (KAN-270), or by a call-center agent on their queue call (KAN-462).
    */
    private ?CdrVoipTransfer $transfer = null;
    
    /**
     * @var string|null $userRef Owning user id (ObjectId as string); resolved from endpoint.userRef on outbound
    */
    private ?string $userRef = null;
    
    /**
     * @var bool|null $videoCall Set when the caller declared video intent on their INVITE (`X-Video-Call: true` — the softphone "Video call" button). Routing re-emits the header on the callee legs so the answering softphone can announce a video call; it never changes how the call is routed.
    */
    private ?bool $videoCall = null;
    
    /**
     * @var CdrVoipVideoRecording|null $videoRecording RoomComposite video recording pointer, independent of audio recording.
    */
    private ?CdrVoipVideoRecording $videoRecording = null;
    
    /**
     * @var string|null $voicemailMessageRef Voicemail message id (ObjectId as string) recorded on this call when destinationType is "voicemail"
    */
    private ?string $voicemailMessageRef = null;
    
    /**
     * Instantiates a new CdrVoipMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoipMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoipMeta {
        return new CdrVoipMeta();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentRef property value. Agent id (ObjectId as string) the call was bridged to when destinationType is "agent" (KAN-267)
     * @return string|null
    */
    public function getAgentRef(): ?string {
        return $this->agentRef;
    }

    /**
     * Gets the agentSessionEndedAt property value. AI session ended while its customer leg may still need termination.
     * @return DateTime|null
    */
    public function getAgentSessionEndedAt(): ?DateTime {
        return $this->agentSessionEndedAt;
    }

    /**
     * Gets the batchRef property value. VoipAgentBatch id (ObjectId as string) this outbound agent call belongs to when it was placed as part of a batch dial (KAN-271). Batch status aggregates call outcomes by querying CDRs on this key.
     * @return string|null
    */
    public function getBatchRef(): ?string {
        return $this->batchRef;
    }

    /**
     * Gets the billableSeconds property value. Billable duration in seconds; phase 1 mirrors talk time until rating lands
     * @return float|null
    */
    public function getBillableSeconds(): ?float {
        return $this->billableSeconds;
    }

    /**
     * Gets the billingMode property value. How the call was billed at pre-call approval (KAN-409): entitlement-`covered` (no debit) or `metered` (debited from prepaid credit at finalize).
     * @return CdrVoipMeta_billingMode|null
    */
    public function getBillingMode(): ?CdrVoipMeta_billingMode {
        return $this->billingMode;
    }

    /**
     * Gets the callbackRef property value. VoipQueueCallback id (ObjectId as string) this outbound call works, stamped by `POST /v1/calls/initiate` with `callbackId` (ADR 0382). CDR finalize records the call as an attempt on that callback.
     * @return string|null
    */
    public function getCallbackRef(): ?string {
        return $this->callbackRef;
    }

    /**
     * Gets the callClass property value. Derived call class for rating and reporting
     * @return CdrVoipMeta_callClass|null
    */
    public function getCallClass(): ?CdrVoipMeta_callClass {
        return $this->callClass;
    }

    /**
     * Gets the callerIdSelection property value. Why the number on `from.e164` was presented on an outbound call (#1737): which configuration won, which contract type produced it, and — for a pool — whether area-code matching fired.
     * @return CdrVoipCallerIdSelection|null
    */
    public function getCallerIdSelection(): ?CdrVoipCallerIdSelection {
        return $this->callerIdSelection;
    }

    /**
     * Gets the callUuid property value. FreeSWITCH channel UUID (Caller-Unique-ID) for this call
     * @return string|null
    */
    public function getCallUuid(): ?string {
        return $this->callUuid;
    }

    /**
     * Gets the carrierProviderId property value. Provider catalog id (ObjectId as string) for the carrier trunk
     * @return string|null
    */
    public function getCarrierProviderId(): ?string {
        return $this->carrierProviderId;
    }

    /**
     * Gets the carrierTrunkRef property value. Selected VoipCarrierTrunk id (ObjectId as string) for PSTN termination
     * @return string|null
    */
    public function getCarrierTrunkRef(): ?string {
        return $this->carrierTrunkRef;
    }

    /**
     * Gets the clientRef property value. Opaque token the originating softphone minted for its own outbound INVITE (`X-Voip-Client-Ref`), stamped here at call setup. Lets that client resolve this row by exact match when the CDR id could not be echoed back to it over SIP. Not an authorization value.
     * @return string|null
    */
    public function getClientRef(): ?string {
        return $this->clientRef;
    }

    /**
     * Gets the cnam property value. Carrier CNAM lookup outcome (ADR 0273). The resolved name itself is on the PSTN party (`from.name` inbound, `to.name` outbound); this carries status, funding and provider.
     * @return CdrCnamMeta|null
    */
    public function getCnam(): ?CdrCnamMeta {
        return $this->cnam;
    }

    /**
     * Gets the correlationRole property value. Which tenant-side record this row is for when one hosted on-net call has a caller outbound CDR and a destination inbound CDR.
     * @return CdrVoipMeta_correlationRole|null
    */
    public function getCorrelationRole(): ?CdrVoipMeta_correlationRole {
        return $this->correlationRole;
    }

    /**
     * Gets the costSettled property value. Set once a metered call has been debited from the prepaid balance (KAN-409). Idempotency guard so a duplicate finalize never double-debits.
     * @return bool|null
    */
    public function getCostSettled(): ?bool {
        return $this->costSettled;
    }

    /**
     * Gets the csat property value. The caller's answer to the queue's keypad survey after the agent hung up, 1 to 5 (ADR 0676 decision 4). Absent when no survey was answered.
     * @return float|null
    */
    public function getCsat(): ?float {
        return $this->csat;
    }

    /**
     * Gets the destinationType property value. Resolved routing destination type (VoipDestination.type)
     * @return string|null
    */
    public function getDestinationType(): ?string {
        return $this->destinationType;
    }

    /**
     * Gets the destinationUserRef property value. Dialed User id (ObjectId as string) when the caller dialed a user directly rather than via an extension or a DID. Distinct from `userRef`, which is the user who PLACED the call — on a user-to-user call both are set and they are different people. Lets the initial-verb resolver re-derive `{ type: "user", ref }` at call start, so a direct dial rings and falls back to voicemail exactly like dialing that user's extension.
     * @return string|null
    */
    public function getDestinationUserRef(): ?string {
        return $this->destinationUserRef;
    }

    /**
     * Gets the emergencyCall property value. Set when the dialed number was an emergency short code (911/933/112) routed through the normal domestic trunk (interim, pre-E911).
     * @return bool|null
    */
    public function getEmergencyCall(): ?bool {
        return $this->emergencyCall;
    }

    /**
     * Gets the endpointRef property value. VoipEndpoint id (ObjectId as string) for the originating or terminating device
     * @return string|null
    */
    public function getEndpointRef(): ?string {
        return $this->endpointRef;
    }

    /**
     * Gets the extensionRef property value. VoipExtension id (ObjectId as string) matched by a dial-by-extension call (KAN-295); lets the initial-verb resolver re-derive the extension's destination at call start.
     * @return string|null
    */
    public function getExtensionRef(): ?string {
        return $this->extensionRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentRef' => fn(ParseNode $n) => $o->setAgentRef($n->getStringValue()),
            'agentSessionEndedAt' => fn(ParseNode $n) => $o->setAgentSessionEndedAt($n->getDateTimeValue()),
            'batchRef' => fn(ParseNode $n) => $o->setBatchRef($n->getStringValue()),
            'billableSeconds' => fn(ParseNode $n) => $o->setBillableSeconds($n->getFloatValue()),
            'billingMode' => fn(ParseNode $n) => $o->setBillingMode($n->getEnumValue(CdrVoipMeta_billingMode::class)),
            'callbackRef' => fn(ParseNode $n) => $o->setCallbackRef($n->getStringValue()),
            'callClass' => fn(ParseNode $n) => $o->setCallClass($n->getEnumValue(CdrVoipMeta_callClass::class)),
            'callerIdSelection' => fn(ParseNode $n) => $o->setCallerIdSelection($n->getObjectValue([CdrVoipCallerIdSelection::class, 'createFromDiscriminatorValue'])),
            'callUuid' => fn(ParseNode $n) => $o->setCallUuid($n->getStringValue()),
            'carrierProviderId' => fn(ParseNode $n) => $o->setCarrierProviderId($n->getStringValue()),
            'carrierTrunkRef' => fn(ParseNode $n) => $o->setCarrierTrunkRef($n->getStringValue()),
            'clientRef' => fn(ParseNode $n) => $o->setClientRef($n->getStringValue()),
            'cnam' => fn(ParseNode $n) => $o->setCnam($n->getObjectValue([CdrCnamMeta::class, 'createFromDiscriminatorValue'])),
            'correlationRole' => fn(ParseNode $n) => $o->setCorrelationRole($n->getEnumValue(CdrVoipMeta_correlationRole::class)),
            'costSettled' => fn(ParseNode $n) => $o->setCostSettled($n->getBooleanValue()),
            'csat' => fn(ParseNode $n) => $o->setCsat($n->getFloatValue()),
            'destinationType' => fn(ParseNode $n) => $o->setDestinationType($n->getStringValue()),
            'destinationUserRef' => fn(ParseNode $n) => $o->setDestinationUserRef($n->getStringValue()),
            'emergencyCall' => fn(ParseNode $n) => $o->setEmergencyCall($n->getBooleanValue()),
            'endpointRef' => fn(ParseNode $n) => $o->setEndpointRef($n->getStringValue()),
            'extensionRef' => fn(ParseNode $n) => $o->setExtensionRef($n->getStringValue()),
            'holdCount' => fn(ParseNode $n) => $o->setHoldCount($n->getFloatValue()),
            'holdSec' => fn(ParseNode $n) => $o->setHoldSec($n->getFloatValue()),
            'linkedCdrRef' => fn(ParseNode $n) => $o->setLinkedCdrRef($n->getStringValue()),
            'linkedOrganizationRef' => fn(ParseNode $n) => $o->setLinkedOrganizationRef($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'mediaServerIp' => fn(ParseNode $n) => $o->setMediaServerIp($n->getStringValue()),
            'onNetForwardedToCdrRef' => fn(ParseNode $n) => $o->setOnNetForwardedToCdrRef($n->getStringValue()),
            'onNetForwardedToOrganizationRef' => fn(ParseNode $n) => $o->setOnNetForwardedToOrganizationRef($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'originationRejected' => fn(ParseNode $n) => $o->setOriginationRejected($n->getBooleanValue()),
            'phoneNumberRef' => fn(ParseNode $n) => $o->setPhoneNumberRef($n->getStringValue()),
            'quality' => fn(ParseNode $n) => $o->setQuality($n->getObjectValue([CdrVoipQuality::class, 'createFromDiscriminatorValue'])),
            'queueAgentUserRef' => fn(ParseNode $n) => $o->setQueueAgentUserRef($n->getStringValue()),
            'queueRef' => fn(ParseNode $n) => $o->setQueueRef($n->getStringValue()),
            'recording' => fn(ParseNode $n) => $o->setRecording($n->getObjectValue([CdrVoipRecording::class, 'createFromDiscriminatorValue'])),
            'regionName' => fn(ParseNode $n) => $o->setRegionName($n->getStringValue()),
            'routePath' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRoutePath($val);
            },
            'sipProfile' => fn(ParseNode $n) => $o->setSipProfile($n->getStringValue()),
            'sipTrunkRef' => fn(ParseNode $n) => $o->setSipTrunkRef($n->getStringValue()),
            'staffingAgreementRef' => fn(ParseNode $n) => $o->setStaffingAgreementRef($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'transcriptRef' => fn(ParseNode $n) => $o->setTranscriptRef($n->getStringValue()),
            'transfer' => fn(ParseNode $n) => $o->setTransfer($n->getObjectValue([CdrVoipTransfer::class, 'createFromDiscriminatorValue'])),
            'userRef' => fn(ParseNode $n) => $o->setUserRef($n->getStringValue()),
            'videoCall' => fn(ParseNode $n) => $o->setVideoCall($n->getBooleanValue()),
            'videoRecording' => fn(ParseNode $n) => $o->setVideoRecording($n->getObjectValue([CdrVoipVideoRecording::class, 'createFromDiscriminatorValue'])),
            'voicemailMessageRef' => fn(ParseNode $n) => $o->setVoicemailMessageRef($n->getStringValue()),
        ];
    }

    /**
     * Gets the holdCount property value. How many times the call-center agent placed this call on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
     * @return float|null
    */
    public function getHoldCount(): ?float {
        return $this->holdCount;
    }

    /**
     * Gets the holdSec property value. Total seconds this call spent on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
     * @return float|null
    */
    public function getHoldSec(): ?float {
        return $this->holdSec;
    }

    /**
     * Gets the linkedCdrRef property value. Counterpart CDR id for a dual-record hosted on-net call. The referenced row can belong to the other tenant; the id is correlation metadata, never authorization.
     * @return string|null
    */
    public function getLinkedCdrRef(): ?string {
        return $this->linkedCdrRef;
    }

    /**
     * Gets the linkedOrganizationRef property value. Organization that owns linkedCdrRef. Stored with the link so every cross-tenant correlation read can remain tenant-fenced.
     * @return ObjectId|null
    */
    public function getLinkedOrganizationRef(): ?ObjectId {
        return $this->linkedOrganizationRef;
    }

    /**
     * Gets the mediaServerIp property value. Media server / network source address of the call
     * @return string|null
    */
    public function getMediaServerIp(): ?string {
        return $this->mediaServerIp;
    }

    /**
     * Gets the onNetForwardedToCdrRef property value. Downstream hop of a chained hosted on-net call: the CDR this on-net-destination row handed the call on to. Correlation metadata, never authorization; linkedCdrRef keeps the upstream link.
     * @return string|null
    */
    public function getOnNetForwardedToCdrRef(): ?string {
        return $this->onNetForwardedToCdrRef;
    }

    /**
     * Gets the onNetForwardedToOrganizationRef property value. Organization that owns onNetForwardedToCdrRef, stored with it so the chain walk stays tenant-fenced.
     * @return ObjectId|null
    */
    public function getOnNetForwardedToOrganizationRef(): ?ObjectId {
        return $this->onNetForwardedToOrganizationRef;
    }

    /**
     * Gets the originationRejected property value. Stable marker that provider callbacks must preserve this pre-bridge rejection as failed while adding teardown evidence.
     * @return bool|null
    */
    public function getOriginationRejected(): ?bool {
        return $this->originationRejected;
    }

    /**
     * Gets the phoneNumberRef property value. Inbound PhoneNumber id (ObjectId as string) that received the call
     * @return string|null
    */
    public function getPhoneNumberRef(): ?string {
        return $this->phoneNumberRef;
    }

    /**
     * Gets the quality property value. RTP call quality for this leg, normalized from the FreeSWITCH `callStats` block on the mod_json_cdr payload (KAN-466).
     * @return CdrVoipQuality|null
    */
    public function getQuality(): ?CdrVoipQuality {
        return $this->quality;
    }

    /**
     * Gets the queueAgentUserRef property value. User id (ObjectId as string) of the call-center agent who served the queue call, set at end-of-call finalize once a serving agent is known.
     * @return string|null
    */
    public function getQueueAgentUserRef(): ?string {
        return $this->queueAgentUserRef;
    }

    /**
     * Gets the queueRef property value. VoipQueue id (ObjectId as string) that served this call; set when the caller joined a call-center queue.
     * @return string|null
    */
    public function getQueueRef(): ?string {
        return $this->queueRef;
    }

    /**
     * Gets the recording property value. Call-recording metadata (path in storage, duration, start time) when the call was recorded via org auto-record or a per-call dial request.
     * @return CdrVoipRecording|null
    */
    public function getRecording(): ?CdrVoipRecording {
        return $this->recording;
    }

    /**
     * Gets the regionName property value. Resolved media-server region name used for trunk selection
     * @return string|null
    */
    public function getRegionName(): ?string {
        return $this->regionName;
    }

    /**
     * Gets the routePath property value. Ordered destination hops actually taken (e.g. schedule → menu(2) → endpoint)
     * @return array<string>|null
    */
    public function getRoutePath(): ?array {
        return $this->routePath;
    }

    /**
     * Gets the sipProfile property value. Sofia SIP profile the call arrived on
     * @return string|null
    */
    public function getSipProfile(): ?string {
        return $this->sipProfile;
    }

    /**
     * Gets the sipTrunkRef property value. Customer SIP trunk id (ObjectId as string); writer lands in F5 — field may precede it
     * @return string|null
    */
    public function getSipTrunkRef(): ?string {
        return $this->sipTrunkRef;
    }

    /**
     * Gets the staffingAgreementRef property value. Staffing agreement id (ObjectId as string) the agent answered this queue call under (ADR 0373 decision 12). Set once, on the winning answered agent leg only, from the agreement active at answer; a later revocation does not rewrite it.
     * @return string|null
    */
    public function getStaffingAgreementRef(): ?string {
        return $this->staffingAgreementRef;
    }

    /**
     * Gets the status property value. VoIP-specific call-setup status
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the transcriptRef property value. Post-call transcript id (ObjectId as string) for an AI agent call (KAN-272)
     * @return string|null
    */
    public function getTranscriptRef(): ?string {
        return $this->transcriptRef;
    }

    /**
     * Gets the transfer property value. Transfer record written when the caller was handed off: by an AI agent to a configured transfer destination (KAN-270), or by a call-center agent on their queue call (KAN-462).
     * @return CdrVoipTransfer|null
    */
    public function getTransfer(): ?CdrVoipTransfer {
        return $this->transfer;
    }

    /**
     * Gets the userRef property value. Owning user id (ObjectId as string); resolved from endpoint.userRef on outbound
     * @return string|null
    */
    public function getUserRef(): ?string {
        return $this->userRef;
    }

    /**
     * Gets the videoCall property value. Set when the caller declared video intent on their INVITE (`X-Video-Call: true` — the softphone "Video call" button). Routing re-emits the header on the callee legs so the answering softphone can announce a video call; it never changes how the call is routed.
     * @return bool|null
    */
    public function getVideoCall(): ?bool {
        return $this->videoCall;
    }

    /**
     * Gets the videoRecording property value. RoomComposite video recording pointer, independent of audio recording.
     * @return CdrVoipVideoRecording|null
    */
    public function getVideoRecording(): ?CdrVoipVideoRecording {
        return $this->videoRecording;
    }

    /**
     * Gets the voicemailMessageRef property value. Voicemail message id (ObjectId as string) recorded on this call when destinationType is "voicemail"
     * @return string|null
    */
    public function getVoicemailMessageRef(): ?string {
        return $this->voicemailMessageRef;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('agentRef', $this->getAgentRef());
        $writer->writeDateTimeValue('agentSessionEndedAt', $this->getAgentSessionEndedAt());
        $writer->writeStringValue('batchRef', $this->getBatchRef());
        $writer->writeFloatValue('billableSeconds', $this->getBillableSeconds());
        $writer->writeEnumValue('billingMode', $this->getBillingMode());
        $writer->writeStringValue('callbackRef', $this->getCallbackRef());
        $writer->writeEnumValue('callClass', $this->getCallClass());
        $writer->writeObjectValue('callerIdSelection', $this->getCallerIdSelection());
        $writer->writeStringValue('callUuid', $this->getCallUuid());
        $writer->writeStringValue('carrierProviderId', $this->getCarrierProviderId());
        $writer->writeStringValue('carrierTrunkRef', $this->getCarrierTrunkRef());
        $writer->writeStringValue('clientRef', $this->getClientRef());
        $writer->writeObjectValue('cnam', $this->getCnam());
        $writer->writeEnumValue('correlationRole', $this->getCorrelationRole());
        $writer->writeBooleanValue('costSettled', $this->getCostSettled());
        $writer->writeFloatValue('csat', $this->getCsat());
        $writer->writeStringValue('destinationType', $this->getDestinationType());
        $writer->writeStringValue('destinationUserRef', $this->getDestinationUserRef());
        $writer->writeBooleanValue('emergencyCall', $this->getEmergencyCall());
        $writer->writeStringValue('endpointRef', $this->getEndpointRef());
        $writer->writeStringValue('extensionRef', $this->getExtensionRef());
        $writer->writeFloatValue('holdCount', $this->getHoldCount());
        $writer->writeFloatValue('holdSec', $this->getHoldSec());
        $writer->writeStringValue('linkedCdrRef', $this->getLinkedCdrRef());
        $writer->writeObjectValue('linkedOrganizationRef', $this->getLinkedOrganizationRef());
        $writer->writeStringValue('mediaServerIp', $this->getMediaServerIp());
        $writer->writeStringValue('onNetForwardedToCdrRef', $this->getOnNetForwardedToCdrRef());
        $writer->writeObjectValue('onNetForwardedToOrganizationRef', $this->getOnNetForwardedToOrganizationRef());
        $writer->writeBooleanValue('originationRejected', $this->getOriginationRejected());
        $writer->writeStringValue('phoneNumberRef', $this->getPhoneNumberRef());
        $writer->writeObjectValue('quality', $this->getQuality());
        $writer->writeStringValue('queueAgentUserRef', $this->getQueueAgentUserRef());
        $writer->writeStringValue('queueRef', $this->getQueueRef());
        $writer->writeObjectValue('recording', $this->getRecording());
        $writer->writeStringValue('regionName', $this->getRegionName());
        $writer->writeCollectionOfPrimitiveValues('routePath', $this->getRoutePath());
        $writer->writeStringValue('sipProfile', $this->getSipProfile());
        $writer->writeStringValue('sipTrunkRef', $this->getSipTrunkRef());
        $writer->writeStringValue('staffingAgreementRef', $this->getStaffingAgreementRef());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeStringValue('transcriptRef', $this->getTranscriptRef());
        $writer->writeObjectValue('transfer', $this->getTransfer());
        $writer->writeStringValue('userRef', $this->getUserRef());
        $writer->writeBooleanValue('videoCall', $this->getVideoCall());
        $writer->writeObjectValue('videoRecording', $this->getVideoRecording());
        $writer->writeStringValue('voicemailMessageRef', $this->getVoicemailMessageRef());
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
     * Sets the agentRef property value. Agent id (ObjectId as string) the call was bridged to when destinationType is "agent" (KAN-267)
     * @param string|null $value Value to set for the agentRef property.
    */
    public function setAgentRef(?string $value): void {
        $this->agentRef = $value;
    }

    /**
     * Sets the agentSessionEndedAt property value. AI session ended while its customer leg may still need termination.
     * @param DateTime|null $value Value to set for the agentSessionEndedAt property.
    */
    public function setAgentSessionEndedAt(?DateTime $value): void {
        $this->agentSessionEndedAt = $value;
    }

    /**
     * Sets the batchRef property value. VoipAgentBatch id (ObjectId as string) this outbound agent call belongs to when it was placed as part of a batch dial (KAN-271). Batch status aggregates call outcomes by querying CDRs on this key.
     * @param string|null $value Value to set for the batchRef property.
    */
    public function setBatchRef(?string $value): void {
        $this->batchRef = $value;
    }

    /**
     * Sets the billableSeconds property value. Billable duration in seconds; phase 1 mirrors talk time until rating lands
     * @param float|null $value Value to set for the billableSeconds property.
    */
    public function setBillableSeconds(?float $value): void {
        $this->billableSeconds = $value;
    }

    /**
     * Sets the billingMode property value. How the call was billed at pre-call approval (KAN-409): entitlement-`covered` (no debit) or `metered` (debited from prepaid credit at finalize).
     * @param CdrVoipMeta_billingMode|null $value Value to set for the billingMode property.
    */
    public function setBillingMode(?CdrVoipMeta_billingMode $value): void {
        $this->billingMode = $value;
    }

    /**
     * Sets the callbackRef property value. VoipQueueCallback id (ObjectId as string) this outbound call works, stamped by `POST /v1/calls/initiate` with `callbackId` (ADR 0382). CDR finalize records the call as an attempt on that callback.
     * @param string|null $value Value to set for the callbackRef property.
    */
    public function setCallbackRef(?string $value): void {
        $this->callbackRef = $value;
    }

    /**
     * Sets the callClass property value. Derived call class for rating and reporting
     * @param CdrVoipMeta_callClass|null $value Value to set for the callClass property.
    */
    public function setCallClass(?CdrVoipMeta_callClass $value): void {
        $this->callClass = $value;
    }

    /**
     * Sets the callerIdSelection property value. Why the number on `from.e164` was presented on an outbound call (#1737): which configuration won, which contract type produced it, and — for a pool — whether area-code matching fired.
     * @param CdrVoipCallerIdSelection|null $value Value to set for the callerIdSelection property.
    */
    public function setCallerIdSelection(?CdrVoipCallerIdSelection $value): void {
        $this->callerIdSelection = $value;
    }

    /**
     * Sets the callUuid property value. FreeSWITCH channel UUID (Caller-Unique-ID) for this call
     * @param string|null $value Value to set for the callUuid property.
    */
    public function setCallUuid(?string $value): void {
        $this->callUuid = $value;
    }

    /**
     * Sets the carrierProviderId property value. Provider catalog id (ObjectId as string) for the carrier trunk
     * @param string|null $value Value to set for the carrierProviderId property.
    */
    public function setCarrierProviderId(?string $value): void {
        $this->carrierProviderId = $value;
    }

    /**
     * Sets the carrierTrunkRef property value. Selected VoipCarrierTrunk id (ObjectId as string) for PSTN termination
     * @param string|null $value Value to set for the carrierTrunkRef property.
    */
    public function setCarrierTrunkRef(?string $value): void {
        $this->carrierTrunkRef = $value;
    }

    /**
     * Sets the clientRef property value. Opaque token the originating softphone minted for its own outbound INVITE (`X-Voip-Client-Ref`), stamped here at call setup. Lets that client resolve this row by exact match when the CDR id could not be echoed back to it over SIP. Not an authorization value.
     * @param string|null $value Value to set for the clientRef property.
    */
    public function setClientRef(?string $value): void {
        $this->clientRef = $value;
    }

    /**
     * Sets the cnam property value. Carrier CNAM lookup outcome (ADR 0273). The resolved name itself is on the PSTN party (`from.name` inbound, `to.name` outbound); this carries status, funding and provider.
     * @param CdrCnamMeta|null $value Value to set for the cnam property.
    */
    public function setCnam(?CdrCnamMeta $value): void {
        $this->cnam = $value;
    }

    /**
     * Sets the correlationRole property value. Which tenant-side record this row is for when one hosted on-net call has a caller outbound CDR and a destination inbound CDR.
     * @param CdrVoipMeta_correlationRole|null $value Value to set for the correlationRole property.
    */
    public function setCorrelationRole(?CdrVoipMeta_correlationRole $value): void {
        $this->correlationRole = $value;
    }

    /**
     * Sets the costSettled property value. Set once a metered call has been debited from the prepaid balance (KAN-409). Idempotency guard so a duplicate finalize never double-debits.
     * @param bool|null $value Value to set for the costSettled property.
    */
    public function setCostSettled(?bool $value): void {
        $this->costSettled = $value;
    }

    /**
     * Sets the csat property value. The caller's answer to the queue's keypad survey after the agent hung up, 1 to 5 (ADR 0676 decision 4). Absent when no survey was answered.
     * @param float|null $value Value to set for the csat property.
    */
    public function setCsat(?float $value): void {
        $this->csat = $value;
    }

    /**
     * Sets the destinationType property value. Resolved routing destination type (VoipDestination.type)
     * @param string|null $value Value to set for the destinationType property.
    */
    public function setDestinationType(?string $value): void {
        $this->destinationType = $value;
    }

    /**
     * Sets the destinationUserRef property value. Dialed User id (ObjectId as string) when the caller dialed a user directly rather than via an extension or a DID. Distinct from `userRef`, which is the user who PLACED the call — on a user-to-user call both are set and they are different people. Lets the initial-verb resolver re-derive `{ type: "user", ref }` at call start, so a direct dial rings and falls back to voicemail exactly like dialing that user's extension.
     * @param string|null $value Value to set for the destinationUserRef property.
    */
    public function setDestinationUserRef(?string $value): void {
        $this->destinationUserRef = $value;
    }

    /**
     * Sets the emergencyCall property value. Set when the dialed number was an emergency short code (911/933/112) routed through the normal domestic trunk (interim, pre-E911).
     * @param bool|null $value Value to set for the emergencyCall property.
    */
    public function setEmergencyCall(?bool $value): void {
        $this->emergencyCall = $value;
    }

    /**
     * Sets the endpointRef property value. VoipEndpoint id (ObjectId as string) for the originating or terminating device
     * @param string|null $value Value to set for the endpointRef property.
    */
    public function setEndpointRef(?string $value): void {
        $this->endpointRef = $value;
    }

    /**
     * Sets the extensionRef property value. VoipExtension id (ObjectId as string) matched by a dial-by-extension call (KAN-295); lets the initial-verb resolver re-derive the extension's destination at call start.
     * @param string|null $value Value to set for the extensionRef property.
    */
    public function setExtensionRef(?string $value): void {
        $this->extensionRef = $value;
    }

    /**
     * Sets the holdCount property value. How many times the call-center agent placed this call on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
     * @param float|null $value Value to set for the holdCount property.
    */
    public function setHoldCount(?float $value): void {
        $this->holdCount = $value;
    }

    /**
     * Sets the holdSec property value. Total seconds this call spent on hold, mirrored from the queue-call row at end-of-call finalize (KAN-462).
     * @param float|null $value Value to set for the holdSec property.
    */
    public function setHoldSec(?float $value): void {
        $this->holdSec = $value;
    }

    /**
     * Sets the linkedCdrRef property value. Counterpart CDR id for a dual-record hosted on-net call. The referenced row can belong to the other tenant; the id is correlation metadata, never authorization.
     * @param string|null $value Value to set for the linkedCdrRef property.
    */
    public function setLinkedCdrRef(?string $value): void {
        $this->linkedCdrRef = $value;
    }

    /**
     * Sets the linkedOrganizationRef property value. Organization that owns linkedCdrRef. Stored with the link so every cross-tenant correlation read can remain tenant-fenced.
     * @param ObjectId|null $value Value to set for the linkedOrganizationRef property.
    */
    public function setLinkedOrganizationRef(?ObjectId $value): void {
        $this->linkedOrganizationRef = $value;
    }

    /**
     * Sets the mediaServerIp property value. Media server / network source address of the call
     * @param string|null $value Value to set for the mediaServerIp property.
    */
    public function setMediaServerIp(?string $value): void {
        $this->mediaServerIp = $value;
    }

    /**
     * Sets the onNetForwardedToCdrRef property value. Downstream hop of a chained hosted on-net call: the CDR this on-net-destination row handed the call on to. Correlation metadata, never authorization; linkedCdrRef keeps the upstream link.
     * @param string|null $value Value to set for the onNetForwardedToCdrRef property.
    */
    public function setOnNetForwardedToCdrRef(?string $value): void {
        $this->onNetForwardedToCdrRef = $value;
    }

    /**
     * Sets the onNetForwardedToOrganizationRef property value. Organization that owns onNetForwardedToCdrRef, stored with it so the chain walk stays tenant-fenced.
     * @param ObjectId|null $value Value to set for the onNetForwardedToOrganizationRef property.
    */
    public function setOnNetForwardedToOrganizationRef(?ObjectId $value): void {
        $this->onNetForwardedToOrganizationRef = $value;
    }

    /**
     * Sets the originationRejected property value. Stable marker that provider callbacks must preserve this pre-bridge rejection as failed while adding teardown evidence.
     * @param bool|null $value Value to set for the originationRejected property.
    */
    public function setOriginationRejected(?bool $value): void {
        $this->originationRejected = $value;
    }

    /**
     * Sets the phoneNumberRef property value. Inbound PhoneNumber id (ObjectId as string) that received the call
     * @param string|null $value Value to set for the phoneNumberRef property.
    */
    public function setPhoneNumberRef(?string $value): void {
        $this->phoneNumberRef = $value;
    }

    /**
     * Sets the quality property value. RTP call quality for this leg, normalized from the FreeSWITCH `callStats` block on the mod_json_cdr payload (KAN-466).
     * @param CdrVoipQuality|null $value Value to set for the quality property.
    */
    public function setQuality(?CdrVoipQuality $value): void {
        $this->quality = $value;
    }

    /**
     * Sets the queueAgentUserRef property value. User id (ObjectId as string) of the call-center agent who served the queue call, set at end-of-call finalize once a serving agent is known.
     * @param string|null $value Value to set for the queueAgentUserRef property.
    */
    public function setQueueAgentUserRef(?string $value): void {
        $this->queueAgentUserRef = $value;
    }

    /**
     * Sets the queueRef property value. VoipQueue id (ObjectId as string) that served this call; set when the caller joined a call-center queue.
     * @param string|null $value Value to set for the queueRef property.
    */
    public function setQueueRef(?string $value): void {
        $this->queueRef = $value;
    }

    /**
     * Sets the recording property value. Call-recording metadata (path in storage, duration, start time) when the call was recorded via org auto-record or a per-call dial request.
     * @param CdrVoipRecording|null $value Value to set for the recording property.
    */
    public function setRecording(?CdrVoipRecording $value): void {
        $this->recording = $value;
    }

    /**
     * Sets the regionName property value. Resolved media-server region name used for trunk selection
     * @param string|null $value Value to set for the regionName property.
    */
    public function setRegionName(?string $value): void {
        $this->regionName = $value;
    }

    /**
     * Sets the routePath property value. Ordered destination hops actually taken (e.g. schedule → menu(2) → endpoint)
     * @param array<string>|null $value Value to set for the routePath property.
    */
    public function setRoutePath(?array $value): void {
        $this->routePath = $value;
    }

    /**
     * Sets the sipProfile property value. Sofia SIP profile the call arrived on
     * @param string|null $value Value to set for the sipProfile property.
    */
    public function setSipProfile(?string $value): void {
        $this->sipProfile = $value;
    }

    /**
     * Sets the sipTrunkRef property value. Customer SIP trunk id (ObjectId as string); writer lands in F5 — field may precede it
     * @param string|null $value Value to set for the sipTrunkRef property.
    */
    public function setSipTrunkRef(?string $value): void {
        $this->sipTrunkRef = $value;
    }

    /**
     * Sets the staffingAgreementRef property value. Staffing agreement id (ObjectId as string) the agent answered this queue call under (ADR 0373 decision 12). Set once, on the winning answered agent leg only, from the agreement active at answer; a later revocation does not rewrite it.
     * @param string|null $value Value to set for the staffingAgreementRef property.
    */
    public function setStaffingAgreementRef(?string $value): void {
        $this->staffingAgreementRef = $value;
    }

    /**
     * Sets the status property value. VoIP-specific call-setup status
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the transcriptRef property value. Post-call transcript id (ObjectId as string) for an AI agent call (KAN-272)
     * @param string|null $value Value to set for the transcriptRef property.
    */
    public function setTranscriptRef(?string $value): void {
        $this->transcriptRef = $value;
    }

    /**
     * Sets the transfer property value. Transfer record written when the caller was handed off: by an AI agent to a configured transfer destination (KAN-270), or by a call-center agent on their queue call (KAN-462).
     * @param CdrVoipTransfer|null $value Value to set for the transfer property.
    */
    public function setTransfer(?CdrVoipTransfer $value): void {
        $this->transfer = $value;
    }

    /**
     * Sets the userRef property value. Owning user id (ObjectId as string); resolved from endpoint.userRef on outbound
     * @param string|null $value Value to set for the userRef property.
    */
    public function setUserRef(?string $value): void {
        $this->userRef = $value;
    }

    /**
     * Sets the videoCall property value. Set when the caller declared video intent on their INVITE (`X-Video-Call: true` — the softphone "Video call" button). Routing re-emits the header on the callee legs so the answering softphone can announce a video call; it never changes how the call is routed.
     * @param bool|null $value Value to set for the videoCall property.
    */
    public function setVideoCall(?bool $value): void {
        $this->videoCall = $value;
    }

    /**
     * Sets the videoRecording property value. RoomComposite video recording pointer, independent of audio recording.
     * @param CdrVoipVideoRecording|null $value Value to set for the videoRecording property.
    */
    public function setVideoRecording(?CdrVoipVideoRecording $value): void {
        $this->videoRecording = $value;
    }

    /**
     * Sets the voicemailMessageRef property value. Voicemail message id (ObjectId as string) recorded on this call when destinationType is "voicemail"
     * @param string|null $value Value to set for the voicemailMessageRef property.
    */
    public function setVoicemailMessageRef(?string $value): void {
        $this->voicemailMessageRef = $value;
    }

}
