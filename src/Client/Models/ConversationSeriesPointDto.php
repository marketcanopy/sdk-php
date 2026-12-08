<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationSeriesPointDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bucket The bucket property
    */
    private ?string $bucket = null;
    
    /**
     * @var float|null $closed The closed property
    */
    private ?float $closed = null;
    
    /**
     * @var float|null $opened The opened property
    */
    private ?float $opened = null;
    
    /**
     * Instantiates a new ConversationSeriesPointDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationSeriesPointDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationSeriesPointDto {
        return new ConversationSeriesPointDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bucket property value. The bucket property
     * @return string|null
    */
    public function getBucket(): ?string {
        return $this->bucket;
    }

    /**
     * Gets the closed property value. The closed property
     * @return float|null
    */
    public function getClosed(): ?float {
        return $this->closed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bucket' => fn(ParseNode $n) => $o->setBucket($n->getStringValue()),
            'closed' => fn(ParseNode $n) => $o->setClosed($n->getFloatValue()),
            'opened' => fn(ParseNode $n) => $o->setOpened($n->getFloatValue()),
        ];
    }

    /**
     * Gets the opened property value. The opened property
     * @return float|null
    */
    public function getOpened(): ?float {
        return $this->opened;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bucket', $this->getBucket());
        $writer->writeFloatValue('closed', $this->getClosed());
        $writer->writeFloatValue('opened', $this->getOpened());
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
     * Sets the bucket property value. The bucket property
     * @param string|null $value Value to set for the bucket property.
    */
    public function setBucket(?string $value): void {
        $this->bucket = $value;
    }

    /**
     * Sets the closed property value. The closed property
     * @param float|null $value Value to set for the closed property.
    */
    public function setClosed(?float $value): void {
        $this->closed = $value;
    }

    /**
     * Sets the opened property value. The opened property
     * @param float|null $value Value to set for the opened property.
    */
    public function setOpened(?float $value): void {
        $this->opened = $value;
    }

}
