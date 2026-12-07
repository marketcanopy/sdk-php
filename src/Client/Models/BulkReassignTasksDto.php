<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BulkReassignTasksDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fromUserId The fromUserId property
    */
    private ?string $fromUserId = null;
    
    /**
     * @var string|null $toUserId The toUserId property
    */
    private ?string $toUserId = null;
    
    /**
     * Instantiates a new BulkReassignTasksDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BulkReassignTasksDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BulkReassignTasksDto {
        return new BulkReassignTasksDto();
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
            'fromUserId' => fn(ParseNode $n) => $o->setFromUserId($n->getStringValue()),
            'toUserId' => fn(ParseNode $n) => $o->setToUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the fromUserId property value. The fromUserId property
     * @return string|null
    */
    public function getFromUserId(): ?string {
        return $this->fromUserId;
    }

    /**
     * Gets the toUserId property value. The toUserId property
     * @return string|null
    */
    public function getToUserId(): ?string {
        return $this->toUserId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fromUserId', $this->getFromUserId());
        $writer->writeStringValue('toUserId', $this->getToUserId());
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
     * Sets the fromUserId property value. The fromUserId property
     * @param string|null $value Value to set for the fromUserId property.
    */
    public function setFromUserId(?string $value): void {
        $this->fromUserId = $value;
    }

    /**
     * Sets the toUserId property value. The toUserId property
     * @param string|null $value Value to set for the toUserId property.
    */
    public function setToUserId(?string $value): void {
        $this->toUserId = $value;
    }

}
