<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationAgentHandoffResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at The at property
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $byUserId The staff member whose reply took the conversation
    */
    private ?string $byUserId = null;
    
    /**
     * @var ConversationAgentHandoffResponse_reason|null $reason The reason property
    */
    private ?ConversationAgentHandoffResponse_reason $reason = null;
    
    /**
     * Instantiates a new ConversationAgentHandoffResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationAgentHandoffResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationAgentHandoffResponse {
        return new ConversationAgentHandoffResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the byUserId property value. The staff member whose reply took the conversation
     * @return string|null
    */
    public function getByUserId(): ?string {
        return $this->byUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'byUserId' => fn(ParseNode $n) => $o->setByUserId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(ConversationAgentHandoffResponse_reason::class)),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return ConversationAgentHandoffResponse_reason|null
    */
    public function getReason(): ?ConversationAgentHandoffResponse_reason {
        return $this->reason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('byUserId', $this->getByUserId());
        $writer->writeEnumValue('reason', $this->getReason());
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
     * Sets the at property value. The at property
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the byUserId property value. The staff member whose reply took the conversation
     * @param string|null $value Value to set for the byUserId property.
    */
    public function setByUserId(?string $value): void {
        $this->byUserId = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param ConversationAgentHandoffResponse_reason|null $value Value to set for the reason property.
    */
    public function setReason(?ConversationAgentHandoffResponse_reason $value): void {
        $this->reason = $value;
    }

}
