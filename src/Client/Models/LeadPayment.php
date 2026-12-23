<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LeadPayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $checkoutId The checkoutId property
    */
    private ?string $checkoutId = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var DateTime|null $heldAt The heldAt property
    */
    private ?DateTime $heldAt = null;
    
    /**
     * @var array<LeadPaymentLine>|null $lines The lines property
    */
    private ?array $lines = null;
    
    /**
     * @var string|null $methodLabel The methodLabel property
    */
    private ?string $methodLabel = null;
    
    /**
     * @var DateTime|null $paidAt The paidAt property
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var float|null $refundedTotal In cents
    */
    private ?float $refundedTotal = null;
    
    /**
     * @var LeadPayment_status|null $status The status property
    */
    private ?LeadPayment_status $status = null;
    
    /**
     * @var float|null $total In cents
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new LeadPayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadPayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadPayment {
        return new LeadPayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkoutId property value. The checkoutId property
     * @return string|null
    */
    public function getCheckoutId(): ?string {
        return $this->checkoutId;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkoutId' => fn(ParseNode $n) => $o->setCheckoutId($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'heldAt' => fn(ParseNode $n) => $o->setHeldAt($n->getDateTimeValue()),
            'lines' => fn(ParseNode $n) => $o->setLines($n->getCollectionOfObjectValues([LeadPaymentLine::class, 'createFromDiscriminatorValue'])),
            'methodLabel' => fn(ParseNode $n) => $o->setMethodLabel($n->getStringValue()),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'refundedTotal' => fn(ParseNode $n) => $o->setRefundedTotal($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(LeadPayment_status::class)),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the heldAt property value. The heldAt property
     * @return DateTime|null
    */
    public function getHeldAt(): ?DateTime {
        return $this->heldAt;
    }

    /**
     * Gets the lines property value. The lines property
     * @return array<LeadPaymentLine>|null
    */
    public function getLines(): ?array {
        return $this->lines;
    }

    /**
     * Gets the methodLabel property value. The methodLabel property
     * @return string|null
    */
    public function getMethodLabel(): ?string {
        return $this->methodLabel;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the refundedTotal property value. In cents
     * @return float|null
    */
    public function getRefundedTotal(): ?float {
        return $this->refundedTotal;
    }

    /**
     * Gets the status property value. The status property
     * @return LeadPayment_status|null
    */
    public function getStatus(): ?LeadPayment_status {
        return $this->status;
    }

    /**
     * Gets the total property value. In cents
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('checkoutId', $this->getCheckoutId());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeDateTimeValue('heldAt', $this->getHeldAt());
        $writer->writeCollectionOfObjectValues('lines', $this->getLines());
        $writer->writeStringValue('methodLabel', $this->getMethodLabel());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeFloatValue('refundedTotal', $this->getRefundedTotal());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the checkoutId property value. The checkoutId property
     * @param string|null $value Value to set for the checkoutId property.
    */
    public function setCheckoutId(?string $value): void {
        $this->checkoutId = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the heldAt property value. The heldAt property
     * @param DateTime|null $value Value to set for the heldAt property.
    */
    public function setHeldAt(?DateTime $value): void {
        $this->heldAt = $value;
    }

    /**
     * Sets the lines property value. The lines property
     * @param array<LeadPaymentLine>|null $value Value to set for the lines property.
    */
    public function setLines(?array $value): void {
        $this->lines = $value;
    }

    /**
     * Sets the methodLabel property value. The methodLabel property
     * @param string|null $value Value to set for the methodLabel property.
    */
    public function setMethodLabel(?string $value): void {
        $this->methodLabel = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the refundedTotal property value. In cents
     * @param float|null $value Value to set for the refundedTotal property.
    */
    public function setRefundedTotal(?float $value): void {
        $this->refundedTotal = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param LeadPayment_status|null $value Value to set for the status property.
    */
    public function setStatus(?LeadPayment_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the total property value. In cents
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
