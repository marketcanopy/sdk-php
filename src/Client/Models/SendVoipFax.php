<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SendVoipFax implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $attachments Uploaded file ids, in merge order. Supported types: PDF, TIFF, PNG, JPEG.
    */
    private ?array $attachments = null;
    
    /**
     * @var string|null $faxAccountRef The fax box to send from. Omitted by a fax-app organization: its pay-as-you-go send-only box, created now if absent (ADR 0406 decision 14). Required for any other organization (400 when omitted).
    */
    private ?string $faxAccountRef = null;
    
    /**
     * @var array<string>|null $to Destination numbers. Each becomes its own fax with its own status.
    */
    private ?array $to = null;
    
    /**
     * Instantiates a new SendVoipFax and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendVoipFax
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendVoipFax {
        return new SendVoipFax();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachments property value. Uploaded file ids, in merge order. Supported types: PDF, TIFF, PNG, JPEG.
     * @return array<string>|null
    */
    public function getAttachments(): ?array {
        return $this->attachments;
    }

    /**
     * Gets the faxAccountRef property value. The fax box to send from. Omitted by a fax-app organization: its pay-as-you-go send-only box, created now if absent (ADR 0406 decision 14). Required for any other organization (400 when omitted).
     * @return string|null
    */
    public function getFaxAccountRef(): ?string {
        return $this->faxAccountRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachments' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAttachments($val);
            },
            'faxAccountRef' => fn(ParseNode $n) => $o->setFaxAccountRef($n->getStringValue()),
            'to' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTo($val);
            },
        ];
    }

    /**
     * Gets the to property value. Destination numbers. Each becomes its own fax with its own status.
     * @return array<string>|null
    */
    public function getTo(): ?array {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('attachments', $this->getAttachments());
        $writer->writeStringValue('faxAccountRef', $this->getFaxAccountRef());
        $writer->writeCollectionOfPrimitiveValues('to', $this->getTo());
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
     * Sets the attachments property value. Uploaded file ids, in merge order. Supported types: PDF, TIFF, PNG, JPEG.
     * @param array<string>|null $value Value to set for the attachments property.
    */
    public function setAttachments(?array $value): void {
        $this->attachments = $value;
    }

    /**
     * Sets the faxAccountRef property value. The fax box to send from. Omitted by a fax-app organization: its pay-as-you-go send-only box, created now if absent (ADR 0406 decision 14). Required for any other organization (400 when omitted).
     * @param string|null $value Value to set for the faxAccountRef property.
    */
    public function setFaxAccountRef(?string $value): void {
        $this->faxAccountRef = $value;
    }

    /**
     * Sets the to property value. Destination numbers. Each becomes its own fax with its own status.
     * @param array<string>|null $value Value to set for the to property.
    */
    public function setTo(?array $value): void {
        $this->to = $value;
    }

}
