<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewLeadImport implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var LeadImportDefaults|null $defaults The defaults property
    */
    private ?LeadImportDefaults $defaults = null;
    
    /**
     * @var string|null $fileId Completed tenant-scoped upload from the Files API
    */
    private ?string $fileId = null;
    
    /**
     * @var LeadImportColumnMapping|null $mapping The mapping property
    */
    private ?LeadImportColumnMapping $mapping = null;
    
    /**
     * Instantiates a new PreviewLeadImport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewLeadImport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewLeadImport {
        return new PreviewLeadImport();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaults property value. The defaults property
     * @return LeadImportDefaults|null
    */
    public function getDefaults(): ?LeadImportDefaults {
        return $this->defaults;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaults' => fn(ParseNode $n) => $o->setDefaults($n->getObjectValue([LeadImportDefaults::class, 'createFromDiscriminatorValue'])),
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'mapping' => fn(ParseNode $n) => $o->setMapping($n->getObjectValue([LeadImportColumnMapping::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fileId property value. Completed tenant-scoped upload from the Files API
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the mapping property value. The mapping property
     * @return LeadImportColumnMapping|null
    */
    public function getMapping(): ?LeadImportColumnMapping {
        return $this->mapping;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('defaults', $this->getDefaults());
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeObjectValue('mapping', $this->getMapping());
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
     * Sets the defaults property value. The defaults property
     * @param LeadImportDefaults|null $value Value to set for the defaults property.
    */
    public function setDefaults(?LeadImportDefaults $value): void {
        $this->defaults = $value;
    }

    /**
     * Sets the fileId property value. Completed tenant-scoped upload from the Files API
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the mapping property value. The mapping property
     * @param LeadImportColumnMapping|null $value Value to set for the mapping property.
    */
    public function setMapping(?LeadImportColumnMapping $value): void {
        $this->mapping = $value;
    }

}
