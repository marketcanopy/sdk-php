<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewContactImport implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fileId Uploaded CSV or Excel (.xlsx) file
    */
    private ?string $fileId = null;
    
    /**
     * @var PreviewContactImport_mapping|null $mapping Contact field to CSV header. Fields: firstName, middleName, lastName, displayName, companyName, email, phone, fax, externalId, street1, street2, city, state, zip, country, tags, and custom:<name> for a custom attribute
    */
    private ?PreviewContactImport_mapping $mapping = null;
    
    /**
     * @var ContactImportOptions|null $options The options property
    */
    private ?ContactImportOptions $options = null;
    
    /**
     * Instantiates a new PreviewContactImport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewContactImport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewContactImport {
        return new PreviewContactImport();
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
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'mapping' => fn(ParseNode $n) => $o->setMapping($n->getObjectValue([PreviewContactImport_mapping::class, 'createFromDiscriminatorValue'])),
            'options' => fn(ParseNode $n) => $o->setOptions($n->getObjectValue([ContactImportOptions::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fileId property value. Uploaded CSV or Excel (.xlsx) file
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the mapping property value. Contact field to CSV header. Fields: firstName, middleName, lastName, displayName, companyName, email, phone, fax, externalId, street1, street2, city, state, zip, country, tags, and custom:<name> for a custom attribute
     * @return PreviewContactImport_mapping|null
    */
    public function getMapping(): ?PreviewContactImport_mapping {
        return $this->mapping;
    }

    /**
     * Gets the options property value. The options property
     * @return ContactImportOptions|null
    */
    public function getOptions(): ?ContactImportOptions {
        return $this->options;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeObjectValue('mapping', $this->getMapping());
        $writer->writeObjectValue('options', $this->getOptions());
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
     * Sets the fileId property value. Uploaded CSV or Excel (.xlsx) file
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the mapping property value. Contact field to CSV header. Fields: firstName, middleName, lastName, displayName, companyName, email, phone, fax, externalId, street1, street2, city, state, zip, country, tags, and custom:<name> for a custom attribute
     * @param PreviewContactImport_mapping|null $value Value to set for the mapping property.
    */
    public function setMapping(?PreviewContactImport_mapping $value): void {
        $this->mapping = $value;
    }

    /**
     * Sets the options property value. The options property
     * @param ContactImportOptions|null $value Value to set for the options property.
    */
    public function setOptions(?ContactImportOptions $value): void {
        $this->options = $value;
    }

}
