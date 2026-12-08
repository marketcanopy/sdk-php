<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowNodePosition implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $x The x property
    */
    private ?float $x = null;
    
    /**
     * @var float|null $y The y property
    */
    private ?float $y = null;
    
    /**
     * Instantiates a new WorkflowNodePosition and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowNodePosition
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowNodePosition {
        return new WorkflowNodePosition();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'x' => fn(ParseNode $n) => $o->setX($n->getFloatValue()),
            'y' => fn(ParseNode $n) => $o->setY($n->getFloatValue()),
        ];
    }

    /**
     * Gets the x property value. The x property
     * @return float|null
    */
    public function getX(): ?float {
        return $this->x;
    }

    /**
     * Gets the y property value. The y property
     * @return float|null
    */
    public function getY(): ?float {
        return $this->y;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('x', $this->getX());
        $writer->writeFloatValue('y', $this->getY());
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
     * Sets the x property value. The x property
     * @param float|null $value Value to set for the x property.
    */
    public function setX(?float $value): void {
        $this->x = $value;
    }

    /**
     * Sets the y property value. The y property
     * @param float|null $value Value to set for the y property.
    */
    public function setY(?float $value): void {
        $this->y = $value;
    }

}
