<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrStatsUserItem implements AdditionalDataHolder, Parsable 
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
     * @var float|null $avgDuration Average duration in seconds
    */
    private ?float $avgDuration = null;
    
    /**
     * @var float|null $busy The busy property
    */
    private ?float $busy = null;
    
    /**
     * @var float|null $calls The calls property
    */
    private ?float $calls = null;
    
    /**
     * @var float|null $duration Total talk time in seconds
    */
    private ?float $duration = null;
    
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
     * @var string|null $userId User id, or 'unknown' for calls without a user
    */
    private ?string $userId = null;
    
    /**
     * @var string|null $userName The userName property
    */
    private ?string $userName = null;
    
    /**
     * Instantiates a new CdrStatsUserItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrStatsUserItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrStatsUserItem {
        return new CdrStatsUserItem();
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
     * Gets the avgDuration property value. Average duration in seconds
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
     * Gets the calls property value. The calls property
     * @return float|null
    */
    public function getCalls(): ?float {
        return $this->calls;
    }

    /**
     * Gets the duration property value. Total talk time in seconds
     * @return float|null
    */
    public function getDuration(): ?float {
        return $this->duration;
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
            'calls' => fn(ParseNode $n) => $o->setCalls($n->getFloatValue()),
            'duration' => fn(ParseNode $n) => $o->setDuration($n->getFloatValue()),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'inbound' => fn(ParseNode $n) => $o->setInbound($n->getFloatValue()),
            'noAnswer' => fn(ParseNode $n) => $o->setNoAnswer($n->getFloatValue()),
            'outbound' => fn(ParseNode $n) => $o->setOutbound($n->getFloatValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
            'userName' => fn(ParseNode $n) => $o->setUserName($n->getStringValue()),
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
     * Gets the userId property value. User id, or 'unknown' for calls without a user
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Gets the userName property value. The userName property
     * @return string|null
    */
    public function getUserName(): ?string {
        return $this->userName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('answered', $this->getAnswered());
        $writer->writeFloatValue('avgDuration', $this->getAvgDuration());
        $writer->writeFloatValue('busy', $this->getBusy());
        $writer->writeFloatValue('calls', $this->getCalls());
        $writer->writeFloatValue('duration', $this->getDuration());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeFloatValue('inbound', $this->getInbound());
        $writer->writeFloatValue('noAnswer', $this->getNoAnswer());
        $writer->writeFloatValue('outbound', $this->getOutbound());
        $writer->writeStringValue('userId', $this->getUserId());
        $writer->writeStringValue('userName', $this->getUserName());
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
     * Sets the avgDuration property value. Average duration in seconds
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
     * Sets the calls property value. The calls property
     * @param float|null $value Value to set for the calls property.
    */
    public function setCalls(?float $value): void {
        $this->calls = $value;
    }

    /**
     * Sets the duration property value. Total talk time in seconds
     * @param float|null $value Value to set for the duration property.
    */
    public function setDuration(?float $value): void {
        $this->duration = $value;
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
     * Sets the userId property value. User id, or 'unknown' for calls without a user
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

    /**
     * Sets the userName property value. The userName property
     * @param string|null $value Value to set for the userName property.
    */
    public function setUserName(?string $value): void {
        $this->userName = $value;
    }

}
