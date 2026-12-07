<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormAccess implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $requiresAuth The requiresAuth property
    */
    private ?bool $requiresAuth = null;
    
    /**
     * Instantiates a new FormAccess and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRequiresAuth(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormAccess
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormAccess {
        return new FormAccess();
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
            'requiresAuth' => fn(ParseNode $n) => $o->setRequiresAuth($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the requiresAuth property value. The requiresAuth property
     * @return bool|null
    */
    public function getRequiresAuth(): ?bool {
        return $this->requiresAuth;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('requiresAuth', $this->getRequiresAuth());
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
     * Sets the requiresAuth property value. The requiresAuth property
     * @param bool|null $value Value to set for the requiresAuth property.
    */
    public function setRequiresAuth(?bool $value): void {
        $this->requiresAuth = $value;
    }

}
