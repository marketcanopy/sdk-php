<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteCheckoutResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteCheckoutResponse_stepWizardStyle|null $stepWizardStyle How the checkout step wizard renders step progress on the public apply flow.
    */
    private ?SiteCheckoutResponse_stepWizardStyle $stepWizardStyle = null;
    
    /**
     * Instantiates a new SiteCheckoutResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteCheckoutResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteCheckoutResponse {
        return new SiteCheckoutResponse();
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
            'stepWizardStyle' => fn(ParseNode $n) => $o->setStepWizardStyle($n->getEnumValue(SiteCheckoutResponse_stepWizardStyle::class)),
        ];
    }

    /**
     * Gets the stepWizardStyle property value. How the checkout step wizard renders step progress on the public apply flow.
     * @return SiteCheckoutResponse_stepWizardStyle|null
    */
    public function getStepWizardStyle(): ?SiteCheckoutResponse_stepWizardStyle {
        return $this->stepWizardStyle;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('stepWizardStyle', $this->getStepWizardStyle());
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
     * Sets the stepWizardStyle property value. How the checkout step wizard renders step progress on the public apply flow.
     * @param SiteCheckoutResponse_stepWizardStyle|null $value Value to set for the stepWizardStyle property.
    */
    public function setStepWizardStyle(?SiteCheckoutResponse_stepWizardStyle $value): void {
        $this->stepWizardStyle = $value;
    }

}
