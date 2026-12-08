<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelDirectPeer implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $displayName Display name of the peer
    */
    private ?string $displayName = null;
    
    /**
     * @var ChannelDirectPeer_kind|null $kind What the peer is: a person or an assistant.
    */
    private ?ChannelDirectPeer_kind $kind = null;
    
    /**
     * @var string|null $peerId User id or assistant profile id, depending on `kind`. Branch on `kind` before treating this as a user.
    */
    private ?string $peerId = null;
    
    /**
     * Instantiates a new ChannelDirectPeer and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelDirectPeer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelDirectPeer {
        return new ChannelDirectPeer();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the displayName property value. Display name of the peer
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ChannelDirectPeer_kind::class)),
            'peerId' => fn(ParseNode $n) => $o->setPeerId($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. What the peer is: a person or an assistant.
     * @return ChannelDirectPeer_kind|null
    */
    public function getKind(): ?ChannelDirectPeer_kind {
        return $this->kind;
    }

    /**
     * Gets the peerId property value. User id or assistant profile id, depending on `kind`. Branch on `kind` before treating this as a user.
     * @return string|null
    */
    public function getPeerId(): ?string {
        return $this->peerId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('peerId', $this->getPeerId());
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
     * Sets the displayName property value. Display name of the peer
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the kind property value. What the peer is: a person or an assistant.
     * @param ChannelDirectPeer_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ChannelDirectPeer_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the peerId property value. User id or assistant profile id, depending on `kind`. Branch on `kind` before treating this as a user.
     * @param string|null $value Value to set for the peerId property.
    */
    public function setPeerId(?string $value): void {
        $this->peerId = $value;
    }

}
