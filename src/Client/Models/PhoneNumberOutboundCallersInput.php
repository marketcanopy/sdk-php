<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PhoneNumberOutboundCallersInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $everyone Everyone in the organization may call as this number.
    */
    private ?bool $everyone = null;
    
    /**
     * @var array<string>|null $queueIds Queues whose members may call as this number.
    */
    private ?array $queueIds = null;
    
    /**
     * @var array<string>|null $userIds People who may call as this number. Each must be an active member of the organization.
    */
    private ?array $userIds = null;
    
    /**
     * Instantiates a new PhoneNumberOutboundCallersInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEveryone(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberOutboundCallersInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberOutboundCallersInput {
        return new PhoneNumberOutboundCallersInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the everyone property value. Everyone in the organization may call as this number.
     * @return bool|null
    */
    public function getEveryone(): ?bool {
        return $this->everyone;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'everyone' => fn(ParseNode $n) => $o->setEveryone($n->getBooleanValue()),
            'queueIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setQueueIds($val);
            },
            'userIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setUserIds($val);
            },
        ];
    }

    /**
     * Gets the queueIds property value. Queues whose members may call as this number.
     * @return array<string>|null
    */
    public function getQueueIds(): ?array {
        return $this->queueIds;
    }

    /**
     * Gets the userIds property value. People who may call as this number. Each must be an active member of the organization.
     * @return array<string>|null
    */
    public function getUserIds(): ?array {
        return $this->userIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('everyone', $this->getEveryone());
        $writer->writeCollectionOfPrimitiveValues('queueIds', $this->getQueueIds());
        $writer->writeCollectionOfPrimitiveValues('userIds', $this->getUserIds());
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
     * Sets the everyone property value. Everyone in the organization may call as this number.
     * @param bool|null $value Value to set for the everyone property.
    */
    public function setEveryone(?bool $value): void {
        $this->everyone = $value;
    }

    /**
     * Sets the queueIds property value. Queues whose members may call as this number.
     * @param array<string>|null $value Value to set for the queueIds property.
    */
    public function setQueueIds(?array $value): void {
        $this->queueIds = $value;
    }

    /**
     * Sets the userIds property value. People who may call as this number. Each must be an active member of the organization.
     * @param array<string>|null $value Value to set for the userIds property.
    */
    public function setUserIds(?array $value): void {
        $this->userIds = $value;
    }

}
