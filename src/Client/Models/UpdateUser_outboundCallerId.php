<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Outbound caller ID presented for this user in the active organization, in the shared outbound caller-ID shape (#1737); written to their membership there (ADR 0373 decision 8). An organization control, so it is set here rather than by the user. Setting or changing it clears the verified state — an `external_number` is ignored at call time until ownership is confirmed via POST /v1/voip/caller-id-verifications/user/{userId}. Set `null` to clear.
*/
class UpdateUser_outboundCallerId extends OutboundCallerIdInput implements Parsable 
{
    /**
     * Instantiates a new UpdateUser_outboundCallerId and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUser_outboundCallerId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUser_outboundCallerId {
        return new UpdateUser_outboundCallerId();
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
