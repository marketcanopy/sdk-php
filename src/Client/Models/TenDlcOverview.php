<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcOverview implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TenDlcOverviewBrands|null $brands The brands property
    */
    private ?TenDlcOverviewBrands $brands = null;
    
    /**
     * @var TenDlcOverviewCampaigns|null $campaigns The campaigns property
    */
    private ?TenDlcOverviewCampaigns $campaigns = null;
    
    /**
     * @var TenDlcOverviewNumbers|null $numbers The numbers property
    */
    private ?TenDlcOverviewNumbers $numbers = null;
    
    /**
     * @var TenDlcOverviewQueue|null $queue Reviewers only: the queue across organizations
    */
    private ?TenDlcOverviewQueue $queue = null;
    
    /**
     * Instantiates a new TenDlcOverview and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcOverview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcOverview {
        return new TenDlcOverview();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the brands property value. The brands property
     * @return TenDlcOverviewBrands|null
    */
    public function getBrands(): ?TenDlcOverviewBrands {
        return $this->brands;
    }

    /**
     * Gets the campaigns property value. The campaigns property
     * @return TenDlcOverviewCampaigns|null
    */
    public function getCampaigns(): ?TenDlcOverviewCampaigns {
        return $this->campaigns;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'brands' => fn(ParseNode $n) => $o->setBrands($n->getObjectValue([TenDlcOverviewBrands::class, 'createFromDiscriminatorValue'])),
            'campaigns' => fn(ParseNode $n) => $o->setCampaigns($n->getObjectValue([TenDlcOverviewCampaigns::class, 'createFromDiscriminatorValue'])),
            'numbers' => fn(ParseNode $n) => $o->setNumbers($n->getObjectValue([TenDlcOverviewNumbers::class, 'createFromDiscriminatorValue'])),
            'queue' => fn(ParseNode $n) => $o->setQueue($n->getObjectValue([TenDlcOverviewQueue::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the numbers property value. The numbers property
     * @return TenDlcOverviewNumbers|null
    */
    public function getNumbers(): ?TenDlcOverviewNumbers {
        return $this->numbers;
    }

    /**
     * Gets the queue property value. Reviewers only: the queue across organizations
     * @return TenDlcOverviewQueue|null
    */
    public function getQueue(): ?TenDlcOverviewQueue {
        return $this->queue;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('brands', $this->getBrands());
        $writer->writeObjectValue('campaigns', $this->getCampaigns());
        $writer->writeObjectValue('numbers', $this->getNumbers());
        $writer->writeObjectValue('queue', $this->getQueue());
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
     * Sets the brands property value. The brands property
     * @param TenDlcOverviewBrands|null $value Value to set for the brands property.
    */
    public function setBrands(?TenDlcOverviewBrands $value): void {
        $this->brands = $value;
    }

    /**
     * Sets the campaigns property value. The campaigns property
     * @param TenDlcOverviewCampaigns|null $value Value to set for the campaigns property.
    */
    public function setCampaigns(?TenDlcOverviewCampaigns $value): void {
        $this->campaigns = $value;
    }

    /**
     * Sets the numbers property value. The numbers property
     * @param TenDlcOverviewNumbers|null $value Value to set for the numbers property.
    */
    public function setNumbers(?TenDlcOverviewNumbers $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the queue property value. Reviewers only: the queue across organizations
     * @param TenDlcOverviewQueue|null $value Value to set for the queue property.
    */
    public function setQueue(?TenDlcOverviewQueue $value): void {
        $this->queue = $value;
    }

}
