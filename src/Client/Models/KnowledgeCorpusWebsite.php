<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class KnowledgeCorpusWebsite implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $excludePaths The excludePaths property
    */
    private ?array $excludePaths = null;
    
    /**
     * @var KnowledgeCorpusWebsiteSync|null $lastSync The lastSync property
    */
    private ?KnowledgeCorpusWebsiteSync $lastSync = null;
    
    /**
     * @var array<string>|null $rootUrls The rootUrls property
    */
    private ?array $rootUrls = null;
    
    /**
     * Instantiates a new KnowledgeCorpusWebsite and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeCorpusWebsite
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeCorpusWebsite {
        return new KnowledgeCorpusWebsite();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the excludePaths property value. The excludePaths property
     * @return array<string>|null
    */
    public function getExcludePaths(): ?array {
        return $this->excludePaths;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'excludePaths' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludePaths($val);
            },
            'lastSync' => fn(ParseNode $n) => $o->setLastSync($n->getObjectValue([KnowledgeCorpusWebsiteSync::class, 'createFromDiscriminatorValue'])),
            'rootUrls' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRootUrls($val);
            },
        ];
    }

    /**
     * Gets the lastSync property value. The lastSync property
     * @return KnowledgeCorpusWebsiteSync|null
    */
    public function getLastSync(): ?KnowledgeCorpusWebsiteSync {
        return $this->lastSync;
    }

    /**
     * Gets the rootUrls property value. The rootUrls property
     * @return array<string>|null
    */
    public function getRootUrls(): ?array {
        return $this->rootUrls;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('excludePaths', $this->getExcludePaths());
        $writer->writeObjectValue('lastSync', $this->getLastSync());
        $writer->writeCollectionOfPrimitiveValues('rootUrls', $this->getRootUrls());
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
     * Sets the excludePaths property value. The excludePaths property
     * @param array<string>|null $value Value to set for the excludePaths property.
    */
    public function setExcludePaths(?array $value): void {
        $this->excludePaths = $value;
    }

    /**
     * Sets the lastSync property value. The lastSync property
     * @param KnowledgeCorpusWebsiteSync|null $value Value to set for the lastSync property.
    */
    public function setLastSync(?KnowledgeCorpusWebsiteSync $value): void {
        $this->lastSync = $value;
    }

    /**
     * Sets the rootUrls property value. The rootUrls property
     * @param array<string>|null $value Value to set for the rootUrls property.
    */
    public function setRootUrls(?array $value): void {
        $this->rootUrls = $value;
    }

}
