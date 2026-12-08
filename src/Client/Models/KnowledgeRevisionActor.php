<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeRevisionActor implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var KnowledgeRevisionActor_kind|null $kind The kind property
    */
    private ?KnowledgeRevisionActor_kind $kind = null;
    
    /**
     * @var string|null $runId The content agent run
    */
    private ?string $runId = null;
    
    /**
     * @var string|null $userId The person (ref: User)
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new KnowledgeRevisionActor and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeRevisionActor
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeRevisionActor {
        return new KnowledgeRevisionActor();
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
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(KnowledgeRevisionActor_kind::class)),
            'runId' => fn(ParseNode $n) => $o->setRunId($n->getStringValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return KnowledgeRevisionActor_kind|null
    */
    public function getKind(): ?KnowledgeRevisionActor_kind {
        return $this->kind;
    }

    /**
     * Gets the runId property value. The content agent run
     * @return string|null
    */
    public function getRunId(): ?string {
        return $this->runId;
    }

    /**
     * Gets the userId property value. The person (ref: User)
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('runId', $this->getRunId());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the kind property value. The kind property
     * @param KnowledgeRevisionActor_kind|null $value Value to set for the kind property.
    */
    public function setKind(?KnowledgeRevisionActor_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the runId property value. The content agent run
     * @param string|null $value Value to set for the runId property.
    */
    public function setRunId(?string $value): void {
        $this->runId = $value;
    }

    /**
     * Sets the userId property value. The person (ref: User)
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
