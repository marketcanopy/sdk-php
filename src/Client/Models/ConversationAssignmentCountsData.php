<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationAssignmentCountsData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $all All conversations matching the filter
    */
    private ?float $all = null;
    
    /**
     * @var float|null $mine Conversations assigned to the current user
    */
    private ?float $mine = null;
    
    /**
     * @var float|null $unassigned Conversations with no assignee
    */
    private ?float $unassigned = null;
    
    /**
     * Instantiates a new ConversationAssignmentCountsData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationAssignmentCountsData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationAssignmentCountsData {
        return new ConversationAssignmentCountsData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the all property value. All conversations matching the filter
     * @return float|null
    */
    public function getAll(): ?float {
        return $this->all;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'all' => fn(ParseNode $n) => $o->setAll($n->getFloatValue()),
            'mine' => fn(ParseNode $n) => $o->setMine($n->getFloatValue()),
            'unassigned' => fn(ParseNode $n) => $o->setUnassigned($n->getFloatValue()),
        ];
    }

    /**
     * Gets the mine property value. Conversations assigned to the current user
     * @return float|null
    */
    public function getMine(): ?float {
        return $this->mine;
    }

    /**
     * Gets the unassigned property value. Conversations with no assignee
     * @return float|null
    */
    public function getUnassigned(): ?float {
        return $this->unassigned;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('all', $this->getAll());
        $writer->writeFloatValue('mine', $this->getMine());
        $writer->writeFloatValue('unassigned', $this->getUnassigned());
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
     * Sets the all property value. All conversations matching the filter
     * @param float|null $value Value to set for the all property.
    */
    public function setAll(?float $value): void {
        $this->all = $value;
    }

    /**
     * Sets the mine property value. Conversations assigned to the current user
     * @param float|null $value Value to set for the mine property.
    */
    public function setMine(?float $value): void {
        $this->mine = $value;
    }

    /**
     * Sets the unassigned property value. Conversations with no assignee
     * @param float|null $value Value to set for the unassigned property.
    */
    public function setUnassigned(?float $value): void {
        $this->unassigned = $value;
    }

}
