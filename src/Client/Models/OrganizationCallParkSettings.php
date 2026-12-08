<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationCallParkSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var float|null $pickupCodeEnd The pickupCodeEnd property
    */
    private ?float $pickupCodeEnd = null;
    
    /**
     * @var float|null $pickupCodeStart The pickupCodeStart property
    */
    private ?float $pickupCodeStart = null;
    
    /**
     * @var float|null $ringbackTimeoutSec The ringbackTimeoutSec property
    */
    private ?float $ringbackTimeoutSec = null;
    
    /**
     * Instantiates a new OrganizationCallParkSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEnabled(true);
        $this->setPickupCodeEnd(99);
        $this->setPickupCodeStart(10);
        $this->setRingbackTimeoutSec(300);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCallParkSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCallParkSettings {
        return new OrganizationCallParkSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'pickupCodeEnd' => fn(ParseNode $n) => $o->setPickupCodeEnd($n->getFloatValue()),
            'pickupCodeStart' => fn(ParseNode $n) => $o->setPickupCodeStart($n->getFloatValue()),
            'ringbackTimeoutSec' => fn(ParseNode $n) => $o->setRingbackTimeoutSec($n->getFloatValue()),
        ];
    }

    /**
     * Gets the pickupCodeEnd property value. The pickupCodeEnd property
     * @return float|null
    */
    public function getPickupCodeEnd(): ?float {
        return $this->pickupCodeEnd;
    }

    /**
     * Gets the pickupCodeStart property value. The pickupCodeStart property
     * @return float|null
    */
    public function getPickupCodeStart(): ?float {
        return $this->pickupCodeStart;
    }

    /**
     * Gets the ringbackTimeoutSec property value. The ringbackTimeoutSec property
     * @return float|null
    */
    public function getRingbackTimeoutSec(): ?float {
        return $this->ringbackTimeoutSec;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeFloatValue('pickupCodeEnd', $this->getPickupCodeEnd());
        $writer->writeFloatValue('pickupCodeStart', $this->getPickupCodeStart());
        $writer->writeFloatValue('ringbackTimeoutSec', $this->getRingbackTimeoutSec());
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the pickupCodeEnd property value. The pickupCodeEnd property
     * @param float|null $value Value to set for the pickupCodeEnd property.
    */
    public function setPickupCodeEnd(?float $value): void {
        $this->pickupCodeEnd = $value;
    }

    /**
     * Sets the pickupCodeStart property value. The pickupCodeStart property
     * @param float|null $value Value to set for the pickupCodeStart property.
    */
    public function setPickupCodeStart(?float $value): void {
        $this->pickupCodeStart = $value;
    }

    /**
     * Sets the ringbackTimeoutSec property value. The ringbackTimeoutSec property
     * @param float|null $value Value to set for the ringbackTimeoutSec property.
    */
    public function setRingbackTimeoutSec(?float $value): void {
        $this->ringbackTimeoutSec = $value;
    }

}
