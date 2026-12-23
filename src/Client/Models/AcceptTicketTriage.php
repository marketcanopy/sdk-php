<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AcceptTicketTriage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AcceptTicketTriage_fields>|null $fields The suggestions to accept. Absent accepts the type, priority and tags. `macro` records that the suggested macro was used; use it through the macro routes.
    */
    private ?array $fields = null;
    
    /**
     * Instantiates a new AcceptTicketTriage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AcceptTicketTriage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AcceptTicketTriage {
        return new AcceptTicketTriage();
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
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfEnumValues(AcceptTicketTriage_fields::class)),
        ];
    }

    /**
     * Gets the fields property value. The suggestions to accept. Absent accepts the type, priority and tags. `macro` records that the suggested macro was used; use it through the macro routes.
     * @return array<AcceptTicketTriage_fields>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('fields', $this->getFields());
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
     * Sets the fields property value. The suggestions to accept. Absent accepts the type, priority and tags. `macro` records that the suggested macro was used; use it through the macro routes.
     * @param array<AcceptTicketTriage_fields>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

}
