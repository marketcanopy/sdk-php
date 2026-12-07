<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaginatedEnvelopeMeta implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $hasNextPage The hasNextPage property
    */
    private ?bool $hasNextPage = null;
    
    /**
     * @var bool|null $hasPreviousPage The hasPreviousPage property
    */
    private ?bool $hasPreviousPage = null;
    
    /**
     * @var float|null $limit The limit property
    */
    private ?float $limit = null;
    
    /**
     * @var float|null $page The page property
    */
    private ?float $page = null;
    
    /**
     * @var string|null $requestId The requestId property
    */
    private ?string $requestId = null;
    
    /**
     * @var string|null $timestamp The timestamp property
    */
    private ?string $timestamp = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * @var float|null $totalPages The totalPages property
    */
    private ?float $totalPages = null;
    
    /**
     * @var string|null $version The version property
    */
    private ?string $version = null;
    
    /**
     * Instantiates a new PaginatedEnvelopeMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaginatedEnvelopeMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaginatedEnvelopeMeta {
        return new PaginatedEnvelopeMeta();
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
            'hasNextPage' => fn(ParseNode $n) => $o->setHasNextPage($n->getBooleanValue()),
            'hasPreviousPage' => fn(ParseNode $n) => $o->setHasPreviousPage($n->getBooleanValue()),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getFloatValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'requestId' => fn(ParseNode $n) => $o->setRequestId($n->getStringValue()),
            'timestamp' => fn(ParseNode $n) => $o->setTimestamp($n->getStringValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
            'totalPages' => fn(ParseNode $n) => $o->setTotalPages($n->getFloatValue()),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getStringValue()),
        ];
    }

    /**
     * Gets the hasNextPage property value. The hasNextPage property
     * @return bool|null
    */
    public function getHasNextPage(): ?bool {
        return $this->hasNextPage;
    }

    /**
     * Gets the hasPreviousPage property value. The hasPreviousPage property
     * @return bool|null
    */
    public function getHasPreviousPage(): ?bool {
        return $this->hasPreviousPage;
    }

    /**
     * Gets the limit property value. The limit property
     * @return float|null
    */
    public function getLimit(): ?float {
        return $this->limit;
    }

    /**
     * Gets the page property value. The page property
     * @return float|null
    */
    public function getPage(): ?float {
        return $this->page;
    }

    /**
     * Gets the requestId property value. The requestId property
     * @return string|null
    */
    public function getRequestId(): ?string {
        return $this->requestId;
    }

    /**
     * Gets the timestamp property value. The timestamp property
     * @return string|null
    */
    public function getTimestamp(): ?string {
        return $this->timestamp;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Gets the totalPages property value. The totalPages property
     * @return float|null
    */
    public function getTotalPages(): ?float {
        return $this->totalPages;
    }

    /**
     * Gets the version property value. The version property
     * @return string|null
    */
    public function getVersion(): ?string {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('hasNextPage', $this->getHasNextPage());
        $writer->writeBooleanValue('hasPreviousPage', $this->getHasPreviousPage());
        $writer->writeFloatValue('limit', $this->getLimit());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeStringValue('requestId', $this->getRequestId());
        $writer->writeStringValue('timestamp', $this->getTimestamp());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeFloatValue('totalPages', $this->getTotalPages());
        $writer->writeStringValue('version', $this->getVersion());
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
     * Sets the hasNextPage property value. The hasNextPage property
     * @param bool|null $value Value to set for the hasNextPage property.
    */
    public function setHasNextPage(?bool $value): void {
        $this->hasNextPage = $value;
    }

    /**
     * Sets the hasPreviousPage property value. The hasPreviousPage property
     * @param bool|null $value Value to set for the hasPreviousPage property.
    */
    public function setHasPreviousPage(?bool $value): void {
        $this->hasPreviousPage = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param float|null $value Value to set for the limit property.
    */
    public function setLimit(?float $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the page property value. The page property
     * @param float|null $value Value to set for the page property.
    */
    public function setPage(?float $value): void {
        $this->page = $value;
    }

    /**
     * Sets the requestId property value. The requestId property
     * @param string|null $value Value to set for the requestId property.
    */
    public function setRequestId(?string $value): void {
        $this->requestId = $value;
    }

    /**
     * Sets the timestamp property value. The timestamp property
     * @param string|null $value Value to set for the timestamp property.
    */
    public function setTimestamp(?string $value): void {
        $this->timestamp = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

    /**
     * Sets the totalPages property value. The totalPages property
     * @param float|null $value Value to set for the totalPages property.
    */
    public function setTotalPages(?float $value): void {
        $this->totalPages = $value;
    }

    /**
     * Sets the version property value. The version property
     * @param string|null $value Value to set for the version property.
    */
    public function setVersion(?string $value): void {
        $this->version = $value;
    }

}
