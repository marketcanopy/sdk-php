<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallScriptRunPathStep implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at The at property
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $edge The edge that led here
    */
    private ?string $edge = null;
    
    /**
     * @var string|null $nodeId The nodeId property
    */
    private ?string $nodeId = null;
    
    /**
     * Instantiates a new CallScriptRunPathStep and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallScriptRunPathStep
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallScriptRunPathStep {
        return new CallScriptRunPathStep();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the edge property value. The edge that led here
     * @return string|null
    */
    public function getEdge(): ?string {
        return $this->edge;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'edge' => fn(ParseNode $n) => $o->setEdge($n->getStringValue()),
            'nodeId' => fn(ParseNode $n) => $o->setNodeId($n->getStringValue()),
        ];
    }

    /**
     * Gets the nodeId property value. The nodeId property
     * @return string|null
    */
    public function getNodeId(): ?string {
        return $this->nodeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('edge', $this->getEdge());
        $writer->writeStringValue('nodeId', $this->getNodeId());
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
     * Sets the at property value. The at property
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the edge property value. The edge that led here
     * @param string|null $value Value to set for the edge property.
    */
    public function setEdge(?string $value): void {
        $this->edge = $value;
    }

    /**
     * Sets the nodeId property value. The nodeId property
     * @param string|null $value Value to set for the nodeId property.
    */
    public function setNodeId(?string $value): void {
        $this->nodeId = $value;
    }

}
