<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TermFinancingInstallment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Installment amount in monetary units
    */
    private ?float $amount = null;
    
    /**
     * @var DateTime|null $dueAt When this installment is due
    */
    private ?DateTime $dueAt = null;
    
    /**
     * @var float|null $number 1-based installment number
    */
    private ?float $number = null;
    
    /**
     * @var TermFinancingInstallment_status|null $status Installment lifecycle status. Defaults to 'scheduled' until external updates arrive.
    */
    private ?TermFinancingInstallment_status $status = null;
    
    /**
     * Instantiates a new TermFinancingInstallment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TermFinancingInstallment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TermFinancingInstallment {
        return new TermFinancingInstallment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Installment amount in monetary units
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the dueAt property value. When this installment is due
     * @return DateTime|null
    */
    public function getDueAt(): ?DateTime {
        return $this->dueAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'dueAt' => fn(ParseNode $n) => $o->setDueAt($n->getDateTimeValue()),
            'number' => fn(ParseNode $n) => $o->setNumber($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TermFinancingInstallment_status::class)),
        ];
    }

    /**
     * Gets the number property value. 1-based installment number
     * @return float|null
    */
    public function getNumber(): ?float {
        return $this->number;
    }

    /**
     * Gets the status property value. Installment lifecycle status. Defaults to 'scheduled' until external updates arrive.
     * @return TermFinancingInstallment_status|null
    */
    public function getStatus(): ?TermFinancingInstallment_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeDateTimeValue('dueAt', $this->getDueAt());
        $writer->writeFloatValue('number', $this->getNumber());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the amount property value. Installment amount in monetary units
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the dueAt property value. When this installment is due
     * @param DateTime|null $value Value to set for the dueAt property.
    */
    public function setDueAt(?DateTime $value): void {
        $this->dueAt = $value;
    }

    /**
     * Sets the number property value. 1-based installment number
     * @param float|null $value Value to set for the number property.
    */
    public function setNumber(?float $value): void {
        $this->number = $value;
    }

    /**
     * Sets the status property value. Installment lifecycle status. Defaults to 'scheduled' until external updates arrive.
     * @param TermFinancingInstallment_status|null $value Value to set for the status property.
    */
    public function setStatus(?TermFinancingInstallment_status $value): void {
        $this->status = $value;
    }

}
