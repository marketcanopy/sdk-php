<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\ApiException;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ErrorEnvelopeResponse extends ApiException implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ErrorEnvelopeBody|null $error The error property
    */
    private ?ErrorEnvelopeBody $error = null;
    
    /**
     * @var ErrorEnvelopeMeta|null $meta The meta property
    */
    private ?ErrorEnvelopeMeta $meta = null;
    
    /**
     * @var bool|null $success The success property
    */
    private ?bool $success = null;
    
    /**
     * Instantiates a new ErrorEnvelopeResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ErrorEnvelopeResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ErrorEnvelopeResponse {
        return new ErrorEnvelopeResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the error property value. The error property
     * @return ErrorEnvelopeBody|null
    */
    public function getError(): ?ErrorEnvelopeBody {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'error' => fn(ParseNode $n) => $o->setError($n->getObjectValue([ErrorEnvelopeBody::class, 'createFromDiscriminatorValue'])),
            'meta' => fn(ParseNode $n) => $o->setMeta($n->getObjectValue([ErrorEnvelopeMeta::class, 'createFromDiscriminatorValue'])),
            'success' => fn(ParseNode $n) => $o->setSuccess($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the meta property value. The meta property
     * @return ErrorEnvelopeMeta|null
    */
    public function getMeta(): ?ErrorEnvelopeMeta {
        return $this->meta;
    }

    /**
     * The primary error message.
     * @return string
    */
    public function getPrimaryErrorMessage(): string {
        return parent::getMessage();
    }

    /**
     * Gets the success property value. The success property
     * @return bool|null
    */
    public function getSuccess(): ?bool {
        return $this->success;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('error', $this->getError());
        $writer->writeObjectValue('meta', $this->getMeta());
        $writer->writeBooleanValue('success', $this->getSuccess());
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
     * Sets the error property value. The error property
     * @param ErrorEnvelopeBody|null $value Value to set for the error property.
    */
    public function setError(?ErrorEnvelopeBody $value): void {
        $this->error = $value;
    }

    /**
     * Sets the meta property value. The meta property
     * @param ErrorEnvelopeMeta|null $value Value to set for the meta property.
    */
    public function setMeta(?ErrorEnvelopeMeta $value): void {
        $this->meta = $value;
    }

    /**
     * Sets the success property value. The success property
     * @param bool|null $value Value to set for the success property.
    */
    public function setSuccess(?bool $value): void {
        $this->success = $value;
    }

}
