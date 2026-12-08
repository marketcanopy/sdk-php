<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CompleteUploadPartDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $etag ETag returned when uploading the part
    */
    private ?string $etag = null;
    
    /**
     * @var float|null $partNumber Part number (1-indexed)
    */
    private ?float $partNumber = null;
    
    /**
     * Instantiates a new CompleteUploadPartDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CompleteUploadPartDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CompleteUploadPartDto {
        return new CompleteUploadPartDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the etag property value. ETag returned when uploading the part
     * @return string|null
    */
    public function getEtag(): ?string {
        return $this->etag;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'etag' => fn(ParseNode $n) => $o->setEtag($n->getStringValue()),
            'partNumber' => fn(ParseNode $n) => $o->setPartNumber($n->getFloatValue()),
        ];
    }

    /**
     * Gets the partNumber property value. Part number (1-indexed)
     * @return float|null
    */
    public function getPartNumber(): ?float {
        return $this->partNumber;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('etag', $this->getEtag());
        $writer->writeFloatValue('partNumber', $this->getPartNumber());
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
     * Sets the etag property value. ETag returned when uploading the part
     * @param string|null $value Value to set for the etag property.
    */
    public function setEtag(?string $value): void {
        $this->etag = $value;
    }

    /**
     * Sets the partNumber property value. Part number (1-indexed)
     * @param float|null $value Value to set for the partNumber property.
    */
    public function setPartNumber(?float $value): void {
        $this->partNumber = $value;
    }

}
