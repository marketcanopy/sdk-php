<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ValidateFieldSetAnswers implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ValidateFieldSetAnswers_answers|null $answers The answers property
    */
    private ?ValidateFieldSetAnswers_answers $answers = null;
    
    /**
     * @var string|null $stageId Optional stageId used for progressive requiredness (recommended).
    */
    private ?string $stageId = null;
    
    /**
     * Instantiates a new ValidateFieldSetAnswers and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ValidateFieldSetAnswers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ValidateFieldSetAnswers {
        return new ValidateFieldSetAnswers();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answers property value. The answers property
     * @return ValidateFieldSetAnswers_answers|null
    */
    public function getAnswers(): ?ValidateFieldSetAnswers_answers {
        return $this->answers;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([ValidateFieldSetAnswers_answers::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
        ];
    }

    /**
     * Gets the stageId property value. Optional stageId used for progressive requiredness (recommended).
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('answers', $this->getAnswers());
        $writer->writeStringValue('stageId', $this->getStageId());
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
     * Sets the answers property value. The answers property
     * @param ValidateFieldSetAnswers_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?ValidateFieldSetAnswers_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the stageId property value. Optional stageId used for progressive requiredness (recommended).
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

}
