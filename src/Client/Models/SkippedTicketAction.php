<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SkippedTicketAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var SkippedTicketAction_action|null $action The action property
    */
    private ?SkippedTicketAction_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SkippedTicketAction_reason|null $reason The reason property
    */
    private ?SkippedTicketAction_reason $reason = null;
    
    /**
     * Instantiates a new SkippedTicketAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SkippedTicketAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SkippedTicketAction {
        return new SkippedTicketAction();
    }

    /**
     * Gets the action property value. The action property
     * @return SkippedTicketAction_action|null
    */
    public function getAction(): ?SkippedTicketAction_action {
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(SkippedTicketAction_action::class)),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(SkippedTicketAction_reason::class)),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return SkippedTicketAction_reason|null
    */
    public function getReason(): ?SkippedTicketAction_reason {
        return $this->reason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param SkippedTicketAction_action|null $value Value to set for the action property.
    */
    public function setAction(?SkippedTicketAction_action $value): void {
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
     * Sets the reason property value. The reason property
     * @param SkippedTicketAction_reason|null $value Value to set for the reason property.
    */
    public function setReason(?SkippedTicketAction_reason $value): void {
        $this->reason = $value;
    }

}
