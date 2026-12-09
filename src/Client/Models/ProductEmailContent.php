<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductEmailContent implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $carrierNonRenewal Carrier non-renewal: shown in the non-renewal notice and its reminder.
    */
    private ?string $carrierNonRenewal = null;
    
    /**
     * @var string|null $renewalReminderCardOnFile Renewal reminder, card on file: shown under the reminder text.
    */
    private ?string $renewalReminderCardOnFile = null;
    
    /**
     * @var string|null $renewalReminderNoCard Renewal reminder, no card on file: shown under the reminder text.
    */
    private ?string $renewalReminderNoCard = null;
    
    /**
     * Instantiates a new ProductEmailContent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductEmailContent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductEmailContent {
        return new ProductEmailContent();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrierNonRenewal property value. Carrier non-renewal: shown in the non-renewal notice and its reminder.
     * @return string|null
    */
    public function getCarrierNonRenewal(): ?string {
        return $this->carrierNonRenewal;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrierNonRenewal' => fn(ParseNode $n) => $o->setCarrierNonRenewal($n->getStringValue()),
            'renewalReminderCardOnFile' => fn(ParseNode $n) => $o->setRenewalReminderCardOnFile($n->getStringValue()),
            'renewalReminderNoCard' => fn(ParseNode $n) => $o->setRenewalReminderNoCard($n->getStringValue()),
        ];
    }

    /**
     * Gets the renewalReminderCardOnFile property value. Renewal reminder, card on file: shown under the reminder text.
     * @return string|null
    */
    public function getRenewalReminderCardOnFile(): ?string {
        return $this->renewalReminderCardOnFile;
    }

    /**
     * Gets the renewalReminderNoCard property value. Renewal reminder, no card on file: shown under the reminder text.
     * @return string|null
    */
    public function getRenewalReminderNoCard(): ?string {
        return $this->renewalReminderNoCard;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('carrierNonRenewal', $this->getCarrierNonRenewal());
        $writer->writeStringValue('renewalReminderCardOnFile', $this->getRenewalReminderCardOnFile());
        $writer->writeStringValue('renewalReminderNoCard', $this->getRenewalReminderNoCard());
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
     * Sets the carrierNonRenewal property value. Carrier non-renewal: shown in the non-renewal notice and its reminder.
     * @param string|null $value Value to set for the carrierNonRenewal property.
    */
    public function setCarrierNonRenewal(?string $value): void {
        $this->carrierNonRenewal = $value;
    }

    /**
     * Sets the renewalReminderCardOnFile property value. Renewal reminder, card on file: shown under the reminder text.
     * @param string|null $value Value to set for the renewalReminderCardOnFile property.
    */
    public function setRenewalReminderCardOnFile(?string $value): void {
        $this->renewalReminderCardOnFile = $value;
    }

    /**
     * Sets the renewalReminderNoCard property value. Renewal reminder, no card on file: shown under the reminder text.
     * @param string|null $value Value to set for the renewalReminderNoCard property.
    */
    public function setRenewalReminderNoCard(?string $value): void {
        $this->renewalReminderNoCard = $value;
    }

}
