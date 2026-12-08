<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationNotifications implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $unassignedRecipients User IDs to notify when a conversation has no assignee and remains unread after the delay.
    */
    private ?array $unassignedRecipients = null;
    
    /**
     * @var float|null $unreadMessageEmailDelayMinutes Minutes to wait after an inbound message before sending an unread digest email. 0 schedules immediately.
    */
    private ?float $unreadMessageEmailDelayMinutes = null;
    
    /**
     * Instantiates a new OrganizationNotifications and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setUnreadMessageEmailDelayMinutes(5);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationNotifications
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationNotifications {
        return new OrganizationNotifications();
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
            'unassignedRecipients' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setUnassignedRecipients($val);
            },
            'unreadMessageEmailDelayMinutes' => fn(ParseNode $n) => $o->setUnreadMessageEmailDelayMinutes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the unassignedRecipients property value. User IDs to notify when a conversation has no assignee and remains unread after the delay.
     * @return array<string>|null
    */
    public function getUnassignedRecipients(): ?array {
        return $this->unassignedRecipients;
    }

    /**
     * Gets the unreadMessageEmailDelayMinutes property value. Minutes to wait after an inbound message before sending an unread digest email. 0 schedules immediately.
     * @return float|null
    */
    public function getUnreadMessageEmailDelayMinutes(): ?float {
        return $this->unreadMessageEmailDelayMinutes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('unassignedRecipients', $this->getUnassignedRecipients());
        $writer->writeFloatValue('unreadMessageEmailDelayMinutes', $this->getUnreadMessageEmailDelayMinutes());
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
     * Sets the unassignedRecipients property value. User IDs to notify when a conversation has no assignee and remains unread after the delay.
     * @param array<string>|null $value Value to set for the unassignedRecipients property.
    */
    public function setUnassignedRecipients(?array $value): void {
        $this->unassignedRecipients = $value;
    }

    /**
     * Sets the unreadMessageEmailDelayMinutes property value. Minutes to wait after an inbound message before sending an unread digest email. 0 schedules immediately.
     * @param float|null $value Value to set for the unreadMessageEmailDelayMinutes property.
    */
    public function setUnreadMessageEmailDelayMinutes(?float $value): void {
        $this->unreadMessageEmailDelayMinutes = $value;
    }

}
