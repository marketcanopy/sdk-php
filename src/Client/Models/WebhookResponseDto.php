<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WebhookResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $consecutiveFailures The consecutiveFailures property
    */
    private ?float $consecutiveFailures = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var bool|null $enabled Whether deliveries are enabled
    */
    private ?bool $enabled = null;
    
    /**
     * @var array<string>|null $events Event slugs this endpoint receives. Empty means all events.
    */
    private ?array $events = null;
    
    /**
     * @var WebhookResponseDto_headers|null $headers Optional headers sent with each request
    */
    private ?WebhookResponseDto_headers $headers = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var WebhookResponseDto_lastDeliveryAt|null $lastDeliveryAt The lastDeliveryAt property
    */
    private ?WebhookResponseDto_lastDeliveryAt $lastDeliveryAt = null;
    
    /**
     * @var WebhookResponseDto_lastError|null $lastError The lastError property
    */
    private ?WebhookResponseDto_lastError $lastError = null;
    
    /**
     * @var WebhookResponseDto_lastStatusCode|null $lastStatusCode The lastStatusCode property
    */
    private ?WebhookResponseDto_lastStatusCode $lastStatusCode = null;
    
    /**
     * @var string|null $name Display name for this webhook
    */
    private ?string $name = null;
    
    /**
     * @var WebhookResponseDto_nextAttemptAt|null $nextAttemptAt The nextAttemptAt property
    */
    private ?WebhookResponseDto_nextAttemptAt $nextAttemptAt = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url Destination URL for deliveries
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new WebhookResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WebhookResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WebhookResponseDto {
        return new WebhookResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consecutiveFailures property value. The consecutiveFailures property
     * @return float|null
    */
    public function getConsecutiveFailures(): ?float {
        return $this->consecutiveFailures;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the enabled property value. Whether deliveries are enabled
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the events property value. Event slugs this endpoint receives. Empty means all events.
     * @return array<string>|null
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
            'consecutiveFailures' => fn(ParseNode $n) => $o->setConsecutiveFailures($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'events' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEvents($val);
            },
            'headers' => fn(ParseNode $n) => $o->setHeaders($n->getObjectValue([WebhookResponseDto_headers::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastDeliveryAt' => fn(ParseNode $n) => $o->setLastDeliveryAt($n->getObjectValue([WebhookResponseDto_lastDeliveryAt::class, 'createFromDiscriminatorValue'])),
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getObjectValue([WebhookResponseDto_lastError::class, 'createFromDiscriminatorValue'])),
            'lastStatusCode' => fn(ParseNode $n) => $o->setLastStatusCode($n->getObjectValue([WebhookResponseDto_lastStatusCode::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'nextAttemptAt' => fn(ParseNode $n) => $o->setNextAttemptAt($n->getObjectValue([WebhookResponseDto_nextAttemptAt::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the headers property value. Optional headers sent with each request
     * @return WebhookResponseDto_headers|null
    */
    public function getHeaders(): ?WebhookResponseDto_headers {
        return $this->headers;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastDeliveryAt property value. The lastDeliveryAt property
     * @return WebhookResponseDto_lastDeliveryAt|null
    */
    public function getLastDeliveryAt(): ?WebhookResponseDto_lastDeliveryAt {
        return $this->lastDeliveryAt;
    }

    /**
     * Gets the lastError property value. The lastError property
     * @return WebhookResponseDto_lastError|null
    */
    public function getLastError(): ?WebhookResponseDto_lastError {
        return $this->lastError;
    }

    /**
     * Gets the lastStatusCode property value. The lastStatusCode property
     * @return WebhookResponseDto_lastStatusCode|null
    */
    public function getLastStatusCode(): ?WebhookResponseDto_lastStatusCode {
        return $this->lastStatusCode;
    }

    /**
     * Gets the name property value. Display name for this webhook
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the nextAttemptAt property value. The nextAttemptAt property
     * @return WebhookResponseDto_nextAttemptAt|null
    */
    public function getNextAttemptAt(): ?WebhookResponseDto_nextAttemptAt {
        return $this->nextAttemptAt;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. Destination URL for deliveries
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('consecutiveFailures', $this->getConsecutiveFailures());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfPrimitiveValues('events', $this->getEvents());
        $writer->writeObjectValue('headers', $this->getHeaders());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastDeliveryAt', $this->getLastDeliveryAt());
        $writer->writeObjectValue('lastError', $this->getLastError());
        $writer->writeObjectValue('lastStatusCode', $this->getLastStatusCode());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('nextAttemptAt', $this->getNextAttemptAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the consecutiveFailures property value. The consecutiveFailures property
     * @param float|null $value Value to set for the consecutiveFailures property.
    */
    public function setConsecutiveFailures(?float $value): void {
        $this->consecutiveFailures = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the enabled property value. Whether deliveries are enabled
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the events property value. Event slugs this endpoint receives. Empty means all events.
     * @param array<string>|null $value Value to set for the events property.
    */
    public function setEvents(?array $value): void {
        $this->events = $value;
    }

    /**
     * Sets the headers property value. Optional headers sent with each request
     * @param WebhookResponseDto_headers|null $value Value to set for the headers property.
    */
    public function setHeaders(?WebhookResponseDto_headers $value): void {
        $this->headers = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastDeliveryAt property value. The lastDeliveryAt property
     * @param WebhookResponseDto_lastDeliveryAt|null $value Value to set for the lastDeliveryAt property.
    */
    public function setLastDeliveryAt(?WebhookResponseDto_lastDeliveryAt $value): void {
        $this->lastDeliveryAt = $value;
    }

    /**
     * Sets the lastError property value. The lastError property
     * @param WebhookResponseDto_lastError|null $value Value to set for the lastError property.
    */
    public function setLastError(?WebhookResponseDto_lastError $value): void {
        $this->lastError = $value;
    }

    /**
     * Sets the lastStatusCode property value. The lastStatusCode property
     * @param WebhookResponseDto_lastStatusCode|null $value Value to set for the lastStatusCode property.
    */
    public function setLastStatusCode(?WebhookResponseDto_lastStatusCode $value): void {
        $this->lastStatusCode = $value;
    }

    /**
     * Sets the name property value. Display name for this webhook
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the nextAttemptAt property value. The nextAttemptAt property
     * @param WebhookResponseDto_nextAttemptAt|null $value Value to set for the nextAttemptAt property.
    */
    public function setNextAttemptAt(?WebhookResponseDto_nextAttemptAt $value): void {
        $this->nextAttemptAt = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. Destination URL for deliveries
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
