<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AdminAuditEventFilters implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<AdminAuditEventFilters_actions>|null $actions The actions property
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $subjectTypes The resource types in the organization's audit log, sorted.
    */
    private ?array $subjectTypes = null;
    
    /**
     * Instantiates a new AdminAuditEventFilters and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdminAuditEventFilters
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdminAuditEventFilters {
        return new AdminAuditEventFilters();
    }

    /**
     * Gets the actions property value. The actions property
     * @return array<AdminAuditEventFilters_actions>|null
    */
    public function getActions(): ?array {
        return $this->actions;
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
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfEnumValues(AdminAuditEventFilters_actions::class)),
            'subjectTypes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSubjectTypes($val);
            },
        ];
    }

    /**
     * Gets the subjectTypes property value. The resource types in the organization's audit log, sorted.
     * @return array<string>|null
    */
    public function getSubjectTypes(): ?array {
        return $this->subjectTypes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('actions', $this->getActions());
        $writer->writeCollectionOfPrimitiveValues('subjectTypes', $this->getSubjectTypes());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. The actions property
     * @param array<AdminAuditEventFilters_actions>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the subjectTypes property value. The resource types in the organization's audit log, sorted.
     * @param array<string>|null $value Value to set for the subjectTypes property.
    */
    public function setSubjectTypes(?array $value): void {
        $this->subjectTypes = $value;
    }

}
