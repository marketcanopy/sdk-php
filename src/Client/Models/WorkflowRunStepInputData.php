<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunStepInputData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WorkflowRunStepInputData_entity|null $entity Context entity snapshot available to the node (opaque JSON)
    */
    private ?WorkflowRunStepInputData_entity $entity = null;
    
    /**
     * @var WorkflowRunStepInputTrigger|null $trigger Trigger data available to the node
    */
    private ?WorkflowRunStepInputTrigger $trigger = null;
    
    /**
     * @var WorkflowRunStepInputData_upstreamOutputs|null $upstreamOutputs Outputs from upstream nodes (keyed by nodeId)
    */
    private ?WorkflowRunStepInputData_upstreamOutputs $upstreamOutputs = null;
    
    /**
     * Instantiates a new WorkflowRunStepInputData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunStepInputData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunStepInputData {
        return new WorkflowRunStepInputData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entity property value. Context entity snapshot available to the node (opaque JSON)
     * @return WorkflowRunStepInputData_entity|null
    */
    public function getEntity(): ?WorkflowRunStepInputData_entity {
        return $this->entity;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entity' => fn(ParseNode $n) => $o->setEntity($n->getObjectValue([WorkflowRunStepInputData_entity::class, 'createFromDiscriminatorValue'])),
            'trigger' => fn(ParseNode $n) => $o->setTrigger($n->getObjectValue([WorkflowRunStepInputTrigger::class, 'createFromDiscriminatorValue'])),
            'upstreamOutputs' => fn(ParseNode $n) => $o->setUpstreamOutputs($n->getObjectValue([WorkflowRunStepInputData_upstreamOutputs::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the trigger property value. Trigger data available to the node
     * @return WorkflowRunStepInputTrigger|null
    */
    public function getTrigger(): ?WorkflowRunStepInputTrigger {
        return $this->trigger;
    }

    /**
     * Gets the upstreamOutputs property value. Outputs from upstream nodes (keyed by nodeId)
     * @return WorkflowRunStepInputData_upstreamOutputs|null
    */
    public function getUpstreamOutputs(): ?WorkflowRunStepInputData_upstreamOutputs {
        return $this->upstreamOutputs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('entity', $this->getEntity());
        $writer->writeObjectValue('trigger', $this->getTrigger());
        $writer->writeObjectValue('upstreamOutputs', $this->getUpstreamOutputs());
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
     * Sets the entity property value. Context entity snapshot available to the node (opaque JSON)
     * @param WorkflowRunStepInputData_entity|null $value Value to set for the entity property.
    */
    public function setEntity(?WorkflowRunStepInputData_entity $value): void {
        $this->entity = $value;
    }

    /**
     * Sets the trigger property value. Trigger data available to the node
     * @param WorkflowRunStepInputTrigger|null $value Value to set for the trigger property.
    */
    public function setTrigger(?WorkflowRunStepInputTrigger $value): void {
        $this->trigger = $value;
    }

    /**
     * Sets the upstreamOutputs property value. Outputs from upstream nodes (keyed by nodeId)
     * @param WorkflowRunStepInputData_upstreamOutputs|null $value Value to set for the upstreamOutputs property.
    */
    public function setUpstreamOutputs(?WorkflowRunStepInputData_upstreamOutputs $value): void {
        $this->upstreamOutputs = $value;
    }

}
