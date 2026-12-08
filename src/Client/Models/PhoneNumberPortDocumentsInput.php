<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortDocumentsInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortDocumentsInput_bill|null $bill A recent bill from the losing carrier (`fileType` phone_number_port_bill). Required at submit.
    */
    private ?PhoneNumberPortDocumentsInput_bill $bill = null;
    
    /**
     * @var PhoneNumberPortDocumentsInput_loa|null $loa A signed letter of authorization (`fileType` phone_number_port_loa), when the carrier wants one.
    */
    private ?PhoneNumberPortDocumentsInput_loa $loa = null;
    
    /**
     * Instantiates a new PhoneNumberPortDocumentsInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortDocumentsInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortDocumentsInput {
        return new PhoneNumberPortDocumentsInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bill property value. A recent bill from the losing carrier (`fileType` phone_number_port_bill). Required at submit.
     * @return PhoneNumberPortDocumentsInput_bill|null
    */
    public function getBill(): ?PhoneNumberPortDocumentsInput_bill {
        return $this->bill;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bill' => fn(ParseNode $n) => $o->setBill($n->getObjectValue([PhoneNumberPortDocumentsInput_bill::class, 'createFromDiscriminatorValue'])),
            'loa' => fn(ParseNode $n) => $o->setLoa($n->getObjectValue([PhoneNumberPortDocumentsInput_loa::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the loa property value. A signed letter of authorization (`fileType` phone_number_port_loa), when the carrier wants one.
     * @return PhoneNumberPortDocumentsInput_loa|null
    */
    public function getLoa(): ?PhoneNumberPortDocumentsInput_loa {
        return $this->loa;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('bill', $this->getBill());
        $writer->writeObjectValue('loa', $this->getLoa());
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
     * Sets the bill property value. A recent bill from the losing carrier (`fileType` phone_number_port_bill). Required at submit.
     * @param PhoneNumberPortDocumentsInput_bill|null $value Value to set for the bill property.
    */
    public function setBill(?PhoneNumberPortDocumentsInput_bill $value): void {
        $this->bill = $value;
    }

    /**
     * Sets the loa property value. A signed letter of authorization (`fileType` phone_number_port_loa), when the carrier wants one.
     * @param PhoneNumberPortDocumentsInput_loa|null $value Value to set for the loa property.
    */
    public function setLoa(?PhoneNumberPortDocumentsInput_loa $value): void {
        $this->loa = $value;
    }

}
