<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CannedMessageActions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $addTags Ticket tags to add
    */
    private ?array $addTags = null;
    
    /**
     * @var CannedMessageActions_assign|null $assign Who the conversation is assigned to: `me` (the person using the macro), `user` (assignUserId) or `unassigned`
    */
    private ?CannedMessageActions_assign $assign = null;
    
    /**
     * @var string|null $assignUserId The assignee when `assign` is `user`
    */
    private ?string $assignUserId = null;
    
    /**
     * @var array<string>|null $removeTags Ticket tags to remove
    */
    private ?array $removeTags = null;
    
    /**
     * @var CannedMessageActions_setPriority|null $setPriority Priority to set
    */
    private ?CannedMessageActions_setPriority $setPriority = null;
    
    /**
     * @var CannedMessageActions_setStatus|null $setStatus Ticket status to set
    */
    private ?CannedMessageActions_setStatus $setStatus = null;
    
    /**
     * @var CannedMessageActions_setType|null $setType Ticket type to set
    */
    private ?CannedMessageActions_setType $setType = null;
    
    /**
     * Instantiates a new CannedMessageActions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CannedMessageActions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CannedMessageActions {
        return new CannedMessageActions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the addTags property value. Ticket tags to add
     * @return array<string>|null
    */
    public function getAddTags(): ?array {
        return $this->addTags;
    }

    /**
     * Gets the assign property value. Who the conversation is assigned to: `me` (the person using the macro), `user` (assignUserId) or `unassigned`
     * @return CannedMessageActions_assign|null
    */
    public function getAssign(): ?CannedMessageActions_assign {
        return $this->assign;
    }

    /**
     * Gets the assignUserId property value. The assignee when `assign` is `user`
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
            'assign' => fn(ParseNode $n) => $o->setAssign($n->getEnumValue(CannedMessageActions_assign::class)),
            'assignUserId' => fn(ParseNode $n) => $o->setAssignUserId($n->getStringValue()),
            'removeTags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRemoveTags($val);
            },
            'setPriority' => fn(ParseNode $n) => $o->setSetPriority($n->getEnumValue(CannedMessageActions_setPriority::class)),
            'setStatus' => fn(ParseNode $n) => $o->setSetStatus($n->getEnumValue(CannedMessageActions_setStatus::class)),
            'setType' => fn(ParseNode $n) => $o->setSetType($n->getEnumValue(CannedMessageActions_setType::class)),
        ];
    }

    /**
     * Gets the removeTags property value. Ticket tags to remove
     * @return array<string>|null
    */
    public function getRemoveTags(): ?array {
        return $this->removeTags;
    }

    /**
     * Gets the setPriority property value. Priority to set
     * @return CannedMessageActions_setPriority|null
    */
    public function getSetPriority(): ?CannedMessageActions_setPriority {
        return $this->setPriority;
    }

    /**
     * Gets the setStatus property value. Ticket status to set
     * @return CannedMessageActions_setStatus|null
    */
    public function getSetStatus(): ?CannedMessageActions_setStatus {
        return $this->setStatus;
    }

    /**
     * Gets the setType property value. Ticket type to set
     * @return CannedMessageActions_setType|null
    */
    public function getSetType(): ?CannedMessageActions_setType {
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
     * Sets the addTags property value. Ticket tags to add
     * @param array<string>|null $value Value to set for the addTags property.
    */
    public function setAddTags(?array $value): void {
        $this->addTags = $value;
    }

    /**
     * Sets the assign property value. Who the conversation is assigned to: `me` (the person using the macro), `user` (assignUserId) or `unassigned`
     * @param CannedMessageActions_assign|null $value Value to set for the assign property.
    */
    public function setAssign(?CannedMessageActions_assign $value): void {
        $this->assign = $value;
    }

    /**
     * Sets the assignUserId property value. The assignee when `assign` is `user`
     * @param string|null $value Value to set for the assignUserId property.
    */
    public function setAssignUserId(?string $value): void {
        $this->assignUserId = $value;
    }

    /**
     * Sets the removeTags property value. Ticket tags to remove
     * @param array<string>|null $value Value to set for the removeTags property.
    */
    public function setRemoveTags(?array $value): void {
        $this->removeTags = $value;
    }

    /**
     * Sets the setPriority property value. Priority to set
     * @param CannedMessageActions_setPriority|null $value Value to set for the setPriority property.
    */
    public function setSetPriority(?CannedMessageActions_setPriority $value): void {
        $this->setPriority = $value;
    }

    /**
     * Sets the setStatus property value. Ticket status to set
     * @param CannedMessageActions_setStatus|null $value Value to set for the setStatus property.
    */
    public function setSetStatus(?CannedMessageActions_setStatus $value): void {
        $this->setStatus = $value;
    }

    /**
     * Sets the setType property value. Ticket type to set
     * @param CannedMessageActions_setType|null $value Value to set for the setType property.
    */
    public function setSetType(?CannedMessageActions_setType $value): void {
        $this->setType = $value;
    }

}
