<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TicketLinkResponse implements AdditionalDataHolder, Parsable 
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
     * @var string|null $byUserId The byUserId property
    */
    private ?string $byUserId = null;
    
    /**
     * @var string|null $conversationId The conversationId property
    */
    private ?string $conversationId = null;
    
    /**
     * @var TicketLinkResponse_kind|null $kind The kind property
    */
    private ?TicketLinkResponse_kind $kind = null;
    
    /**
     * @var float|null $number The other ticket's number
    */
    private ?float $number = null;
    
    /**
     * Instantiates a new TicketLinkResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TicketLinkResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TicketLinkResponse {
        return new TicketLinkResponse();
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
     * Gets the byUserId property value. The byUserId property
     * @return string|null
    */
    public function getByUserId(): ?string {
        return $this->byUserId;
    }

    /**
     * Gets the conversationId property value. The conversationId property
     * @return string|null
    */
    public function getConversationId(): ?string {
        return $this->conversationId;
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
            'conversationId' => fn(ParseNode $n) => $o->setConversationId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TicketLinkResponse_kind::class)),
            'number' => fn(ParseNode $n) => $o->setNumber($n->getFloatValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return TicketLinkResponse_kind|null
    */
    public function getKind(): ?TicketLinkResponse_kind {
        return $this->kind;
    }

    /**
     * Gets the number property value. The other ticket's number
     * @return float|null
    */
    public function getNumber(): ?float {
        return $this->number;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('byUserId', $this->getByUserId());
        $writer->writeStringValue('conversationId', $this->getConversationId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeFloatValue('number', $this->getNumber());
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
     * Sets the byUserId property value. The byUserId property
     * @param string|null $value Value to set for the byUserId property.
    */
    public function setByUserId(?string $value): void {
        $this->byUserId = $value;
    }

    /**
     * Sets the conversationId property value. The conversationId property
     * @param string|null $value Value to set for the conversationId property.
    */
    public function setConversationId(?string $value): void {
        $this->conversationId = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param TicketLinkResponse_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TicketLinkResponse_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the number property value. The other ticket's number
     * @param float|null $value Value to set for the number property.
    */
    public function setNumber(?float $value): void {
        $this->number = $value;
    }

}
