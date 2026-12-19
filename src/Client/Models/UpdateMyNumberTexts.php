<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateMyNumberTexts implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdateMyNumberTexts_smsVisibility|null $smsVisibility The smsVisibility property
    */
    private ?UpdateMyNumberTexts_smsVisibility $smsVisibility = null;
    
    /**
     * Instantiates a new UpdateMyNumberTexts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateMyNumberTexts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateMyNumberTexts {
        return new UpdateMyNumberTexts();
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
            'smsVisibility' => fn(ParseNode $n) => $o->setSmsVisibility($n->getEnumValue(UpdateMyNumberTexts_smsVisibility::class)),
        ];
    }

    /**
     * Gets the smsVisibility property value. The smsVisibility property
     * @return UpdateMyNumberTexts_smsVisibility|null
    */
    public function getSmsVisibility(): ?UpdateMyNumberTexts_smsVisibility {
        return $this->smsVisibility;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('smsVisibility', $this->getSmsVisibility());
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
     * Sets the smsVisibility property value. The smsVisibility property
     * @param UpdateMyNumberTexts_smsVisibility|null $value Value to set for the smsVisibility property.
    */
    public function setSmsVisibility(?UpdateMyNumberTexts_smsVisibility $value): void {
        $this->smsVisibility = $value;
    }

}
