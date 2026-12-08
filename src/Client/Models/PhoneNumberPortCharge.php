<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortCharge implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $monthlyMinor The first month; zero for a plan-funded number
    */
    private ?float $monthlyMinor = null;
    
    /**
     * @var float|null $setupMinor The setupMinor property
    */
    private ?float $setupMinor = null;
    
    /**
     * Instantiates a new PhoneNumberPortCharge and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortCharge
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortCharge {
        return new PhoneNumberPortCharge();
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
            'monthlyMinor' => fn(ParseNode $n) => $o->setMonthlyMinor($n->getFloatValue()),
            'setupMinor' => fn(ParseNode $n) => $o->setSetupMinor($n->getFloatValue()),
        ];
    }

    /**
     * Gets the monthlyMinor property value. The first month; zero for a plan-funded number
     * @return float|null
    */
    public function getMonthlyMinor(): ?float {
        return $this->monthlyMinor;
    }

    /**
     * Gets the setupMinor property value. The setupMinor property
     * @return float|null
    */
    public function getSetupMinor(): ?float {
        return $this->setupMinor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('monthlyMinor', $this->getMonthlyMinor());
        $writer->writeFloatValue('setupMinor', $this->getSetupMinor());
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
     * Sets the monthlyMinor property value. The first month; zero for a plan-funded number
     * @param float|null $value Value to set for the monthlyMinor property.
    */
    public function setMonthlyMinor(?float $value): void {
        $this->monthlyMinor = $value;
    }

    /**
     * Sets the setupMinor property value. The setupMinor property
     * @param float|null $value Value to set for the setupMinor property.
    */
    public function setSetupMinor(?float $value): void {
        $this->setupMinor = $value;
    }

}
