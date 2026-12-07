<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CloseConversationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $terminal Close the thread PERMANENTLY (ticketStatus "closed") instead of resolving it (ticketStatus "solved"). A resolved thread reopens by itself when the customer replies; a permanently closed one never does and only an agent can reopen it. Use this for spam and for threads that must stay out of the inbox.
    */
    private ?bool $terminal = null;
    
    /**
     * Instantiates a new CloseConversationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setTerminal(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CloseConversationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CloseConversationDto {
        return new CloseConversationDto();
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
            'terminal' => fn(ParseNode $n) => $o->setTerminal($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the terminal property value. Close the thread PERMANENTLY (ticketStatus "closed") instead of resolving it (ticketStatus "solved"). A resolved thread reopens by itself when the customer replies; a permanently closed one never does and only an agent can reopen it. Use this for spam and for threads that must stay out of the inbox.
     * @return bool|null
    */
    public function getTerminal(): ?bool {
        return $this->terminal;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('terminal', $this->getTerminal());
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
     * Sets the terminal property value. Close the thread PERMANENTLY (ticketStatus "closed") instead of resolving it (ticketStatus "solved"). A resolved thread reopens by itself when the customer replies; a permanently closed one never does and only an agent can reopen it. Use this for spam and for threads that must stay out of the inbox.
     * @param bool|null $value Value to set for the terminal property.
    */
    public function setTerminal(?bool $value): void {
        $this->terminal = $value;
    }

}
