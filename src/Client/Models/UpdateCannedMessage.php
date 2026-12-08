<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateCannedMessage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim.
    */
    private ?string $body = null;
    
    /**
     * @var string|null $label Human-friendly title shown in the picker
    */
    private ?string $label = null;
    
    /**
     * @var string|null $shortcut Short slash trigger (lowercase letters, numbers and hyphens; no leading slash)
    */
    private ?string $shortcut = null;
    
    /**
     * @var array<UpdateCannedMessage_types>|null $types Features this canned message applies to (at least one)
    */
    private ?array $types = null;
    
    /**
     * Instantiates a new UpdateCannedMessage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateCannedMessage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateCannedMessage {
        return new UpdateCannedMessage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'shortcut' => fn(ParseNode $n) => $o->setShortcut($n->getStringValue()),
            'types' => fn(ParseNode $n) => $o->setTypes($n->getCollectionOfEnumValues(UpdateCannedMessage_types::class)),
        ];
    }

    /**
     * Gets the label property value. Human-friendly title shown in the picker
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the shortcut property value. Short slash trigger (lowercase letters, numbers and hyphens; no leading slash)
     * @return string|null
    */
    public function getShortcut(): ?string {
        return $this->shortcut;
    }

    /**
     * Gets the types property value. Features this canned message applies to (at least one)
     * @return array<UpdateCannedMessage_types>|null
    */
    public function getTypes(): ?array {
        return $this->types;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('shortcut', $this->getShortcut());
        $writer->writeCollectionOfEnumValues('types', $this->getTypes());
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
     * Sets the body property value. Message body inserted into the composer. Placeholders such as {{first_name}} are stored verbatim.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the label property value. Human-friendly title shown in the picker
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the shortcut property value. Short slash trigger (lowercase letters, numbers and hyphens; no leading slash)
     * @param string|null $value Value to set for the shortcut property.
    */
    public function setShortcut(?string $value): void {
        $this->shortcut = $value;
    }

    /**
     * Sets the types property value. Features this canned message applies to (at least one)
     * @param array<UpdateCannedMessage_types>|null $value Value to set for the types property.
    */
    public function setTypes(?array $value): void {
        $this->types = $value;
    }

}
