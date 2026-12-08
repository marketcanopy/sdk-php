<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RateDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $denominator The denominator property
    */
    private ?float $denominator = null;
    
    /**
     * @var float|null $numerator The numerator property
    */
    private ?float $numerator = null;
    
    /**
     * @var float|null $rate The rate property
    */
    private ?float $rate = null;
    
    /**
     * Instantiates a new RateDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RateDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RateDto {
        return new RateDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the denominator property value. The denominator property
     * @return float|null
    */
    public function getDenominator(): ?float {
        return $this->denominator;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'denominator' => fn(ParseNode $n) => $o->setDenominator($n->getFloatValue()),
            'numerator' => fn(ParseNode $n) => $o->setNumerator($n->getFloatValue()),
            'rate' => fn(ParseNode $n) => $o->setRate($n->getFloatValue()),
        ];
    }

    /**
     * Gets the numerator property value. The numerator property
     * @return float|null
    */
    public function getNumerator(): ?float {
        return $this->numerator;
    }

    /**
     * Gets the rate property value. The rate property
     * @return float|null
    */
    public function getRate(): ?float {
        return $this->rate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('denominator', $this->getDenominator());
        $writer->writeFloatValue('numerator', $this->getNumerator());
        $writer->writeFloatValue('rate', $this->getRate());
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
     * Sets the denominator property value. The denominator property
     * @param float|null $value Value to set for the denominator property.
    */
    public function setDenominator(?float $value): void {
        $this->denominator = $value;
    }

    /**
     * Sets the numerator property value. The numerator property
     * @param float|null $value Value to set for the numerator property.
    */
    public function setNumerator(?float $value): void {
        $this->numerator = $value;
    }

    /**
     * Sets the rate property value. The rate property
     * @param float|null $value Value to set for the rate property.
    */
    public function setRate(?float $value): void {
        $this->rate = $value;
    }

}
