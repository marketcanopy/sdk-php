<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipTransferCall implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $targetOrganizationId The organization of a person outside the call's organization, when `to` is their user id. Admitted only when both organizations' external access allows calls (ADR 0374).
    */
    private ?string $targetOrganizationId = null;
    
    /**
     * @var string|null $to Transfer destination — an E.164 number, a user id, or 2-6 extension digits in the call's organization.
    */
    private ?string $to = null;
    
    /**
     * Instantiates a new VoipTransferCall and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipTransferCall
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipTransferCall {
        return new VoipTransferCall();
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
            'targetOrganizationId' => fn(ParseNode $n) => $o->setTargetOrganizationId($n->getStringValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the targetOrganizationId property value. The organization of a person outside the call's organization, when `to` is their user id. Admitted only when both organizations' external access allows calls (ADR 0374).
     * @return string|null
    */
    public function getTargetOrganizationId(): ?string {
        return $this->targetOrganizationId;
    }

    /**
     * Gets the to property value. Transfer destination — an E.164 number, a user id, or 2-6 extension digits in the call's organization.
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('targetOrganizationId', $this->getTargetOrganizationId());
        $writer->writeStringValue('to', $this->getTo());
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
     * Sets the targetOrganizationId property value. The organization of a person outside the call's organization, when `to` is their user id. Admitted only when both organizations' external access allows calls (ADR 0374).
     * @param string|null $value Value to set for the targetOrganizationId property.
    */
    public function setTargetOrganizationId(?string $value): void {
        $this->targetOrganizationId = $value;
    }

    /**
     * Sets the to property value. Transfer destination — an E.164 number, a user id, or 2-6 extension digits in the call's organization.
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

}
