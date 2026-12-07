<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteHostingMaintenanceResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var bool|null $on The on property
    */
    private ?bool $on = null;
    
    /**
     * @var DateTime|null $setAt The setAt property
    */
    private ?DateTime $setAt = null;
    
    /**
     * @var SiteActorResponse|null $setBy The setBy property
    */
    private ?SiteActorResponse $setBy = null;
    
    /**
     * @var DateTime|null $until The until property
    */
    private ?DateTime $until = null;
    
    /**
     * Instantiates a new SiteHostingMaintenanceResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteHostingMaintenanceResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteHostingMaintenanceResponse {
        return new SiteHostingMaintenanceResponse();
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
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'on' => fn(ParseNode $n) => $o->setOn($n->getBooleanValue()),
            'setAt' => fn(ParseNode $n) => $o->setSetAt($n->getDateTimeValue()),
            'setBy' => fn(ParseNode $n) => $o->setSetBy($n->getObjectValue([SiteActorResponse::class, 'createFromDiscriminatorValue'])),
            'until' => fn(ParseNode $n) => $o->setUntil($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the on property value. The on property
     * @return bool|null
    */
    public function getOn(): ?bool {
        return $this->on;
    }

    /**
     * Gets the setAt property value. The setAt property
     * @return DateTime|null
    */
    public function getSetAt(): ?DateTime {
        return $this->setAt;
    }

    /**
     * Gets the setBy property value. The setBy property
     * @return SiteActorResponse|null
    */
    public function getSetBy(): ?SiteActorResponse {
        return $this->setBy;
    }

    /**
     * Gets the until property value. The until property
     * @return DateTime|null
    */
    public function getUntil(): ?DateTime {
        return $this->until;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeBooleanValue('on', $this->getOn());
        $writer->writeDateTimeValue('setAt', $this->getSetAt());
        $writer->writeObjectValue('setBy', $this->getSetBy());
        $writer->writeDateTimeValue('until', $this->getUntil());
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
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the on property value. The on property
     * @param bool|null $value Value to set for the on property.
    */
    public function setOn(?bool $value): void {
        $this->on = $value;
    }

    /**
     * Sets the setAt property value. The setAt property
     * @param DateTime|null $value Value to set for the setAt property.
    */
    public function setSetAt(?DateTime $value): void {
        $this->setAt = $value;
    }

    /**
     * Sets the setBy property value. The setBy property
     * @param SiteActorResponse|null $value Value to set for the setBy property.
    */
    public function setSetBy(?SiteActorResponse $value): void {
        $this->setBy = $value;
    }

    /**
     * Sets the until property value. The until property
     * @param DateTime|null $value Value to set for the until property.
    */
    public function setUntil(?DateTime $value): void {
        $this->until = $value;
    }

}
