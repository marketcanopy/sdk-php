<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateWebhook implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled Whether deliveries are enabled
    */
    private ?bool $enabled = null;
    
    /**
     * @var array<string>|null $events Event slugs this endpoint receives. Omit or pass an empty array to receive all available events.
    */
    private ?array $events = null;
    
    /**
     * @var CreateWebhook_headers|null $headers Optional headers sent with each request
    */
    private ?CreateWebhook_headers $headers = null;
    
    /**
     * @var string|null $name Display name for this webhook
    */
    private ?string $name = null;
    
    /**
     * @var string|null $signingSecret Secret used to sign payloads (HMAC)
    */
    private ?string $signingSecret = null;
    
    /**
     * @var string|null $url Destination URL for deliveries
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new CreateWebhook and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateWebhook
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateWebhook {
        return new CreateWebhook();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. Whether deliveries are enabled
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the events property value. Event slugs this endpoint receives. Omit or pass an empty array to receive all available events.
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
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'events' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setEvents($val);
            },
            'headers' => fn(ParseNode $n) => $o->setHeaders($n->getObjectValue([CreateWebhook_headers::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'signingSecret' => fn(ParseNode $n) => $o->setSigningSecret($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the headers property value. Optional headers sent with each request
     * @return CreateWebhook_headers|null
    */
    public function getHeaders(): ?CreateWebhook_headers {
        return $this->headers;
    }

    /**
     * Gets the name property value. Display name for this webhook
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the signingSecret property value. Secret used to sign payloads (HMAC)
     * @return string|null
    */
    public function getSigningSecret(): ?string {
        return $this->signingSecret;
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
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfPrimitiveValues('events', $this->getEvents());
        $writer->writeObjectValue('headers', $this->getHeaders());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('signingSecret', $this->getSigningSecret());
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
     * Sets the enabled property value. Whether deliveries are enabled
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the events property value. Event slugs this endpoint receives. Omit or pass an empty array to receive all available events.
     * @param array<string>|null $value Value to set for the events property.
    */
    public function setEvents(?array $value): void {
        $this->events = $value;
    }

    /**
     * Sets the headers property value. Optional headers sent with each request
     * @param CreateWebhook_headers|null $value Value to set for the headers property.
    */
    public function setHeaders(?CreateWebhook_headers $value): void {
        $this->headers = $value;
    }

    /**
     * Sets the name property value. Display name for this webhook
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the signingSecret property value. Secret used to sign payloads (HMAC)
     * @param string|null $value Value to set for the signingSecret property.
    */
    public function setSigningSecret(?string $value): void {
        $this->signingSecret = $value;
    }

    /**
     * Sets the url property value. Destination URL for deliveries
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
