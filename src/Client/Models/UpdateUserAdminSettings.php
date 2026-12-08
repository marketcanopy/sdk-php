<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateUserAdminSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdateUserNotifications|null $notifications Per-user notification opt-outs
    */
    private ?UpdateUserNotifications $notifications = null;
    
    /**
     * Instantiates a new UpdateUserAdminSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUserAdminSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUserAdminSettings {
        return new UpdateUserAdminSettings();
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
            'notifications' => fn(ParseNode $n) => $o->setNotifications($n->getObjectValue([UpdateUserNotifications::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the notifications property value. Per-user notification opt-outs
     * @return UpdateUserNotifications|null
    */
    public function getNotifications(): ?UpdateUserNotifications {
        return $this->notifications;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('notifications', $this->getNotifications());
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
     * Sets the notifications property value. Per-user notification opt-outs
     * @param UpdateUserNotifications|null $value Value to set for the notifications property.
    */
    public function setNotifications(?UpdateUserNotifications $value): void {
        $this->notifications = $value;
    }

}
