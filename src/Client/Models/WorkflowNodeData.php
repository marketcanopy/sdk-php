<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowNodeData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WorkflowNodeData_config|null $config Type-specific configuration (validated by node type)
    */
    private ?WorkflowNodeData_config $config = null;
    
    /**
     * @var string|null $label Optional display name override
    */
    private ?string $label = null;
    
    /**
     * @var WorkflowNodeData_pinnedOutput|null $pinnedOutput Output pinned to the node: test runs and single steps use it instead of running the node; live runs ignore it. Absent or null means not pinned. Not allowed on triggers, conditions, switches or End, and at most 256 KB as JSON.
    */
    private ?WorkflowNodeData_pinnedOutput $pinnedOutput = null;
    
    /**
     * Instantiates a new WorkflowNodeData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowNodeData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowNodeData {
        return new WorkflowNodeData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the config property value. Type-specific configuration (validated by node type)
     * @return WorkflowNodeData_config|null
    */
    public function getConfig(): ?WorkflowNodeData_config {
        return $this->config;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([WorkflowNodeData_config::class, 'createFromDiscriminatorValue'])),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'pinnedOutput' => fn(ParseNode $n) => $o->setPinnedOutput($n->getObjectValue([WorkflowNodeData_pinnedOutput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the label property value. Optional display name override
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the pinnedOutput property value. Output pinned to the node: test runs and single steps use it instead of running the node; live runs ignore it. Absent or null means not pinned. Not allowed on triggers, conditions, switches or End, and at most 256 KB as JSON.
     * @return WorkflowNodeData_pinnedOutput|null
    */
    public function getPinnedOutput(): ?WorkflowNodeData_pinnedOutput {
        return $this->pinnedOutput;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeObjectValue('pinnedOutput', $this->getPinnedOutput());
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
     * Sets the config property value. Type-specific configuration (validated by node type)
     * @param WorkflowNodeData_config|null $value Value to set for the config property.
    */
    public function setConfig(?WorkflowNodeData_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the label property value. Optional display name override
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the pinnedOutput property value. Output pinned to the node: test runs and single steps use it instead of running the node; live runs ignore it. Absent or null means not pinned. Not allowed on triggers, conditions, switches or End, and at most 256 KB as JSON.
     * @param WorkflowNodeData_pinnedOutput|null $value Value to set for the pinnedOutput property.
    */
    public function setPinnedOutput(?WorkflowNodeData_pinnedOutput $value): void {
        $this->pinnedOutput = $value;
    }

}
