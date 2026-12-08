<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateVoipVoicemailMessage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $read Read flag to set on the message (defaults to true)
    */
    private ?bool $read = null;
    
    /**
     * Instantiates a new UpdateVoipVoicemailMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRead(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateVoipVoicemailMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateVoipVoicemailMessage {
        return new UpdateVoipVoicemailMessage();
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
        ];
    }

    /**
     * Gets the read property value. Read flag to set on the message (defaults to true)
     * @return bool|null
    */
    public function getRead(): ?bool {
        return $this->read;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('read', $this->getRead());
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
     * Sets the read property value. Read flag to set on the message (defaults to true)
     * @param bool|null $value Value to set for the read property.
    */
    public function setRead(?bool $value): void {
        $this->read = $value;
    }

}
