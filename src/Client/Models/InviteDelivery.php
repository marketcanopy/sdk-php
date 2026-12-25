<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InviteDelivery implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InviteDelivery_channel|null $channel The channel property
    */
    private ?InviteDelivery_channel $channel = null;
    
    /**
     * @var bool|null $sent False when the send failed; the invite can be resent
    */
    private ?bool $sent = null;
    
    /**
     * Instantiates a new InviteDelivery and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InviteDelivery
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InviteDelivery {
        return new InviteDelivery();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. The channel property
     * @return InviteDelivery_channel|null
    */
    public function getChannel(): ?InviteDelivery_channel {
        return $this->channel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(InviteDelivery_channel::class)),
            'sent' => fn(ParseNode $n) => $o->setSent($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the sent property value. False when the send failed; the invite can be resent
     * @return bool|null
    */
    public function getSent(): ?bool {
        return $this->sent;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeBooleanValue('sent', $this->getSent());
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
     * Sets the channel property value. The channel property
     * @param InviteDelivery_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?InviteDelivery_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the sent property value. False when the send failed; the invite can be resent
     * @param bool|null $value Value to set for the sent property.
    */
    public function setSent(?bool $value): void {
        $this->sent = $value;
    }

}
