<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationDeclinedDefault implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $actorId Who uninstalled it
    */
    private ?string $actorId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $declinedAt The declinedAt property
    */
    private ?DateTime $declinedAt = null;
    
    /**
     * @var string|null $moduleId The plugin registry entry
    */
    private ?string $moduleId = null;
    
    /**
     * Instantiates a new OrganizationDeclinedDefault and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationDeclinedDefault
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationDeclinedDefault {
        return new OrganizationDeclinedDefault();
    }

    /**
     * Gets the actorId property value. Who uninstalled it
     * @return string|null
    */
    public function getActorId(): ?string {
        return $this->actorId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the declinedAt property value. The declinedAt property
     * @return DateTime|null
    */
    public function getDeclinedAt(): ?DateTime {
        return $this->declinedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorId' => fn(ParseNode $n) => $o->setActorId($n->getStringValue()),
            'declinedAt' => fn(ParseNode $n) => $o->setDeclinedAt($n->getDateTimeValue()),
            'moduleId' => fn(ParseNode $n) => $o->setModuleId($n->getStringValue()),
        ];
    }

    /**
     * Gets the moduleId property value. The plugin registry entry
     * @return string|null
    */
    public function getModuleId(): ?string {
        return $this->moduleId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actorId', $this->getActorId());
        $writer->writeDateTimeValue('declinedAt', $this->getDeclinedAt());
        $writer->writeStringValue('moduleId', $this->getModuleId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorId property value. Who uninstalled it
     * @param string|null $value Value to set for the actorId property.
    */
    public function setActorId(?string $value): void {
        $this->actorId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the declinedAt property value. The declinedAt property
     * @param DateTime|null $value Value to set for the declinedAt property.
    */
    public function setDeclinedAt(?DateTime $value): void {
        $this->declinedAt = $value;
    }

    /**
     * Sets the moduleId property value. The plugin registry entry
     * @param string|null $value Value to set for the moduleId property.
    */
    public function setModuleId(?string $value): void {
        $this->moduleId = $value;
    }

}
