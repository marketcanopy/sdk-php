<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunStep implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $branchTaken For condition nodes: which branch was taken (e.g. yes/no)
    */
    private ?string $branchTaken = null;
    
    /**
     * @var string|null $browserAgentRunId Available as soon as the browser starts; never contains a live URL.
    */
    private ?string $browserAgentRunId = null;
    
    /**
     * @var string|null $browserSessionId Available as soon as the browser starts; never contains a live URL.
    */
    private ?string $browserSessionId = null;
    
    /**
     * @var string|null $completedAt The completedAt property
    */
    private ?string $completedAt = null;
    
    /**
     * @var bool|null $conditionResult For condition nodes: true/false result of evaluation
    */
    private ?bool $conditionResult = null;
    
    /**
     * @var string|null $error Error info
    */
    private ?string $error = null;
    
    /**
     * @var string|null $externalOperationId The durable external operation a `waiting` step is parked on (ADR 0390 decision 3), kept as evidence after it completes.
    */
    private ?string $externalOperationId = null;
    
    /**
     * @var bool|null $hasInputData Whether an input snapshot was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
    */
    private ?bool $hasInputData = null;
    
    /**
     * @var bool|null $hasOutputData Whether output data was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
    */
    private ?bool $hasOutputData = null;
    
    /**
     * @var bool|null $hasResolvedConfig Whether resolved config was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
    */
    private ?bool $hasResolvedConfig = null;
    
    /**
     * @var WorkflowRunStepInputData|null $inputData Input snapshot for debugging: trigger data, upstream outputs, and context entity (opaque JSON). Only present when includePayloads=true.
    */
    private ?WorkflowRunStepInputData $inputData = null;
    
    /**
     * @var string|null $nodeId References WorkflowNode.id
    */
    private ?string $nodeId = null;
    
    /**
     * @var string|null $nodeLabel Snapshot of node label for display
    */
    private ?string $nodeLabel = null;
    
    /**
     * @var string|null $nodeType Snapshot of node type
    */
    private ?string $nodeType = null;
    
    /**
     * @var WorkflowRunStep_outputData|null $outputData Output data produced by the node (opaque JSON). Only present when includePayloads=true.
    */
    private ?WorkflowRunStep_outputData $outputData = null;
    
    /**
     * @var bool|null $pinned True when the node was pinned in a test run: outputData is its pinned output and the node did not run
    */
    private ?bool $pinned = null;
    
    /**
     * @var WorkflowRunStep_resolvedConfig|null $resolvedConfig Node config after {{expressions}} were interpolated (opaque JSON). Only present when includePayloads=true.
    */
    private ?WorkflowRunStep_resolvedConfig $resolvedConfig = null;
    
    /**
     * @var string|null $startedAt The startedAt property
    */
    private ?string $startedAt = null;
    
    /**
     * @var WorkflowRunStep_status|null $status The status property
    */
    private ?WorkflowRunStep_status $status = null;
    
    /**
     * @var string|null $waitDeadlineAt When a waiting step times out.
    */
    private ?string $waitDeadlineAt = null;
    
    /**
     * Instantiates a new WorkflowRunStep and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunStep
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunStep {
        return new WorkflowRunStep();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the branchTaken property value. For condition nodes: which branch was taken (e.g. yes/no)
     * @return string|null
    */
    public function getBranchTaken(): ?string {
        return $this->branchTaken;
    }

    /**
     * Gets the browserAgentRunId property value. Available as soon as the browser starts; never contains a live URL.
     * @return string|null
    */
    public function getBrowserAgentRunId(): ?string {
        return $this->browserAgentRunId;
    }

    /**
     * Gets the browserSessionId property value. Available as soon as the browser starts; never contains a live URL.
     * @return string|null
    */
    public function getBrowserSessionId(): ?string {
        return $this->browserSessionId;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return string|null
    */
    public function getCompletedAt(): ?string {
        return $this->completedAt;
    }

    /**
     * Gets the conditionResult property value. For condition nodes: true/false result of evaluation
     * @return bool|null
    */
    public function getConditionResult(): ?bool {
        return $this->conditionResult;
    }

    /**
     * Gets the error property value. Error info
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the externalOperationId property value. The durable external operation a `waiting` step is parked on (ADR 0390 decision 3), kept as evidence after it completes.
     * @return string|null
    */
    public function getExternalOperationId(): ?string {
        return $this->externalOperationId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'branchTaken' => fn(ParseNode $n) => $o->setBranchTaken($n->getStringValue()),
            'browserAgentRunId' => fn(ParseNode $n) => $o->setBrowserAgentRunId($n->getStringValue()),
            'browserSessionId' => fn(ParseNode $n) => $o->setBrowserSessionId($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getStringValue()),
            'conditionResult' => fn(ParseNode $n) => $o->setConditionResult($n->getBooleanValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'externalOperationId' => fn(ParseNode $n) => $o->setExternalOperationId($n->getStringValue()),
            'hasInputData' => fn(ParseNode $n) => $o->setHasInputData($n->getBooleanValue()),
            'hasOutputData' => fn(ParseNode $n) => $o->setHasOutputData($n->getBooleanValue()),
            'hasResolvedConfig' => fn(ParseNode $n) => $o->setHasResolvedConfig($n->getBooleanValue()),
            'inputData' => fn(ParseNode $n) => $o->setInputData($n->getObjectValue([WorkflowRunStepInputData::class, 'createFromDiscriminatorValue'])),
            'nodeId' => fn(ParseNode $n) => $o->setNodeId($n->getStringValue()),
            'nodeLabel' => fn(ParseNode $n) => $o->setNodeLabel($n->getStringValue()),
            'nodeType' => fn(ParseNode $n) => $o->setNodeType($n->getStringValue()),
            'outputData' => fn(ParseNode $n) => $o->setOutputData($n->getObjectValue([WorkflowRunStep_outputData::class, 'createFromDiscriminatorValue'])),
            'pinned' => fn(ParseNode $n) => $o->setPinned($n->getBooleanValue()),
            'resolvedConfig' => fn(ParseNode $n) => $o->setResolvedConfig($n->getObjectValue([WorkflowRunStep_resolvedConfig::class, 'createFromDiscriminatorValue'])),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WorkflowRunStep_status::class)),
            'waitDeadlineAt' => fn(ParseNode $n) => $o->setWaitDeadlineAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasInputData property value. Whether an input snapshot was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @return bool|null
    */
    public function getHasInputData(): ?bool {
        return $this->hasInputData;
    }

    /**
     * Gets the hasOutputData property value. Whether output data was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @return bool|null
    */
    public function getHasOutputData(): ?bool {
        return $this->hasOutputData;
    }

    /**
     * Gets the hasResolvedConfig property value. Whether resolved config was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @return bool|null
    */
    public function getHasResolvedConfig(): ?bool {
        return $this->hasResolvedConfig;
    }

    /**
     * Gets the inputData property value. Input snapshot for debugging: trigger data, upstream outputs, and context entity (opaque JSON). Only present when includePayloads=true.
     * @return WorkflowRunStepInputData|null
    */
    public function getInputData(): ?WorkflowRunStepInputData {
        return $this->inputData;
    }

    /**
     * Gets the nodeId property value. References WorkflowNode.id
     * @return string|null
    */
    public function getNodeId(): ?string {
        return $this->nodeId;
    }

    /**
     * Gets the nodeLabel property value. Snapshot of node label for display
     * @return string|null
    */
    public function getNodeLabel(): ?string {
        return $this->nodeLabel;
    }

    /**
     * Gets the nodeType property value. Snapshot of node type
     * @return string|null
    */
    public function getNodeType(): ?string {
        return $this->nodeType;
    }

    /**
     * Gets the outputData property value. Output data produced by the node (opaque JSON). Only present when includePayloads=true.
     * @return WorkflowRunStep_outputData|null
    */
    public function getOutputData(): ?WorkflowRunStep_outputData {
        return $this->outputData;
    }

    /**
     * Gets the pinned property value. True when the node was pinned in a test run: outputData is its pinned output and the node did not run
     * @return bool|null
    */
    public function getPinned(): ?bool {
        return $this->pinned;
    }

    /**
     * Gets the resolvedConfig property value. Node config after {{expressions}} were interpolated (opaque JSON). Only present when includePayloads=true.
     * @return WorkflowRunStep_resolvedConfig|null
    */
    public function getResolvedConfig(): ?WorkflowRunStep_resolvedConfig {
        return $this->resolvedConfig;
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
     * @return WorkflowRunStep_status|null
    */
    public function getStatus(): ?WorkflowRunStep_status {
        return $this->status;
    }

    /**
     * Gets the waitDeadlineAt property value. When a waiting step times out.
     * @return string|null
    */
    public function getWaitDeadlineAt(): ?string {
        return $this->waitDeadlineAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('branchTaken', $this->getBranchTaken());
        $writer->writeStringValue('browserAgentRunId', $this->getBrowserAgentRunId());
        $writer->writeStringValue('browserSessionId', $this->getBrowserSessionId());
        $writer->writeStringValue('completedAt', $this->getCompletedAt());
        $writer->writeBooleanValue('conditionResult', $this->getConditionResult());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('externalOperationId', $this->getExternalOperationId());
        $writer->writeBooleanValue('hasInputData', $this->getHasInputData());
        $writer->writeBooleanValue('hasOutputData', $this->getHasOutputData());
        $writer->writeBooleanValue('hasResolvedConfig', $this->getHasResolvedConfig());
        $writer->writeObjectValue('inputData', $this->getInputData());
        $writer->writeStringValue('nodeId', $this->getNodeId());
        $writer->writeStringValue('nodeLabel', $this->getNodeLabel());
        $writer->writeStringValue('nodeType', $this->getNodeType());
        $writer->writeObjectValue('outputData', $this->getOutputData());
        $writer->writeBooleanValue('pinned', $this->getPinned());
        $writer->writeObjectValue('resolvedConfig', $this->getResolvedConfig());
        $writer->writeStringValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('waitDeadlineAt', $this->getWaitDeadlineAt());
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
     * Sets the branchTaken property value. For condition nodes: which branch was taken (e.g. yes/no)
     * @param string|null $value Value to set for the branchTaken property.
    */
    public function setBranchTaken(?string $value): void {
        $this->branchTaken = $value;
    }

    /**
     * Sets the browserAgentRunId property value. Available as soon as the browser starts; never contains a live URL.
     * @param string|null $value Value to set for the browserAgentRunId property.
    */
    public function setBrowserAgentRunId(?string $value): void {
        $this->browserAgentRunId = $value;
    }

    /**
     * Sets the browserSessionId property value. Available as soon as the browser starts; never contains a live URL.
     * @param string|null $value Value to set for the browserSessionId property.
    */
    public function setBrowserSessionId(?string $value): void {
        $this->browserSessionId = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param string|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?string $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the conditionResult property value. For condition nodes: true/false result of evaluation
     * @param bool|null $value Value to set for the conditionResult property.
    */
    public function setConditionResult(?bool $value): void {
        $this->conditionResult = $value;
    }

    /**
     * Sets the error property value. Error info
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the externalOperationId property value. The durable external operation a `waiting` step is parked on (ADR 0390 decision 3), kept as evidence after it completes.
     * @param string|null $value Value to set for the externalOperationId property.
    */
    public function setExternalOperationId(?string $value): void {
        $this->externalOperationId = $value;
    }

    /**
     * Sets the hasInputData property value. Whether an input snapshot was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @param bool|null $value Value to set for the hasInputData property.
    */
    public function setHasInputData(?bool $value): void {
        $this->hasInputData = $value;
    }

    /**
     * Sets the hasOutputData property value. Whether output data was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @param bool|null $value Value to set for the hasOutputData property.
    */
    public function setHasOutputData(?bool $value): void {
        $this->hasOutputData = $value;
    }

    /**
     * Sets the hasResolvedConfig property value. Whether resolved config was captured for this step. Payloads are omitted from the default run response; request with includePayloads=true.
     * @param bool|null $value Value to set for the hasResolvedConfig property.
    */
    public function setHasResolvedConfig(?bool $value): void {
        $this->hasResolvedConfig = $value;
    }

    /**
     * Sets the inputData property value. Input snapshot for debugging: trigger data, upstream outputs, and context entity (opaque JSON). Only present when includePayloads=true.
     * @param WorkflowRunStepInputData|null $value Value to set for the inputData property.
    */
    public function setInputData(?WorkflowRunStepInputData $value): void {
        $this->inputData = $value;
    }

    /**
     * Sets the nodeId property value. References WorkflowNode.id
     * @param string|null $value Value to set for the nodeId property.
    */
    public function setNodeId(?string $value): void {
        $this->nodeId = $value;
    }

    /**
     * Sets the nodeLabel property value. Snapshot of node label for display
     * @param string|null $value Value to set for the nodeLabel property.
    */
    public function setNodeLabel(?string $value): void {
        $this->nodeLabel = $value;
    }

    /**
     * Sets the nodeType property value. Snapshot of node type
     * @param string|null $value Value to set for the nodeType property.
    */
    public function setNodeType(?string $value): void {
        $this->nodeType = $value;
    }

    /**
     * Sets the outputData property value. Output data produced by the node (opaque JSON). Only present when includePayloads=true.
     * @param WorkflowRunStep_outputData|null $value Value to set for the outputData property.
    */
    public function setOutputData(?WorkflowRunStep_outputData $value): void {
        $this->outputData = $value;
    }

    /**
     * Sets the pinned property value. True when the node was pinned in a test run: outputData is its pinned output and the node did not run
     * @param bool|null $value Value to set for the pinned property.
    */
    public function setPinned(?bool $value): void {
        $this->pinned = $value;
    }

    /**
     * Sets the resolvedConfig property value. Node config after {{expressions}} were interpolated (opaque JSON). Only present when includePayloads=true.
     * @param WorkflowRunStep_resolvedConfig|null $value Value to set for the resolvedConfig property.
    */
    public function setResolvedConfig(?WorkflowRunStep_resolvedConfig $value): void {
        $this->resolvedConfig = $value;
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
     * @param WorkflowRunStep_status|null $value Value to set for the status property.
    */
    public function setStatus(?WorkflowRunStep_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the waitDeadlineAt property value. When a waiting step times out.
     * @param string|null $value Value to set for the waitDeadlineAt property.
    */
    public function setWaitDeadlineAt(?string $value): void {
        $this->waitDeadlineAt = $value;
    }

}
