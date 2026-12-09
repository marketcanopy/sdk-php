<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class Cdr implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AgentRunProjection|null $agent The agent property
    */
    private ?AgentRunProjection $agent = null;
    
    /**
     * @var DateTime|null $answeredAt The answeredAt property
    */
    private ?DateTime $answeredAt = null;
    
    /**
     * @var CdrCarrierLeg|null $carrierLeg Carrier B-leg detail (SIP failure status, dialed URI, RTP stats).
    */
    private ?CdrCarrierLeg $carrierLeg = null;
    
    /**
     * @var Cdr_concurrencyExemptReason|null $concurrencyExemptReason Reason this CDR is exempt from concurrency checks (if any)
    */
    private ?Cdr_concurrencyExemptReason $concurrencyExemptReason = null;
    
    /**
     * @var CdrCopilot|null $copilot The copilot property
    */
    private ?CdrCopilot $copilot = null;
    
    /**
     * @var CdrCostMeta|null $cost The cost property
    */
    private ?CdrCostMeta $cost = null;
    
    /**
     * @var bool|null $countTowardConcurrency Whether this CDR counts toward the per-user concurrency limit (outbound A-leg voice sessions)
    */
    private ?bool $countTowardConcurrency = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var array<CdrCrmLogEntry>|null $crmLog The crmLog property
    */
    private ?array $crmLog = null;
    
    /**
     * @var bool|null $deleted Whether this record is deleted
    */
    private ?bool $deleted = null;
    
    /**
     * @var DateTime|null $deletedAt When this record was deleted
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $deletedBy User who deleted this record
    */
    private ?string $deletedBy = null;
    
    /**
     * @var string|null $dialerReservationId Dialer reservation ID (when created by dialer)
    */
    private ?string $dialerReservationId = null;
    
    /**
     * @var Cdr_direction|null $direction The direction property
    */
    private ?Cdr_direction $direction = null;
    
    /**
     * @var string|null $disconnectReason The disconnectReason property
    */
    private ?string $disconnectReason = null;
    
    /**
     * @var float|null $durationSeconds Total session duration in seconds
    */
    private ?float $durationSeconds = null;
    
    /**
     * @var DateTime|null $endedAt The endedAt property
    */
    private ?DateTime $endedAt = null;
    
    /**
     * @var Cdr_endedBy|null $endedBy How the call ended: the softphone cause and FreeSWITCH disposition. Null when neither is known.
    */
    private ?Cdr_endedBy $endedBy = null;
    
    /**
     * @var string|null $failureCode The failureCode property
    */
    private ?string $failureCode = null;
    
    /**
     * @var string|null $failureMessage The failureMessage property
    */
    private ?string $failureMessage = null;
    
    /**
     * @var CdrSessionParty|null $from The from property
    */
    private ?CdrSessionParty $from = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var CdrInitiationContext|null $initiationContext The initiationContext property
    */
    private ?CdrInitiationContext $initiationContext = null;
    
    /**
     * @var Cdr_instructions|null $instructions Provider/dialer instructions (stored as opaque JSON)
    */
    private ?Cdr_instructions $instructions = null;
    
    /**
     * @var Cdr_leg|null $leg Call leg identifier (A = session/originating leg, B = dialed/child leg)
    */
    private ?Cdr_leg $leg = null;
    
    /**
     * @var Cdr_legRole|null $legRole Role of a non-primary CDR leg. `carrier` marks an informational carrier B-leg (never rated/billed/webhooked, excluded from default list queries).
    */
    private ?Cdr_legRole $legRole = null;
    
    /**
     * @var CdrMediaCapabilities|null $media The media property
    */
    private ?CdrMediaCapabilities $media = null;
    
    /**
     * @var string|null $notes The notes property
    */
    private ?string $notes = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var ObjectId|null $parentCdrRef Parent CDR id for a linked child leg (e.g. a carrier B-leg linked to the A-leg it was dialed from). Indexed for read-via-parent.
    */
    private ?ObjectId $parentCdrRef = null;
    
    /**
     * @var array<CdrSessionParticipant>|null $participants The participants property
    */
    private ?array $participants = null;
    
    /**
     * @var string|null $provider Provider key (normalized)
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $providerRawStatus Provider raw status for debugging (un-normalized)
    */
    private ?string $providerRawStatus = null;
    
    /**
     * @var CdrProviderRefs|null $providerRefs The providerRefs property
    */
    private ?CdrProviderRefs $providerRefs = null;
    
    /**
     * @var string|null $providerSessionId Provider session identifier (e.g., CallSid)
    */
    private ?string $providerSessionId = null;
    
    /**
     * @var Cdr_queue|null $queue Call queue that served this call, when one did. Null otherwise.
    */
    private ?Cdr_queue $queue = null;
    
    /**
     * @var CdrRecordingMeta|null $recording The recording property
    */
    private ?CdrRecordingMeta $recording = null;
    
    /**
     * @var float|null $ringSeconds Ring duration in seconds (if applicable)
    */
    private ?float $ringSeconds = null;
    
    /**
     * @var ObjectId|null $rootCdrId Parent/session CDR id (set for B-legs)
    */
    private ?ObjectId $rootCdrId = null;
    
    /**
     * @var Cdr_routingSourceKind|null $routingSourceKind Immutable shared-routing source identity retained for crash recovery
    */
    private ?Cdr_routingSourceKind $routingSourceKind = null;
    
    /**
     * @var CdrScriptRef|null $scriptRef The scriptRef property
    */
    private ?CdrScriptRef $scriptRef = null;
    
    /**
     * @var CallScriptRun|null $scriptRun The scriptRun property
    */
    private ?CallScriptRun $scriptRun = null;
    
    /**
     * @var Cdr_sessionType|null $sessionType The sessionType property
    */
    private ?Cdr_sessionType $sessionType = null;
    
    /**
     * @var Cdr_staffingProvider|null $staffingProvider The staffing provider whose person answered this call, when one did. Null otherwise.
    */
    private ?Cdr_staffingProvider $staffingProvider = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var Cdr_status|null $status The status property
    */
    private ?Cdr_status $status = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var CdrSessionParty|null $to The to property
    */
    private ?CdrSessionParty $to = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var string|null $userId User/agent ID (if applicable)
    */
    private ?string $userId = null;
    
    /**
     * @var Cdr_voicemail|null $voicemail Voicemail recorded on this call, when one exists. Null otherwise.
    */
    private ?Cdr_voicemail $voicemail = null;
    
    /**
     * @var string|null $voicemailDropId Voicemail drop ID (when a voicemail drop was initiated)
    */
    private ?string $voicemailDropId = null;
    
    /**
     * @var CdrVoipMeta|null $voip The voip property
    */
    private ?CdrVoipMeta $voip = null;
    
    /**
     * Instantiates a new Cdr and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCountTowardConcurrency(true);
        $this->setDeleted(false);
        $this->setLeg(new Cdr_leg('A'));
        $this->setSessionType(new Cdr_sessionType('voice'));
        $this->setStatus(new Cdr_status('queued'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Cdr
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Cdr {
        return new Cdr();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agent property value. The agent property
     * @return AgentRunProjection|null
    */
    public function getAgent(): ?AgentRunProjection {
        return $this->agent;
    }

    /**
     * Gets the answeredAt property value. The answeredAt property
     * @return DateTime|null
    */
    public function getAnsweredAt(): ?DateTime {
        return $this->answeredAt;
    }

    /**
     * Gets the carrierLeg property value. Carrier B-leg detail (SIP failure status, dialed URI, RTP stats).
     * @return CdrCarrierLeg|null
    */
    public function getCarrierLeg(): ?CdrCarrierLeg {
        return $this->carrierLeg;
    }

    /**
     * Gets the concurrencyExemptReason property value. Reason this CDR is exempt from concurrency checks (if any)
     * @return Cdr_concurrencyExemptReason|null
    */
    public function getConcurrencyExemptReason(): ?Cdr_concurrencyExemptReason {
        return $this->concurrencyExemptReason;
    }

    /**
     * Gets the copilot property value. The copilot property
     * @return CdrCopilot|null
    */
    public function getCopilot(): ?CdrCopilot {
        return $this->copilot;
    }

    /**
     * Gets the cost property value. The cost property
     * @return CdrCostMeta|null
    */
    public function getCost(): ?CdrCostMeta {
        return $this->cost;
    }

    /**
     * Gets the countTowardConcurrency property value. Whether this CDR counts toward the per-user concurrency limit (outbound A-leg voice sessions)
     * @return bool|null
    */
    public function getCountTowardConcurrency(): ?bool {
        return $this->countTowardConcurrency;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the crmLog property value. The crmLog property
     * @return array<CdrCrmLogEntry>|null
    */
    public function getCrmLog(): ?array {
        return $this->crmLog;
    }

    /**
     * Gets the deleted property value. Whether this record is deleted
     * @return bool|null
    */
    public function getDeleted(): ?bool {
        return $this->deleted;
    }

    /**
     * Gets the deletedAt property value. When this record was deleted
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deletedBy property value. User who deleted this record
     * @return string|null
    */
    public function getDeletedBy(): ?string {
        return $this->deletedBy;
    }

    /**
     * Gets the dialerReservationId property value. Dialer reservation ID (when created by dialer)
     * @return string|null
    */
    public function getDialerReservationId(): ?string {
        return $this->dialerReservationId;
    }

    /**
     * Gets the direction property value. The direction property
     * @return Cdr_direction|null
    */
    public function getDirection(): ?Cdr_direction {
        return $this->direction;
    }

    /**
     * Gets the disconnectReason property value. The disconnectReason property
     * @return string|null
    */
    public function getDisconnectReason(): ?string {
        return $this->disconnectReason;
    }

    /**
     * Gets the durationSeconds property value. Total session duration in seconds
     * @return float|null
    */
    public function getDurationSeconds(): ?float {
        return $this->durationSeconds;
    }

    /**
     * Gets the endedAt property value. The endedAt property
     * @return DateTime|null
    */
    public function getEndedAt(): ?DateTime {
        return $this->endedAt;
    }

    /**
     * Gets the endedBy property value. How the call ended: the softphone cause and FreeSWITCH disposition. Null when neither is known.
     * @return Cdr_endedBy|null
    */
    public function getEndedBy(): ?Cdr_endedBy {
        return $this->endedBy;
    }

    /**
     * Gets the failureCode property value. The failureCode property
     * @return string|null
    */
    public function getFailureCode(): ?string {
        return $this->failureCode;
    }

    /**
     * Gets the failureMessage property value. The failureMessage property
     * @return string|null
    */
    public function getFailureMessage(): ?string {
        return $this->failureMessage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agent' => fn(ParseNode $n) => $o->setAgent($n->getObjectValue([AgentRunProjection::class, 'createFromDiscriminatorValue'])),
            'answeredAt' => fn(ParseNode $n) => $o->setAnsweredAt($n->getDateTimeValue()),
            'carrierLeg' => fn(ParseNode $n) => $o->setCarrierLeg($n->getObjectValue([CdrCarrierLeg::class, 'createFromDiscriminatorValue'])),
            'concurrencyExemptReason' => fn(ParseNode $n) => $o->setConcurrencyExemptReason($n->getEnumValue(Cdr_concurrencyExemptReason::class)),
            'copilot' => fn(ParseNode $n) => $o->setCopilot($n->getObjectValue([CdrCopilot::class, 'createFromDiscriminatorValue'])),
            'cost' => fn(ParseNode $n) => $o->setCost($n->getObjectValue([CdrCostMeta::class, 'createFromDiscriminatorValue'])),
            'countTowardConcurrency' => fn(ParseNode $n) => $o->setCountTowardConcurrency($n->getBooleanValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'crmLog' => fn(ParseNode $n) => $o->setCrmLog($n->getCollectionOfObjectValues([CdrCrmLogEntry::class, 'createFromDiscriminatorValue'])),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'dialerReservationId' => fn(ParseNode $n) => $o->setDialerReservationId($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(Cdr_direction::class)),
            'disconnectReason' => fn(ParseNode $n) => $o->setDisconnectReason($n->getStringValue()),
            'durationSeconds' => fn(ParseNode $n) => $o->setDurationSeconds($n->getFloatValue()),
            'endedAt' => fn(ParseNode $n) => $o->setEndedAt($n->getDateTimeValue()),
            'endedBy' => fn(ParseNode $n) => $o->setEndedBy($n->getObjectValue([Cdr_endedBy::class, 'createFromDiscriminatorValue'])),
            'failureCode' => fn(ParseNode $n) => $o->setFailureCode($n->getStringValue()),
            'failureMessage' => fn(ParseNode $n) => $o->setFailureMessage($n->getStringValue()),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getObjectValue([CdrSessionParty::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'initiationContext' => fn(ParseNode $n) => $o->setInitiationContext($n->getObjectValue([CdrInitiationContext::class, 'createFromDiscriminatorValue'])),
            'instructions' => fn(ParseNode $n) => $o->setInstructions($n->getObjectValue([Cdr_instructions::class, 'createFromDiscriminatorValue'])),
            'leg' => fn(ParseNode $n) => $o->setLeg($n->getEnumValue(Cdr_leg::class)),
            'legRole' => fn(ParseNode $n) => $o->setLegRole($n->getEnumValue(Cdr_legRole::class)),
            'media' => fn(ParseNode $n) => $o->setMedia($n->getObjectValue([CdrMediaCapabilities::class, 'createFromDiscriminatorValue'])),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentCdrRef' => fn(ParseNode $n) => $o->setParentCdrRef($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'participants' => fn(ParseNode $n) => $o->setParticipants($n->getCollectionOfObjectValues([CdrSessionParticipant::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'providerRawStatus' => fn(ParseNode $n) => $o->setProviderRawStatus($n->getStringValue()),
            'providerRefs' => fn(ParseNode $n) => $o->setProviderRefs($n->getObjectValue([CdrProviderRefs::class, 'createFromDiscriminatorValue'])),
            'providerSessionId' => fn(ParseNode $n) => $o->setProviderSessionId($n->getStringValue()),
            'queue' => fn(ParseNode $n) => $o->setQueue($n->getObjectValue([Cdr_queue::class, 'createFromDiscriminatorValue'])),
            'recording' => fn(ParseNode $n) => $o->setRecording($n->getObjectValue([CdrRecordingMeta::class, 'createFromDiscriminatorValue'])),
            'ringSeconds' => fn(ParseNode $n) => $o->setRingSeconds($n->getFloatValue()),
            'rootCdrId' => fn(ParseNode $n) => $o->setRootCdrId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'routingSourceKind' => fn(ParseNode $n) => $o->setRoutingSourceKind($n->getEnumValue(Cdr_routingSourceKind::class)),
            'scriptRef' => fn(ParseNode $n) => $o->setScriptRef($n->getObjectValue([CdrScriptRef::class, 'createFromDiscriminatorValue'])),
            'scriptRun' => fn(ParseNode $n) => $o->setScriptRun($n->getObjectValue([CallScriptRun::class, 'createFromDiscriminatorValue'])),
            'sessionType' => fn(ParseNode $n) => $o->setSessionType($n->getEnumValue(Cdr_sessionType::class)),
            'staffingProvider' => fn(ParseNode $n) => $o->setStaffingProvider($n->getObjectValue([Cdr_staffingProvider::class, 'createFromDiscriminatorValue'])),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Cdr_status::class)),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'to' => fn(ParseNode $n) => $o->setTo($n->getObjectValue([CdrSessionParty::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
            'voicemail' => fn(ParseNode $n) => $o->setVoicemail($n->getObjectValue([Cdr_voicemail::class, 'createFromDiscriminatorValue'])),
            'voicemailDropId' => fn(ParseNode $n) => $o->setVoicemailDropId($n->getStringValue()),
            'voip' => fn(ParseNode $n) => $o->setVoip($n->getObjectValue([CdrVoipMeta::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return CdrSessionParty|null
    */
    public function getFrom(): ?CdrSessionParty {
        return $this->from;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the initiationContext property value. The initiationContext property
     * @return CdrInitiationContext|null
    */
    public function getInitiationContext(): ?CdrInitiationContext {
        return $this->initiationContext;
    }

    /**
     * Gets the instructions property value. Provider/dialer instructions (stored as opaque JSON)
     * @return Cdr_instructions|null
    */
    public function getInstructions(): ?Cdr_instructions {
        return $this->instructions;
    }

    /**
     * Gets the leg property value. Call leg identifier (A = session/originating leg, B = dialed/child leg)
     * @return Cdr_leg|null
    */
    public function getLeg(): ?Cdr_leg {
        return $this->leg;
    }

    /**
     * Gets the legRole property value. Role of a non-primary CDR leg. `carrier` marks an informational carrier B-leg (never rated/billed/webhooked, excluded from default list queries).
     * @return Cdr_legRole|null
    */
    public function getLegRole(): ?Cdr_legRole {
        return $this->legRole;
    }

    /**
     * Gets the media property value. The media property
     * @return CdrMediaCapabilities|null
    */
    public function getMedia(): ?CdrMediaCapabilities {
        return $this->media;
    }

    /**
     * Gets the notes property value. The notes property
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentCdrRef property value. Parent CDR id for a linked child leg (e.g. a carrier B-leg linked to the A-leg it was dialed from). Indexed for read-via-parent.
     * @return ObjectId|null
    */
    public function getParentCdrRef(): ?ObjectId {
        return $this->parentCdrRef;
    }

    /**
     * Gets the participants property value. The participants property
     * @return array<CdrSessionParticipant>|null
    */
    public function getParticipants(): ?array {
        return $this->participants;
    }

    /**
     * Gets the provider property value. Provider key (normalized)
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the providerRawStatus property value. Provider raw status for debugging (un-normalized)
     * @return string|null
    */
    public function getProviderRawStatus(): ?string {
        return $this->providerRawStatus;
    }

    /**
     * Gets the providerRefs property value. The providerRefs property
     * @return CdrProviderRefs|null
    */
    public function getProviderRefs(): ?CdrProviderRefs {
        return $this->providerRefs;
    }

    /**
     * Gets the providerSessionId property value. Provider session identifier (e.g., CallSid)
     * @return string|null
    */
    public function getProviderSessionId(): ?string {
        return $this->providerSessionId;
    }

    /**
     * Gets the queue property value. Call queue that served this call, when one did. Null otherwise.
     * @return Cdr_queue|null
    */
    public function getQueue(): ?Cdr_queue {
        return $this->queue;
    }

    /**
     * Gets the recording property value. The recording property
     * @return CdrRecordingMeta|null
    */
    public function getRecording(): ?CdrRecordingMeta {
        return $this->recording;
    }

    /**
     * Gets the ringSeconds property value. Ring duration in seconds (if applicable)
     * @return float|null
    */
    public function getRingSeconds(): ?float {
        return $this->ringSeconds;
    }

    /**
     * Gets the rootCdrId property value. Parent/session CDR id (set for B-legs)
     * @return ObjectId|null
    */
    public function getRootCdrId(): ?ObjectId {
        return $this->rootCdrId;
    }

    /**
     * Gets the routingSourceKind property value. Immutable shared-routing source identity retained for crash recovery
     * @return Cdr_routingSourceKind|null
    */
    public function getRoutingSourceKind(): ?Cdr_routingSourceKind {
        return $this->routingSourceKind;
    }

    /**
     * Gets the scriptRef property value. The scriptRef property
     * @return CdrScriptRef|null
    */
    public function getScriptRef(): ?CdrScriptRef {
        return $this->scriptRef;
    }

    /**
     * Gets the scriptRun property value. The scriptRun property
     * @return CallScriptRun|null
    */
    public function getScriptRun(): ?CallScriptRun {
        return $this->scriptRun;
    }

    /**
     * Gets the sessionType property value. The sessionType property
     * @return Cdr_sessionType|null
    */
    public function getSessionType(): ?Cdr_sessionType {
        return $this->sessionType;
    }

    /**
     * Gets the staffingProvider property value. The staffing provider whose person answered this call, when one did. Null otherwise.
     * @return Cdr_staffingProvider|null
    */
    public function getStaffingProvider(): ?Cdr_staffingProvider {
        return $this->staffingProvider;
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
     * @return Cdr_status|null
    */
    public function getStatus(): ?Cdr_status {
        return $this->status;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the to property value. The to property
     * @return CdrSessionParty|null
    */
    public function getTo(): ?CdrSessionParty {
        return $this->to;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Gets the userId property value. User/agent ID (if applicable)
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Gets the voicemail property value. Voicemail recorded on this call, when one exists. Null otherwise.
     * @return Cdr_voicemail|null
    */
    public function getVoicemail(): ?Cdr_voicemail {
        return $this->voicemail;
    }

    /**
     * Gets the voicemailDropId property value. Voicemail drop ID (when a voicemail drop was initiated)
     * @return string|null
    */
    public function getVoicemailDropId(): ?string {
        return $this->voicemailDropId;
    }

    /**
     * Gets the voip property value. The voip property
     * @return CdrVoipMeta|null
    */
    public function getVoip(): ?CdrVoipMeta {
        return $this->voip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('agent', $this->getAgent());
        $writer->writeDateTimeValue('answeredAt', $this->getAnsweredAt());
        $writer->writeObjectValue('carrierLeg', $this->getCarrierLeg());
        $writer->writeEnumValue('concurrencyExemptReason', $this->getConcurrencyExemptReason());
        $writer->writeObjectValue('copilot', $this->getCopilot());
        $writer->writeObjectValue('cost', $this->getCost());
        $writer->writeBooleanValue('countTowardConcurrency', $this->getCountTowardConcurrency());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeCollectionOfObjectValues('crmLog', $this->getCrmLog());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('dialerReservationId', $this->getDialerReservationId());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('disconnectReason', $this->getDisconnectReason());
        $writer->writeFloatValue('durationSeconds', $this->getDurationSeconds());
        $writer->writeDateTimeValue('endedAt', $this->getEndedAt());
        $writer->writeObjectValue('endedBy', $this->getEndedBy());
        $writer->writeStringValue('failureCode', $this->getFailureCode());
        $writer->writeStringValue('failureMessage', $this->getFailureMessage());
        $writer->writeObjectValue('from', $this->getFrom());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('initiationContext', $this->getInitiationContext());
        $writer->writeObjectValue('instructions', $this->getInstructions());
        $writer->writeEnumValue('leg', $this->getLeg());
        $writer->writeEnumValue('legRole', $this->getLegRole());
        $writer->writeObjectValue('media', $this->getMedia());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('parentCdrRef', $this->getParentCdrRef());
        $writer->writeCollectionOfObjectValues('participants', $this->getParticipants());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('providerRawStatus', $this->getProviderRawStatus());
        $writer->writeObjectValue('providerRefs', $this->getProviderRefs());
        $writer->writeStringValue('providerSessionId', $this->getProviderSessionId());
        $writer->writeObjectValue('queue', $this->getQueue());
        $writer->writeObjectValue('recording', $this->getRecording());
        $writer->writeFloatValue('ringSeconds', $this->getRingSeconds());
        $writer->writeObjectValue('rootCdrId', $this->getRootCdrId());
        $writer->writeEnumValue('routingSourceKind', $this->getRoutingSourceKind());
        $writer->writeObjectValue('scriptRef', $this->getScriptRef());
        $writer->writeObjectValue('scriptRun', $this->getScriptRun());
        $writer->writeEnumValue('sessionType', $this->getSessionType());
        $writer->writeObjectValue('staffingProvider', $this->getStaffingProvider());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeObjectValue('to', $this->getTo());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeObjectValue('voicemail', $this->getVoicemail());
        $writer->writeStringValue('voicemailDropId', $this->getVoicemailDropId());
        $writer->writeObjectValue('voip', $this->getVoip());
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
     * Sets the agent property value. The agent property
     * @param AgentRunProjection|null $value Value to set for the agent property.
    */
    public function setAgent(?AgentRunProjection $value): void {
        $this->agent = $value;
    }

    /**
     * Sets the answeredAt property value. The answeredAt property
     * @param DateTime|null $value Value to set for the answeredAt property.
    */
    public function setAnsweredAt(?DateTime $value): void {
        $this->answeredAt = $value;
    }

    /**
     * Sets the carrierLeg property value. Carrier B-leg detail (SIP failure status, dialed URI, RTP stats).
     * @param CdrCarrierLeg|null $value Value to set for the carrierLeg property.
    */
    public function setCarrierLeg(?CdrCarrierLeg $value): void {
        $this->carrierLeg = $value;
    }

    /**
     * Sets the concurrencyExemptReason property value. Reason this CDR is exempt from concurrency checks (if any)
     * @param Cdr_concurrencyExemptReason|null $value Value to set for the concurrencyExemptReason property.
    */
    public function setConcurrencyExemptReason(?Cdr_concurrencyExemptReason $value): void {
        $this->concurrencyExemptReason = $value;
    }

    /**
     * Sets the copilot property value. The copilot property
     * @param CdrCopilot|null $value Value to set for the copilot property.
    */
    public function setCopilot(?CdrCopilot $value): void {
        $this->copilot = $value;
    }

    /**
     * Sets the cost property value. The cost property
     * @param CdrCostMeta|null $value Value to set for the cost property.
    */
    public function setCost(?CdrCostMeta $value): void {
        $this->cost = $value;
    }

    /**
     * Sets the countTowardConcurrency property value. Whether this CDR counts toward the per-user concurrency limit (outbound A-leg voice sessions)
     * @param bool|null $value Value to set for the countTowardConcurrency property.
    */
    public function setCountTowardConcurrency(?bool $value): void {
        $this->countTowardConcurrency = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the crmLog property value. The crmLog property
     * @param array<CdrCrmLogEntry>|null $value Value to set for the crmLog property.
    */
    public function setCrmLog(?array $value): void {
        $this->crmLog = $value;
    }

    /**
     * Sets the deleted property value. Whether this record is deleted
     * @param bool|null $value Value to set for the deleted property.
    */
    public function setDeleted(?bool $value): void {
        $this->deleted = $value;
    }

    /**
     * Sets the deletedAt property value. When this record was deleted
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deletedBy property value. User who deleted this record
     * @param string|null $value Value to set for the deletedBy property.
    */
    public function setDeletedBy(?string $value): void {
        $this->deletedBy = $value;
    }

    /**
     * Sets the dialerReservationId property value. Dialer reservation ID (when created by dialer)
     * @param string|null $value Value to set for the dialerReservationId property.
    */
    public function setDialerReservationId(?string $value): void {
        $this->dialerReservationId = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param Cdr_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?Cdr_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the disconnectReason property value. The disconnectReason property
     * @param string|null $value Value to set for the disconnectReason property.
    */
    public function setDisconnectReason(?string $value): void {
        $this->disconnectReason = $value;
    }

    /**
     * Sets the durationSeconds property value. Total session duration in seconds
     * @param float|null $value Value to set for the durationSeconds property.
    */
    public function setDurationSeconds(?float $value): void {
        $this->durationSeconds = $value;
    }

    /**
     * Sets the endedAt property value. The endedAt property
     * @param DateTime|null $value Value to set for the endedAt property.
    */
    public function setEndedAt(?DateTime $value): void {
        $this->endedAt = $value;
    }

    /**
     * Sets the endedBy property value. How the call ended: the softphone cause and FreeSWITCH disposition. Null when neither is known.
     * @param Cdr_endedBy|null $value Value to set for the endedBy property.
    */
    public function setEndedBy(?Cdr_endedBy $value): void {
        $this->endedBy = $value;
    }

    /**
     * Sets the failureCode property value. The failureCode property
     * @param string|null $value Value to set for the failureCode property.
    */
    public function setFailureCode(?string $value): void {
        $this->failureCode = $value;
    }

    /**
     * Sets the failureMessage property value. The failureMessage property
     * @param string|null $value Value to set for the failureMessage property.
    */
    public function setFailureMessage(?string $value): void {
        $this->failureMessage = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param CdrSessionParty|null $value Value to set for the from property.
    */
    public function setFrom(?CdrSessionParty $value): void {
        $this->from = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the initiationContext property value. The initiationContext property
     * @param CdrInitiationContext|null $value Value to set for the initiationContext property.
    */
    public function setInitiationContext(?CdrInitiationContext $value): void {
        $this->initiationContext = $value;
    }

    /**
     * Sets the instructions property value. Provider/dialer instructions (stored as opaque JSON)
     * @param Cdr_instructions|null $value Value to set for the instructions property.
    */
    public function setInstructions(?Cdr_instructions $value): void {
        $this->instructions = $value;
    }

    /**
     * Sets the leg property value. Call leg identifier (A = session/originating leg, B = dialed/child leg)
     * @param Cdr_leg|null $value Value to set for the leg property.
    */
    public function setLeg(?Cdr_leg $value): void {
        $this->leg = $value;
    }

    /**
     * Sets the legRole property value. Role of a non-primary CDR leg. `carrier` marks an informational carrier B-leg (never rated/billed/webhooked, excluded from default list queries).
     * @param Cdr_legRole|null $value Value to set for the legRole property.
    */
    public function setLegRole(?Cdr_legRole $value): void {
        $this->legRole = $value;
    }

    /**
     * Sets the media property value. The media property
     * @param CdrMediaCapabilities|null $value Value to set for the media property.
    */
    public function setMedia(?CdrMediaCapabilities $value): void {
        $this->media = $value;
    }

    /**
     * Sets the notes property value. The notes property
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentCdrRef property value. Parent CDR id for a linked child leg (e.g. a carrier B-leg linked to the A-leg it was dialed from). Indexed for read-via-parent.
     * @param ObjectId|null $value Value to set for the parentCdrRef property.
    */
    public function setParentCdrRef(?ObjectId $value): void {
        $this->parentCdrRef = $value;
    }

    /**
     * Sets the participants property value. The participants property
     * @param array<CdrSessionParticipant>|null $value Value to set for the participants property.
    */
    public function setParticipants(?array $value): void {
        $this->participants = $value;
    }

    /**
     * Sets the provider property value. Provider key (normalized)
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the providerRawStatus property value. Provider raw status for debugging (un-normalized)
     * @param string|null $value Value to set for the providerRawStatus property.
    */
    public function setProviderRawStatus(?string $value): void {
        $this->providerRawStatus = $value;
    }

    /**
     * Sets the providerRefs property value. The providerRefs property
     * @param CdrProviderRefs|null $value Value to set for the providerRefs property.
    */
    public function setProviderRefs(?CdrProviderRefs $value): void {
        $this->providerRefs = $value;
    }

    /**
     * Sets the providerSessionId property value. Provider session identifier (e.g., CallSid)
     * @param string|null $value Value to set for the providerSessionId property.
    */
    public function setProviderSessionId(?string $value): void {
        $this->providerSessionId = $value;
    }

    /**
     * Sets the queue property value. Call queue that served this call, when one did. Null otherwise.
     * @param Cdr_queue|null $value Value to set for the queue property.
    */
    public function setQueue(?Cdr_queue $value): void {
        $this->queue = $value;
    }

    /**
     * Sets the recording property value. The recording property
     * @param CdrRecordingMeta|null $value Value to set for the recording property.
    */
    public function setRecording(?CdrRecordingMeta $value): void {
        $this->recording = $value;
    }

    /**
     * Sets the ringSeconds property value. Ring duration in seconds (if applicable)
     * @param float|null $value Value to set for the ringSeconds property.
    */
    public function setRingSeconds(?float $value): void {
        $this->ringSeconds = $value;
    }

    /**
     * Sets the rootCdrId property value. Parent/session CDR id (set for B-legs)
     * @param ObjectId|null $value Value to set for the rootCdrId property.
    */
    public function setRootCdrId(?ObjectId $value): void {
        $this->rootCdrId = $value;
    }

    /**
     * Sets the routingSourceKind property value. Immutable shared-routing source identity retained for crash recovery
     * @param Cdr_routingSourceKind|null $value Value to set for the routingSourceKind property.
    */
    public function setRoutingSourceKind(?Cdr_routingSourceKind $value): void {
        $this->routingSourceKind = $value;
    }

    /**
     * Sets the scriptRef property value. The scriptRef property
     * @param CdrScriptRef|null $value Value to set for the scriptRef property.
    */
    public function setScriptRef(?CdrScriptRef $value): void {
        $this->scriptRef = $value;
    }

    /**
     * Sets the scriptRun property value. The scriptRun property
     * @param CallScriptRun|null $value Value to set for the scriptRun property.
    */
    public function setScriptRun(?CallScriptRun $value): void {
        $this->scriptRun = $value;
    }

    /**
     * Sets the sessionType property value. The sessionType property
     * @param Cdr_sessionType|null $value Value to set for the sessionType property.
    */
    public function setSessionType(?Cdr_sessionType $value): void {
        $this->sessionType = $value;
    }

    /**
     * Sets the staffingProvider property value. The staffing provider whose person answered this call, when one did. Null otherwise.
     * @param Cdr_staffingProvider|null $value Value to set for the staffingProvider property.
    */
    public function setStaffingProvider(?Cdr_staffingProvider $value): void {
        $this->staffingProvider = $value;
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
     * @param Cdr_status|null $value Value to set for the status property.
    */
    public function setStatus(?Cdr_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param CdrSessionParty|null $value Value to set for the to property.
    */
    public function setTo(?CdrSessionParty $value): void {
        $this->to = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

    /**
     * Sets the userId property value. User/agent ID (if applicable)
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Sets the voicemail property value. Voicemail recorded on this call, when one exists. Null otherwise.
     * @param Cdr_voicemail|null $value Value to set for the voicemail property.
    */
    public function setVoicemail(?Cdr_voicemail $value): void {
        $this->voicemail = $value;
    }

    /**
     * Sets the voicemailDropId property value. Voicemail drop ID (when a voicemail drop was initiated)
     * @param string|null $value Value to set for the voicemailDropId property.
    */
    public function setVoicemailDropId(?string $value): void {
        $this->voicemailDropId = $value;
    }

    /**
     * Sets the voip property value. The voip property
     * @param CdrVoipMeta|null $value Value to set for the voip property.
    */
    public function setVoip(?CdrVoipMeta $value): void {
        $this->voip = $value;
    }

}
