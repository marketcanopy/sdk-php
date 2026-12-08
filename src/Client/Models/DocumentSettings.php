<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DocumentSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DocumentEmailSettings|null $email Email-delivery settings for bound policy documents.
    */
    private ?DocumentEmailSettings $email = null;
    
    /**
     * @var DocumentPortalSettings|null $portal Customer-portal document visibility settings.
    */
    private ?DocumentPortalSettings $portal = null;
    
    /**
     * Instantiates a new DocumentSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentSettings {
        return new DocumentSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the email property value. Email-delivery settings for bound policy documents.
     * @return DocumentEmailSettings|null
    */
    public function getEmail(): ?DocumentEmailSettings {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([DocumentEmailSettings::class, 'createFromDiscriminatorValue'])),
            'portal' => fn(ParseNode $n) => $o->setPortal($n->getObjectValue([DocumentPortalSettings::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the portal property value. Customer-portal document visibility settings.
     * @return DocumentPortalSettings|null
    */
    public function getPortal(): ?DocumentPortalSettings {
        return $this->portal;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('portal', $this->getPortal());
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
     * Sets the email property value. Email-delivery settings for bound policy documents.
     * @param DocumentEmailSettings|null $value Value to set for the email property.
    */
    public function setEmail(?DocumentEmailSettings $value): void {
        $this->email = $value;
    }

    /**
     * Sets the portal property value. Customer-portal document visibility settings.
     * @param DocumentPortalSettings|null $value Value to set for the portal property.
    */
    public function setPortal(?DocumentPortalSettings $value): void {
        $this->portal = $value;
    }

}
