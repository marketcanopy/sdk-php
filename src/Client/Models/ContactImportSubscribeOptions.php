<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactImportSubscribeOptions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $attested Must be true: you confirm every address in the file consented this way
    */
    private ?bool $attested = null;
    
    /**
     * @var ContactImportSubscribeOptions_consentSource|null $consentSource How these addresses consented. You attest to it; it is stored on every row the import subscribes.
    */
    private ?ContactImportSubscribeOptions_consentSource $consentSource = null;
    
    /**
     * @var string|null $subscriptionTypeId Subscription type; the organization's default when absent
    */
    private ?string $subscriptionTypeId = null;
    
    /**
     * Instantiates a new ContactImportSubscribeOptions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactImportSubscribeOptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactImportSubscribeOptions {
        return new ContactImportSubscribeOptions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attested property value. Must be true: you confirm every address in the file consented this way
     * @return bool|null
    */
    public function getAttested(): ?bool {
        return $this->attested;
    }

    /**
     * Gets the consentSource property value. How these addresses consented. You attest to it; it is stored on every row the import subscribes.
     * @return ContactImportSubscribeOptions_consentSource|null
    */
    public function getConsentSource(): ?ContactImportSubscribeOptions_consentSource {
        return $this->consentSource;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attested' => fn(ParseNode $n) => $o->setAttested($n->getBooleanValue()),
            'consentSource' => fn(ParseNode $n) => $o->setConsentSource($n->getEnumValue(ContactImportSubscribeOptions_consentSource::class)),
            'subscriptionTypeId' => fn(ParseNode $n) => $o->setSubscriptionTypeId($n->getStringValue()),
        ];
    }

    /**
     * Gets the subscriptionTypeId property value. Subscription type; the organization's default when absent
     * @return string|null
    */
    public function getSubscriptionTypeId(): ?string {
        return $this->subscriptionTypeId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('attested', $this->getAttested());
        $writer->writeEnumValue('consentSource', $this->getConsentSource());
        $writer->writeStringValue('subscriptionTypeId', $this->getSubscriptionTypeId());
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
     * Sets the attested property value. Must be true: you confirm every address in the file consented this way
     * @param bool|null $value Value to set for the attested property.
    */
    public function setAttested(?bool $value): void {
        $this->attested = $value;
    }

    /**
     * Sets the consentSource property value. How these addresses consented. You attest to it; it is stored on every row the import subscribes.
     * @param ContactImportSubscribeOptions_consentSource|null $value Value to set for the consentSource property.
    */
    public function setConsentSource(?ContactImportSubscribeOptions_consentSource $value): void {
        $this->consentSource = $value;
    }

    /**
     * Sets the subscriptionTypeId property value. Subscription type; the organization's default when absent
     * @param string|null $value Value to set for the subscriptionTypeId property.
    */
    public function setSubscriptionTypeId(?string $value): void {
        $this->subscriptionTypeId = $value;
    }

}
