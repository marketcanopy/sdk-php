<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Org defaults visible in `/users/me` context (SMS, dialer, and direct outbound caller-id ids among others). Caller-id defaults pair with `settings.callerIdOverrides` for resolution order.
*/
class UserOrganizationContext_defaults extends UserOrganizationDefaults implements Parsable 
{
    /**
     * Instantiates a new UserOrganizationContext_defaults and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserOrganizationContext_defaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserOrganizationContext_defaults {
        return new UserOrganizationContext_defaults();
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
