<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateKnowledgeCorpus implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultLocale The defaultLocale property
    */
    private ?string $defaultLocale = null;
    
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
     * @var string|null $ownerProfileId Assistant profile that owns this library implicitly.
    */
    private ?string $ownerProfileId = null;
    
    /**
     * @var KnowledgeCorpusRetrievalSettings|null $retrieval The retrieval property
    */
    private ?KnowledgeCorpusRetrievalSettings $retrieval = null;
    
    /**
     * @var KnowledgeCorpusWebsiteSettings|null $website The website property
    */
    private ?KnowledgeCorpusWebsiteSettings $website = null;
    
    /**
     * Instantiates a new CreateKnowledgeCorpus and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateKnowledgeCorpus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateKnowledgeCorpus {
        return new CreateKnowledgeCorpus();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultLocale property value. The defaultLocale property
     * @return string|null
    */
    public function getDefaultLocale(): ?string {
        return $this->defaultLocale;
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
            'defaultLocale' => fn(ParseNode $n) => $o->setDefaultLocale($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'digest' => fn(ParseNode $n) => $o->setDigest($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'ownerProfileId' => fn(ParseNode $n) => $o->setOwnerProfileId($n->getStringValue()),
            'retrieval' => fn(ParseNode $n) => $o->setRetrieval($n->getObjectValue([KnowledgeCorpusRetrievalSettings::class, 'createFromDiscriminatorValue'])),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([KnowledgeCorpusWebsiteSettings::class, 'createFromDiscriminatorValue'])),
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
     * Gets the ownerProfileId property value. Assistant profile that owns this library implicitly.
     * @return string|null
    */
    public function getOwnerProfileId(): ?string {
        return $this->ownerProfileId;
    }

    /**
     * Gets the retrieval property value. The retrieval property
     * @return KnowledgeCorpusRetrievalSettings|null
    */
    public function getRetrieval(): ?KnowledgeCorpusRetrievalSettings {
        return $this->retrieval;
    }

    /**
     * Gets the website property value. The website property
     * @return KnowledgeCorpusWebsiteSettings|null
    */
    public function getWebsite(): ?KnowledgeCorpusWebsiteSettings {
        return $this->website;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultLocale', $this->getDefaultLocale());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('digest', $this->getDigest());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('ownerProfileId', $this->getOwnerProfileId());
        $writer->writeObjectValue('retrieval', $this->getRetrieval());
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
     * Sets the defaultLocale property value. The defaultLocale property
     * @param string|null $value Value to set for the defaultLocale property.
    */
    public function setDefaultLocale(?string $value): void {
        $this->defaultLocale = $value;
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
     * Sets the ownerProfileId property value. Assistant profile that owns this library implicitly.
     * @param string|null $value Value to set for the ownerProfileId property.
    */
    public function setOwnerProfileId(?string $value): void {
        $this->ownerProfileId = $value;
    }

    /**
     * Sets the retrieval property value. The retrieval property
     * @param KnowledgeCorpusRetrievalSettings|null $value Value to set for the retrieval property.
    */
    public function setRetrieval(?KnowledgeCorpusRetrievalSettings $value): void {
        $this->retrieval = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param KnowledgeCorpusWebsiteSettings|null $value Value to set for the website property.
    */
    public function setWebsite(?KnowledgeCorpusWebsiteSettings $value): void {
        $this->website = $value;
    }

}
