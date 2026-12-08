<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrVoipQuality implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $jitterBurstRate Jitter-buffer burst rate
    */
    private ?float $jitterBurstRate = null;
    
    /**
     * @var float|null $jitterLossRate Jitter-buffer loss rate
    */
    private ?float $jitterLossRate = null;
    
    /**
     * @var float|null $jitterMaxVariance Maximum observed jitter variance
    */
    private ?float $jitterMaxVariance = null;
    
    /**
     * @var float|null $jitterMinVariance Minimum observed jitter variance
    */
    private ?float $jitterMinVariance = null;
    
    /**
     * @var float|null $mos Mean Opinion Score for the inbound stream, 1.0 to 5.0
    */
    private ?float $mos = null;
    
    /**
     * @var float|null $packetsLost Inbound RTP packets lost
    */
    private ?float $packetsLost = null;
    
    /**
     * @var float|null $packetsReceived Inbound RTP packets received
    */
    private ?float $packetsReceived = null;
    
    /**
     * @var float|null $qualityPercentage FreeSWITCH's own 0-100 quality percentage for the leg
    */
    private ?float $qualityPercentage = null;
    
    /**
     * Instantiates a new CdrVoipQuality and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoipQuality
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoipQuality {
        return new CdrVoipQuality();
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
            'jitterBurstRate' => fn(ParseNode $n) => $o->setJitterBurstRate($n->getFloatValue()),
            'jitterLossRate' => fn(ParseNode $n) => $o->setJitterLossRate($n->getFloatValue()),
            'jitterMaxVariance' => fn(ParseNode $n) => $o->setJitterMaxVariance($n->getFloatValue()),
            'jitterMinVariance' => fn(ParseNode $n) => $o->setJitterMinVariance($n->getFloatValue()),
            'mos' => fn(ParseNode $n) => $o->setMos($n->getFloatValue()),
            'packetsLost' => fn(ParseNode $n) => $o->setPacketsLost($n->getFloatValue()),
            'packetsReceived' => fn(ParseNode $n) => $o->setPacketsReceived($n->getFloatValue()),
            'qualityPercentage' => fn(ParseNode $n) => $o->setQualityPercentage($n->getFloatValue()),
        ];
    }

    /**
     * Gets the jitterBurstRate property value. Jitter-buffer burst rate
     * @return float|null
    */
    public function getJitterBurstRate(): ?float {
        return $this->jitterBurstRate;
    }

    /**
     * Gets the jitterLossRate property value. Jitter-buffer loss rate
     * @return float|null
    */
    public function getJitterLossRate(): ?float {
        return $this->jitterLossRate;
    }

    /**
     * Gets the jitterMaxVariance property value. Maximum observed jitter variance
     * @return float|null
    */
    public function getJitterMaxVariance(): ?float {
        return $this->jitterMaxVariance;
    }

    /**
     * Gets the jitterMinVariance property value. Minimum observed jitter variance
     * @return float|null
    */
    public function getJitterMinVariance(): ?float {
        return $this->jitterMinVariance;
    }

    /**
     * Gets the mos property value. Mean Opinion Score for the inbound stream, 1.0 to 5.0
     * @return float|null
    */
    public function getMos(): ?float {
        return $this->mos;
    }

    /**
     * Gets the packetsLost property value. Inbound RTP packets lost
     * @return float|null
    */
    public function getPacketsLost(): ?float {
        return $this->packetsLost;
    }

    /**
     * Gets the packetsReceived property value. Inbound RTP packets received
     * @return float|null
    */
    public function getPacketsReceived(): ?float {
        return $this->packetsReceived;
    }

    /**
     * Gets the qualityPercentage property value. FreeSWITCH's own 0-100 quality percentage for the leg
     * @return float|null
    */
    public function getQualityPercentage(): ?float {
        return $this->qualityPercentage;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('jitterBurstRate', $this->getJitterBurstRate());
        $writer->writeFloatValue('jitterLossRate', $this->getJitterLossRate());
        $writer->writeFloatValue('jitterMaxVariance', $this->getJitterMaxVariance());
        $writer->writeFloatValue('jitterMinVariance', $this->getJitterMinVariance());
        $writer->writeFloatValue('mos', $this->getMos());
        $writer->writeFloatValue('packetsLost', $this->getPacketsLost());
        $writer->writeFloatValue('packetsReceived', $this->getPacketsReceived());
        $writer->writeFloatValue('qualityPercentage', $this->getQualityPercentage());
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
     * Sets the jitterBurstRate property value. Jitter-buffer burst rate
     * @param float|null $value Value to set for the jitterBurstRate property.
    */
    public function setJitterBurstRate(?float $value): void {
        $this->jitterBurstRate = $value;
    }

    /**
     * Sets the jitterLossRate property value. Jitter-buffer loss rate
     * @param float|null $value Value to set for the jitterLossRate property.
    */
    public function setJitterLossRate(?float $value): void {
        $this->jitterLossRate = $value;
    }

    /**
     * Sets the jitterMaxVariance property value. Maximum observed jitter variance
     * @param float|null $value Value to set for the jitterMaxVariance property.
    */
    public function setJitterMaxVariance(?float $value): void {
        $this->jitterMaxVariance = $value;
    }

    /**
     * Sets the jitterMinVariance property value. Minimum observed jitter variance
     * @param float|null $value Value to set for the jitterMinVariance property.
    */
    public function setJitterMinVariance(?float $value): void {
        $this->jitterMinVariance = $value;
    }

    /**
     * Sets the mos property value. Mean Opinion Score for the inbound stream, 1.0 to 5.0
     * @param float|null $value Value to set for the mos property.
    */
    public function setMos(?float $value): void {
        $this->mos = $value;
    }

    /**
     * Sets the packetsLost property value. Inbound RTP packets lost
     * @param float|null $value Value to set for the packetsLost property.
    */
    public function setPacketsLost(?float $value): void {
        $this->packetsLost = $value;
    }

    /**
     * Sets the packetsReceived property value. Inbound RTP packets received
     * @param float|null $value Value to set for the packetsReceived property.
    */
    public function setPacketsReceived(?float $value): void {
        $this->packetsReceived = $value;
    }

    /**
     * Sets the qualityPercentage property value. FreeSWITCH's own 0-100 quality percentage for the leg
     * @param float|null $value Value to set for the qualityPercentage property.
    */
    public function setQualityPercentage(?float $value): void {
        $this->qualityPercentage = $value;
    }

}
