<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RecordInvoicePayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Amount to record in cents. Defaults to the outstanding balance.
    */
    private ?float $amount = null;
    
    /**
     * @var InvoiceExternalPaymentDetails|null $externalPaymentDetails The externalPaymentDetails property
    */
    private ?InvoiceExternalPaymentDetails $externalPaymentDetails = null;
    
    /**
     * @var RecordInvoicePayment_tenderType|null $tenderType The tenderType property
    */
    private ?RecordInvoicePayment_tenderType $tenderType = null;
    
    /**
     * Instantiates a new RecordInvoicePayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RecordInvoicePayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RecordInvoicePayment {
        return new RecordInvoicePayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Amount to record in cents. Defaults to the outstanding balance.
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the externalPaymentDetails property value. The externalPaymentDetails property
     * @return InvoiceExternalPaymentDetails|null
    */
    public function getExternalPaymentDetails(): ?InvoiceExternalPaymentDetails {
        return $this->externalPaymentDetails;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'externalPaymentDetails' => fn(ParseNode $n) => $o->setExternalPaymentDetails($n->getObjectValue([InvoiceExternalPaymentDetails::class, 'createFromDiscriminatorValue'])),
            'tenderType' => fn(ParseNode $n) => $o->setTenderType($n->getEnumValue(RecordInvoicePayment_tenderType::class)),
        ];
    }

    /**
     * Gets the tenderType property value. The tenderType property
     * @return RecordInvoicePayment_tenderType|null
    */
    public function getTenderType(): ?RecordInvoicePayment_tenderType {
        return $this->tenderType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeObjectValue('externalPaymentDetails', $this->getExternalPaymentDetails());
        $writer->writeEnumValue('tenderType', $this->getTenderType());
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
     * Sets the amount property value. Amount to record in cents. Defaults to the outstanding balance.
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the externalPaymentDetails property value. The externalPaymentDetails property
     * @param InvoiceExternalPaymentDetails|null $value Value to set for the externalPaymentDetails property.
    */
    public function setExternalPaymentDetails(?InvoiceExternalPaymentDetails $value): void {
        $this->externalPaymentDetails = $value;
    }

    /**
     * Sets the tenderType property value. The tenderType property
     * @param RecordInvoicePayment_tenderType|null $value Value to set for the tenderType property.
    */
    public function setTenderType(?RecordInvoicePayment_tenderType $value): void {
        $this->tenderType = $value;
    }

}
