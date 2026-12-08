<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortDocuments implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortDocument|null $bill The bill property
    */
    private ?PhoneNumberPortDocument $bill = null;
    
    /**
     * @var PhoneNumberPortDocument|null $loa The loa property
    */
    private ?PhoneNumberPortDocument $loa = null;
    
    /**
     * Instantiates a new PhoneNumberPortDocuments and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortDocuments
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortDocuments {
        return new PhoneNumberPortDocuments();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bill property value. The bill property
     * @return PhoneNumberPortDocument|null
    */
    public function getBill(): ?PhoneNumberPortDocument {
        return $this->bill;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bill' => fn(ParseNode $n) => $o->setBill($n->getObjectValue([PhoneNumberPortDocument::class, 'createFromDiscriminatorValue'])),
            'loa' => fn(ParseNode $n) => $o->setLoa($n->getObjectValue([PhoneNumberPortDocument::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the loa property value. The loa property
     * @return PhoneNumberPortDocument|null
    */
    public function getLoa(): ?PhoneNumberPortDocument {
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
     * Sets the bill property value. The bill property
     * @param PhoneNumberPortDocument|null $value Value to set for the bill property.
    */
    public function setBill(?PhoneNumberPortDocument $value): void {
        $this->bill = $value;
    }

    /**
     * Sets the loa property value. The loa property
     * @param PhoneNumberPortDocument|null $value Value to set for the loa property.
    */
    public function setLoa(?PhoneNumberPortDocument $value): void {
        $this->loa = $value;
    }

}
