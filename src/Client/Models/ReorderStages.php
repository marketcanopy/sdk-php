<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ReorderStages implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $pipelineId Pipeline whose stages are being reordered
    */
    private ?string $pipelineId = null;
    
    /**
     * @var array<string>|null $stageIds Stage ids in display order
    */
    private ?array $stageIds = null;
    
    /**
     * Instantiates a new ReorderStages and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReorderStages
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReorderStages {
        return new ReorderStages();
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
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'stageIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setStageIds($val);
            },
        ];
    }

    /**
     * Gets the pipelineId property value. Pipeline whose stages are being reordered
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Gets the stageIds property value. Stage ids in display order
     * @return array<string>|null
    */
    public function getStageIds(): ?array {
        return $this->stageIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeCollectionOfPrimitiveValues('stageIds', $this->getStageIds());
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
     * Sets the pipelineId property value. Pipeline whose stages are being reordered
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

    /**
     * Sets the stageIds property value. Stage ids in display order
     * @param array<string>|null $value Value to set for the stageIds property.
    */
    public function setStageIds(?array $value): void {
        $this->stageIds = $value;
    }

}
