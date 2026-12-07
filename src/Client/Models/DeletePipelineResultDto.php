<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeletePipelineResultDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $movedLeads Leads moved into `moveToPipelineId` before the delete. Zero when the pipeline was empty.
    */
    private ?float $movedLeads = null;
    
    /**
     * Instantiates a new DeletePipelineResultDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeletePipelineResultDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeletePipelineResultDto {
        return new DeletePipelineResultDto();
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
            'movedLeads' => fn(ParseNode $n) => $o->setMovedLeads($n->getFloatValue()),
        ];
    }

    /**
     * Gets the movedLeads property value. Leads moved into `moveToPipelineId` before the delete. Zero when the pipeline was empty.
     * @return float|null
    */
    public function getMovedLeads(): ?float {
        return $this->movedLeads;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('movedLeads', $this->getMovedLeads());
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
     * Sets the movedLeads property value. Leads moved into `moveToPipelineId` before the delete. Zero when the pipeline was empty.
     * @param float|null $value Value to set for the movedLeads property.
    */
    public function setMovedLeads(?float $value): void {
        $this->movedLeads = $value;
    }

}
