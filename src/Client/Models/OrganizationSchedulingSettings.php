<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSchedulingSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationSchedulingSettings_defaultAssistantCalendarAccess|null $defaultAssistantCalendarAccess Assistant calendar access every member gets by default: none, availability (see free/busy), or book (also place, cancel and reschedule). A member may revoke it for themselves.
    */
    private ?OrganizationSchedulingSettings_defaultAssistantCalendarAccess $defaultAssistantCalendarAccess = null;
    
    /**
     * Instantiates a new OrganizationSchedulingSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDefaultAssistantCalendarAccess(new OrganizationSchedulingSettings_defaultAssistantCalendarAccess('book'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSchedulingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSchedulingSettings {
        return new OrganizationSchedulingSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultAssistantCalendarAccess property value. Assistant calendar access every member gets by default: none, availability (see free/busy), or book (also place, cancel and reschedule). A member may revoke it for themselves.
     * @return OrganizationSchedulingSettings_defaultAssistantCalendarAccess|null
    */
    public function getDefaultAssistantCalendarAccess(): ?OrganizationSchedulingSettings_defaultAssistantCalendarAccess {
        return $this->defaultAssistantCalendarAccess;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultAssistantCalendarAccess' => fn(ParseNode $n) => $o->setDefaultAssistantCalendarAccess($n->getEnumValue(OrganizationSchedulingSettings_defaultAssistantCalendarAccess::class)),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('defaultAssistantCalendarAccess', $this->getDefaultAssistantCalendarAccess());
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
     * Sets the defaultAssistantCalendarAccess property value. Assistant calendar access every member gets by default: none, availability (see free/busy), or book (also place, cancel and reschedule). A member may revoke it for themselves.
     * @param OrganizationSchedulingSettings_defaultAssistantCalendarAccess|null $value Value to set for the defaultAssistantCalendarAccess property.
    */
    public function setDefaultAssistantCalendarAccess(?OrganizationSchedulingSettings_defaultAssistantCalendarAccess $value): void {
        $this->defaultAssistantCalendarAccess = $value;
    }

}
