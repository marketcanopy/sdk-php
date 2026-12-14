<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactTimelineItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at The at property
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $channel sms, email, livechat or messaging
    */
    private ?string $channel = null;
    
    /**
     * @var ContactTimelineItem_direction|null $direction The direction property
    */
    private ?ContactTimelineItem_direction $direction = null;
    
    /**
     * @var string|null $id `<ref.type>:<ref.id>`
    */
    private ?string $id = null;
    
    /**
     * @var ContactTimelineItem_kind|null $kind The kind property
    */
    private ?ContactTimelineItem_kind $kind = null;
    
    /**
     * @var string|null $preview The preview property
    */
    private ?string $preview = null;
    
    /**
     * @var ContactTimelineRef|null $ref The ref property
    */
    private ?ContactTimelineRef $ref = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new ContactTimelineItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactTimelineItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactTimelineItem {
        return new ContactTimelineItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The at property
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the channel property value. sms, email, livechat or messaging
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the direction property value. The direction property
     * @return ContactTimelineItem_direction|null
    */
    public function getDirection(): ?ContactTimelineItem_direction {
        return $this->direction;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(ContactTimelineItem_direction::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ContactTimelineItem_kind::class)),
            'preview' => fn(ParseNode $n) => $o->setPreview($n->getStringValue()),
            'ref' => fn(ParseNode $n) => $o->setRef($n->getObjectValue([ContactTimelineRef::class, 'createFromDiscriminatorValue'])),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. `<ref.type>:<ref.id>`
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return ContactTimelineItem_kind|null
    */
    public function getKind(): ?ContactTimelineItem_kind {
        return $this->kind;
    }

    /**
     * Gets the preview property value. The preview property
     * @return string|null
    */
    public function getPreview(): ?string {
        return $this->preview;
    }

    /**
     * Gets the ref property value. The ref property
     * @return ContactTimelineRef|null
    */
    public function getRef(): ?ContactTimelineRef {
        return $this->ref;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('preview', $this->getPreview());
        $writer->writeObjectValue('ref', $this->getRef());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the at property value. The at property
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the channel property value. sms, email, livechat or messaging
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param ContactTimelineItem_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?ContactTimelineItem_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the id property value. `<ref.type>:<ref.id>`
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param ContactTimelineItem_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ContactTimelineItem_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the preview property value. The preview property
     * @param string|null $value Value to set for the preview property.
    */
    public function setPreview(?string $value): void {
        $this->preview = $value;
    }

    /**
     * Sets the ref property value. The ref property
     * @param ContactTimelineRef|null $value Value to set for the ref property.
    */
    public function setRef(?ContactTimelineRef $value): void {
        $this->ref = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
