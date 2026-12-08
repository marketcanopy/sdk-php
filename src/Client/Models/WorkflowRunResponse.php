<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $canCancel True while the run is pending/running and can be canceled
    */
    private ?bool $canCancel = null;
    
    /**
     * @var bool|null $canRetry True when the run is terminal and can be retried
    */
    private ?bool $canRetry = null;
    
    /**
     * @var string|null $completedAt The completedAt property
    */
    private ?string $completedAt = null;
    
    /**
     * @var string|null $contextEntityId The contextEntityId property
    */
    private ?string $contextEntityId = null;
    
    /**
     * @var NexusServices|null $contextEntityType The contextEntityType property
    */
    private ?NexusServices $contextEntityType = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var float|null $durationMs Run duration in milliseconds (absent while pending/running)
    */
    private ?float $durationMs = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var string|null $errorNodeId The errorNodeId property
    */
    private ?string $errorNodeId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $startedAt The startedAt property
    */
    private ?string $startedAt = null;
    
    /**
     * @var WorkflowRunResponse_status|null $status The status property
    */
    private ?WorkflowRunResponse_status $status = null;
    
    /**
     * @var array<WorkflowRunStep>|null $steps The steps property
    */
    private ?array $steps = null;
    
    /**
     * @var WorkflowRunTriggerDataDto|null $triggerData The triggerData property
    */
    private ?WorkflowRunTriggerDataDto $triggerData = null;
    
    /**
     * @var WorkflowRunResponse_triggerType|null $triggerType The triggerType property
    */
    private ?WorkflowRunResponse_triggerType $triggerType = null;
    
    /**
     * @var string|null $workflowId Workflow ID
    */
    private ?string $workflowId = null;
    
    /**
     * @var string|null $workflowName The workflowName property
    */
    private ?string $workflowName = null;
    
    /**
     * @var float|null $workflowVersion The workflowVersion property
    */
    private ?float $workflowVersion = null;
    
    /**
     * Instantiates a new WorkflowRunResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunResponse {
        return new WorkflowRunResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canCancel property value. True while the run is pending/running and can be canceled
     * @return bool|null
    */
    public function getCanCancel(): ?bool {
        return $this->canCancel;
    }

    /**
     * Gets the canRetry property value. True when the run is terminal and can be retried
     * @return bool|null
    */
    public function getCanRetry(): ?bool {
        return $this->canRetry;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return string|null
    */
    public function getCompletedAt(): ?string {
        return $this->completedAt;
    }

    /**
     * Gets the contextEntityId property value. The contextEntityId property
     * @return string|null
    */
    public function getContextEntityId(): ?string {
        return $this->contextEntityId;
    }

    /**
     * Gets the contextEntityType property value. The contextEntityType property
     * @return NexusServices|null
    */
    public function getContextEntityType(): ?NexusServices {
        return $this->contextEntityType;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the durationMs property value. Run duration in milliseconds (absent while pending/running)
     * @return float|null
    */
    public function getDurationMs(): ?float {
        return $this->durationMs;
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the errorNodeId property value. The errorNodeId property
     * @return string|null
    */
    public function getErrorNodeId(): ?string {
        return $this->errorNodeId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'canCancel' => fn(ParseNode $n) => $o->setCanCancel($n->getBooleanValue()),
            'canRetry' => fn(ParseNode $n) => $o->setCanRetry($n->getBooleanValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getStringValue()),
            'contextEntityId' => fn(ParseNode $n) => $o->setContextEntityId($n->getStringValue()),
            'contextEntityType' => fn(ParseNode $n) => $o->setContextEntityType($n->getEnumValue(NexusServices::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'durationMs' => fn(ParseNode $n) => $o->setDurationMs($n->getFloatValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'errorNodeId' => fn(ParseNode $n) => $o->setErrorNodeId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WorkflowRunResponse_status::class)),
            'steps' => fn(ParseNode $n) => $o->setSteps($n->getCollectionOfObjectValues([WorkflowRunStep::class, 'createFromDiscriminatorValue'])),
            'triggerData' => fn(ParseNode $n) => $o->setTriggerData($n->getObjectValue([WorkflowRunTriggerDataDto::class, 'createFromDiscriminatorValue'])),
            'triggerType' => fn(ParseNode $n) => $o->setTriggerType($n->getEnumValue(WorkflowRunResponse_triggerType::class)),
            'workflowId' => fn(ParseNode $n) => $o->setWorkflowId($n->getStringValue()),
            'workflowName' => fn(ParseNode $n) => $o->setWorkflowName($n->getStringValue()),
            'workflowVersion' => fn(ParseNode $n) => $o->setWorkflowVersion($n->getFloatValue()),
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
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return string|null
    */
    public function getStartedAt(): ?string {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return WorkflowRunResponse_status|null
    */
    public function getStatus(): ?WorkflowRunResponse_status {
        return $this->status;
    }

    /**
     * Gets the steps property value. The steps property
     * @return array<WorkflowRunStep>|null
    */
    public function getSteps(): ?array {
        return $this->steps;
    }

    /**
     * Gets the triggerData property value. The triggerData property
     * @return WorkflowRunTriggerDataDto|null
    */
    public function getTriggerData(): ?WorkflowRunTriggerDataDto {
        return $this->triggerData;
    }

    /**
     * Gets the triggerType property value. The triggerType property
     * @return WorkflowRunResponse_triggerType|null
    */
    public function getTriggerType(): ?WorkflowRunResponse_triggerType {
        return $this->triggerType;
    }

    /**
     * Gets the workflowId property value. Workflow ID
     * @return string|null
    */
    public function getWorkflowId(): ?string {
        return $this->workflowId;
    }

    /**
     * Gets the workflowName property value. The workflowName property
     * @return string|null
    */
    public function getWorkflowName(): ?string {
        return $this->workflowName;
    }

    /**
     * Gets the workflowVersion property value. The workflowVersion property
     * @return float|null
    */
    public function getWorkflowVersion(): ?float {
        return $this->workflowVersion;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('canCancel', $this->getCanCancel());
        $writer->writeBooleanValue('canRetry', $this->getCanRetry());
        $writer->writeStringValue('completedAt', $this->getCompletedAt());
        $writer->writeStringValue('contextEntityId', $this->getContextEntityId());
        $writer->writeEnumValue('contextEntityType', $this->getContextEntityType());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('durationMs', $this->getDurationMs());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('errorNodeId', $this->getErrorNodeId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfObjectValues('steps', $this->getSteps());
        $writer->writeObjectValue('triggerData', $this->getTriggerData());
        $writer->writeEnumValue('triggerType', $this->getTriggerType());
        $writer->writeStringValue('workflowId', $this->getWorkflowId());
        $writer->writeStringValue('workflowName', $this->getWorkflowName());
        $writer->writeFloatValue('workflowVersion', $this->getWorkflowVersion());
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
     * Sets the canCancel property value. True while the run is pending/running and can be canceled
     * @param bool|null $value Value to set for the canCancel property.
    */
    public function setCanCancel(?bool $value): void {
        $this->canCancel = $value;
    }

    /**
     * Sets the canRetry property value. True when the run is terminal and can be retried
     * @param bool|null $value Value to set for the canRetry property.
    */
    public function setCanRetry(?bool $value): void {
        $this->canRetry = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param string|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?string $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the contextEntityId property value. The contextEntityId property
     * @param string|null $value Value to set for the contextEntityId property.
    */
    public function setContextEntityId(?string $value): void {
        $this->contextEntityId = $value;
    }

    /**
     * Sets the contextEntityType property value. The contextEntityType property
     * @param NexusServices|null $value Value to set for the contextEntityType property.
    */
    public function setContextEntityType(?NexusServices $value): void {
        $this->contextEntityType = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the durationMs property value. Run duration in milliseconds (absent while pending/running)
     * @param float|null $value Value to set for the durationMs property.
    */
    public function setDurationMs(?float $value): void {
        $this->durationMs = $value;
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the errorNodeId property value. The errorNodeId property
     * @param string|null $value Value to set for the errorNodeId property.
    */
    public function setErrorNodeId(?string $value): void {
        $this->errorNodeId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param string|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?string $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param WorkflowRunResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?WorkflowRunResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the steps property value. The steps property
     * @param array<WorkflowRunStep>|null $value Value to set for the steps property.
    */
    public function setSteps(?array $value): void {
        $this->steps = $value;
    }

    /**
     * Sets the triggerData property value. The triggerData property
     * @param WorkflowRunTriggerDataDto|null $value Value to set for the triggerData property.
    */
    public function setTriggerData(?WorkflowRunTriggerDataDto $value): void {
        $this->triggerData = $value;
    }

    /**
     * Sets the triggerType property value. The triggerType property
     * @param WorkflowRunResponse_triggerType|null $value Value to set for the triggerType property.
    */
    public function setTriggerType(?WorkflowRunResponse_triggerType $value): void {
        $this->triggerType = $value;
    }

    /**
     * Sets the workflowId property value. Workflow ID
     * @param string|null $value Value to set for the workflowId property.
    */
    public function setWorkflowId(?string $value): void {
        $this->workflowId = $value;
    }

    /**
     * Sets the workflowName property value. The workflowName property
     * @param string|null $value Value to set for the workflowName property.
    */
    public function setWorkflowName(?string $value): void {
        $this->workflowName = $value;
    }

    /**
     * Sets the workflowVersion property value. The workflowVersion property
     * @param float|null $value Value to set for the workflowVersion property.
    */
    public function setWorkflowVersion(?float $value): void {
        $this->workflowVersion = $value;
    }

}
