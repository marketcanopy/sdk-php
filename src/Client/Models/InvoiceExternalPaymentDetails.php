<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceExternalPaymentDetails implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bankName The bankName property
    */
    private ?string $bankName = null;
    
    /**
     * @var string|null $notes The notes property
    */
    private ?string $notes = null;
    
    /**
     * @var string|null $payerName The payerName property
    */
    private ?string $payerName = null;
    
    /**
     * @var DateTime|null $receivedDate When the payment was received
    */
    private ?DateTime $receivedDate = null;
    
    /**
     * @var string|null $referenceNumber Check number, wire reference, ACH transaction id, etc.
    */
    private ?string $referenceNumber = null;
    
    /**
     * Instantiates a new InvoiceExternalPaymentDetails and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceExternalPaymentDetails
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceExternalPaymentDetails {
        return new InvoiceExternalPaymentDetails();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bankName property value. The bankName property
     * @return string|null
    */
    public function getBankName(): ?string {
        return $this->bankName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bankName' => fn(ParseNode $n) => $o->setBankName($n->getStringValue()),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'payerName' => fn(ParseNode $n) => $o->setPayerName($n->getStringValue()),
            'receivedDate' => fn(ParseNode $n) => $o->setReceivedDate($n->getDateTimeValue()),
            'referenceNumber' => fn(ParseNode $n) => $o->setReferenceNumber($n->getStringValue()),
        ];
    }

    /**
     * Gets the notes property value. The notes property
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the payerName property value. The payerName property
     * @return string|null
    */
    public function getPayerName(): ?string {
        return $this->payerName;
    }

    /**
     * Gets the receivedDate property value. When the payment was received
     * @return DateTime|null
    */
    public function getReceivedDate(): ?DateTime {
        return $this->receivedDate;
    }

    /**
     * Gets the referenceNumber property value. Check number, wire reference, ACH transaction id, etc.
     * @return string|null
    */
    public function getReferenceNumber(): ?string {
        return $this->referenceNumber;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bankName', $this->getBankName());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeStringValue('payerName', $this->getPayerName());
        $writer->writeDateTimeValue('receivedDate', $this->getReceivedDate());
        $writer->writeStringValue('referenceNumber', $this->getReferenceNumber());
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
     * Sets the bankName property value. The bankName property
     * @param string|null $value Value to set for the bankName property.
    */
    public function setBankName(?string $value): void {
        $this->bankName = $value;
    }

    /**
     * Sets the notes property value. The notes property
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the payerName property value. The payerName property
     * @param string|null $value Value to set for the payerName property.
    */
    public function setPayerName(?string $value): void {
        $this->payerName = $value;
    }

    /**
     * Sets the receivedDate property value. When the payment was received
     * @param DateTime|null $value Value to set for the receivedDate property.
    */
    public function setReceivedDate(?DateTime $value): void {
        $this->receivedDate = $value;
    }

    /**
     * Sets the referenceNumber property value. Check number, wire reference, ACH transaction id, etc.
     * @param string|null $value Value to set for the referenceNumber property.
    */
    public function setReferenceNumber(?string $value): void {
        $this->referenceNumber = $value;
    }

}
