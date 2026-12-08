<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationTeamChatSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $vectorIndexingEnabled Whether team-chat messages are embedded into the vector layer for semantic recall. Off by default; turning it off prunes existing chat embeddings on the next indexing pass.
    */
    private ?bool $vectorIndexingEnabled = null;
    
    /**
     * Instantiates a new OrganizationTeamChatSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setVectorIndexingEnabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationTeamChatSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationTeamChatSettings {
        return new OrganizationTeamChatSettings();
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
            'vectorIndexingEnabled' => fn(ParseNode $n) => $o->setVectorIndexingEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the vectorIndexingEnabled property value. Whether team-chat messages are embedded into the vector layer for semantic recall. Off by default; turning it off prunes existing chat embeddings on the next indexing pass.
     * @return bool|null
    */
    public function getVectorIndexingEnabled(): ?bool {
        return $this->vectorIndexingEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('vectorIndexingEnabled', $this->getVectorIndexingEnabled());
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
     * Sets the vectorIndexingEnabled property value. Whether team-chat messages are embedded into the vector layer for semantic recall. Off by default; turning it off prunes existing chat embeddings on the next indexing pass.
     * @param bool|null $value Value to set for the vectorIndexingEnabled property.
    */
    public function setVectorIndexingEnabled(?bool $value): void {
        $this->vectorIndexingEnabled = $value;
    }

}
