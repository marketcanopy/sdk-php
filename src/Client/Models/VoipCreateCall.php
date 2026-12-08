<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipCreateCall implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $from Org-owned caller-ID number (E.164). Validated for ownership.
    */
    private ?string $from = null;
    
    /**
     * @var bool|null $record Record the answered session.
    */
    private ?bool $record = null;
    
    /**
     * @var string|null $region Requested origination region (region name). Unknown name is a 422. Falls back to the platform default region, then any healthy node.
    */
    private ?string $region = null;
    
    /**
     * @var float|null $timeoutSec Ring/answer timeout in seconds (default 30).
    */
    private ?float $timeoutSec = null;
    
    /**
     * @var string|null $to Destination number to dial (E.164).
    */
    private ?string $to = null;
    
    /**
     * @var string|null $url Customer webhook returning verbs on answer. Exactly one of `verbs` or `url` is required.
    */
    private ?string $url = null;
    
    /**
     * @var array<BaseVerbDto>|null $verbs Inline verb document the answered call runs. Exactly one of `verbs` or `url` is required; capped at 50 verbs.
    */
    private ?array $verbs = null;
    
    /**
     * Instantiates a new VoipCreateCall and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipCreateCall
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipCreateCall {
        return new VoipCreateCall();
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
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'record' => fn(ParseNode $n) => $o->setRecord($n->getBooleanValue()),
            'region' => fn(ParseNode $n) => $o->setRegion($n->getStringValue()),
            'timeoutSec' => fn(ParseNode $n) => $o->setTimeoutSec($n->getFloatValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'verbs' => fn(ParseNode $n) => $o->setVerbs($n->getCollectionOfObjectValues([BaseVerbDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the from property value. Org-owned caller-ID number (E.164). Validated for ownership.
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the record property value. Record the answered session.
     * @return bool|null
    */
    public function getRecord(): ?bool {
        return $this->record;
    }

    /**
     * Gets the region property value. Requested origination region (region name). Unknown name is a 422. Falls back to the platform default region, then any healthy node.
     * @return string|null
    */
    public function getRegion(): ?string {
        return $this->region;
    }

    /**
     * Gets the timeoutSec property value. Ring/answer timeout in seconds (default 30).
     * @return float|null
    */
    public function getTimeoutSec(): ?float {
        return $this->timeoutSec;
    }

    /**
     * Gets the to property value. Destination number to dial (E.164).
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Gets the url property value. Customer webhook returning verbs on answer. Exactly one of `verbs` or `url` is required.
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Gets the verbs property value. Inline verb document the answered call runs. Exactly one of `verbs` or `url` is required; capped at 50 verbs.
     * @return array<BaseVerbDto>|null
    */
    public function getVerbs(): ?array {
        return $this->verbs;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeBooleanValue('record', $this->getRecord());
        $writer->writeStringValue('region', $this->getRegion());
        $writer->writeFloatValue('timeoutSec', $this->getTimeoutSec());
        $writer->writeStringValue('to', $this->getTo());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeCollectionOfObjectValues('verbs', $this->getVerbs());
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
     * Sets the from property value. Org-owned caller-ID number (E.164). Validated for ownership.
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the record property value. Record the answered session.
     * @param bool|null $value Value to set for the record property.
    */
    public function setRecord(?bool $value): void {
        $this->record = $value;
    }

    /**
     * Sets the region property value. Requested origination region (region name). Unknown name is a 422. Falls back to the platform default region, then any healthy node.
     * @param string|null $value Value to set for the region property.
    */
    public function setRegion(?string $value): void {
        $this->region = $value;
    }

    /**
     * Sets the timeoutSec property value. Ring/answer timeout in seconds (default 30).
     * @param float|null $value Value to set for the timeoutSec property.
    */
    public function setTimeoutSec(?float $value): void {
        $this->timeoutSec = $value;
    }

    /**
     * Sets the to property value. Destination number to dial (E.164).
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

    /**
     * Sets the url property value. Customer webhook returning verbs on answer. Exactly one of `verbs` or `url` is required.
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Sets the verbs property value. Inline verb document the answered call runs. Exactly one of `verbs` or `url` is required; capped at 50 verbs.
     * @param array<BaseVerbDto>|null $value Value to set for the verbs property.
    */
    public function setVerbs(?array $value): void {
        $this->verbs = $value;
    }

}
