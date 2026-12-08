<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RunWorkflow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $entityId Entity ID to run workflow against (required when not using pinned/test data)
    */
    private ?string $entityId = null;
    
    /**
     * @var RunWorkflow_entityType|null $entityType Entity type to run workflow against (required when not using pinned/test data)
    */
    private ?RunWorkflow_entityType $entityType = null;
    
    /**
     * @var string|null $reason Optional reason for this manual run
    */
    private ?string $reason = null;
    
    /**
     * @var RunWorkflow_testDataOverride|null $testDataOverride Override pinned data with custom test data for this run only
    */
    private ?RunWorkflow_testDataOverride $testDataOverride = null;
    
    /**
     * @var TriggerData|null $triggerData Additional trigger data (persisted in WorkflowRun.triggerData)
    */
    private ?TriggerData $triggerData = null;
    
    /**
     * @var bool|null $usePinnedData Use pinned test data from the workflow trigger node (if configured)
    */
    private ?bool $usePinnedData = null;
    
    /**
     * Instantiates a new RunWorkflow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RunWorkflow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RunWorkflow {
        return new RunWorkflow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entityId property value. Entity ID to run workflow against (required when not using pinned/test data)
     * @return string|null
    */
    public function getEntityId(): ?string {
        return $this->entityId;
    }

    /**
     * Gets the entityType property value. Entity type to run workflow against (required when not using pinned/test data)
     * @return RunWorkflow_entityType|null
    */
    public function getEntityType(): ?RunWorkflow_entityType {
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
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(RunWorkflow_entityType::class)),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'testDataOverride' => fn(ParseNode $n) => $o->setTestDataOverride($n->getObjectValue([RunWorkflow_testDataOverride::class, 'createFromDiscriminatorValue'])),
            'triggerData' => fn(ParseNode $n) => $o->setTriggerData($n->getObjectValue([TriggerData::class, 'createFromDiscriminatorValue'])),
            'usePinnedData' => fn(ParseNode $n) => $o->setUsePinnedData($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the reason property value. Optional reason for this manual run
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the testDataOverride property value. Override pinned data with custom test data for this run only
     * @return RunWorkflow_testDataOverride|null
    */
    public function getTestDataOverride(): ?RunWorkflow_testDataOverride {
        return $this->testDataOverride;
    }

    /**
     * Gets the triggerData property value. Additional trigger data (persisted in WorkflowRun.triggerData)
     * @return TriggerData|null
    */
    public function getTriggerData(): ?TriggerData {
        return $this->triggerData;
    }

    /**
     * Gets the usePinnedData property value. Use pinned test data from the workflow trigger node (if configured)
     * @return bool|null
    */
    public function getUsePinnedData(): ?bool {
        return $this->usePinnedData;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('entityId', $this->getEntityId());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeObjectValue('testDataOverride', $this->getTestDataOverride());
        $writer->writeObjectValue('triggerData', $this->getTriggerData());
        $writer->writeBooleanValue('usePinnedData', $this->getUsePinnedData());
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
     * Sets the entityId property value. Entity ID to run workflow against (required when not using pinned/test data)
     * @param string|null $value Value to set for the entityId property.
    */
    public function setEntityId(?string $value): void {
        $this->entityId = $value;
    }

    /**
     * Sets the entityType property value. Entity type to run workflow against (required when not using pinned/test data)
     * @param RunWorkflow_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?RunWorkflow_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the reason property value. Optional reason for this manual run
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the testDataOverride property value. Override pinned data with custom test data for this run only
     * @param RunWorkflow_testDataOverride|null $value Value to set for the testDataOverride property.
    */
    public function setTestDataOverride(?RunWorkflow_testDataOverride $value): void {
        $this->testDataOverride = $value;
    }

    /**
     * Sets the triggerData property value. Additional trigger data (persisted in WorkflowRun.triggerData)
     * @param TriggerData|null $value Value to set for the triggerData property.
    */
    public function setTriggerData(?TriggerData $value): void {
        $this->triggerData = $value;
    }

    /**
     * Sets the usePinnedData property value. Use pinned test data from the workflow trigger node (if configured)
     * @param bool|null $value Value to set for the usePinnedData property.
    */
    public function setUsePinnedData(?bool $value): void {
        $this->usePinnedData = $value;
    }

}
