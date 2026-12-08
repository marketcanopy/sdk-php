<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierAppointmentBrowserCredentialField implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $alias The alias the playbook refers to, e.g. `username`
    */
    private ?string $alias = null;
    
    /**
     * @var string|null $dataKey For an inline credential: the key inside the credential's encrypted data
    */
    private ?string $dataKey = null;
    
    /**
     * Instantiates a new CarrierAppointmentBrowserCredentialField and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointmentBrowserCredentialField
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointmentBrowserCredentialField {
        return new CarrierAppointmentBrowserCredentialField();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the alias property value. The alias the playbook refers to, e.g. `username`
     * @return string|null
    */
    public function getAlias(): ?string {
        return $this->alias;
    }

    /**
     * Gets the dataKey property value. For an inline credential: the key inside the credential's encrypted data
     * @return string|null
    */
    public function getDataKey(): ?string {
        return $this->dataKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'alias' => fn(ParseNode $n) => $o->setAlias($n->getStringValue()),
            'dataKey' => fn(ParseNode $n) => $o->setDataKey($n->getStringValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('alias', $this->getAlias());
        $writer->writeStringValue('dataKey', $this->getDataKey());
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
     * Sets the alias property value. The alias the playbook refers to, e.g. `username`
     * @param string|null $value Value to set for the alias property.
    */
    public function setAlias(?string $value): void {
        $this->alias = $value;
    }

    /**
     * Sets the dataKey property value. For an inline credential: the key inside the credential's encrypted data
     * @param string|null $value Value to set for the dataKey property.
    */
    public function setDataKey(?string $value): void {
        $this->dataKey = $value;
    }

}
