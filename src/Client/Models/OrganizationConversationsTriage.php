<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationConversationsTriage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationConversationsTriage_mode|null $mode What AI does with a new ticket: nothing, suggest its type, priority and tags, or also set the type and priority it is sure of. Charged to the organization.
    */
    private ?OrganizationConversationsTriage_mode $mode = null;
    
    /**
     * Instantiates a new OrganizationConversationsTriage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMode(new OrganizationConversationsTriage_mode('off'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationConversationsTriage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationConversationsTriage {
        return new OrganizationConversationsTriage();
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
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(OrganizationConversationsTriage_mode::class)),
        ];
    }

    /**
     * Gets the mode property value. What AI does with a new ticket: nothing, suggest its type, priority and tags, or also set the type and priority it is sure of. Charged to the organization.
     * @return OrganizationConversationsTriage_mode|null
    */
    public function getMode(): ?OrganizationConversationsTriage_mode {
        return $this->mode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('mode', $this->getMode());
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
     * Sets the mode property value. What AI does with a new ticket: nothing, suggest its type, priority and tags, or also set the type and priority it is sure of. Charged to the organization.
     * @param OrganizationConversationsTriage_mode|null $value Value to set for the mode property.
    */
    public function setMode(?OrganizationConversationsTriage_mode $value): void {
        $this->mode = $value;
    }

}
