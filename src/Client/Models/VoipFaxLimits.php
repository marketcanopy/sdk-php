<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class VoipFaxLimits implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $contentTypes Attachment content types the fax renderer accepts.
    */
    private ?array $contentTypes = null;
    
    /**
     * @var float|null $maxAttachments Most attachments merged into one fax (400 above it).
    */
    private ?float $maxAttachments = null;
    
    /**
     * @var float|null $maxPages Most pages one fax may have. Counted when the fax is rendered, after the send is accepted: a longer fax fails with a reason.
    */
    private ?float $maxPages = null;
    
    /**
     * @var float|null $maxRecipients Most recipients one send may have; each becomes its own fax (400 above it).
    */
    private ?float $maxRecipients = null;
    
    /**
     * @var float|null $maxTotalBytes Most bytes one send's attachments may add up to (400 above it).
    */
    private ?float $maxTotalBytes = null;
    
    /**
     * Instantiates a new VoipFaxLimits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipFaxLimits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipFaxLimits {
        return new VoipFaxLimits();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contentTypes property value. Attachment content types the fax renderer accepts.
     * @return array<string>|null
    */
    public function getContentTypes(): ?array {
        return $this->contentTypes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contentTypes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setContentTypes($val);
            },
            'maxAttachments' => fn(ParseNode $n) => $o->setMaxAttachments($n->getFloatValue()),
            'maxPages' => fn(ParseNode $n) => $o->setMaxPages($n->getFloatValue()),
            'maxRecipients' => fn(ParseNode $n) => $o->setMaxRecipients($n->getFloatValue()),
            'maxTotalBytes' => fn(ParseNode $n) => $o->setMaxTotalBytes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the maxAttachments property value. Most attachments merged into one fax (400 above it).
     * @return float|null
    */
    public function getMaxAttachments(): ?float {
        return $this->maxAttachments;
    }

    /**
     * Gets the maxPages property value. Most pages one fax may have. Counted when the fax is rendered, after the send is accepted: a longer fax fails with a reason.
     * @return float|null
    */
    public function getMaxPages(): ?float {
        return $this->maxPages;
    }

    /**
     * Gets the maxRecipients property value. Most recipients one send may have; each becomes its own fax (400 above it).
     * @return float|null
    */
    public function getMaxRecipients(): ?float {
        return $this->maxRecipients;
    }

    /**
     * Gets the maxTotalBytes property value. Most bytes one send's attachments may add up to (400 above it).
     * @return float|null
    */
    public function getMaxTotalBytes(): ?float {
        return $this->maxTotalBytes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('contentTypes', $this->getContentTypes());
        $writer->writeFloatValue('maxAttachments', $this->getMaxAttachments());
        $writer->writeFloatValue('maxPages', $this->getMaxPages());
        $writer->writeFloatValue('maxRecipients', $this->getMaxRecipients());
        $writer->writeFloatValue('maxTotalBytes', $this->getMaxTotalBytes());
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
     * Sets the contentTypes property value. Attachment content types the fax renderer accepts.
     * @param array<string>|null $value Value to set for the contentTypes property.
    */
    public function setContentTypes(?array $value): void {
        $this->contentTypes = $value;
    }

    /**
     * Sets the maxAttachments property value. Most attachments merged into one fax (400 above it).
     * @param float|null $value Value to set for the maxAttachments property.
    */
    public function setMaxAttachments(?float $value): void {
        $this->maxAttachments = $value;
    }

    /**
     * Sets the maxPages property value. Most pages one fax may have. Counted when the fax is rendered, after the send is accepted: a longer fax fails with a reason.
     * @param float|null $value Value to set for the maxPages property.
    */
    public function setMaxPages(?float $value): void {
        $this->maxPages = $value;
    }

    /**
     * Sets the maxRecipients property value. Most recipients one send may have; each becomes its own fax (400 above it).
     * @param float|null $value Value to set for the maxRecipients property.
    */
    public function setMaxRecipients(?float $value): void {
        $this->maxRecipients = $value;
    }

    /**
     * Sets the maxTotalBytes property value. Most bytes one send's attachments may add up to (400 above it).
     * @param float|null $value Value to set for the maxTotalBytes property.
    */
    public function setMaxTotalBytes(?float $value): void {
        $this->maxTotalBytes = $value;
    }

}
