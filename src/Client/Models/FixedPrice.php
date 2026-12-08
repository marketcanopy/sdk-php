<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FixedPrice implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Price amount in minor units not assumed
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $currency ISO currency code
    */
    private ?string $currency = null;
    
    /**
     * @var DateTime|null $effectiveDate Optional effective date for this fixed price
    */
    private ?DateTime $effectiveDate = null;
    
    /**
     * @var DateTime|null $expirationDate Optional expiration date for this fixed price
    */
    private ?DateTime $expirationDate = null;
    
    /**
     * @var string|null $termName Term name this price applies to (must match ProductTerm.name)
    */
    private ?string $termName = null;
    
    /**
     * Instantiates a new FixedPrice and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FixedPrice
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FixedPrice {
        return new FixedPrice();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Price amount in minor units not assumed
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the currency property value. ISO currency code
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the effectiveDate property value. Optional effective date for this fixed price
     * @return DateTime|null
    */
    public function getEffectiveDate(): ?DateTime {
        return $this->effectiveDate;
    }

    /**
     * Gets the expirationDate property value. Optional expiration date for this fixed price
     * @return DateTime|null
    */
    public function getExpirationDate(): ?DateTime {
        return $this->expirationDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'effectiveDate' => fn(ParseNode $n) => $o->setEffectiveDate($n->getDateTimeValue()),
            'expirationDate' => fn(ParseNode $n) => $o->setExpirationDate($n->getDateTimeValue()),
            'termName' => fn(ParseNode $n) => $o->setTermName($n->getStringValue()),
        ];
    }

    /**
     * Gets the termName property value. Term name this price applies to (must match ProductTerm.name)
     * @return string|null
    */
    public function getTermName(): ?string {
        return $this->termName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeDateTimeValue('effectiveDate', $this->getEffectiveDate());
        $writer->writeDateTimeValue('expirationDate', $this->getExpirationDate());
        $writer->writeStringValue('termName', $this->getTermName());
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
     * Sets the amount property value. Price amount in minor units not assumed
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the currency property value. ISO currency code
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the effectiveDate property value. Optional effective date for this fixed price
     * @param DateTime|null $value Value to set for the effectiveDate property.
    */
    public function setEffectiveDate(?DateTime $value): void {
        $this->effectiveDate = $value;
    }

    /**
     * Sets the expirationDate property value. Optional expiration date for this fixed price
     * @param DateTime|null $value Value to set for the expirationDate property.
    */
    public function setExpirationDate(?DateTime $value): void {
        $this->expirationDate = $value;
    }

    /**
     * Sets the termName property value. Term name this price applies to (must match ProductTerm.name)
     * @param string|null $value Value to set for the termName property.
    */
    public function setTermName(?string $value): void {
        $this->termName = $value;
    }

}
