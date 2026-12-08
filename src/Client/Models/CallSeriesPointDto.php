<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallSeriesPointDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $answered The answered property
    */
    private ?float $answered = null;
    
    /**
     * @var string|null $bucket The bucket property
    */
    private ?string $bucket = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new CallSeriesPointDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallSeriesPointDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallSeriesPointDto {
        return new CallSeriesPointDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answered property value. The answered property
     * @return float|null
    */
    public function getAnswered(): ?float {
        return $this->answered;
    }

    /**
     * Gets the bucket property value. The bucket property
     * @return string|null
    */
    public function getBucket(): ?string {
        return $this->bucket;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answered' => fn(ParseNode $n) => $o->setAnswered($n->getFloatValue()),
            'bucket' => fn(ParseNode $n) => $o->setBucket($n->getStringValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('answered', $this->getAnswered());
        $writer->writeStringValue('bucket', $this->getBucket());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the answered property value. The answered property
     * @param float|null $value Value to set for the answered property.
    */
    public function setAnswered(?float $value): void {
        $this->answered = $value;
    }

    /**
     * Sets the bucket property value. The bucket property
     * @param string|null $value Value to set for the bucket property.
    */
    public function setBucket(?string $value): void {
        $this->bucket = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
