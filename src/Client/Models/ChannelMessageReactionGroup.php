<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ChannelMessageReactionGroup implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<ChannelMessageAuthor>|null $actorRefs Present when a reaction group includes a non-user actor such as a conference guest
    */
    private ?array $actorRefs = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $count The count property
    */
    private ?float $count = null;
    
    /**
     * @var string|null $emoji The emoji property
    */
    private ?string $emoji = null;
    
    /**
     * @var bool|null $mine Whether the requesting user reacted
    */
    private ?bool $mine = null;
    
    /**
     * @var array<string>|null $userIds The userIds property
    */
    private ?array $userIds = null;
    
    /**
     * Instantiates a new ChannelMessageReactionGroup and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageReactionGroup
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageReactionGroup {
        return new ChannelMessageReactionGroup();
    }

    /**
     * Gets the actorRefs property value. Present when a reaction group includes a non-user actor such as a conference guest
     * @return array<ChannelMessageAuthor>|null
    */
    public function getActorRefs(): ?array {
        return $this->actorRefs;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the count property value. The count property
     * @return float|null
    */
    public function getCount(): ?float {
        return $this->count;
    }

    /**
     * Gets the emoji property value. The emoji property
     * @return string|null
    */
    public function getEmoji(): ?string {
        return $this->emoji;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorRefs' => fn(ParseNode $n) => $o->setActorRefs($n->getCollectionOfObjectValues([ChannelMessageAuthor::class, 'createFromDiscriminatorValue'])),
            'count' => fn(ParseNode $n) => $o->setCount($n->getFloatValue()),
            'emoji' => fn(ParseNode $n) => $o->setEmoji($n->getStringValue()),
            'mine' => fn(ParseNode $n) => $o->setMine($n->getBooleanValue()),
            'userIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setUserIds($val);
            },
        ];
    }

    /**
     * Gets the mine property value. Whether the requesting user reacted
     * @return bool|null
    */
    public function getMine(): ?bool {
        return $this->mine;
    }

    /**
     * Gets the userIds property value. The userIds property
     * @return array<string>|null
    */
    public function getUserIds(): ?array {
        return $this->userIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('actorRefs', $this->getActorRefs());
        $writer->writeFloatValue('count', $this->getCount());
        $writer->writeStringValue('emoji', $this->getEmoji());
        $writer->writeBooleanValue('mine', $this->getMine());
        $writer->writeCollectionOfPrimitiveValues('userIds', $this->getUserIds());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorRefs property value. Present when a reaction group includes a non-user actor such as a conference guest
     * @param array<ChannelMessageAuthor>|null $value Value to set for the actorRefs property.
    */
    public function setActorRefs(?array $value): void {
        $this->actorRefs = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the count property value. The count property
     * @param float|null $value Value to set for the count property.
    */
    public function setCount(?float $value): void {
        $this->count = $value;
    }

    /**
     * Sets the emoji property value. The emoji property
     * @param string|null $value Value to set for the emoji property.
    */
    public function setEmoji(?string $value): void {
        $this->emoji = $value;
    }

    /**
     * Sets the mine property value. Whether the requesting user reacted
     * @param bool|null $value Value to set for the mine property.
    */
    public function setMine(?bool $value): void {
        $this->mine = $value;
    }

    /**
     * Sets the userIds property value. The userIds property
     * @param array<string>|null $value Value to set for the userIds property.
    */
    public function setUserIds(?array $value): void {
        $this->userIds = $value;
    }

}
