<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrTranscription implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $cdrId CDR these transcriptions belong to
    */
    private ?string $cdrId = null;
    
    /**
     * @var array<CdrTranscriptionSource>|null $sources The sources property
    */
    private ?array $sources = null;
    
    /**
     * Instantiates a new CdrTranscription and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrTranscription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrTranscription {
        return new CdrTranscription();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the cdrId property value. CDR these transcriptions belong to
     * @return string|null
    */
    public function getCdrId(): ?string {
        return $this->cdrId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cdrId' => fn(ParseNode $n) => $o->setCdrId($n->getStringValue()),
            'sources' => fn(ParseNode $n) => $o->setSources($n->getCollectionOfObjectValues([CdrTranscriptionSource::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the sources property value. The sources property
     * @return array<CdrTranscriptionSource>|null
    */
    public function getSources(): ?array {
        return $this->sources;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('cdrId', $this->getCdrId());
        $writer->writeCollectionOfObjectValues('sources', $this->getSources());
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
     * Sets the cdrId property value. CDR these transcriptions belong to
     * @param string|null $value Value to set for the cdrId property.
    */
    public function setCdrId(?string $value): void {
        $this->cdrId = $value;
    }

    /**
     * Sets the sources property value. The sources property
     * @param array<CdrTranscriptionSource>|null $value Value to set for the sources property.
    */
    public function setSources(?array $value): void {
        $this->sources = $value;
    }

}
