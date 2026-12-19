<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Who may present this number as their outbound caller ID in "Call as", whatever its inbound routing (ADR 0702). Pass null to remove the setting; omit to leave it unchanged.
*/
class UpdatePhoneNumber_outboundCallers extends PhoneNumberOutboundCallersInput implements Parsable 
{
    /**
     * Instantiates a new UpdatePhoneNumber_outboundCallers and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdatePhoneNumber_outboundCallers
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdatePhoneNumber_outboundCallers {
        return new UpdatePhoneNumber_outboundCallers();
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
