<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateFirewallRuleDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FirewallChannel>|null $channels Channels to block. Only the channels the rule's type is enforced on are accepted; 'all' is exclusive, and 'api' cannot be named on an outbound rule (ADR 0372).
    */
    private ?array $channels = null;
    
    /**
     * @var string|null $description Why this identity is blocked
    */
    private ?string $description = null;
    
    /**
     * @var CreateFirewallRuleDto_direction|null $direction The direction property
    */
    private ?CreateFirewallRuleDto_direction $direction = null;
    
    /**
     * @var CreateFirewallRuleDto_type|null $type The type property
    */
    private ?CreateFirewallRuleDto_type $type = null;
    
    /**
     * @var string|null $value Phone, email, IP address, or Contact ID
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new CreateFirewallRuleDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDirection(new CreateFirewallRuleDto_direction('both'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateFirewallRuleDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateFirewallRuleDto {
        return new CreateFirewallRuleDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channels property value. Channels to block. Only the channels the rule's type is enforced on are accepted; 'all' is exclusive, and 'api' cannot be named on an outbound rule (ADR 0372).
     * @return array<FirewallChannel>|null
    */
    public function getChannels(): ?array {
        return $this->channels;
    }

    /**
     * Gets the description property value. Why this identity is blocked
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the direction property value. The direction property
     * @return CreateFirewallRuleDto_direction|null
    */
    public function getDirection(): ?CreateFirewallRuleDto_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channels' => fn(ParseNode $n) => $o->setChannels($n->getCollectionOfEnumValues(FirewallChannel::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(CreateFirewallRuleDto_direction::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(CreateFirewallRuleDto_type::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the type property value. The type property
     * @return CreateFirewallRuleDto_type|null
    */
    public function getType(): ?CreateFirewallRuleDto_type {
        return $this->type;
    }

    /**
     * Gets the value property value. Phone, email, IP address, or Contact ID
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('channels', $this->getChannels());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the channels property value. Channels to block. Only the channels the rule's type is enforced on are accepted; 'all' is exclusive, and 'api' cannot be named on an outbound rule (ADR 0372).
     * @param array<FirewallChannel>|null $value Value to set for the channels property.
    */
    public function setChannels(?array $value): void {
        $this->channels = $value;
    }

    /**
     * Sets the description property value. Why this identity is blocked
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param CreateFirewallRuleDto_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?CreateFirewallRuleDto_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param CreateFirewallRuleDto_type|null $value Value to set for the type property.
    */
    public function setType(?CreateFirewallRuleDto_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the value property value. Phone, email, IP address, or Contact ID
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
