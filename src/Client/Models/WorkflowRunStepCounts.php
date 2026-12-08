<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WorkflowRunStepCounts implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $completed The completed property
    */
    private ?float $completed = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var float|null $skipped The skipped property
    */
    private ?float $skipped = null;
    
    /**
     * Instantiates a new WorkflowRunStepCounts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkflowRunStepCounts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkflowRunStepCounts {
        return new WorkflowRunStepCounts();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the completed property value. The completed property
     * @return float|null
    */
    public function getCompleted(): ?float {
        return $this->completed;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'completed' => fn(ParseNode $n) => $o->setCompleted($n->getFloatValue()),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'skipped' => fn(ParseNode $n) => $o->setSkipped($n->getFloatValue()),
        ];
    }

    /**
     * Gets the skipped property value. The skipped property
     * @return float|null
    */
    public function getSkipped(): ?float {
        return $this->skipped;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('completed', $this->getCompleted());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeFloatValue('skipped', $this->getSkipped());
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
     * Sets the completed property value. The completed property
     * @param float|null $value Value to set for the completed property.
    */
    public function setCompleted(?float $value): void {
        $this->completed = $value;
    }

    /**
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the skipped property value. The skipped property
     * @param float|null $value Value to set for the skipped property.
    */
    public function setSkipped(?float $value): void {
        $this->skipped = $value;
    }

}
