<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageFormResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $action A layout only: the id of the element whose send was pressed. Absent, the first send of the layout is used.
    */
    private ?string $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $block The form's position in that message's blocks
    */
    private ?float $block = null;
    
    /**
     * @var string|null $messageId The agent's message that carries the form
    */
    private ?string $messageId = null;
    
    /**
     * @var ChannelMessageFormResponseDto_values|null $values The answers: a layout's state, or a form's values by field key. At most 16,000 characters of JSON.
    */
    private ?ChannelMessageFormResponseDto_values $values = null;
    
    /**
     * Instantiates a new ChannelMessageFormResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageFormResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageFormResponseDto {
        return new ChannelMessageFormResponseDto();
    }

    /**
     * Gets the action property value. A layout only: the id of the element whose send was pressed. Absent, the first send of the layout is used.
     * @return string|null
    */
    public function getAction(): ?string {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the block property value. The form's position in that message's blocks
     * @return float|null
    */
    public function getBlock(): ?float {
        return $this->block;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getStringValue()),
            'block' => fn(ParseNode $n) => $o->setBlock($n->getFloatValue()),
            'messageId' => fn(ParseNode $n) => $o->setMessageId($n->getStringValue()),
            'values' => fn(ParseNode $n) => $o->setValues($n->getObjectValue([ChannelMessageFormResponseDto_values::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the messageId property value. The agent's message that carries the form
     * @return string|null
    */
    public function getMessageId(): ?string {
        return $this->messageId;
    }

    /**
     * Gets the values property value. The answers: a layout's state, or a form's values by field key. At most 16,000 characters of JSON.
     * @return ChannelMessageFormResponseDto_values|null
    */
    public function getValues(): ?ChannelMessageFormResponseDto_values {
        return $this->values;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('action', $this->getAction());
        $writer->writeFloatValue('block', $this->getBlock());
        $writer->writeStringValue('messageId', $this->getMessageId());
        $writer->writeObjectValue('values', $this->getValues());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. A layout only: the id of the element whose send was pressed. Absent, the first send of the layout is used.
     * @param string|null $value Value to set for the action property.
    */
    public function setAction(?string $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the block property value. The form's position in that message's blocks
     * @param float|null $value Value to set for the block property.
    */
    public function setBlock(?float $value): void {
        $this->block = $value;
    }

    /**
     * Sets the messageId property value. The agent's message that carries the form
     * @param string|null $value Value to set for the messageId property.
    */
    public function setMessageId(?string $value): void {
        $this->messageId = $value;
    }

    /**
     * Sets the values property value. The answers: a layout's state, or a form's values by field key. At most 16,000 characters of JSON.
     * @param ChannelMessageFormResponseDto_values|null $value Value to set for the values property.
    */
    public function setValues(?ChannelMessageFormResponseDto_values $value): void {
        $this->values = $value;
    }

}
