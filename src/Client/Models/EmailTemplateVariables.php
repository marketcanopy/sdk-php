<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class EmailTemplateVariables implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<EmailTemplateVariableGroup>|null $definitions The definitions property
    */
    private ?array $definitions = null;
    
    /**
     * @var array<string>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * Instantiates a new EmailTemplateVariables and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmailTemplateVariables
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmailTemplateVariables {
        return new EmailTemplateVariables();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the definitions property value. The definitions property
     * @return array<EmailTemplateVariableGroup>|null
    */
    public function getDefinitions(): ?array {
        return $this->definitions;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'definitions' => fn(ParseNode $n) => $o->setDefinitions($n->getCollectionOfObjectValues([EmailTemplateVariableGroup::class, 'createFromDiscriminatorValue'])),
            'groups' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setGroups($val);
            },
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<string>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('definitions', $this->getDefinitions());
        $writer->writeCollectionOfPrimitiveValues('groups', $this->getGroups());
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
     * Sets the definitions property value. The definitions property
     * @param array<EmailTemplateVariableGroup>|null $value Value to set for the definitions property.
    */
    public function setDefinitions(?array $value): void {
        $this->definitions = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<string>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

}
