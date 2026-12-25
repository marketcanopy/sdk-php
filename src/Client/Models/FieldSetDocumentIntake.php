<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class FieldSetDocumentIntake implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $documents The documents to ask for, as the person reads them.
    */
    private ?array $documents = null;
    
    /**
     * @var string|null $guidance What the documents are and how to read them. Read by the model, not shown to the person.
    */
    private ?string $guidance = null;
    
    /**
     * Instantiates a new FieldSetDocumentIntake and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetDocumentIntake
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetDocumentIntake {
        return new FieldSetDocumentIntake();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the documents property value. The documents to ask for, as the person reads them.
     * @return array<string>|null
    */
    public function getDocuments(): ?array {
        return $this->documents;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'documents' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDocuments($val);
            },
            'guidance' => fn(ParseNode $n) => $o->setGuidance($n->getStringValue()),
        ];
    }

    /**
     * Gets the guidance property value. What the documents are and how to read them. Read by the model, not shown to the person.
     * @return string|null
    */
    public function getGuidance(): ?string {
        return $this->guidance;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('documents', $this->getDocuments());
        $writer->writeStringValue('guidance', $this->getGuidance());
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
     * Sets the documents property value. The documents to ask for, as the person reads them.
     * @param array<string>|null $value Value to set for the documents property.
    */
    public function setDocuments(?array $value): void {
        $this->documents = $value;
    }

    /**
     * Sets the guidance property value. What the documents are and how to read them. Read by the model, not shown to the person.
     * @param string|null $value Value to set for the guidance property.
    */
    public function setGuidance(?string $value): void {
        $this->guidance = $value;
    }

}
