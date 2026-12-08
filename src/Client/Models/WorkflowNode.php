<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowNode implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var WorkflowNodeData|null $data The data property
    */
    private ?WorkflowNodeData $data = null;
    
    /**
     * @var string|null $id React Flow node ID
    */
    private ?string $id = null;
    
    /**
     * @var WorkflowNodePosition|null $position The position property
    */
    private ?WorkflowNodePosition $position = null;
    
    /**
     * @var WorkflowNode_type|null $type Node type from catalog
    */
    private ?WorkflowNode_type $type = null;
    
    /**
     * Instantiates a new WorkflowNode and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowNode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowNode {
        return new WorkflowNode();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the data property value. The data property
     * @return WorkflowNodeData|null
    */
    public function getData(): ?WorkflowNodeData {
        return $this->data;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'data' => fn(ParseNode $n) => $o->setData($n->getObjectValue([WorkflowNodeData::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getObjectValue([WorkflowNodePosition::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(WorkflowNode_type::class)),
        ];
    }

    /**
     * Gets the id property value. React Flow node ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the position property value. The position property
     * @return WorkflowNodePosition|null
    */
    public function getPosition(): ?WorkflowNodePosition {
        return $this->position;
    }

    /**
     * Gets the type property value. Node type from catalog
     * @return WorkflowNode_type|null
    */
    public function getType(): ?WorkflowNode_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('data', $this->getData());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('position', $this->getPosition());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the data property value. The data property
     * @param WorkflowNodeData|null $value Value to set for the data property.
    */
    public function setData(?WorkflowNodeData $value): void {
        $this->data = $value;
    }

    /**
     * Sets the id property value. React Flow node ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the position property value. The position property
     * @param WorkflowNodePosition|null $value Value to set for the position property.
    */
    public function setPosition(?WorkflowNodePosition $value): void {
        $this->position = $value;
    }

    /**
     * Sets the type property value. Node type from catalog
     * @param WorkflowNode_type|null $value Value to set for the type property.
    */
    public function setType(?WorkflowNode_type $value): void {
        $this->type = $value;
    }

}
