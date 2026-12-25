<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CheckoutSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $inlinePayment Embed payment on the single-step page. Only honored when singleStep is on and the product is instant-issue with a price known before pay (premiumType fixed or formula); otherwise the standard post-application payment step is used.
    */
    private ?bool $inlinePayment = null;
    
    /**
     * @var bool|null $onlinePayment Set to false to show the quote without taking a payment, even when the storefront takes payments. An agent follows up instead (ADR 0763).
    */
    private ?bool $onlinePayment = null;
    
    /**
     * @var bool|null $singleStep Render contact + all dynamic sections on a single page with one Submit, instead of the step-per-section wizard.
    */
    private ?bool $singleStep = null;
    
    /**
     * Instantiates a new CheckoutSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CheckoutSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CheckoutSettings {
        return new CheckoutSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'inlinePayment' => fn(ParseNode $n) => $o->setInlinePayment($n->getBooleanValue()),
            'onlinePayment' => fn(ParseNode $n) => $o->setOnlinePayment($n->getBooleanValue()),
            'singleStep' => fn(ParseNode $n) => $o->setSingleStep($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the inlinePayment property value. Embed payment on the single-step page. Only honored when singleStep is on and the product is instant-issue with a price known before pay (premiumType fixed or formula); otherwise the standard post-application payment step is used.
     * @return bool|null
    */
    public function getInlinePayment(): ?bool {
        return $this->inlinePayment;
    }

    /**
     * Gets the onlinePayment property value. Set to false to show the quote without taking a payment, even when the storefront takes payments. An agent follows up instead (ADR 0763).
     * @return bool|null
    */
    public function getOnlinePayment(): ?bool {
        return $this->onlinePayment;
    }

    /**
     * Gets the singleStep property value. Render contact + all dynamic sections on a single page with one Submit, instead of the step-per-section wizard.
     * @return bool|null
    */
    public function getSingleStep(): ?bool {
        return $this->singleStep;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('inlinePayment', $this->getInlinePayment());
        $writer->writeBooleanValue('onlinePayment', $this->getOnlinePayment());
        $writer->writeBooleanValue('singleStep', $this->getSingleStep());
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
     * Sets the inlinePayment property value. Embed payment on the single-step page. Only honored when singleStep is on and the product is instant-issue with a price known before pay (premiumType fixed or formula); otherwise the standard post-application payment step is used.
     * @param bool|null $value Value to set for the inlinePayment property.
    */
    public function setInlinePayment(?bool $value): void {
        $this->inlinePayment = $value;
    }

    /**
     * Sets the onlinePayment property value. Set to false to show the quote without taking a payment, even when the storefront takes payments. An agent follows up instead (ADR 0763).
     * @param bool|null $value Value to set for the onlinePayment property.
    */
    public function setOnlinePayment(?bool $value): void {
        $this->onlinePayment = $value;
    }

    /**
     * Sets the singleStep property value. Render contact + all dynamic sections on a single page with one Submit, instead of the step-per-section wizard.
     * @param bool|null $value Value to set for the singleStep property.
    */
    public function setSingleStep(?bool $value): void {
        $this->singleStep = $value;
    }

}
