<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortCheck implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $earliestRequestedDate The earliestRequestedDate property
    */
    private ?string $earliestRequestedDate = null;
    
    /**
     * @var string|null $latestRequestedDate The latestRequestedDate property
    */
    private ?string $latestRequestedDate = null;
    
    /**
     * @var array<PhoneNumberPortCheckNumber>|null $numbers The numbers property
    */
    private ?array $numbers = null;
    
    /**
     * @var PhoneNumberPortCheckTotals|null $totals What submitting the portable numbers charges, in minor units
    */
    private ?PhoneNumberPortCheckTotals $totals = null;
    
    /**
     * Instantiates a new PhoneNumberPortCheck and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortCheck
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortCheck {
        return new PhoneNumberPortCheck();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the earliestRequestedDate property value. The earliestRequestedDate property
     * @return string|null
    */
    public function getEarliestRequestedDate(): ?string {
        return $this->earliestRequestedDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'earliestRequestedDate' => fn(ParseNode $n) => $o->setEarliestRequestedDate($n->getStringValue()),
            'latestRequestedDate' => fn(ParseNode $n) => $o->setLatestRequestedDate($n->getStringValue()),
            'numbers' => fn(ParseNode $n) => $o->setNumbers($n->getCollectionOfObjectValues([PhoneNumberPortCheckNumber::class, 'createFromDiscriminatorValue'])),
            'totals' => fn(ParseNode $n) => $o->setTotals($n->getObjectValue([PhoneNumberPortCheckTotals::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the latestRequestedDate property value. The latestRequestedDate property
     * @return string|null
    */
    public function getLatestRequestedDate(): ?string {
        return $this->latestRequestedDate;
    }

    /**
     * Gets the numbers property value. The numbers property
     * @return array<PhoneNumberPortCheckNumber>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
    }

    /**
     * Gets the totals property value. What submitting the portable numbers charges, in minor units
     * @return PhoneNumberPortCheckTotals|null
    */
    public function getTotals(): ?PhoneNumberPortCheckTotals {
        return $this->totals;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('earliestRequestedDate', $this->getEarliestRequestedDate());
        $writer->writeStringValue('latestRequestedDate', $this->getLatestRequestedDate());
        $writer->writeCollectionOfObjectValues('numbers', $this->getNumbers());
        $writer->writeObjectValue('totals', $this->getTotals());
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
     * Sets the earliestRequestedDate property value. The earliestRequestedDate property
     * @param string|null $value Value to set for the earliestRequestedDate property.
    */
    public function setEarliestRequestedDate(?string $value): void {
        $this->earliestRequestedDate = $value;
    }

    /**
     * Sets the latestRequestedDate property value. The latestRequestedDate property
     * @param string|null $value Value to set for the latestRequestedDate property.
    */
    public function setLatestRequestedDate(?string $value): void {
        $this->latestRequestedDate = $value;
    }

    /**
     * Sets the numbers property value. The numbers property
     * @param array<PhoneNumberPortCheckNumber>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the totals property value. What submitting the portable numbers charges, in minor units
     * @param PhoneNumberPortCheckTotals|null $value Value to set for the totals property.
    */
    public function setTotals(?PhoneNumberPortCheckTotals $value): void {
        $this->totals = $value;
    }

}
