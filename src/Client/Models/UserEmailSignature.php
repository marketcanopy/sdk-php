<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserEmailSignature implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabledByDefault Whether the signature is applied by default in new email composers
    */
    private ?bool $enabledByDefault = null;
    
    /**
     * @var string|null $html Sanitized HTML signature for email
    */
    private ?string $html = null;
    
    /**
     * Instantiates a new UserEmailSignature and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserEmailSignature
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserEmailSignature {
        return new UserEmailSignature();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabledByDefault property value. Whether the signature is applied by default in new email composers
     * @return bool|null
    */
    public function getEnabledByDefault(): ?bool {
        return $this->enabledByDefault;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabledByDefault' => fn(ParseNode $n) => $o->setEnabledByDefault($n->getBooleanValue()),
            'html' => fn(ParseNode $n) => $o->setHtml($n->getStringValue()),
        ];
    }

    /**
     * Gets the html property value. Sanitized HTML signature for email
     * @return string|null
    */
    public function getHtml(): ?string {
        return $this->html;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabledByDefault', $this->getEnabledByDefault());
        $writer->writeStringValue('html', $this->getHtml());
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
     * Sets the enabledByDefault property value. Whether the signature is applied by default in new email composers
     * @param bool|null $value Value to set for the enabledByDefault property.
    */
    public function setEnabledByDefault(?bool $value): void {
        $this->enabledByDefault = $value;
    }

    /**
     * Sets the html property value. Sanitized HTML signature for email
     * @param string|null $value Value to set for the html property.
    */
    public function setHtml(?string $value): void {
        $this->html = $value;
    }

}
