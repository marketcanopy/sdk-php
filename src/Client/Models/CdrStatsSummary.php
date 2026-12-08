<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrStatsSummary implements AdditionalDataHolder, Parsable 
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
     * @var float|null $avgDuration The avgDuration property
    */
    private ?float $avgDuration = null;
    
    /**
     * @var float|null $busy The busy property
    */
    private ?float $busy = null;
    
    /**
     * @var float|null $canceled The canceled property
    */
    private ?float $canceled = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var float|null $inbound The inbound property
    */
    private ?float $inbound = null;
    
    /**
     * @var float|null $noAnswer The noAnswer property
    */
    private ?float $noAnswer = null;
    
    /**
     * @var float|null $outbound The outbound property
    */
    private ?float $outbound = null;
    
    /**
     * @var float|null $totalCalls The totalCalls property
    */
    private ?float $totalCalls = null;
    
    /**
     * @var float|null $totalDuration The totalDuration property
    */
    private ?float $totalDuration = null;
    
    /**
     * Instantiates a new CdrStatsSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrStatsSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrStatsSummary {
        return new CdrStatsSummary();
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
     * Gets the avgDuration property value. The avgDuration property
     * @return float|null
    */
    public function getAvgDuration(): ?float {
        return $this->avgDuration;
    }

    /**
     * Gets the busy property value. The busy property
     * @return float|null
    */
    public function getBusy(): ?float {
        return $this->busy;
    }

    /**
     * Gets the canceled property value. The canceled property
     * @return float|null
    */
    public function getCanceled(): ?float {
        return $this->canceled;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answered' => fn(ParseNode $n) => $o->setAnswered($n->getFloatValue()),
            'avgDuration' => fn(ParseNode $n) => $o->setAvgDuration($n->getFloatValue()),
            'busy' => fn(ParseNode $n) => $o->setBusy($n->getFloatValue()),
            'canceled' => fn(ParseNode $n) => $o->setCanceled($n->getFloatValue()),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'inbound' => fn(ParseNode $n) => $o->setInbound($n->getFloatValue()),
            'noAnswer' => fn(ParseNode $n) => $o->setNoAnswer($n->getFloatValue()),
            'outbound' => fn(ParseNode $n) => $o->setOutbound($n->getFloatValue()),
            'totalCalls' => fn(ParseNode $n) => $o->setTotalCalls($n->getFloatValue()),
            'totalDuration' => fn(ParseNode $n) => $o->setTotalDuration($n->getFloatValue()),
        ];
    }

    /**
     * Gets the inbound property value. The inbound property
     * @return float|null
    */
    public function getInbound(): ?float {
        return $this->inbound;
    }

    /**
     * Gets the noAnswer property value. The noAnswer property
     * @return float|null
    */
    public function getNoAnswer(): ?float {
        return $this->noAnswer;
    }

    /**
     * Gets the outbound property value. The outbound property
     * @return float|null
    */
    public function getOutbound(): ?float {
        return $this->outbound;
    }

    /**
     * Gets the totalCalls property value. The totalCalls property
     * @return float|null
    */
    public function getTotalCalls(): ?float {
        return $this->totalCalls;
    }

    /**
     * Gets the totalDuration property value. The totalDuration property
     * @return float|null
    */
    public function getTotalDuration(): ?float {
        return $this->totalDuration;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('answered', $this->getAnswered());
        $writer->writeFloatValue('avgDuration', $this->getAvgDuration());
        $writer->writeFloatValue('busy', $this->getBusy());
        $writer->writeFloatValue('canceled', $this->getCanceled());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeFloatValue('inbound', $this->getInbound());
        $writer->writeFloatValue('noAnswer', $this->getNoAnswer());
        $writer->writeFloatValue('outbound', $this->getOutbound());
        $writer->writeFloatValue('totalCalls', $this->getTotalCalls());
        $writer->writeFloatValue('totalDuration', $this->getTotalDuration());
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
     * Sets the avgDuration property value. The avgDuration property
     * @param float|null $value Value to set for the avgDuration property.
    */
    public function setAvgDuration(?float $value): void {
        $this->avgDuration = $value;
    }

    /**
     * Sets the busy property value. The busy property
     * @param float|null $value Value to set for the busy property.
    */
    public function setBusy(?float $value): void {
        $this->busy = $value;
    }

    /**
     * Sets the canceled property value. The canceled property
     * @param float|null $value Value to set for the canceled property.
    */
    public function setCanceled(?float $value): void {
        $this->canceled = $value;
    }

    /**
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the inbound property value. The inbound property
     * @param float|null $value Value to set for the inbound property.
    */
    public function setInbound(?float $value): void {
        $this->inbound = $value;
    }

    /**
     * Sets the noAnswer property value. The noAnswer property
     * @param float|null $value Value to set for the noAnswer property.
    */
    public function setNoAnswer(?float $value): void {
        $this->noAnswer = $value;
    }

    /**
     * Sets the outbound property value. The outbound property
     * @param float|null $value Value to set for the outbound property.
    */
    public function setOutbound(?float $value): void {
        $this->outbound = $value;
    }

    /**
     * Sets the totalCalls property value. The totalCalls property
     * @param float|null $value Value to set for the totalCalls property.
    */
    public function setTotalCalls(?float $value): void {
        $this->totalCalls = $value;
    }

    /**
     * Sets the totalDuration property value. The totalDuration property
     * @param float|null $value Value to set for the totalDuration property.
    */
    public function setTotalDuration(?float $value): void {
        $this->totalDuration = $value;
    }

}
