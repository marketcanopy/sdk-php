<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskSourceInfo implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ObjectId|null $assistantCallDraftId Assistant call draft that created this task
    */
    private ?ObjectId $assistantCallDraftId = null;
    
    /**
     * @var ObjectId|null $recurringTaskId ID of the recurring task template this was generated from
    */
    private ?ObjectId $recurringTaskId = null;
    
    /**
     * @var ObjectId|null $sessionId Assistant session that created this task
    */
    private ?ObjectId $sessionId = null;
    
    /**
     * @var ObjectId|null $templateId ID of the task template used to create this task
    */
    private ?ObjectId $templateId = null;
    
    /**
     * @var TaskSourceInfo_type|null $type The type property
    */
    private ?TaskSourceInfo_type $type = null;
    
    /**
     * @var ObjectId|null $workflowId ID of the workflow that created this task
    */
    private ?ObjectId $workflowId = null;
    
    /**
     * @var ObjectId|null $workflowRunId ID of the workflow run that created this task
    */
    private ?ObjectId $workflowRunId = null;
    
    /**
     * Instantiates a new TaskSourceInfo and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setType(new TaskSourceInfo_type('manual'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskSourceInfo
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskSourceInfo {
        return new TaskSourceInfo();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the assistantCallDraftId property value. Assistant call draft that created this task
     * @return ObjectId|null
    */
    public function getAssistantCallDraftId(): ?ObjectId {
        return $this->assistantCallDraftId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'assistantCallDraftId' => fn(ParseNode $n) => $o->setAssistantCallDraftId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'recurringTaskId' => fn(ParseNode $n) => $o->setRecurringTaskId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'sessionId' => fn(ParseNode $n) => $o->setSessionId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(TaskSourceInfo_type::class)),
            'workflowId' => fn(ParseNode $n) => $o->setWorkflowId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'workflowRunId' => fn(ParseNode $n) => $o->setWorkflowRunId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the recurringTaskId property value. ID of the recurring task template this was generated from
     * @return ObjectId|null
    */
    public function getRecurringTaskId(): ?ObjectId {
        return $this->recurringTaskId;
    }

    /**
     * Gets the sessionId property value. Assistant session that created this task
     * @return ObjectId|null
    */
    public function getSessionId(): ?ObjectId {
        return $this->sessionId;
    }

    /**
     * Gets the templateId property value. ID of the task template used to create this task
     * @return ObjectId|null
    */
    public function getTemplateId(): ?ObjectId {
        return $this->templateId;
    }

    /**
     * Gets the type property value. The type property
     * @return TaskSourceInfo_type|null
    */
    public function getType(): ?TaskSourceInfo_type {
        return $this->type;
    }

    /**
     * Gets the workflowId property value. ID of the workflow that created this task
     * @return ObjectId|null
    */
    public function getWorkflowId(): ?ObjectId {
        return $this->workflowId;
    }

    /**
     * Gets the workflowRunId property value. ID of the workflow run that created this task
     * @return ObjectId|null
    */
    public function getWorkflowRunId(): ?ObjectId {
        return $this->workflowRunId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('assistantCallDraftId', $this->getAssistantCallDraftId());
        $writer->writeObjectValue('recurringTaskId', $this->getRecurringTaskId());
        $writer->writeObjectValue('sessionId', $this->getSessionId());
        $writer->writeObjectValue('templateId', $this->getTemplateId());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeObjectValue('workflowId', $this->getWorkflowId());
        $writer->writeObjectValue('workflowRunId', $this->getWorkflowRunId());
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
     * Sets the assistantCallDraftId property value. Assistant call draft that created this task
     * @param ObjectId|null $value Value to set for the assistantCallDraftId property.
    */
    public function setAssistantCallDraftId(?ObjectId $value): void {
        $this->assistantCallDraftId = $value;
    }

    /**
     * Sets the recurringTaskId property value. ID of the recurring task template this was generated from
     * @param ObjectId|null $value Value to set for the recurringTaskId property.
    */
    public function setRecurringTaskId(?ObjectId $value): void {
        $this->recurringTaskId = $value;
    }

    /**
     * Sets the sessionId property value. Assistant session that created this task
     * @param ObjectId|null $value Value to set for the sessionId property.
    */
    public function setSessionId(?ObjectId $value): void {
        $this->sessionId = $value;
    }

    /**
     * Sets the templateId property value. ID of the task template used to create this task
     * @param ObjectId|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?ObjectId $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param TaskSourceInfo_type|null $value Value to set for the type property.
    */
    public function setType(?TaskSourceInfo_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the workflowId property value. ID of the workflow that created this task
     * @param ObjectId|null $value Value to set for the workflowId property.
    */
    public function setWorkflowId(?ObjectId $value): void {
        $this->workflowId = $value;
    }

    /**
     * Sets the workflowRunId property value. ID of the workflow run that created this task
     * @param ObjectId|null $value Value to set for the workflowRunId property.
    */
    public function setWorkflowRunId(?ObjectId $value): void {
        $this->workflowRunId = $value;
    }

}
