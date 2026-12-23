<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CannedMessageActionsInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $addTags The addTags property
    */
    private ?array $addTags = null;
    
    /**
     * @var CannedMessageActionsInput_assign|null $assign The assign property
    */
    private ?CannedMessageActionsInput_assign $assign = null;
    
    /**
     * @var string|null $assignUserId Required when `assign` is `user`: an active member
    */
    private ?string $assignUserId = null;
    
    /**
     * @var array<string>|null $removeTags The removeTags property
    */
    private ?array $removeTags = null;
    
    /**
     * @var CannedMessageActionsInput_setPriority|null $setPriority The setPriority property
    */
    private ?CannedMessageActionsInput_setPriority $setPriority = null;
    
    /**
     * @var CannedMessageActionsInput_setStatus|null $setStatus The setStatus property
    */
    private ?CannedMessageActionsInput_setStatus $setStatus = null;
    
    /**
     * @var CannedMessageActionsInput_setType|null $setType The setType property
    */
    private ?CannedMessageActionsInput_setType $setType = null;
    
    /**
     * Instantiates a new CannedMessageActionsInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CannedMessageActionsInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CannedMessageActionsInput {
        return new CannedMessageActionsInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the addTags property value. The addTags property
     * @return array<string>|null
    */
    public function getAddTags(): ?array {
        return $this->addTags;
    }

    /**
     * Gets the assign property value. The assign property
     * @return CannedMessageActionsInput_assign|null
    */
    public function getAssign(): ?CannedMessageActionsInput_assign {
        return $this->assign;
    }

    /**
     * Gets the assignUserId property value. Required when `assign` is `user`: an active member
     * @return string|null
    */
    public function getAssignUserId(): ?string {
        return $this->assignUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'addTags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAddTags($val);
            },
            'assign' => fn(ParseNode $n) => $o->setAssign($n->getEnumValue(CannedMessageActionsInput_assign::class)),
            'assignUserId' => fn(ParseNode $n) => $o->setAssignUserId($n->getStringValue()),
            'removeTags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRemoveTags($val);
            },
            'setPriority' => fn(ParseNode $n) => $o->setSetPriority($n->getEnumValue(CannedMessageActionsInput_setPriority::class)),
            'setStatus' => fn(ParseNode $n) => $o->setSetStatus($n->getEnumValue(CannedMessageActionsInput_setStatus::class)),
            'setType' => fn(ParseNode $n) => $o->setSetType($n->getEnumValue(CannedMessageActionsInput_setType::class)),
        ];
    }

    /**
     * Gets the removeTags property value. The removeTags property
     * @return array<string>|null
    */
    public function getRemoveTags(): ?array {
        return $this->removeTags;
    }

    /**
     * Gets the setPriority property value. The setPriority property
     * @return CannedMessageActionsInput_setPriority|null
    */
    public function getSetPriority(): ?CannedMessageActionsInput_setPriority {
        return $this->setPriority;
    }

    /**
     * Gets the setStatus property value. The setStatus property
     * @return CannedMessageActionsInput_setStatus|null
    */
    public function getSetStatus(): ?CannedMessageActionsInput_setStatus {
        return $this->setStatus;
    }

    /**
     * Gets the setType property value. The setType property
     * @return CannedMessageActionsInput_setType|null
    */
    public function getSetType(): ?CannedMessageActionsInput_setType {
        return $this->setType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('addTags', $this->getAddTags());
        $writer->writeEnumValue('assign', $this->getAssign());
        $writer->writeStringValue('assignUserId', $this->getAssignUserId());
        $writer->writeCollectionOfPrimitiveValues('removeTags', $this->getRemoveTags());
        $writer->writeEnumValue('setPriority', $this->getSetPriority());
        $writer->writeEnumValue('setStatus', $this->getSetStatus());
        $writer->writeEnumValue('setType', $this->getSetType());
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
     * Sets the addTags property value. The addTags property
     * @param array<string>|null $value Value to set for the addTags property.
    */
    public function setAddTags(?array $value): void {
        $this->addTags = $value;
    }

    /**
     * Sets the assign property value. The assign property
     * @param CannedMessageActionsInput_assign|null $value Value to set for the assign property.
    */
    public function setAssign(?CannedMessageActionsInput_assign $value): void {
        $this->assign = $value;
    }

    /**
     * Sets the assignUserId property value. Required when `assign` is `user`: an active member
     * @param string|null $value Value to set for the assignUserId property.
    */
    public function setAssignUserId(?string $value): void {
        $this->assignUserId = $value;
    }

    /**
     * Sets the removeTags property value. The removeTags property
     * @param array<string>|null $value Value to set for the removeTags property.
    */
    public function setRemoveTags(?array $value): void {
        $this->removeTags = $value;
    }

    /**
     * Sets the setPriority property value. The setPriority property
     * @param CannedMessageActionsInput_setPriority|null $value Value to set for the setPriority property.
    */
    public function setSetPriority(?CannedMessageActionsInput_setPriority $value): void {
        $this->setPriority = $value;
    }

    /**
     * Sets the setStatus property value. The setStatus property
     * @param CannedMessageActionsInput_setStatus|null $value Value to set for the setStatus property.
    */
    public function setSetStatus(?CannedMessageActionsInput_setStatus $value): void {
        $this->setStatus = $value;
    }

    /**
     * Sets the setType property value. The setType property
     * @param CannedMessageActionsInput_setType|null $value Value to set for the setType property.
    */
    public function setSetType(?CannedMessageActionsInput_setType $value): void {
        $this->setType = $value;
    }

}
