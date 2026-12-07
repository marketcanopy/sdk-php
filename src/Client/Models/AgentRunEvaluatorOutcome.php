<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AgentRunEvaluatorOutcome implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $evaluatorKey The evaluatorKey property
    */
    private ?string $evaluatorKey = null;
    
    /**
     * @var AgentRunEvaluatorOutcome_outcome|null $outcome The outcome property
    */
    private ?AgentRunEvaluatorOutcome_outcome $outcome = null;
    
    /**
     * Instantiates a new AgentRunEvaluatorOutcome and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AgentRunEvaluatorOutcome
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AgentRunEvaluatorOutcome {
        return new AgentRunEvaluatorOutcome();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the evaluatorKey property value. The evaluatorKey property
     * @return string|null
    */
    public function getEvaluatorKey(): ?string {
        return $this->evaluatorKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'evaluatorKey' => fn(ParseNode $n) => $o->setEvaluatorKey($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(AgentRunEvaluatorOutcome_outcome::class)),
        ];
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return AgentRunEvaluatorOutcome_outcome|null
    */
    public function getOutcome(): ?AgentRunEvaluatorOutcome_outcome {
        return $this->outcome;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('evaluatorKey', $this->getEvaluatorKey());
        $writer->writeEnumValue('outcome', $this->getOutcome());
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
     * Sets the evaluatorKey property value. The evaluatorKey property
     * @param string|null $value Value to set for the evaluatorKey property.
    */
    public function setEvaluatorKey(?string $value): void {
        $this->evaluatorKey = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param AgentRunEvaluatorOutcome_outcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?AgentRunEvaluatorOutcome_outcome $value): void {
        $this->outcome = $value;
    }

}
