<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateKnowledgeCorpus implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $digest The digest property
    */
    private ?string $digest = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var KnowledgeCorpusRetrievalSettings|null $retrieval The retrieval property
    */
    private ?KnowledgeCorpusRetrievalSettings $retrieval = null;
    
    /**
     * @var bool|null $shared Set true to clear the owning profile and share this library.
    */
    private ?bool $shared = null;
    
    /**
     * @var UpdateKnowledgeCorpus_status|null $status The status property
    */
    private ?UpdateKnowledgeCorpus_status $status = null;
    
    /**
     * @var UpdateKnowledgeCorpus_website|null $website The website property
    */
    private ?UpdateKnowledgeCorpus_website $website = null;
    
    /**
     * Instantiates a new UpdateKnowledgeCorpus and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateKnowledgeCorpus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateKnowledgeCorpus {
        return new UpdateKnowledgeCorpus();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the digest property value. The digest property
     * @return string|null
    */
    public function getDigest(): ?string {
        return $this->digest;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'digest' => fn(ParseNode $n) => $o->setDigest($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'retrieval' => fn(ParseNode $n) => $o->setRetrieval($n->getObjectValue([KnowledgeCorpusRetrievalSettings::class, 'createFromDiscriminatorValue'])),
            'shared' => fn(ParseNode $n) => $o->setShared($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateKnowledgeCorpus_status::class)),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([UpdateKnowledgeCorpus_website::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the retrieval property value. The retrieval property
     * @return KnowledgeCorpusRetrievalSettings|null
    */
    public function getRetrieval(): ?KnowledgeCorpusRetrievalSettings {
        return $this->retrieval;
    }

    /**
     * Gets the shared property value. Set true to clear the owning profile and share this library.
     * @return bool|null
    */
    public function getShared(): ?bool {
        return $this->shared;
    }

    /**
     * Gets the status property value. The status property
     * @return UpdateKnowledgeCorpus_status|null
    */
    public function getStatus(): ?UpdateKnowledgeCorpus_status {
        return $this->status;
    }

    /**
     * Gets the website property value. The website property
     * @return UpdateKnowledgeCorpus_website|null
    */
    public function getWebsite(): ?UpdateKnowledgeCorpus_website {
        return $this->website;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('digest', $this->getDigest());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('retrieval', $this->getRetrieval());
        $writer->writeBooleanValue('shared', $this->getShared());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('website', $this->getWebsite());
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the digest property value. The digest property
     * @param string|null $value Value to set for the digest property.
    */
    public function setDigest(?string $value): void {
        $this->digest = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the retrieval property value. The retrieval property
     * @param KnowledgeCorpusRetrievalSettings|null $value Value to set for the retrieval property.
    */
    public function setRetrieval(?KnowledgeCorpusRetrievalSettings $value): void {
        $this->retrieval = $value;
    }

    /**
     * Sets the shared property value. Set true to clear the owning profile and share this library.
     * @param bool|null $value Value to set for the shared property.
    */
    public function setShared(?bool $value): void {
        $this->shared = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param UpdateKnowledgeCorpus_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateKnowledgeCorpus_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param UpdateKnowledgeCorpus_website|null $value Value to set for the website property.
    */
    public function setWebsite(?UpdateKnowledgeCorpus_website $value): void {
        $this->website = $value;
    }

}
