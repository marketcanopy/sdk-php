<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteHostingBillingResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteHostingBillingResponse_edition|null $edition The edition property
    */
    private ?SiteHostingBillingResponse_edition $edition = null;
    
    /**
     * @var string|null $orderId The orderId property
    */
    private ?string $orderId = null;
    
    /**
     * @var string|null $reason The reason property
    */
    private ?string $reason = null;
    
    /**
     * @var DateTime|null $since The since property
    */
    private ?DateTime $since = null;
    
    /**
     * @var SiteHostingBillingResponse_state|null $state The state property
    */
    private ?SiteHostingBillingResponse_state $state = null;
    
    /**
     * @var string|null $subscriptionId The subscriptionId property
    */
    private ?string $subscriptionId = null;
    
    /**
     * Instantiates a new SiteHostingBillingResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteHostingBillingResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteHostingBillingResponse {
        return new SiteHostingBillingResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the edition property value. The edition property
     * @return SiteHostingBillingResponse_edition|null
    */
    public function getEdition(): ?SiteHostingBillingResponse_edition {
        return $this->edition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'edition' => fn(ParseNode $n) => $o->setEdition($n->getEnumValue(SiteHostingBillingResponse_edition::class)),
            'orderId' => fn(ParseNode $n) => $o->setOrderId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'since' => fn(ParseNode $n) => $o->setSince($n->getDateTimeValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(SiteHostingBillingResponse_state::class)),
            'subscriptionId' => fn(ParseNode $n) => $o->setSubscriptionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the orderId property value. The orderId property
     * @return string|null
    */
    public function getOrderId(): ?string {
        return $this->orderId;
    }

    /**
     * Gets the reason property value. The reason property
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the since property value. The since property
     * @return DateTime|null
    */
    public function getSince(): ?DateTime {
        return $this->since;
    }

    /**
     * Gets the state property value. The state property
     * @return SiteHostingBillingResponse_state|null
    */
    public function getState(): ?SiteHostingBillingResponse_state {
        return $this->state;
    }

    /**
     * Gets the subscriptionId property value. The subscriptionId property
     * @return string|null
    */
    public function getSubscriptionId(): ?string {
        return $this->subscriptionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('edition', $this->getEdition());
        $writer->writeStringValue('orderId', $this->getOrderId());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeDateTimeValue('since', $this->getSince());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('subscriptionId', $this->getSubscriptionId());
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
     * Sets the edition property value. The edition property
     * @param SiteHostingBillingResponse_edition|null $value Value to set for the edition property.
    */
    public function setEdition(?SiteHostingBillingResponse_edition $value): void {
        $this->edition = $value;
    }

    /**
     * Sets the orderId property value. The orderId property
     * @param string|null $value Value to set for the orderId property.
    */
    public function setOrderId(?string $value): void {
        $this->orderId = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the since property value. The since property
     * @param DateTime|null $value Value to set for the since property.
    */
    public function setSince(?DateTime $value): void {
        $this->since = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param SiteHostingBillingResponse_state|null $value Value to set for the state property.
    */
    public function setState(?SiteHostingBillingResponse_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the subscriptionId property value. The subscriptionId property
     * @param string|null $value Value to set for the subscriptionId property.
    */
    public function setSubscriptionId(?string $value): void {
        $this->subscriptionId = $value;
    }

}
