<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserTaskSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserTaskSettings_defaultScope|null $defaultScope The scope the tasks page opens on: 'mine' (assigned to me) or 'team'. Defaults to 'mine' when unset.
    */
    private ?UserTaskSettings_defaultScope $defaultScope = null;
    
    /**
     * Instantiates a new UserTaskSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserTaskSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserTaskSettings {
        return new UserTaskSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultScope property value. The scope the tasks page opens on: 'mine' (assigned to me) or 'team'. Defaults to 'mine' when unset.
     * @return UserTaskSettings_defaultScope|null
    */
    public function getDefaultScope(): ?UserTaskSettings_defaultScope {
        return $this->defaultScope;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultScope' => fn(ParseNode $n) => $o->setDefaultScope($n->getEnumValue(UserTaskSettings_defaultScope::class)),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('defaultScope', $this->getDefaultScope());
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
     * Sets the defaultScope property value. The scope the tasks page opens on: 'mine' (assigned to me) or 'team'. Defaults to 'mine' when unset.
     * @param UserTaskSettings_defaultScope|null $value Value to set for the defaultScope property.
    */
    public function setDefaultScope(?UserTaskSettings_defaultScope $value): void {
        $this->defaultScope = $value;
    }

}
