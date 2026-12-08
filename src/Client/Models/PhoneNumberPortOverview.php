<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortOverview implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortOverview_counts|null $counts Port status -> count, in the caller’s scope
    */
    private ?PhoneNumberPortOverview_counts $counts = null;
    
    /**
     * @var float|null $queue Reviewers only: ports waiting on a reviewer (pending, cancel requests, unfiled numbers, carrier events)
    */
    private ?float $queue = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new PhoneNumberPortOverview and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortOverview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortOverview {
        return new PhoneNumberPortOverview();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the counts property value. Port status -> count, in the caller’s scope
     * @return PhoneNumberPortOverview_counts|null
    */
    public function getCounts(): ?PhoneNumberPortOverview_counts {
        return $this->counts;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'counts' => fn(ParseNode $n) => $o->setCounts($n->getObjectValue([PhoneNumberPortOverview_counts::class, 'createFromDiscriminatorValue'])),
            'queue' => fn(ParseNode $n) => $o->setQueue($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the queue property value. Reviewers only: ports waiting on a reviewer (pending, cancel requests, unfiled numbers, carrier events)
     * @return float|null
    */
    public function getQueue(): ?float {
        return $this->queue;
    }

    /**
     * Gets the total property value. The total property
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('counts', $this->getCounts());
        $writer->writeFloatValue('queue', $this->getQueue());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the counts property value. Port status -> count, in the caller’s scope
     * @param PhoneNumberPortOverview_counts|null $value Value to set for the counts property.
    */
    public function setCounts(?PhoneNumberPortOverview_counts $value): void {
        $this->counts = $value;
    }

    /**
     * Sets the queue property value. Reviewers only: ports waiting on a reviewer (pending, cancel requests, unfiled numbers, carrier events)
     * @param float|null $value Value to set for the queue property.
    */
    public function setQueue(?float $value): void {
        $this->queue = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
