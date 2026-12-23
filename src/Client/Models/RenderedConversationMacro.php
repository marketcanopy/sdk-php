<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class RenderedConversationMacro implements AdditionalDataHolder, Parsable 
{
    /**
     * @var CannedMessageActions|null $actions The actions property
    */
    private ?CannedMessageActions $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body The reply with its placeholders filled in for this conversation. Empty when the macro only changes the ticket.
    */
    private ?string $body = null;
    
    /**
     * @var string|null $cannedMessageId The canned message
    */
    private ?string $cannedMessageId = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var array<string>|null $missing Placeholders with no value and no fallback. They are still in `body`: ask the agent to complete it instead of sending.
    */
    private ?array $missing = null;
    
    /**
     * Instantiates a new RenderedConversationMacro and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RenderedConversationMacro
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RenderedConversationMacro {
        return new RenderedConversationMacro();
    }

    /**
     * Gets the actions property value. The actions property
     * @return CannedMessageActions|null
    */
    public function getActions(): ?CannedMessageActions {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. The reply with its placeholders filled in for this conversation. Empty when the macro only changes the ticket.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the cannedMessageId property value. The canned message
     * @return string|null
    */
    public function getCannedMessageId(): ?string {
        return $this->cannedMessageId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getObjectValue([CannedMessageActions::class, 'createFromDiscriminatorValue'])),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'cannedMessageId' => fn(ParseNode $n) => $o->setCannedMessageId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'missing' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setMissing($val);
            },
        ];
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the missing property value. Placeholders with no value and no fallback. They are still in `body`: ask the agent to complete it instead of sending.
     * @return array<string>|null
    */
    public function getMissing(): ?array {
        return $this->missing;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('actions', $this->getActions());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('cannedMessageId', $this->getCannedMessageId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeCollectionOfPrimitiveValues('missing', $this->getMissing());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. The actions property
     * @param CannedMessageActions|null $value Value to set for the actions property.
    */
    public function setActions(?CannedMessageActions $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the body property value. The reply with its placeholders filled in for this conversation. Empty when the macro only changes the ticket.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the cannedMessageId property value. The canned message
     * @param string|null $value Value to set for the cannedMessageId property.
    */
    public function setCannedMessageId(?string $value): void {
        $this->cannedMessageId = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the missing property value. Placeholders with no value and no fallback. They are still in `body`: ask the agent to complete it instead of sending.
     * @param array<string>|null $value Value to set for the missing property.
    */
    public function setMissing(?array $value): void {
        $this->missing = $value;
    }

}
