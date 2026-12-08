<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateWorkflow implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<WorkflowEdge>|null $edges Connections between node IDs. Conditional handles are yes/no; switch handles are case IDs or fallback.
    */
    private ?array $edges = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<WorkflowNode>|null $nodes Nodes using types and configurations from the workflow node catalog.
    */
    private ?array $nodes = null;
    
    /**
     * Instantiates a new CreateWorkflow and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateWorkflow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateWorkflow {
        return new CreateWorkflow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the edges property value. Connections between node IDs. Conditional handles are yes/no; switch handles are case IDs or fallback.
     * @return array<WorkflowEdge>|null
    */
    public function getEdges(): ?array {
        return $this->edges;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'edges' => fn(ParseNode $n) => $o->setEdges($n->getCollectionOfObjectValues([WorkflowEdge::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nodes' => fn(ParseNode $n) => $o->setNodes($n->getCollectionOfObjectValues([WorkflowNode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the nodes property value. Nodes using types and configurations from the workflow node catalog.
     * @return array<WorkflowNode>|null
    */
    public function getNodes(): ?array {
        return $this->nodes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('edges', $this->getEdges());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('nodes', $this->getNodes());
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the edges property value. Connections between node IDs. Conditional handles are yes/no; switch handles are case IDs or fallback.
     * @param array<WorkflowEdge>|null $value Value to set for the edges property.
    */
    public function setEdges(?array $value): void {
        $this->edges = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the nodes property value. Nodes using types and configurations from the workflow node catalog.
     * @param array<WorkflowNode>|null $value Value to set for the nodes property.
    */
    public function setNodes(?array $value): void {
        $this->nodes = $value;
    }

}
