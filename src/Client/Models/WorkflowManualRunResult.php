<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowManualRunResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $entityId Entity id
    */
    private ?string $entityId = null;
    
    /**
     * @var WorkflowManualRunResult_entityType|null $entityType The entityType property
    */
    private ?WorkflowManualRunResult_entityType $entityType = null;
    
    /**
     * @var bool|null $isTestRun Whether this run used pinned/override test data
    */
    private ?bool $isTestRun = null;
    
    /**
     * @var string|null $runId Workflow run id
    */
    private ?string $runId = null;
    
    /**
     * @var string|null $startedAt When execution started
    */
    private ?string $startedAt = null;
    
    /**
     * @var WorkflowManualRunResult_status|null $status Initial run status
    */
    private ?WorkflowManualRunResult_status $status = null;
    
    /**
     * @var string|null $workflowId Workflow id
    */
    private ?string $workflowId = null;
    
    /**
     * @var string|null $workflowName Workflow name
    */
    private ?string $workflowName = null;
    
    /**
     * Instantiates a new WorkflowManualRunResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowManualRunResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowManualRunResult {
        return new WorkflowManualRunResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entityId property value. Entity id
     * @return string|null
    */
    public function getEntityId(): ?string {
        return $this->entityId;
    }

    /**
     * Gets the entityType property value. The entityType property
     * @return WorkflowManualRunResult_entityType|null
    */
    public function getEntityType(): ?WorkflowManualRunResult_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entityId' => fn(ParseNode $n) => $o->setEntityId($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(WorkflowManualRunResult_entityType::class)),
            'isTestRun' => fn(ParseNode $n) => $o->setIsTestRun($n->getBooleanValue()),
            'runId' => fn(ParseNode $n) => $o->setRunId($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WorkflowManualRunResult_status::class)),
            'workflowId' => fn(ParseNode $n) => $o->setWorkflowId($n->getStringValue()),
            'workflowName' => fn(ParseNode $n) => $o->setWorkflowName($n->getStringValue()),
        ];
    }

    /**
     * Gets the isTestRun property value. Whether this run used pinned/override test data
     * @return bool|null
    */
    public function getIsTestRun(): ?bool {
        return $this->isTestRun;
    }

    /**
     * Gets the runId property value. Workflow run id
     * @return string|null
    */
    public function getRunId(): ?string {
        return $this->runId;
    }

    /**
     * Gets the startedAt property value. When execution started
     * @return string|null
    */
    public function getStartedAt(): ?string {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. Initial run status
     * @return WorkflowManualRunResult_status|null
    */
    public function getStatus(): ?WorkflowManualRunResult_status {
        return $this->status;
    }

    /**
     * Gets the workflowId property value. Workflow id
     * @return string|null
    */
    public function getWorkflowId(): ?string {
        return $this->workflowId;
    }

    /**
     * Gets the workflowName property value. Workflow name
     * @return string|null
    */
    public function getWorkflowName(): ?string {
        return $this->workflowName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('entityId', $this->getEntityId());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeBooleanValue('isTestRun', $this->getIsTestRun());
        $writer->writeStringValue('runId', $this->getRunId());
        $writer->writeStringValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('workflowId', $this->getWorkflowId());
        $writer->writeStringValue('workflowName', $this->getWorkflowName());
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
     * Sets the entityId property value. Entity id
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->entityId = $value;
    }

    /**
     * Sets the entityType property value. The entityType property
     * @param WorkflowManualRunResult_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?WorkflowManualRunResult_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the isTestRun property value. Whether this run used pinned/override test data
     * @param bool|null $value Value to set for the isTestRun property.
    */
    public function setIsTestRun(?bool $value): void {
        $this->isTestRun = $value;
    }

    /**
     * Sets the runId property value. Workflow run id
     * @param string|null $value Value to set for the runId property.
    */
    public function setRunId(?string $value): void {
        $this->runId = $value;
    }

    /**
     * Sets the startedAt property value. When execution started
     * @param string|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?string $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. Initial run status
     * @param WorkflowManualRunResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?WorkflowManualRunResult_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the workflowId property value. Workflow id
     * @param string|null $value Value to set for the workflowId property.
    */
    public function setWorkflowId(?string $value): void {
        $this->workflowId = $value;
    }

    /**
     * Sets the workflowName property value. Workflow name
     * @param string|null $value Value to set for the workflowName property.
    */
    public function setWorkflowName(?string $value): void {
        $this->workflowName = $value;
    }

}
