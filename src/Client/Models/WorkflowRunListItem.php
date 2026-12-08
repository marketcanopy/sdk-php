<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunListItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $completedAt The completedAt property
    */
    private ?string $completedAt = null;
    
    /**
     * @var string|null $contextEntityId The contextEntityId property
    */
    private ?string $contextEntityId = null;
    
    /**
     * @var string|null $contextEntityType The contextEntityType property
    */
    private ?string $contextEntityType = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var float|null $durationMs Run duration in milliseconds (absent while pending/running)
    */
    private ?float $durationMs = null;
    
    /**
     * @var string|null $error Error message if the run failed (truncated to 200 chars)
    */
    private ?string $error = null;
    
    /**
     * @var string|null $errorNodeId Node id where the run failed
    */
    private ?string $errorNodeId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isTestRun Whether this run used pinned/override test data
    */
    private ?bool $isTestRun = null;
    
    /**
     * @var string|null $startedAt The startedAt property
    */
    private ?string $startedAt = null;
    
    /**
     * @var WorkflowRunListItem_status|null $status The status property
    */
    private ?WorkflowRunListItem_status $status = null;
    
    /**
     * @var WorkflowRunStepCounts|null $stepCounts The stepCounts property
    */
    private ?WorkflowRunStepCounts $stepCounts = null;
    
    /**
     * @var WorkflowRunListItem_triggerType|null $triggerType The triggerType property
    */
    private ?WorkflowRunListItem_triggerType $triggerType = null;
    
    /**
     * @var string|null $workflowId The workflowId property
    */
    private ?string $workflowId = null;
    
    /**
     * @var string|null $workflowName The workflowName property
    */
    private ?string $workflowName = null;
    
    /**
     * @var float|null $workflowVersion Snapshot of workflow version at run time
    */
    private ?float $workflowVersion = null;
    
    /**
     * Instantiates a new WorkflowRunListItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunListItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunListItem {
        return new WorkflowRunListItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * @return string|null
    */
    public function getContextEntityType(): ?string {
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
     * Gets the error property value. Error message if the run failed (truncated to 200 chars)
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the errorNodeId property value. Node id where the run failed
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
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getStringValue()),
            'contextEntityId' => fn(ParseNode $n) => $o->setContextEntityId($n->getStringValue()),
            'contextEntityType' => fn(ParseNode $n) => $o->setContextEntityType($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'durationMs' => fn(ParseNode $n) => $o->setDurationMs($n->getFloatValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'errorNodeId' => fn(ParseNode $n) => $o->setErrorNodeId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isTestRun' => fn(ParseNode $n) => $o->setIsTestRun($n->getBooleanValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WorkflowRunListItem_status::class)),
            'stepCounts' => fn(ParseNode $n) => $o->setStepCounts($n->getObjectValue([WorkflowRunStepCounts::class, 'createFromDiscriminatorValue'])),
            'triggerType' => fn(ParseNode $n) => $o->setTriggerType($n->getEnumValue(WorkflowRunListItem_triggerType::class)),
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
     * Gets the isTestRun property value. Whether this run used pinned/override test data
     * @return bool|null
    */
    public function getIsTestRun(): ?bool {
        return $this->isTestRun;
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
     * @return WorkflowRunListItem_status|null
    */
    public function getStatus(): ?WorkflowRunListItem_status {
        return $this->status;
    }

    /**
     * Gets the stepCounts property value. The stepCounts property
     * @return WorkflowRunStepCounts|null
    */
    public function getStepCounts(): ?WorkflowRunStepCounts {
        return $this->stepCounts;
    }

    /**
     * Gets the triggerType property value. The triggerType property
     * @return WorkflowRunListItem_triggerType|null
    */
    public function getTriggerType(): ?WorkflowRunListItem_triggerType {
        return $this->triggerType;
    }

    /**
     * Gets the workflowId property value. The workflowId property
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
     * Gets the workflowVersion property value. Snapshot of workflow version at run time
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
        $writer->writeStringValue('completedAt', $this->getCompletedAt());
        $writer->writeStringValue('contextEntityId', $this->getContextEntityId());
        $writer->writeStringValue('contextEntityType', $this->getContextEntityType());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('durationMs', $this->getDurationMs());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('errorNodeId', $this->getErrorNodeId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isTestRun', $this->getIsTestRun());
        $writer->writeStringValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('stepCounts', $this->getStepCounts());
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
     * @param string|null $value Value to set for the contextEntityType property.
    */
    public function setContextEntityType(?string $value): void {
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
     * Sets the error property value. Error message if the run failed (truncated to 200 chars)
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the errorNodeId property value. Node id where the run failed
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
     * Sets the isTestRun property value. Whether this run used pinned/override test data
     * @param bool|null $value Value to set for the isTestRun property.
    */
    public function setIsTestRun(?bool $value): void {
        $this->isTestRun = $value;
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
     * @param WorkflowRunListItem_status|null $value Value to set for the status property.
    */
    public function setStatus(?WorkflowRunListItem_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the stepCounts property value. The stepCounts property
     * @param WorkflowRunStepCounts|null $value Value to set for the stepCounts property.
    */
    public function setStepCounts(?WorkflowRunStepCounts $value): void {
        $this->stepCounts = $value;
    }

    /**
     * Sets the triggerType property value. The triggerType property
     * @param WorkflowRunListItem_triggerType|null $value Value to set for the triggerType property.
    */
    public function setTriggerType(?WorkflowRunListItem_triggerType $value): void {
        $this->triggerType = $value;
    }

    /**
     * Sets the workflowId property value. The workflowId property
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
     * Sets the workflowVersion property value. Snapshot of workflow version at run time
     * @param float|null $value Value to set for the workflowVersion property.
    */
    public function setWorkflowVersion(?float $value): void {
        $this->workflowVersion = $value;
    }

}
