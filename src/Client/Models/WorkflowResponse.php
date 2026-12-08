<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdBy The createdBy property
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<WorkflowEdge>|null $edges The edges property
    */
    private ?array $edges = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<WorkflowNode>|null $nodes The nodes property
    */
    private ?array $nodes = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $publishedAt The publishedAt property
    */
    private ?string $publishedAt = null;
    
    /**
     * @var string|null $publishedBy The publishedBy property
    */
    private ?string $publishedBy = null;
    
    /**
     * @var WorkflowSideEffectSummary|null $sideEffectSummary Derived counts of side-effecting nodes, used by run/retry warning dialogs
    */
    private ?WorkflowSideEffectSummary $sideEffectSummary = null;
    
    /**
     * @var WorkflowResponse_status|null $status The status property
    */
    private ?WorkflowResponse_status $status = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var string|null $updatedBy The updatedBy property
    */
    private ?string $updatedBy = null;
    
    /**
     * @var float|null $version The version property
    */
    private ?float $version = null;
    
    /**
     * Instantiates a new WorkflowResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowResponse {
        return new WorkflowResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the edges property value. The edges property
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
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'edges' => fn(ParseNode $n) => $o->setEdges($n->getCollectionOfObjectValues([WorkflowEdge::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nodes' => fn(ParseNode $n) => $o->setNodes($n->getCollectionOfObjectValues([WorkflowNode::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'publishedAt' => fn(ParseNode $n) => $o->setPublishedAt($n->getStringValue()),
            'publishedBy' => fn(ParseNode $n) => $o->setPublishedBy($n->getStringValue()),
            'sideEffectSummary' => fn(ParseNode $n) => $o->setSideEffectSummary($n->getObjectValue([WorkflowSideEffectSummary::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(WorkflowResponse_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getFloatValue()),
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
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the nodes property value. The nodes property
     * @return array<WorkflowNode>|null
    */
    public function getNodes(): ?array {
        return $this->nodes;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the publishedAt property value. The publishedAt property
     * @return string|null
    */
    public function getPublishedAt(): ?string {
        return $this->publishedAt;
    }

    /**
     * Gets the publishedBy property value. The publishedBy property
     * @return string|null
    */
    public function getPublishedBy(): ?string {
        return $this->publishedBy;
    }

    /**
     * Gets the sideEffectSummary property value. Derived counts of side-effecting nodes, used by run/retry warning dialogs
     * @return WorkflowSideEffectSummary|null
    */
    public function getSideEffectSummary(): ?WorkflowSideEffectSummary {
        return $this->sideEffectSummary;
    }

    /**
     * Gets the status property value. The status property
     * @return WorkflowResponse_status|null
    */
    public function getStatus(): ?WorkflowResponse_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. The updatedBy property
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Gets the version property value. The version property
     * @return float|null
    */
    public function getVersion(): ?float {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('edges', $this->getEdges());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('nodes', $this->getNodes());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('publishedAt', $this->getPublishedAt());
        $writer->writeStringValue('publishedBy', $this->getPublishedBy());
        $writer->writeObjectValue('sideEffectSummary', $this->getSideEffectSummary());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeFloatValue('version', $this->getVersion());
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
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the edges property value. The edges property
     * @param array<WorkflowEdge>|null $value Value to set for the edges property.
    */
    public function setEdges(?array $value): void {
        $this->edges = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the nodes property value. The nodes property
     * @param array<WorkflowNode>|null $value Value to set for the nodes property.
    */
    public function setNodes(?array $value): void {
        $this->nodes = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the publishedAt property value. The publishedAt property
     * @param string|null $value Value to set for the publishedAt property.
    */
    public function setPublishedAt(?string $value): void {
        $this->publishedAt = $value;
    }

    /**
     * Sets the publishedBy property value. The publishedBy property
     * @param string|null $value Value to set for the publishedBy property.
    */
    public function setPublishedBy(?string $value): void {
        $this->publishedBy = $value;
    }

    /**
     * Sets the sideEffectSummary property value. Derived counts of side-effecting nodes, used by run/retry warning dialogs
     * @param WorkflowSideEffectSummary|null $value Value to set for the sideEffectSummary property.
    */
    public function setSideEffectSummary(?WorkflowSideEffectSummary $value): void {
        $this->sideEffectSummary = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param WorkflowResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?WorkflowResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. The updatedBy property
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param float|null $value Value to set for the version property.
    */
    public function setVersion(?float $value): void {
        $this->version = $value;
    }

}
