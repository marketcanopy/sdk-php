<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteServing implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $reason Why the site is off, such as `bandwidth`
    */
    private ?string $reason = null;
    
    /**
     * @var DateTime|null $since The since property
    */
    private ?DateTime $since = null;
    
    /**
     * @var SiteServing_state|null $state The state property
    */
    private ?SiteServing_state $state = null;
    
    /**
     * Instantiates a new SiteServing and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteServing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteServing {
        return new SiteServing();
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
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'since' => fn(ParseNode $n) => $o->setSince($n->getDateTimeValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(SiteServing_state::class)),
        ];
    }

    /**
     * Gets the reason property value. Why the site is off, such as `bandwidth`
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the since property value. The since property
     * @return DateTime|null
    */
    public function getSince(): ?DateTime {
        return $this->since;
    }

    /**
     * Gets the state property value. The state property
     * @return SiteServing_state|null
    */
    public function getState(): ?SiteServing_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeDateTimeValue('since', $this->getSince());
        $writer->writeEnumValue('state', $this->getState());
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
     * Sets the reason property value. Why the site is off, such as `bandwidth`
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the since property value. The since property
     * @param DateTime|null $value Value to set for the since property.
    */
    public function setSince(?DateTime $value): void {
        $this->since = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param SiteServing_state|null $value Value to set for the state property.
    */
    public function setState(?SiteServing_state $value): void {
        $this->state = $value;
    }

}
