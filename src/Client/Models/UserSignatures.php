<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserSignatures implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserEmailSignature|null $email The email property
    */
    private ?UserEmailSignature $email = null;
    
    /**
     * @var UserSmsSignature|null $sms The sms property
    */
    private ?UserSmsSignature $sms = null;
    
    /**
     * Instantiates a new UserSignatures and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserSignatures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserSignatures {
        return new UserSignatures();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the email property value. The email property
     * @return UserEmailSignature|null
    */
    public function getEmail(): ?UserEmailSignature {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([UserEmailSignature::class, 'createFromDiscriminatorValue'])),
            'sms' => fn(ParseNode $n) => $o->setSms($n->getObjectValue([UserSmsSignature::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the sms property value. The sms property
     * @return UserSmsSignature|null
    */
    public function getSms(): ?UserSmsSignature {
        return $this->sms;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('sms', $this->getSms());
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
     * Sets the email property value. The email property
     * @param UserEmailSignature|null $value Value to set for the email property.
    */
    public function setEmail(?UserEmailSignature $value): void {
        $this->email = $value;
    }

    /**
     * Sets the sms property value. The sms property
     * @param UserSmsSignature|null $value Value to set for the sms property.
    */
    public function setSms(?UserSmsSignature $value): void {
        $this->sms = $value;
    }

}
