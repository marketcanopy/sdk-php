<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class DocumentEmailSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $documentTypes File `fileType` values considered the sendable policy document for email. When omitted, a sensible default set is used.
    */
    private ?array $documentTypes = null;
    
    /**
     * @var string|null $emailTemplateId Optional specific EmailTemplate to use; falls back to the system policy-delivery template.
    */
    private ?string $emailTemplateId = null;
    
    /**
     * @var string|null $instructionsHtml Product-specific instructions (HTML) embedded in the delivery email — e.g. "auto-filed with the DMV".
    */
    private ?string $instructionsHtml = null;
    
    /**
     * @var DocumentEmailSettings_mode|null $mode How policy documents are delivered to the customer by email (link vs. attachment).
    */
    private ?DocumentEmailSettings_mode $mode = null;
    
    /**
     * Instantiates a new DocumentEmailSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DocumentEmailSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DocumentEmailSettings {
        return new DocumentEmailSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the documentTypes property value. File `fileType` values considered the sendable policy document for email. When omitted, a sensible default set is used.
     * @return array<string>|null
    */
    public function getDocumentTypes(): ?array {
        return $this->documentTypes;
    }

    /**
     * Gets the emailTemplateId property value. Optional specific EmailTemplate to use; falls back to the system policy-delivery template.
     * @return string|null
    */
    public function getEmailTemplateId(): ?string {
        return $this->emailTemplateId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'documentTypes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDocumentTypes($val);
            },
            'emailTemplateId' => fn(ParseNode $n) => $o->setEmailTemplateId($n->getStringValue()),
            'instructionsHtml' => fn(ParseNode $n) => $o->setInstructionsHtml($n->getStringValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(DocumentEmailSettings_mode::class)),
        ];
    }

    /**
     * Gets the instructionsHtml property value. Product-specific instructions (HTML) embedded in the delivery email — e.g. "auto-filed with the DMV".
     * @return string|null
    */
    public function getInstructionsHtml(): ?string {
        return $this->instructionsHtml;
    }

    /**
     * Gets the mode property value. How policy documents are delivered to the customer by email (link vs. attachment).
     * @return DocumentEmailSettings_mode|null
    */
    public function getMode(): ?DocumentEmailSettings_mode {
        return $this->mode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('documentTypes', $this->getDocumentTypes());
        $writer->writeStringValue('emailTemplateId', $this->getEmailTemplateId());
        $writer->writeStringValue('instructionsHtml', $this->getInstructionsHtml());
        $writer->writeEnumValue('mode', $this->getMode());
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
     * Sets the documentTypes property value. File `fileType` values considered the sendable policy document for email. When omitted, a sensible default set is used.
     * @param array<string>|null $value Value to set for the documentTypes property.
    */
    public function setDocumentTypes(?array $value): void {
        $this->documentTypes = $value;
    }

    /**
     * Sets the emailTemplateId property value. Optional specific EmailTemplate to use; falls back to the system policy-delivery template.
     * @param string|null $value Value to set for the emailTemplateId property.
    */
    public function setEmailTemplateId(?string $value): void {
        $this->emailTemplateId = $value;
    }

    /**
     * Sets the instructionsHtml property value. Product-specific instructions (HTML) embedded in the delivery email — e.g. "auto-filed with the DMV".
     * @param string|null $value Value to set for the instructionsHtml property.
    */
    public function setInstructionsHtml(?string $value): void {
        $this->instructionsHtml = $value;
    }

    /**
     * Sets the mode property value. How policy documents are delivered to the customer by email (link vs. attachment).
     * @param DocumentEmailSettings_mode|null $value Value to set for the mode property.
    */
    public function setMode(?DocumentEmailSettings_mode $value): void {
        $this->mode = $value;
    }

}
