<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateSideConversation implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $read Marks its replies as read, for everyone on the ticket.
    */
    private ?bool $read = null;
    
    /**
     * @var UpdateSideConversation_status|null $status The status property
    */
    private ?UpdateSideConversation_status $status = null;
    
    /**
     * Instantiates a new UpdateSideConversation and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateSideConversation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateSideConversation {
        return new UpdateSideConversation();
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
            'read' => fn(ParseNode $n) => $o->setRead($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateSideConversation_status::class)),
        ];
    }

    /**
     * Gets the read property value. Marks its replies as read, for everyone on the ticket.
     * @return bool|null
    */
    public function getRead(): ?bool {
        return $this->read;
    }

    /**
     * Gets the status property value. The status property
     * @return UpdateSideConversation_status|null
    */
    public function getStatus(): ?UpdateSideConversation_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('read', $this->getRead());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the read property value. Marks its replies as read, for everyone on the ticket.
     * @param bool|null $value Value to set for the read property.
    */
    public function setRead(?bool $value): void {
        $this->read = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param UpdateSideConversation_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateSideConversation_status $value): void {
        $this->status = $value;
    }

}
