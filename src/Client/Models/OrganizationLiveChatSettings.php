<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationLiveChatSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultScheduleId Default schedule for live chat (ref: Schedule). Used when a widget and its team have no schedule of their own (ADR-0091).
    */
    private ?string $defaultScheduleId = null;
    
    /**
     * Instantiates a new OrganizationLiveChatSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationLiveChatSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationLiveChatSettings {
        return new OrganizationLiveChatSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultScheduleId property value. Default schedule for live chat (ref: Schedule). Used when a widget and its team have no schedule of their own (ADR-0091).
     * @return string|null
    */
    public function getDefaultScheduleId(): ?string {
        return $this->defaultScheduleId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultScheduleId' => fn(ParseNode $n) => $o->setDefaultScheduleId($n->getStringValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultScheduleId', $this->getDefaultScheduleId());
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
     * Sets the defaultScheduleId property value. Default schedule for live chat (ref: Schedule). Used when a widget and its team have no schedule of their own (ADR-0091).
     * @param string|null $value Value to set for the defaultScheduleId property.
    */
    public function setDefaultScheduleId(?string $value): void {
        $this->defaultScheduleId = $value;
    }

}
