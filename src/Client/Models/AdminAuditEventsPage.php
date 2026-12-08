<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AdminAuditEventsPage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AdminAuditEvent>|null $events The events property
    */
    private ?array $events = null;
    
    /**
     * @var string|null $nextCursor Continuation token for the next page. Absent on the last page — the reader is done when it is missing, not when the page is short.
    */
    private ?string $nextCursor = null;
    
    /**
     * Instantiates a new AdminAuditEventsPage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdminAuditEventsPage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdminAuditEventsPage {
        return new AdminAuditEventsPage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the events property value. The events property
     * @return array<AdminAuditEvent>|null
    */
    public function getEvents(): ?array {
        return $this->events;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'events' => fn(ParseNode $n) => $o->setEvents($n->getCollectionOfObjectValues([AdminAuditEvent::class, 'createFromDiscriminatorValue'])),
            'nextCursor' => fn(ParseNode $n) => $o->setNextCursor($n->getStringValue()),
        ];
    }

    /**
     * Gets the nextCursor property value. Continuation token for the next page. Absent on the last page — the reader is done when it is missing, not when the page is short.
     * @return string|null
    */
    public function getNextCursor(): ?string {
        return $this->nextCursor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('events', $this->getEvents());
        $writer->writeStringValue('nextCursor', $this->getNextCursor());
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
     * Sets the events property value. The events property
     * @param array<AdminAuditEvent>|null $value Value to set for the events property.
    */
    public function setEvents(?array $value): void {
        $this->events = $value;
    }

    /**
     * Sets the nextCursor property value. Continuation token for the next page. Absent on the last page — the reader is done when it is missing, not when the page is short.
     * @param string|null $value Value to set for the nextCursor property.
    */
    public function setNextCursor(?string $value): void {
        $this->nextCursor = $value;
    }

}
