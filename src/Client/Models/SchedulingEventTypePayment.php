<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SchedulingEventTypePayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var float|null $deposit For `deposit`: an amount, or use `depositPercent`
    */
    private ?float $deposit = null;
    
    /**
     * @var float|null $depositPercent For `deposit`: a part of the price
    */
    private ?float $depositPercent = null;
    
    /**
     * @var SchedulingEventTypePayment_kind|null $kind `card` keeps a card and charges nothing, `deposit` takes a part now, `full` takes the price now
    */
    private ?SchedulingEventTypePayment_kind $kind = null;
    
    /**
     * @var float|null $noShowFee What may be charged when a visitor does not show up. Never charged on its own.
    */
    private ?float $noShowFee = null;
    
    /**
     * @var bool|null $offerFullPayment For `deposit`: also offer to pay it all now
    */
    private ?bool $offerFullPayment = null;
    
    /**
     * @var float|null $price What the appointment costs; 0 only for `card`
    */
    private ?float $price = null;
    
    /**
     * @var float|null $refundHours A visitor who cancels at least this many hours before gets their money back. Left out, nothing is given back.
    */
    private ?float $refundHours = null;
    
    /**
     * Instantiates a new SchedulingEventTypePayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
        $this->setOfferFullPayment(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SchedulingEventTypePayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SchedulingEventTypePayment {
        return new SchedulingEventTypePayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the deposit property value. For `deposit`: an amount, or use `depositPercent`
     * @return float|null
    */
    public function getDeposit(): ?float {
        return $this->deposit;
    }

    /**
     * Gets the depositPercent property value. For `deposit`: a part of the price
     * @return float|null
    */
    public function getDepositPercent(): ?float {
        return $this->depositPercent;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'deposit' => fn(ParseNode $n) => $o->setDeposit($n->getFloatValue()),
            'depositPercent' => fn(ParseNode $n) => $o->setDepositPercent($n->getFloatValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SchedulingEventTypePayment_kind::class)),
            'noShowFee' => fn(ParseNode $n) => $o->setNoShowFee($n->getFloatValue()),
            'offerFullPayment' => fn(ParseNode $n) => $o->setOfferFullPayment($n->getBooleanValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'refundHours' => fn(ParseNode $n) => $o->setRefundHours($n->getFloatValue()),
        ];
    }

    /**
     * Gets the kind property value. `card` keeps a card and charges nothing, `deposit` takes a part now, `full` takes the price now
     * @return SchedulingEventTypePayment_kind|null
    */
    public function getKind(): ?SchedulingEventTypePayment_kind {
        return $this->kind;
    }

    /**
     * Gets the noShowFee property value. What may be charged when a visitor does not show up. Never charged on its own.
     * @return float|null
    */
    public function getNoShowFee(): ?float {
        return $this->noShowFee;
    }

    /**
     * Gets the offerFullPayment property value. For `deposit`: also offer to pay it all now
     * @return bool|null
    */
    public function getOfferFullPayment(): ?bool {
        return $this->offerFullPayment;
    }

    /**
     * Gets the price property value. What the appointment costs; 0 only for `card`
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the refundHours property value. A visitor who cancels at least this many hours before gets their money back. Left out, nothing is given back.
     * @return float|null
    */
    public function getRefundHours(): ?float {
        return $this->refundHours;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeFloatValue('deposit', $this->getDeposit());
        $writer->writeFloatValue('depositPercent', $this->getDepositPercent());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeFloatValue('noShowFee', $this->getNoShowFee());
        $writer->writeBooleanValue('offerFullPayment', $this->getOfferFullPayment());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeFloatValue('refundHours', $this->getRefundHours());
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
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the deposit property value. For `deposit`: an amount, or use `depositPercent`
     * @param float|null $value Value to set for the deposit property.
    */
    public function setDeposit(?float $value): void {
        $this->deposit = $value;
    }

    /**
     * Sets the depositPercent property value. For `deposit`: a part of the price
     * @param float|null $value Value to set for the depositPercent property.
    */
    public function setDepositPercent(?float $value): void {
        $this->depositPercent = $value;
    }

    /**
     * Sets the kind property value. `card` keeps a card and charges nothing, `deposit` takes a part now, `full` takes the price now
     * @param SchedulingEventTypePayment_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SchedulingEventTypePayment_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the noShowFee property value. What may be charged when a visitor does not show up. Never charged on its own.
     * @param float|null $value Value to set for the noShowFee property.
    */
    public function setNoShowFee(?float $value): void {
        $this->noShowFee = $value;
    }

    /**
     * Sets the offerFullPayment property value. For `deposit`: also offer to pay it all now
     * @param bool|null $value Value to set for the offerFullPayment property.
    */
    public function setOfferFullPayment(?bool $value): void {
        $this->offerFullPayment = $value;
    }

    /**
     * Sets the price property value. What the appointment costs; 0 only for `card`
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the refundHours property value. A visitor who cancels at least this many hours before gets their money back. Left out, nothing is given back.
     * @param float|null $value Value to set for the refundHours property.
    */
    public function setRefundHours(?float $value): void {
        $this->refundHours = $value;
    }

}
