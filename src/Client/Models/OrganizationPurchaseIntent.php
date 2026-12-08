<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationPurchaseIntent implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $productSlug The productSlug property
    */
    private ?string $productSlug = null;
    
    /**
     * @var string|null $termId The termId property
    */
    private ?string $termId = null;
    
    /**
     * Instantiates a new OrganizationPurchaseIntent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPurchaseIntent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPurchaseIntent {
        return new OrganizationPurchaseIntent();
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
            'productSlug' => fn(ParseNode $n) => $o->setProductSlug($n->getStringValue()),
            'termId' => fn(ParseNode $n) => $o->setTermId($n->getStringValue()),
        ];
    }

    /**
     * Gets the productSlug property value. The productSlug property
     * @return string|null
    */
    public function getProductSlug(): ?string {
        return $this->productSlug;
    }

    /**
     * Gets the termId property value. The termId property
     * @return string|null
    */
    public function getTermId(): ?string {
        return $this->termId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('productSlug', $this->getProductSlug());
        $writer->writeStringValue('termId', $this->getTermId());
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
     * Sets the productSlug property value. The productSlug property
     * @param string|null $value Value to set for the productSlug property.
    */
    public function setProductSlug(?string $value): void {
        $this->productSlug = $value;
    }

    /**
     * Sets the termId property value. The termId property
     * @param string|null $value Value to set for the termId property.
    */
    public function setTermId(?string $value): void {
        $this->termId = $value;
    }

}
