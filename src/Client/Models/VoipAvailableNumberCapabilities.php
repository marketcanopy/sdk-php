<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipAvailableNumberCapabilities implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $fax T.38 fax support
    */
    private ?bool $fax = null;
    
    /**
     * @var bool|null $mms The mms property
    */
    private ?bool $mms = null;
    
    /**
     * @var bool|null $smsInbound Can receive SMS
    */
    private ?bool $smsInbound = null;
    
    /**
     * @var bool|null $smsOutboundA2p Can send application-to-person SMS (10DLC-registered traffic in the US)
    */
    private ?bool $smsOutboundA2p = null;
    
    /**
     * @var bool|null $smsOutboundP2p Can send person-to-person SMS
    */
    private ?bool $smsOutboundP2p = null;
    
    /**
     * @var bool|null $voice The voice property
    */
    private ?bool $voice = null;
    
    /**
     * Instantiates a new VoipAvailableNumberCapabilities and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipAvailableNumberCapabilities
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipAvailableNumberCapabilities {
        return new VoipAvailableNumberCapabilities();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the fax property value. T.38 fax support
     * @return bool|null
    */
    public function getFax(): ?bool {
        return $this->fax;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fax' => fn(ParseNode $n) => $o->setFax($n->getBooleanValue()),
            'mms' => fn(ParseNode $n) => $o->setMms($n->getBooleanValue()),
            'smsInbound' => fn(ParseNode $n) => $o->setSmsInbound($n->getBooleanValue()),
            'smsOutboundA2p' => fn(ParseNode $n) => $o->setSmsOutboundA2p($n->getBooleanValue()),
            'smsOutboundP2p' => fn(ParseNode $n) => $o->setSmsOutboundP2p($n->getBooleanValue()),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the mms property value. The mms property
     * @return bool|null
    */
    public function getMms(): ?bool {
        return $this->mms;
    }

    /**
     * Gets the smsInbound property value. Can receive SMS
     * @return bool|null
    */
    public function getSmsInbound(): ?bool {
        return $this->smsInbound;
    }

    /**
     * Gets the smsOutboundA2p property value. Can send application-to-person SMS (10DLC-registered traffic in the US)
     * @return bool|null
    */
    public function getSmsOutboundA2p(): ?bool {
        return $this->smsOutboundA2p;
    }

    /**
     * Gets the smsOutboundP2p property value. Can send person-to-person SMS
     * @return bool|null
    */
    public function getSmsOutboundP2p(): ?bool {
        return $this->smsOutboundP2p;
    }

    /**
     * Gets the voice property value. The voice property
     * @return bool|null
    */
    public function getVoice(): ?bool {
        return $this->voice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('fax', $this->getFax());
        $writer->writeBooleanValue('mms', $this->getMms());
        $writer->writeBooleanValue('smsInbound', $this->getSmsInbound());
        $writer->writeBooleanValue('smsOutboundA2p', $this->getSmsOutboundA2p());
        $writer->writeBooleanValue('smsOutboundP2p', $this->getSmsOutboundP2p());
        $writer->writeBooleanValue('voice', $this->getVoice());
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
     * Sets the fax property value. T.38 fax support
     * @param bool|null $value Value to set for the fax property.
    */
    public function setFax(?bool $value): void {
        $this->fax = $value;
    }

    /**
     * Sets the mms property value. The mms property
     * @param bool|null $value Value to set for the mms property.
    */
    public function setMms(?bool $value): void {
        $this->mms = $value;
    }

    /**
     * Sets the smsInbound property value. Can receive SMS
     * @param bool|null $value Value to set for the smsInbound property.
    */
    public function setSmsInbound(?bool $value): void {
        $this->smsInbound = $value;
    }

    /**
     * Sets the smsOutboundA2p property value. Can send application-to-person SMS (10DLC-registered traffic in the US)
     * @param bool|null $value Value to set for the smsOutboundA2p property.
    */
    public function setSmsOutboundA2p(?bool $value): void {
        $this->smsOutboundA2p = $value;
    }

    /**
     * Sets the smsOutboundP2p property value. Can send person-to-person SMS
     * @param bool|null $value Value to set for the smsOutboundP2p property.
    */
    public function setSmsOutboundP2p(?bool $value): void {
        $this->smsOutboundP2p = $value;
    }

    /**
     * Sets the voice property value. The voice property
     * @param bool|null $value Value to set for the voice property.
    */
    public function setVoice(?bool $value): void {
        $this->voice = $value;
    }

}
