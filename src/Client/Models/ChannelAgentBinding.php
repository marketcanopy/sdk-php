<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelAgentBinding implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $profileId The answering assistant profile: active, visible to the organization and external-audience
    */
    private ?string $profileId = null;
    
    /**
     * @var ChannelAgentBinding_replyMode|null $replyMode The replyMode property
    */
    private ?ChannelAgentBinding_replyMode $replyMode = null;
    
    /**
     * @var string|null $scheduleId Schedule `outside_business_hours` is evaluated against; the organization default schedule when absent
    */
    private ?string $scheduleId = null;
    
    /**
     * @var ChannelAgentBinding_when|null $when The when property
    */
    private ?ChannelAgentBinding_when $when = null;
    
    /**
     * Instantiates a new ChannelAgentBinding and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setWhen(new ChannelAgentBinding_when('always'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelAgentBinding
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelAgentBinding {
        return new ChannelAgentBinding();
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
            'profileId' => fn(ParseNode $n) => $o->setProfileId($n->getStringValue()),
            'replyMode' => fn(ParseNode $n) => $o->setReplyMode($n->getEnumValue(ChannelAgentBinding_replyMode::class)),
            'scheduleId' => fn(ParseNode $n) => $o->setScheduleId($n->getStringValue()),
            'when' => fn(ParseNode $n) => $o->setWhen($n->getEnumValue(ChannelAgentBinding_when::class)),
        ];
    }

    /**
     * Gets the profileId property value. The answering assistant profile: active, visible to the organization and external-audience
     * @return string|null
    */
    public function getProfileId(): ?string {
        return $this->profileId;
    }

    /**
     * Gets the replyMode property value. The replyMode property
     * @return ChannelAgentBinding_replyMode|null
    */
    public function getReplyMode(): ?ChannelAgentBinding_replyMode {
        return $this->replyMode;
    }

    /**
     * Gets the scheduleId property value. Schedule `outside_business_hours` is evaluated against; the organization default schedule when absent
     * @return string|null
    */
    public function getScheduleId(): ?string {
        return $this->scheduleId;
    }

    /**
     * Gets the when property value. The when property
     * @return ChannelAgentBinding_when|null
    */
    public function getWhen(): ?ChannelAgentBinding_when {
        return $this->when;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('profileId', $this->getProfileId());
        $writer->writeEnumValue('replyMode', $this->getReplyMode());
        $writer->writeStringValue('scheduleId', $this->getScheduleId());
        $writer->writeEnumValue('when', $this->getWhen());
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
     * Sets the profileId property value. The answering assistant profile: active, visible to the organization and external-audience
     * @param string|null $value Value to set for the profileId property.
    */
    public function setProfileId(?string $value): void {
        $this->profileId = $value;
    }

    /**
     * Sets the replyMode property value. The replyMode property
     * @param ChannelAgentBinding_replyMode|null $value Value to set for the replyMode property.
    */
    public function setReplyMode(?ChannelAgentBinding_replyMode $value): void {
        $this->replyMode = $value;
    }

    /**
     * Sets the scheduleId property value. Schedule `outside_business_hours` is evaluated against; the organization default schedule when absent
     * @param string|null $value Value to set for the scheduleId property.
    */
    public function setScheduleId(?string $value): void {
        $this->scheduleId = $value;
    }

    /**
     * Sets the when property value. The when property
     * @param ChannelAgentBinding_when|null $value Value to set for the when property.
    */
    public function setWhen(?ChannelAgentBinding_when $value): void {
        $this->when = $value;
    }

}
