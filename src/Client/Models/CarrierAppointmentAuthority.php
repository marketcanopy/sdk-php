<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierAppointmentAuthority implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $canBind The canBind property
    */
    private ?bool $canBind = null;
    
    /**
     * @var bool|null $canQuote The canQuote property
    */
    private ?bool $canQuote = null;
    
    /**
     * @var bool|null $instantIssueAuthorized The instantIssueAuthorized property
    */
    private ?bool $instantIssueAuthorized = null;
    
    /**
     * Instantiates a new CarrierAppointmentAuthority and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCanBind(false);
        $this->setCanQuote(true);
        $this->setInstantIssueAuthorized(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointmentAuthority
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointmentAuthority {
        return new CarrierAppointmentAuthority();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canBind property value. The canBind property
     * @return bool|null
    */
    public function getCanBind(): ?bool {
        return $this->canBind;
    }

    /**
     * Gets the canQuote property value. The canQuote property
     * @return bool|null
    */
    public function getCanQuote(): ?bool {
        return $this->canQuote;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'canBind' => fn(ParseNode $n) => $o->setCanBind($n->getBooleanValue()),
            'canQuote' => fn(ParseNode $n) => $o->setCanQuote($n->getBooleanValue()),
            'instantIssueAuthorized' => fn(ParseNode $n) => $o->setInstantIssueAuthorized($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the instantIssueAuthorized property value. The instantIssueAuthorized property
     * @return bool|null
    */
    public function getInstantIssueAuthorized(): ?bool {
        return $this->instantIssueAuthorized;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('canBind', $this->getCanBind());
        $writer->writeBooleanValue('canQuote', $this->getCanQuote());
        $writer->writeBooleanValue('instantIssueAuthorized', $this->getInstantIssueAuthorized());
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
     * Sets the canBind property value. The canBind property
     * @param bool|null $value Value to set for the canBind property.
    */
    public function setCanBind(?bool $value): void {
        $this->canBind = $value;
    }

    /**
     * Sets the canQuote property value. The canQuote property
     * @param bool|null $value Value to set for the canQuote property.
    */
    public function setCanQuote(?bool $value): void {
        $this->canQuote = $value;
    }

    /**
     * Sets the instantIssueAuthorized property value. The instantIssueAuthorized property
     * @param bool|null $value Value to set for the instantIssueAuthorized property.
    */
    public function setInstantIssueAuthorized(?bool $value): void {
        $this->instantIssueAuthorized = $value;
    }

}
