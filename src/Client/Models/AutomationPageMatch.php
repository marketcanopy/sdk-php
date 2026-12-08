<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationPageMatch implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationPageMatch_mode|null $mode The mode property
    */
    private ?AutomationPageMatch_mode $mode = null;
    
    /**
     * @var array<AutomationPageMatchRule>|null $rules The rules property
    */
    private ?array $rules = null;
    
    /**
     * Instantiates a new AutomationPageMatch and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationPageMatch
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationPageMatch {
        return new AutomationPageMatch();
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
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(AutomationPageMatch_mode::class)),
            'rules' => fn(ParseNode $n) => $o->setRules($n->getCollectionOfObjectValues([AutomationPageMatchRule::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the mode property value. The mode property
     * @return AutomationPageMatch_mode|null
    */
    public function getMode(): ?AutomationPageMatch_mode {
        return $this->mode;
    }

    /**
     * Gets the rules property value. The rules property
     * @return array<AutomationPageMatchRule>|null
    */
    public function getRules(): ?array {
        return $this->rules;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeCollectionOfObjectValues('rules', $this->getRules());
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
     * Sets the mode property value. The mode property
     * @param AutomationPageMatch_mode|null $value Value to set for the mode property.
    */
    public function setMode(?AutomationPageMatch_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the rules property value. The rules property
     * @param array<AutomationPageMatchRule>|null $value Value to set for the rules property.
    */
    public function setRules(?array $value): void {
        $this->rules = $value;
    }

}
