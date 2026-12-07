<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateLeadSourceUtm implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $campaign The campaign property
    */
    private ?string $campaign = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var string|null $medium The medium property
    */
    private ?string $medium = null;
    
    /**
     * @var string|null $source The source property
    */
    private ?string $source = null;
    
    /**
     * @var string|null $term The term property
    */
    private ?string $term = null;
    
    /**
     * Instantiates a new UpdateLeadSourceUtm and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateLeadSourceUtm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateLeadSourceUtm {
        return new UpdateLeadSourceUtm();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the campaign property value. The campaign property
     * @return string|null
    */
    public function getCampaign(): ?string {
        return $this->campaign;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'campaign' => fn(ParseNode $n) => $o->setCampaign($n->getStringValue()),
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'medium' => fn(ParseNode $n) => $o->setMedium($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'term' => fn(ParseNode $n) => $o->setTerm($n->getStringValue()),
        ];
    }

    /**
     * Gets the medium property value. The medium property
     * @return string|null
    */
    public function getMedium(): ?string {
        return $this->medium;
    }

    /**
     * Gets the source property value. The source property
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the term property value. The term property
     * @return string|null
    */
    public function getTerm(): ?string {
        return $this->term;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('campaign', $this->getCampaign());
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeStringValue('medium', $this->getMedium());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeStringValue('term', $this->getTerm());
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
     * Sets the campaign property value. The campaign property
     * @param string|null $value Value to set for the campaign property.
    */
    public function setCampaign(?string $value): void {
        $this->campaign = $value;
    }

    /**
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the medium property value. The medium property
     * @param string|null $value Value to set for the medium property.
    */
    public function setMedium(?string $value): void {
        $this->medium = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the term property value. The term property
     * @param string|null $value Value to set for the term property.
    */
    public function setTerm(?string $value): void {
        $this->term = $value;
    }

}
