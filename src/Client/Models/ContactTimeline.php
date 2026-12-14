<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactTimeline implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ContactTimelineItem>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var DateTime|null $nextBefore Pass as `before` for the next page; absent on the last page
    */
    private ?DateTime $nextBefore = null;
    
    /**
     * Instantiates a new ContactTimeline and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactTimeline
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactTimeline {
        return new ContactTimeline();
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
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([ContactTimelineItem::class, 'createFromDiscriminatorValue'])),
            'nextBefore' => fn(ParseNode $n) => $o->setNextBefore($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the items property value. The items property
     * @return array<ContactTimelineItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the nextBefore property value. Pass as `before` for the next page; absent on the last page
     * @return DateTime|null
    */
    public function getNextBefore(): ?DateTime {
        return $this->nextBefore;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeDateTimeValue('nextBefore', $this->getNextBefore());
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
     * Sets the items property value. The items property
     * @param array<ContactTimelineItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the nextBefore property value. Pass as `before` for the next page; absent on the last page
     * @param DateTime|null $value Value to set for the nextBefore property.
    */
    public function setNextBefore(?DateTime $value): void {
        $this->nextBefore = $value;
    }

}
