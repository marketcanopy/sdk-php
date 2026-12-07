<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormConstraints implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormConstraints_contactRequirement|null $contactRequirement Contact information required for public form submissions (email/phone)
    */
    private ?FormConstraints_contactRequirement $contactRequirement = null;
    
    /**
     * Instantiates a new FormConstraints and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setContactRequirement(new FormConstraints_contactRequirement('email_or_phone'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormConstraints
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormConstraints {
        return new FormConstraints();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contactRequirement property value. Contact information required for public form submissions (email/phone)
     * @return FormConstraints_contactRequirement|null
    */
    public function getContactRequirement(): ?FormConstraints_contactRequirement {
        return $this->contactRequirement;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactRequirement' => fn(ParseNode $n) => $o->setContactRequirement($n->getEnumValue(FormConstraints_contactRequirement::class)),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('contactRequirement', $this->getContactRequirement());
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
     * Sets the contactRequirement property value. Contact information required for public form submissions (email/phone)
     * @param FormConstraints_contactRequirement|null $value Value to set for the contactRequirement property.
    */
    public function setContactRequirement(?FormConstraints_contactRequirement $value): void {
        $this->contactRequirement = $value;
    }

}
