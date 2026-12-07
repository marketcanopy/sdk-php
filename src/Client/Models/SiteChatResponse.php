<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteChatResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $chatWidgetId Optional ChatWidget bound to this site (id; ADR-0088)
    */
    private ?string $chatWidgetId = null;
    
    /**
     * @var bool|null $showOnCheckout Whether the bound live chat widget renders on the checkout/apply flow
    */
    private ?bool $showOnCheckout = null;
    
    /**
     * @var bool|null $showOnCustomerPortal Whether the bound live chat widget renders in the customer portal
    */
    private ?bool $showOnCustomerPortal = null;
    
    /**
     * @var bool|null $showOnWebsite Whether the bound live chat widget renders on the public marketing site
    */
    private ?bool $showOnWebsite = null;
    
    /**
     * Instantiates a new SiteChatResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setShowOnCheckout(true);
        $this->setShowOnCustomerPortal(true);
        $this->setShowOnWebsite(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteChatResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteChatResponse {
        return new SiteChatResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chatWidgetId property value. Optional ChatWidget bound to this site (id; ADR-0088)
     * @return string|null
    */
    public function getChatWidgetId(): ?string {
        return $this->chatWidgetId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'chatWidgetId' => fn(ParseNode $n) => $o->setChatWidgetId($n->getStringValue()),
            'showOnCheckout' => fn(ParseNode $n) => $o->setShowOnCheckout($n->getBooleanValue()),
            'showOnCustomerPortal' => fn(ParseNode $n) => $o->setShowOnCustomerPortal($n->getBooleanValue()),
            'showOnWebsite' => fn(ParseNode $n) => $o->setShowOnWebsite($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the showOnCheckout property value. Whether the bound live chat widget renders on the checkout/apply flow
     * @return bool|null
    */
    public function getShowOnCheckout(): ?bool {
        return $this->showOnCheckout;
    }

    /**
     * Gets the showOnCustomerPortal property value. Whether the bound live chat widget renders in the customer portal
     * @return bool|null
    */
    public function getShowOnCustomerPortal(): ?bool {
        return $this->showOnCustomerPortal;
    }

    /**
     * Gets the showOnWebsite property value. Whether the bound live chat widget renders on the public marketing site
     * @return bool|null
    */
    public function getShowOnWebsite(): ?bool {
        return $this->showOnWebsite;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('chatWidgetId', $this->getChatWidgetId());
        $writer->writeBooleanValue('showOnCheckout', $this->getShowOnCheckout());
        $writer->writeBooleanValue('showOnCustomerPortal', $this->getShowOnCustomerPortal());
        $writer->writeBooleanValue('showOnWebsite', $this->getShowOnWebsite());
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
     * Sets the chatWidgetId property value. Optional ChatWidget bound to this site (id; ADR-0088)
     * @param string|null $value Value to set for the chatWidgetId property.
    */
    public function setChatWidgetId(?string $value): void {
        $this->chatWidgetId = $value;
    }

    /**
     * Sets the showOnCheckout property value. Whether the bound live chat widget renders on the checkout/apply flow
     * @param bool|null $value Value to set for the showOnCheckout property.
    */
    public function setShowOnCheckout(?bool $value): void {
        $this->showOnCheckout = $value;
    }

    /**
     * Sets the showOnCustomerPortal property value. Whether the bound live chat widget renders in the customer portal
     * @param bool|null $value Value to set for the showOnCustomerPortal property.
    */
    public function setShowOnCustomerPortal(?bool $value): void {
        $this->showOnCustomerPortal = $value;
    }

    /**
     * Sets the showOnWebsite property value. Whether the bound live chat widget renders on the public marketing site
     * @param bool|null $value Value to set for the showOnWebsite property.
    */
    public function setShowOnWebsite(?bool $value): void {
        $this->showOnWebsite = $value;
    }

}
