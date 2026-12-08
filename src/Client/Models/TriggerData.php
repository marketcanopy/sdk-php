<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TriggerData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $method For event triggers: method (create/update/delete)
    */
    private ?string $method = null;
    
    /**
     * @var string|null $scheduleKey For schedule triggers (future)
    */
    private ?string $scheduleKey = null;
    
    /**
     * @var NexusServices|null $service For event triggers: service that emitted the event
    */
    private ?NexusServices $service = null;
    
    /**
     * Instantiates a new TriggerData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TriggerData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TriggerData {
        return new TriggerData();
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
            'method' => fn(ParseNode $n) => $o->setMethod($n->getStringValue()),
            'scheduleKey' => fn(ParseNode $n) => $o->setScheduleKey($n->getStringValue()),
            'service' => fn(ParseNode $n) => $o->setService($n->getEnumValue(NexusServices::class)),
        ];
    }

    /**
     * Gets the method property value. For event triggers: method (create/update/delete)
     * @return string|null
    */
    public function getMethod(): ?string {
        return $this->method;
    }

    /**
     * Gets the scheduleKey property value. For schedule triggers (future)
     * @return string|null
    */
    public function getScheduleKey(): ?string {
        return $this->scheduleKey;
    }

    /**
     * Gets the service property value. For event triggers: service that emitted the event
     * @return NexusServices|null
    */
    public function getService(): ?NexusServices {
        return $this->service;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('method', $this->getMethod());
        $writer->writeStringValue('scheduleKey', $this->getScheduleKey());
        $writer->writeEnumValue('service', $this->getService());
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
     * Sets the method property value. For event triggers: method (create/update/delete)
     * @param string|null $value Value to set for the method property.
    */
    public function setMethod(?string $value): void {
        $this->method = $value;
    }

    /**
     * Sets the scheduleKey property value. For schedule triggers (future)
     * @param string|null $value Value to set for the scheduleKey property.
    */
    public function setScheduleKey(?string $value): void {
        $this->scheduleKey = $value;
    }

    /**
     * Sets the service property value. For event triggers: service that emitted the event
     * @param NexusServices|null $value Value to set for the service property.
    */
    public function setService(?NexusServices $value): void {
        $this->service = $value;
    }

}
