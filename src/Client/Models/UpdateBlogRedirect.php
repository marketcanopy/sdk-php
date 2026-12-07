<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateBlogRedirect implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fromPath The fromPath property
    */
    private ?string $fromPath = null;
    
    /**
     * @var float|null $status The status property
    */
    private ?float $status = null;
    
    /**
     * @var string|null $toPath The toPath property
    */
    private ?string $toPath = null;
    
    /**
     * Instantiates a new UpdateBlogRedirect and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(301);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateBlogRedirect
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateBlogRedirect {
        return new UpdateBlogRedirect();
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
            'fromPath' => fn(ParseNode $n) => $o->setFromPath($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getFloatValue()),
            'toPath' => fn(ParseNode $n) => $o->setToPath($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fromPath', $this->getFromPath());
        $writer->writeFloatValue('status', $this->getStatus());
        $writer->writeStringValue('toPath', $this->getToPath());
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
     * Sets the fromPath property value. The fromPath property
     * @param string|null $value Value to set for the fromPath property.
    */
    public function setFromPath(?string $value): void {
        $this->fromPath = $value;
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

}
