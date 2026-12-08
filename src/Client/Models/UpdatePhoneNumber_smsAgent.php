<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * The agent that answers inbound SMS to this number (ADR 0423). Pass null to remove it; omit to leave unchanged. Refused unless the number receives SMS and can send it.
*/
class UpdatePhoneNumber_smsAgent extends ChannelAgentBindingInput implements Parsable 
{
    /**
     * Instantiates a new UpdatePhoneNumber_smsAgent and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdatePhoneNumber_smsAgent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdatePhoneNumber_smsAgent {
        return new UpdatePhoneNumber_smsAgent();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
    }

}
