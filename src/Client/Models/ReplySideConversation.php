<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ReplySideConversation implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body Plain text. May be empty when at least one file is attached. The sender’s email signature is added when they have it on.
    */
    private ?string $body = null;
    
    /**
     * @var array<string>|null $fileIds Ids of private files uploaded through /v1/files with refType ConversationMessage.
    */
    private ?array $fileIds = null;
    
    /**
     * Instantiates a new ReplySideConversation and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReplySideConversation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReplySideConversation {
        return new ReplySideConversation();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. Plain text. May be empty when at least one file is attached. The sender’s email signature is added when they have it on.
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'fileIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFileIds($val);
            },
        ];
    }

    /**
     * Gets the fileIds property value. Ids of private files uploaded through /v1/files with refType ConversationMessage.
     * @return array<string>|null
    */
    public function getFileIds(): ?array {
        return $this->fileIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeCollectionOfPrimitiveValues('fileIds', $this->getFileIds());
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
     * Sets the body property value. Plain text. May be empty when at least one file is attached. The sender’s email signature is added when they have it on.
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the fileIds property value. Ids of private files uploaded through /v1/files with refType ConversationMessage.
     * @param array<string>|null $value Value to set for the fileIds property.
    */
    public function setFileIds(?array $value): void {
        $this->fileIds = $value;
    }

}
