<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrStatsEntityTypeItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $count The count property
    */
    private ?float $count = null;
    
    /**
     * @var string|null $refType Linked entity type (e.g. 'lead'), or 'none'
    */
    private ?string $refType = null;
    
    /**
     * Instantiates a new CdrStatsEntityTypeItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrStatsEntityTypeItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrStatsEntityTypeItem {
        return new CdrStatsEntityTypeItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the count property value. The count property
     * @return float|null
    */
    public function getCount(): ?float {
        return $this->count;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'count' => fn(ParseNode $n) => $o->setCount($n->getFloatValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getStringValue()),
        ];
    }

    /**
     * Gets the refType property value. Linked entity type (e.g. 'lead'), or 'none'
     * @return string|null
    */
    public function getRefType(): ?string {
        return $this->refType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('count', $this->getCount());
        $writer->writeStringValue('refType', $this->getRefType());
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
     * Sets the count property value. The count property
     * @param float|null $value Value to set for the count property.
    */
    public function setCount(?float $value): void {
        $this->count = $value;
    }

    /**
     * Sets the refType property value. Linked entity type (e.g. 'lead'), or 'none'
     * @param string|null $value Value to set for the refType property.
    */
    public function setRefType(?string $value): void {
        $this->refType = $value;
    }

}
