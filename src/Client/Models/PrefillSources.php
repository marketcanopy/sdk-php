<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PrefillSources implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<PrefillSourceOriginDto>|null $origins The origins property
    */
    private ?array $origins = null;
    
    /**
     * Instantiates a new PrefillSources and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrefillSources
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrefillSources {
        return new PrefillSources();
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
            'origins' => fn(ParseNode $n) => $o->setOrigins($n->getCollectionOfObjectValues([PrefillSourceOriginDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the origins property value. The origins property
     * @return array<PrefillSourceOriginDto>|null
    */
    public function getOrigins(): ?array {
        return $this->origins;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('origins', $this->getOrigins());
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
     * Sets the origins property value. The origins property
     * @param array<PrefillSourceOriginDto>|null $value Value to set for the origins property.
    */
    public function setOrigins(?array $value): void {
        $this->origins = $value;
    }

}
