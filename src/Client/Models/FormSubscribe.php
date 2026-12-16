<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormSubscribe implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var string|null $label The checkbox label
    */
    private ?string $label = null;
    
    /**
     * @var string|null $subscriptionTypeId The subscription type a ticked box signs up to (the organization's default when unset)
    */
    private ?string $subscriptionTypeId = null;
    
    /**
     * Instantiates a new FormSubscribe and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEnabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormSubscribe
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormSubscribe {
        return new FormSubscribe();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'subscriptionTypeId' => fn(ParseNode $n) => $o->setSubscriptionTypeId($n->getStringValue()),
        ];
    }

    /**
     * Gets the label property value. The checkbox label
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the subscriptionTypeId property value. The subscription type a ticked box signs up to (the organization's default when unset)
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
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeStringValue('label', $this->getLabel());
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the label property value. The checkbox label
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the subscriptionTypeId property value. The subscription type a ticked box signs up to (the organization's default when unset)
     * @param string|null $value Value to set for the subscriptionTypeId property.
    */
    public function setSubscriptionTypeId(?string $value): void {
        $this->subscriptionTypeId = $value;
    }

}
