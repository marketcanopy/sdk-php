<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcOverviewQueue implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $active Active campaigns
    */
    private ?float $active = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $carrierReview Campaigns in MNO review
    */
    private ?float $carrierReview = null;
    
    /**
     * @var float|null $pendingReview Brands and campaigns pending review
    */
    private ?float $pendingReview = null;
    
    /**
     * @var float|null $waitingOnCustomer Changes requested or failed
    */
    private ?float $waitingOnCustomer = null;
    
    /**
     * Instantiates a new TenDlcOverviewQueue and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcOverviewQueue
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcOverviewQueue {
        return new TenDlcOverviewQueue();
    }

    /**
     * Gets the active property value. Active campaigns
     * @return float|null
    */
    public function getActive(): ?float {
        return $this->active;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrierReview property value. Campaigns in MNO review
     * @return float|null
    */
    public function getCarrierReview(): ?float {
        return $this->carrierReview;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'active' => fn(ParseNode $n) => $o->setActive($n->getFloatValue()),
            'carrierReview' => fn(ParseNode $n) => $o->setCarrierReview($n->getFloatValue()),
            'pendingReview' => fn(ParseNode $n) => $o->setPendingReview($n->getFloatValue()),
            'waitingOnCustomer' => fn(ParseNode $n) => $o->setWaitingOnCustomer($n->getFloatValue()),
        ];
    }

    /**
     * Gets the pendingReview property value. Brands and campaigns pending review
     * @return float|null
    */
    public function getPendingReview(): ?float {
        return $this->pendingReview;
    }

    /**
     * Gets the waitingOnCustomer property value. Changes requested or failed
     * @return float|null
    */
    public function getWaitingOnCustomer(): ?float {
        return $this->waitingOnCustomer;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('active', $this->getActive());
        $writer->writeFloatValue('carrierReview', $this->getCarrierReview());
        $writer->writeFloatValue('pendingReview', $this->getPendingReview());
        $writer->writeFloatValue('waitingOnCustomer', $this->getWaitingOnCustomer());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the active property value. Active campaigns
     * @param float|null $value Value to set for the active property.
    */
    public function setActive(?float $value): void {
        $this->active = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the carrierReview property value. Campaigns in MNO review
     * @param float|null $value Value to set for the carrierReview property.
    */
    public function setCarrierReview(?float $value): void {
        $this->carrierReview = $value;
    }

    /**
     * Sets the pendingReview property value. Brands and campaigns pending review
     * @param float|null $value Value to set for the pendingReview property.
    */
    public function setPendingReview(?float $value): void {
        $this->pendingReview = $value;
    }

    /**
     * Sets the waitingOnCustomer property value. Changes requested or failed
     * @param float|null $value Value to set for the waitingOnCustomer property.
    */
    public function setWaitingOnCustomer(?float $value): void {
        $this->waitingOnCustomer = $value;
    }

}
