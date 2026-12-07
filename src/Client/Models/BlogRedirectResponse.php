<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogRedirectResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $blogId The blogId property
    */
    private ?string $blogId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $fromPath The fromPath property
    */
    private ?string $fromPath = null;
    
    /**
     * @var float|null $hits The hits property
    */
    private ?float $hits = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var BlogRedirectResponse_source|null $source The source property
    */
    private ?BlogRedirectResponse_source $source = null;
    
    /**
     * @var float|null $status The status property
    */
    private ?float $status = null;
    
    /**
     * @var string|null $toPath The toPath property
    */
    private ?string $toPath = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new BlogRedirectResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogRedirectResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogRedirectResponse {
        return new BlogRedirectResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blogId property value. The blogId property
     * @return string|null
    */
    public function getBlogId(): ?string {
        return $this->blogId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blogId' => fn(ParseNode $n) => $o->setBlogId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'fromPath' => fn(ParseNode $n) => $o->setFromPath($n->getStringValue()),
            'hits' => fn(ParseNode $n) => $o->setHits($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(BlogRedirectResponse_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getFloatValue()),
            'toPath' => fn(ParseNode $n) => $o->setToPath($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the fromPath property value. The fromPath property
     * @return string|null
    */
    public function getFromPath(): ?string {
        return $this->fromPath;
    }

    /**
     * Gets the hits property value. The hits property
     * @return float|null
    */
    public function getHits(): ?float {
        return $this->hits;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the source property value. The source property
     * @return BlogRedirectResponse_source|null
    */
    public function getSource(): ?BlogRedirectResponse_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return float|null
    */
    public function getStatus(): ?float {
        return $this->status;
    }

    /**
     * Gets the toPath property value. The toPath property
     * @return string|null
    */
    public function getToPath(): ?string {
        return $this->toPath;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('blogId', $this->getBlogId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('fromPath', $this->getFromPath());
        $writer->writeFloatValue('hits', $this->getHits());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeFloatValue('status', $this->getStatus());
        $writer->writeStringValue('toPath', $this->getToPath());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the blogId property value. The blogId property
     * @param string|null $value Value to set for the blogId property.
    */
    public function setBlogId(?string $value): void {
        $this->blogId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the fromPath property value. The fromPath property
     * @param string|null $value Value to set for the fromPath property.
    */
    public function setFromPath(?string $value): void {
        $this->fromPath = $value;
    }

    /**
     * Sets the hits property value. The hits property
     * @param float|null $value Value to set for the hits property.
    */
    public function setHits(?float $value): void {
        $this->hits = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param BlogRedirectResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?BlogRedirectResponse_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param float|null $value Value to set for the status property.
    */
    public function setStatus(?float $value): void {
        $this->status = $value;
    }

    /**
     * Sets the toPath property value. The toPath property
     * @param string|null $value Value to set for the toPath property.
    */
    public function setToPath(?string $value): void {
        $this->toPath = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
