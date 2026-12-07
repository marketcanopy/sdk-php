<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class LeadStorefrontContext implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $buyerOrganizationRef Buying organization selected at checkout
    */
    private ?string $buyerOrganizationRef = null;
    
    /**
     * @var string|null $buyerUserRef Authenticated storefront buyer
    */
    private ?string $buyerUserRef = null;
    
    /**
     * @var string|null $latestCartId The latestCartId property
    */
    private ?string $latestCartId = null;
    
    /**
     * @var string|null $latestCheckoutId The latestCheckoutId property
    */
    private ?string $latestCheckoutId = null;
    
    /**
     * @var array<string>|null $productSlugs The productSlugs property
    */
    private ?array $productSlugs = null;
    
    /**
     * Instantiates a new LeadStorefrontContext and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadStorefrontContext
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadStorefrontContext {
        return new LeadStorefrontContext();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the buyerOrganizationRef property value. Buying organization selected at checkout
     * @return string|null
    */
    public function getBuyerOrganizationRef(): ?string {
        return $this->buyerOrganizationRef;
    }

    /**
     * Gets the buyerUserRef property value. Authenticated storefront buyer
     * @return string|null
    */
    public function getBuyerUserRef(): ?string {
        return $this->buyerUserRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'buyerOrganizationRef' => fn(ParseNode $n) => $o->setBuyerOrganizationRef($n->getStringValue()),
            'buyerUserRef' => fn(ParseNode $n) => $o->setBuyerUserRef($n->getStringValue()),
            'latestCartId' => fn(ParseNode $n) => $o->setLatestCartId($n->getStringValue()),
            'latestCheckoutId' => fn(ParseNode $n) => $o->setLatestCheckoutId($n->getStringValue()),
            'productSlugs' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductSlugs($val);
            },
        ];
    }

    /**
     * Gets the latestCartId property value. The latestCartId property
     * @return string|null
    */
    public function getLatestCartId(): ?string {
        return $this->latestCartId;
    }

    /**
     * Gets the latestCheckoutId property value. The latestCheckoutId property
     * @return string|null
    */
    public function getLatestCheckoutId(): ?string {
        return $this->latestCheckoutId;
    }

    /**
     * Gets the productSlugs property value. The productSlugs property
     * @return array<string>|null
    */
    public function getProductSlugs(): ?array {
        return $this->productSlugs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('buyerOrganizationRef', $this->getBuyerOrganizationRef());
        $writer->writeStringValue('buyerUserRef', $this->getBuyerUserRef());
        $writer->writeStringValue('latestCartId', $this->getLatestCartId());
        $writer->writeStringValue('latestCheckoutId', $this->getLatestCheckoutId());
        $writer->writeCollectionOfPrimitiveValues('productSlugs', $this->getProductSlugs());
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
     * Sets the buyerOrganizationRef property value. Buying organization selected at checkout
     * @param string|null $value Value to set for the buyerOrganizationRef property.
    */
    public function setBuyerOrganizationRef(?string $value): void {
        $this->buyerOrganizationRef = $value;
    }

    /**
     * Sets the buyerUserRef property value. Authenticated storefront buyer
     * @param string|null $value Value to set for the buyerUserRef property.
    */
    public function setBuyerUserRef(?string $value): void {
        $this->buyerUserRef = $value;
    }

    /**
     * Sets the latestCartId property value. The latestCartId property
     * @param string|null $value Value to set for the latestCartId property.
    */
    public function setLatestCartId(?string $value): void {
        $this->latestCartId = $value;
    }

    /**
     * Sets the latestCheckoutId property value. The latestCheckoutId property
     * @param string|null $value Value to set for the latestCheckoutId property.
    */
    public function setLatestCheckoutId(?string $value): void {
        $this->latestCheckoutId = $value;
    }

    /**
     * Sets the productSlugs property value. The productSlugs property
     * @param array<string>|null $value Value to set for the productSlugs property.
    */
    public function setProductSlugs(?array $value): void {
        $this->productSlugs = $value;
    }

}
