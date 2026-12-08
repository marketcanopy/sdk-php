<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SendPolicyDocument implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $fileIds Operator-confirmed File IDs to deliver. Each must belong to this policy (or its quote).
    */
    private ?array $fileIds = null;
    
    /**
     * @var string|null $recipientEmail Recipient email address. Optional — when omitted, the email of the contact associated with this policy is used.
    */
    private ?string $recipientEmail = null;
    
    /**
     * @var string|null $recipientFirstName The recipientFirstName property
    */
    private ?string $recipientFirstName = null;
    
    /**
     * @var string|null $recipientLastName The recipientLastName property
    */
    private ?string $recipientLastName = null;
    
    /**
     * @var string|null $subject Optional subject override (supports template variables).
    */
    private ?string $subject = null;
    
    /**
     * @var string|null $templateId Override email template id. Falls back to the product document-settings template, then the system "Policy Document Delivery" template.
    */
    private ?string $templateId = null;
    
    /**
     * Instantiates a new SendPolicyDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendPolicyDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendPolicyDocument {
        return new SendPolicyDocument();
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
            'fileIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFileIds($val);
            },
            'recipientEmail' => fn(ParseNode $n) => $o->setRecipientEmail($n->getStringValue()),
            'recipientFirstName' => fn(ParseNode $n) => $o->setRecipientFirstName($n->getStringValue()),
            'recipientLastName' => fn(ParseNode $n) => $o->setRecipientLastName($n->getStringValue()),
            'subject' => fn(ParseNode $n) => $o->setSubject($n->getStringValue()),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileIds property value. Operator-confirmed File IDs to deliver. Each must belong to this policy (or its quote).
     * @return array<string>|null
    */
    public function getFileIds(): ?array {
        return $this->fileIds;
    }

    /**
     * Gets the recipientEmail property value. Recipient email address. Optional — when omitted, the email of the contact associated with this policy is used.
     * @return string|null
    */
    public function getRecipientEmail(): ?string {
        return $this->recipientEmail;
    }

    /**
     * Gets the recipientFirstName property value. The recipientFirstName property
     * @return string|null
    */
    public function getRecipientFirstName(): ?string {
        return $this->recipientFirstName;
    }

    /**
     * Gets the recipientLastName property value. The recipientLastName property
     * @return string|null
    */
    public function getRecipientLastName(): ?string {
        return $this->recipientLastName;
    }

    /**
     * Gets the subject property value. Optional subject override (supports template variables).
     * @return string|null
    */
    public function getSubject(): ?string {
        return $this->subject;
    }

    /**
     * Gets the templateId property value. Override email template id. Falls back to the product document-settings template, then the system "Policy Document Delivery" template.
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('fileIds', $this->getFileIds());
        $writer->writeStringValue('recipientEmail', $this->getRecipientEmail());
        $writer->writeStringValue('recipientFirstName', $this->getRecipientFirstName());
        $writer->writeStringValue('recipientLastName', $this->getRecipientLastName());
        $writer->writeStringValue('subject', $this->getSubject());
        $writer->writeStringValue('templateId', $this->getTemplateId());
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
     * Sets the fileIds property value. Operator-confirmed File IDs to deliver. Each must belong to this policy (or its quote).
     * @param array<string>|null $value Value to set for the fileIds property.
    */
    public function setFileIds(?array $value): void {
        $this->fileIds = $value;
    }

    /**
     * Sets the recipientEmail property value. Recipient email address. Optional — when omitted, the email of the contact associated with this policy is used.
     * @param string|null $value Value to set for the recipientEmail property.
    */
    public function setRecipientEmail(?string $value): void {
        $this->recipientEmail = $value;
    }

    /**
     * Sets the recipientFirstName property value. The recipientFirstName property
     * @param string|null $value Value to set for the recipientFirstName property.
    */
    public function setRecipientFirstName(?string $value): void {
        $this->recipientFirstName = $value;
    }

    /**
     * Sets the recipientLastName property value. The recipientLastName property
     * @param string|null $value Value to set for the recipientLastName property.
    */
    public function setRecipientLastName(?string $value): void {
        $this->recipientLastName = $value;
    }

    /**
     * Sets the subject property value. Optional subject override (supports template variables).
     * @param string|null $value Value to set for the subject property.
    */
    public function setSubject(?string $value): void {
        $this->subject = $value;
    }

    /**
     * Sets the templateId property value. Override email template id. Falls back to the product document-settings template, then the system "Policy Document Delivery" template.
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

}
