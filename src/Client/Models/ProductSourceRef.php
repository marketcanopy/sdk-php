<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductSourceRef implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $carrierId Carrier ID
    */
    private ?string $carrierId = null;
    
    /**
     * @var string|null $catalogItemId CarrierCatalogItem ID
    */
    private ?string $catalogItemId = null;
    
    /**
     * @var string|null $externalCode The externalCode property
    */
    private ?string $externalCode = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $productTemplateId ProductTemplate ID
    */
    private ?string $productTemplateId = null;
    
    /**
     * @var string|null $providerKey The providerKey property
    */
    private ?string $providerKey = null;
    
    /**
     * Instantiates a new ProductSourceRef and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductSourceRef
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductSourceRef {
        return new ProductSourceRef();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrierId property value. Carrier ID
     * @return string|null
    */
    public function getCarrierId(): ?string {
        return $this->carrierId;
    }

    /**
     * Gets the catalogItemId property value. CarrierCatalogItem ID
     * @return string|null
    */
    public function getCatalogItemId(): ?string {
        return $this->catalogItemId;
    }

    /**
     * Gets the externalCode property value. The externalCode property
     * @return string|null
    */
    public function getExternalCode(): ?string {
        return $this->externalCode;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrierId' => fn(ParseNode $n) => $o->setCarrierId($n->getStringValue()),
            'catalogItemId' => fn(ParseNode $n) => $o->setCatalogItemId($n->getStringValue()),
            'externalCode' => fn(ParseNode $n) => $o->setExternalCode($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'productTemplateId' => fn(ParseNode $n) => $o->setProductTemplateId($n->getStringValue()),
            'providerKey' => fn(ParseNode $n) => $o->setProviderKey($n->getStringValue()),
        ];
    }

    /**
     * Gets the productTemplateId property value. ProductTemplate ID
     * @return string|null
    */
    public function getProductTemplateId(): ?string {
        return $this->productTemplateId;
    }

    /**
     * Gets the providerKey property value. The providerKey property
     * @return string|null
    */
    public function getProviderKey(): ?string {
        return $this->providerKey;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('carrierId', $this->getCarrierId());
        $writer->writeStringValue('catalogItemId', $this->getCatalogItemId());
        $writer->writeStringValue('externalCode', $this->getExternalCode());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('productTemplateId', $this->getProductTemplateId());
        $writer->writeStringValue('providerKey', $this->getProviderKey());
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
     * Sets the carrierId property value. Carrier ID
     * @param string|null $value Value to set for the carrierId property.
    */
    public function setCarrierId(?string $value): void {
        $this->carrierId = $value;
    }

    /**
     * Sets the catalogItemId property value. CarrierCatalogItem ID
     * @param string|null $value Value to set for the catalogItemId property.
    */
    public function setCatalogItemId(?string $value): void {
        $this->catalogItemId = $value;
    }

    /**
     * Sets the externalCode property value. The externalCode property
     * @param string|null $value Value to set for the externalCode property.
    */
    public function setExternalCode(?string $value): void {
        $this->externalCode = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the productTemplateId property value. ProductTemplate ID
     * @param string|null $value Value to set for the productTemplateId property.
    */
    public function setProductTemplateId(?string $value): void {
        $this->productTemplateId = $value;
    }

    /**
     * Sets the providerKey property value. The providerKey property
     * @param string|null $value Value to set for the providerKey property.
    */
    public function setProviderKey(?string $value): void {
        $this->providerKey = $value;
    }

}
