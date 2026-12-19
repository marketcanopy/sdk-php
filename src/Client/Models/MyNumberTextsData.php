<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MyNumberTextsData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var string|null $phoneNumberId The caller's work number, or null when they have none
    */
    private ?string $phoneNumberId = null;
    
    /**
     * @var MyNumberTextsData_smsVisibility|null $smsVisibility Who reads new text threads on the number: private (you and admins) or team
    */
    private ?MyNumberTextsData_smsVisibility $smsVisibility = null;
    
    /**
     * Instantiates a new MyNumberTextsData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MyNumberTextsData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MyNumberTextsData {
        return new MyNumberTextsData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'phoneNumberId' => fn(ParseNode $n) => $o->setPhoneNumberId($n->getStringValue()),
            'smsVisibility' => fn(ParseNode $n) => $o->setSmsVisibility($n->getEnumValue(MyNumberTextsData_smsVisibility::class)),
        ];
    }

    /**
     * Gets the phoneNumberId property value. The caller's work number, or null when they have none
     * @return string|null
    */
    public function getPhoneNumberId(): ?string {
        return $this->phoneNumberId;
    }

    /**
     * Gets the smsVisibility property value. Who reads new text threads on the number: private (you and admins) or team
     * @return MyNumberTextsData_smsVisibility|null
    */
    public function getSmsVisibility(): ?MyNumberTextsData_smsVisibility {
        return $this->smsVisibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeStringValue('phoneNumberId', $this->getPhoneNumberId());
        $writer->writeEnumValue('smsVisibility', $this->getSmsVisibility());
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
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the phoneNumberId property value. The caller's work number, or null when they have none
     * @param string|null $value Value to set for the phoneNumberId property.
    */
    public function setPhoneNumberId(?string $value): void {
        $this->phoneNumberId = $value;
    }

    /**
     * Sets the smsVisibility property value. Who reads new text threads on the number: private (you and admins) or team
     * @param MyNumberTextsData_smsVisibility|null $value Value to set for the smsVisibility property.
    */
    public function setSmsVisibility(?MyNumberTextsData_smsVisibility $value): void {
        $this->smsVisibility = $value;
    }

}
