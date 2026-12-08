<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ValidateFieldSetAnswersResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ValidateFieldSetAnswersResponse_computedValues|null $computedValues The computedValues property
    */
    private ?ValidateFieldSetAnswersResponse_computedValues $computedValues = null;
    
    /**
     * @var array<FieldSetValidationError>|null $errors The errors property
    */
    private ?array $errors = null;
    
    /**
     * @var ValidateFieldSetAnswersResponse_normalizedAnswers|null $normalizedAnswers The normalizedAnswers property
    */
    private ?ValidateFieldSetAnswersResponse_normalizedAnswers $normalizedAnswers = null;
    
    /**
     * @var bool|null $valid The valid property
    */
    private ?bool $valid = null;
    
    /**
     * @var array<string>|null $warnings The warnings property
    */
    private ?array $warnings = null;
    
    /**
     * Instantiates a new ValidateFieldSetAnswersResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ValidateFieldSetAnswersResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ValidateFieldSetAnswersResponse {
        return new ValidateFieldSetAnswersResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the computedValues property value. The computedValues property
     * @return ValidateFieldSetAnswersResponse_computedValues|null
    */
    public function getComputedValues(): ?ValidateFieldSetAnswersResponse_computedValues {
        return $this->computedValues;
    }

    /**
     * Gets the errors property value. The errors property
     * @return array<FieldSetValidationError>|null
    */
    public function getErrors(): ?array {
        return $this->errors;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'computedValues' => fn(ParseNode $n) => $o->setComputedValues($n->getObjectValue([ValidateFieldSetAnswersResponse_computedValues::class, 'createFromDiscriminatorValue'])),
            'errors' => fn(ParseNode $n) => $o->setErrors($n->getCollectionOfObjectValues([FieldSetValidationError::class, 'createFromDiscriminatorValue'])),
            'normalizedAnswers' => fn(ParseNode $n) => $o->setNormalizedAnswers($n->getObjectValue([ValidateFieldSetAnswersResponse_normalizedAnswers::class, 'createFromDiscriminatorValue'])),
            'valid' => fn(ParseNode $n) => $o->setValid($n->getBooleanValue()),
            'warnings' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setWarnings($val);
            },
        ];
    }

    /**
     * Gets the normalizedAnswers property value. The normalizedAnswers property
     * @return ValidateFieldSetAnswersResponse_normalizedAnswers|null
    */
    public function getNormalizedAnswers(): ?ValidateFieldSetAnswersResponse_normalizedAnswers {
        return $this->normalizedAnswers;
    }

    /**
     * Gets the valid property value. The valid property
     * @return bool|null
    */
    public function getValid(): ?bool {
        return $this->valid;
    }

    /**
     * Gets the warnings property value. The warnings property
     * @return array<string>|null
    */
    public function getWarnings(): ?array {
        return $this->warnings;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('computedValues', $this->getComputedValues());
        $writer->writeCollectionOfObjectValues('errors', $this->getErrors());
        $writer->writeObjectValue('normalizedAnswers', $this->getNormalizedAnswers());
        $writer->writeBooleanValue('valid', $this->getValid());
        $writer->writeCollectionOfPrimitiveValues('warnings', $this->getWarnings());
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
     * Sets the computedValues property value. The computedValues property
     * @param ValidateFieldSetAnswersResponse_computedValues|null $value Value to set for the computedValues property.
    */
    public function setComputedValues(?ValidateFieldSetAnswersResponse_computedValues $value): void {
        $this->computedValues = $value;
    }

    /**
     * Sets the errors property value. The errors property
     * @param array<FieldSetValidationError>|null $value Value to set for the errors property.
    */
    public function setErrors(?array $value): void {
        $this->errors = $value;
    }

    /**
     * Sets the normalizedAnswers property value. The normalizedAnswers property
     * @param ValidateFieldSetAnswersResponse_normalizedAnswers|null $value Value to set for the normalizedAnswers property.
    */
    public function setNormalizedAnswers(?ValidateFieldSetAnswersResponse_normalizedAnswers $value): void {
        $this->normalizedAnswers = $value;
    }

    /**
     * Sets the valid property value. The valid property
     * @param bool|null $value Value to set for the valid property.
    */
    public function setValid(?bool $value): void {
        $this->valid = $value;
    }

    /**
     * Sets the warnings property value. The warnings property
     * @param array<string>|null $value Value to set for the warnings property.
    */
    public function setWarnings(?array $value): void {
        $this->warnings = $value;
    }

}
