<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunTriggerDataDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $eventTimestamp For event triggers: when the event occurred (ISO 8601)
    */
    private ?string $eventTimestamp = null;
    
    /**
     * @var bool|null $isTestRun For manual triggers: whether this was a test run
    */
    private ?bool $isTestRun = null;
    
    /**
     * @var string|null $method For event triggers: method (create/update/delete)
    */
    private ?string $method = null;
    
    /**
     * @var string|null $reason For manual triggers: optional reason for this run
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $retryOfRunId For retried runs: id of the original run this one was retried from
    */
    private ?string $retryOfRunId = null;
    
    /**
     * @var string|null $scheduleKey For schedule triggers (future)
    */
    private ?string $scheduleKey = null;
    
    /**
     * @var NexusServices|null $service For event triggers: service that emitted the event
    */
    private ?NexusServices $service = null;
    
    /**
     * @var string|null $triggeredAt For manual triggers: when the run was requested (ISO 8601)
    */
    private ?string $triggeredAt = null;
    
    /**
     * @var string|null $triggeredBy For event/manual triggers: user who triggered the run
    */
    private ?string $triggeredBy = null;
    
    /**
     * @var WorkflowRunTriggerEventPayloadDto|null $triggerEvent For event triggers: full inbound trigger payload for debugging/pinning
    */
    private ?WorkflowRunTriggerEventPayloadDto $triggerEvent = null;
    
    /**
     * Instantiates a new WorkflowRunTriggerDataDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunTriggerDataDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunTriggerDataDto {
        return new WorkflowRunTriggerDataDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the eventTimestamp property value. For event triggers: when the event occurred (ISO 8601)
     * @return string|null
    */
    public function getEventTimestamp(): ?string {
        return $this->eventTimestamp;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'eventTimestamp' => fn(ParseNode $n) => $o->setEventTimestamp($n->getStringValue()),
            'isTestRun' => fn(ParseNode $n) => $o->setIsTestRun($n->getBooleanValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'retryOfRunId' => fn(ParseNode $n) => $o->setRetryOfRunId($n->getStringValue()),
            'scheduleKey' => fn(ParseNode $n) => $o->setScheduleKey($n->getStringValue()),
            'service' => fn(ParseNode $n) => $o->setService($n->getEnumValue(NexusServices::class)),
            'triggeredAt' => fn(ParseNode $n) => $o->setTriggeredAt($n->getStringValue()),
            'triggeredBy' => fn(ParseNode $n) => $o->setTriggeredBy($n->getStringValue()),
            'triggerEvent' => fn(ParseNode $n) => $o->setTriggerEvent($n->getObjectValue([WorkflowRunTriggerEventPayloadDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the isTestRun property value. For manual triggers: whether this was a test run
     * @return bool|null
    */
    public function getIsTestRun(): ?bool {
        return $this->isTestRun;
    }

    /**
     * Gets the method property value. For event triggers: method (create/update/delete)
     * @return string|null
    */
    public function getMethod(): ?string {
        return $this->method;
    }

    /**
     * Gets the reason property value. For manual triggers: optional reason for this run
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the retryOfRunId property value. For retried runs: id of the original run this one was retried from
     * @return string|null
    */
    public function getRetryOfRunId(): ?string {
        return $this->retryOfRunId;
    }

    /**
     * Gets the scheduleKey property value. For schedule triggers (future)
     * @return string|null
    */
    public function getScheduleKey(): ?string {
        return $this->scheduleKey;
    }

    /**
     * Gets the service property value. For event triggers: service that emitted the event
     * @return NexusServices|null
    */
    public function getService(): ?NexusServices {
        return $this->service;
    }

    /**
     * Gets the triggeredAt property value. For manual triggers: when the run was requested (ISO 8601)
     * @return string|null
    */
    public function getTriggeredAt(): ?string {
        return $this->triggeredAt;
    }

    /**
     * Gets the triggeredBy property value. For event/manual triggers: user who triggered the run
     * @return string|null
    */
    public function getTriggeredBy(): ?string {
        return $this->triggeredBy;
    }

    /**
     * Gets the triggerEvent property value. For event triggers: full inbound trigger payload for debugging/pinning
     * @return WorkflowRunTriggerEventPayloadDto|null
    */
    public function getTriggerEvent(): ?WorkflowRunTriggerEventPayloadDto {
        return $this->triggerEvent;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('eventTimestamp', $this->getEventTimestamp());
        $writer->writeBooleanValue('isTestRun', $this->getIsTestRun());
        $writer->writeStringValue('method', $this->getMethod());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('retryOfRunId', $this->getRetryOfRunId());
        $writer->writeStringValue('scheduleKey', $this->getScheduleKey());
        $writer->writeEnumValue('service', $this->getService());
        $writer->writeStringValue('triggeredAt', $this->getTriggeredAt());
        $writer->writeStringValue('triggeredBy', $this->getTriggeredBy());
        $writer->writeObjectValue('triggerEvent', $this->getTriggerEvent());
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
     * Sets the eventTimestamp property value. For event triggers: when the event occurred (ISO 8601)
     * @param string|null $value Value to set for the eventTimestamp property.
    */
    public function setEventTimestamp(?string $value): void {
        $this->eventTimestamp = $value;
    }

    /**
     * Sets the isTestRun property value. For manual triggers: whether this was a test run
     * @param bool|null $value Value to set for the isTestRun property.
    */
    public function setIsTestRun(?bool $value): void {
        $this->isTestRun = $value;
    }

    /**
     * Sets the method property value. For event triggers: method (create/update/delete)
     * @param string|null $value Value to set for the method property.
    */
    public function setMethod(?string $value): void {
        $this->method = $value;
    }

    /**
     * Sets the reason property value. For manual triggers: optional reason for this run
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the retryOfRunId property value. For retried runs: id of the original run this one was retried from
     * @param string|null $value Value to set for the retryOfRunId property.
    */
    public function setRetryOfRunId(?string $value): void {
        $this->retryOfRunId = $value;
    }

    /**
     * Sets the scheduleKey property value. For schedule triggers (future)
     * @param string|null $value Value to set for the scheduleKey property.
    */
    public function setScheduleKey(?string $value): void {
        $this->scheduleKey = $value;
    }

    /**
     * Sets the service property value. For event triggers: service that emitted the event
     * @param NexusServices|null $value Value to set for the service property.
    */
    public function setService(?NexusServices $value): void {
        $this->service = $value;
    }

    /**
     * Sets the triggeredAt property value. For manual triggers: when the run was requested (ISO 8601)
     * @param string|null $value Value to set for the triggeredAt property.
    */
    public function setTriggeredAt(?string $value): void {
        $this->triggeredAt = $value;
    }

    /**
     * Sets the triggeredBy property value. For event/manual triggers: user who triggered the run
     * @param string|null $value Value to set for the triggeredBy property.
    */
    public function setTriggeredBy(?string $value): void {
        $this->triggeredBy = $value;
    }

    /**
     * Sets the triggerEvent property value. For event triggers: full inbound trigger payload for debugging/pinning
     * @param WorkflowRunTriggerEventPayloadDto|null $value Value to set for the triggerEvent property.
    */
    public function setTriggerEvent(?WorkflowRunTriggerEventPayloadDto $value): void {
        $this->triggerEvent = $value;
    }

}
