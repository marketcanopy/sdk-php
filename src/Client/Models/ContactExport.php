<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactExport implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ContactExport_columns>|null $columns The columns, in order; all of them when absent
    */
    private ?array $columns = null;
    
    /**
     * @var ContactSelection|null $selection The selection property
    */
    private ?ContactSelection $selection = null;
    
    /**
     * Instantiates a new ContactExport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactExport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactExport {
        return new ContactExport();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the columns property value. The columns, in order; all of them when absent
     * @return array<ContactExport_columns>|null
    */
    public function getColumns(): ?array {
        return $this->columns;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'columns' => fn(ParseNode $n) => $o->setColumns($n->getCollectionOfEnumValues(ContactExport_columns::class)),
            'selection' => fn(ParseNode $n) => $o->setSelection($n->getObjectValue([ContactSelection::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the selection property value. The selection property
     * @return ContactSelection|null
    */
    public function getSelection(): ?ContactSelection {
        return $this->selection;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('columns', $this->getColumns());
        $writer->writeObjectValue('selection', $this->getSelection());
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
     * Sets the columns property value. The columns, in order; all of them when absent
     * @param array<ContactExport_columns>|null $value Value to set for the columns property.
    */
    public function setColumns(?array $value): void {
        $this->columns = $value;
    }

    /**
     * Sets the selection property value. The selection property
     * @param ContactSelection|null $value Value to set for the selection property.
    */
    public function setSelection(?ContactSelection $value): void {
        $this->selection = $value;
    }

}
