<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ConversationTicketResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $ccContactIds The ccContactIds property
    */
    private ?array $ccContactIds = null;
    
    /**
     * @var ConversationTicketResponse_channelOfOrigin|null $channelOfOrigin The channelOfOrigin property
    */
    private ?ConversationTicketResponse_channelOfOrigin $channelOfOrigin = null;
    
    /**
     * @var ConversationTicketResponse_customFields|null $customFields The customFields property
    */
    private ?ConversationTicketResponse_customFields $customFields = null;
    
    /**
     * @var DateTime|null $firstResponseAt The firstResponseAt property
    */
    private ?DateTime $firstResponseAt = null;
    
    /**
     * @var array<string>|null $followerUserIds The followerUserIds property
    */
    private ?array $followerUserIds = null;
    
    /**
     * @var array<TicketLinkResponse>|null $links Merges and splits this ticket took part in, oldest first
    */
    private ?array $links = null;
    
    /**
     * @var string|null $mergedIntoId The ticket this one was merged into (ADR 0731). Its messages are there, and it takes no replies.
    */
    private ?string $mergedIntoId = null;
    
    /**
     * @var float|null $number Org-sequential ticket number (rendered "#N")
    */
    private ?float $number = null;
    
    /**
     * @var string|null $requesterContactId The requesterContactId property
    */
    private ?string $requesterContactId = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var TicketSlaResponse|null $sla The sla property
    */
    private ?TicketSlaResponse $sla = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var ConversationTicketResponse_type|null $type The type property
    */
    private ?ConversationTicketResponse_type $type = null;
    
    /**
     * Instantiates a new ConversationTicketResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationTicketResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationTicketResponse {
        return new ConversationTicketResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the ccContactIds property value. The ccContactIds property
     * @return array<string>|null
    */
    public function getCcContactIds(): ?array {
        return $this->ccContactIds;
    }

    /**
     * Gets the channelOfOrigin property value. The channelOfOrigin property
     * @return ConversationTicketResponse_channelOfOrigin|null
    */
    public function getChannelOfOrigin(): ?ConversationTicketResponse_channelOfOrigin {
        return $this->channelOfOrigin;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return ConversationTicketResponse_customFields|null
    */
    public function getCustomFields(): ?ConversationTicketResponse_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'ccContactIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCcContactIds($val);
            },
            'channelOfOrigin' => fn(ParseNode $n) => $o->setChannelOfOrigin($n->getEnumValue(ConversationTicketResponse_channelOfOrigin::class)),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([ConversationTicketResponse_customFields::class, 'createFromDiscriminatorValue'])),
            'firstResponseAt' => fn(ParseNode $n) => $o->setFirstResponseAt($n->getDateTimeValue()),
            'followerUserIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFollowerUserIds($val);
            },
            'links' => fn(ParseNode $n) => $o->setLinks($n->getCollectionOfObjectValues([TicketLinkResponse::class, 'createFromDiscriminatorValue'])),
            'mergedIntoId' => fn(ParseNode $n) => $o->setMergedIntoId($n->getStringValue()),
            'number' => fn(ParseNode $n) => $o->setNumber($n->getFloatValue()),
            'requesterContactId' => fn(ParseNode $n) => $o->setRequesterContactId($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'sla' => fn(ParseNode $n) => $o->setSla($n->getObjectValue([TicketSlaResponse::class, 'createFromDiscriminatorValue'])),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ConversationTicketResponse_type::class)),
        ];
    }

    /**
     * Gets the firstResponseAt property value. The firstResponseAt property
     * @return DateTime|null
    */
    public function getFirstResponseAt(): ?DateTime {
        return $this->firstResponseAt;
    }

    /**
     * Gets the followerUserIds property value. The followerUserIds property
     * @return array<string>|null
    */
    public function getFollowerUserIds(): ?array {
        return $this->followerUserIds;
    }

    /**
     * Gets the links property value. Merges and splits this ticket took part in, oldest first
     * @return array<TicketLinkResponse>|null
    */
    public function getLinks(): ?array {
        return $this->links;
    }

    /**
     * Gets the mergedIntoId property value. The ticket this one was merged into (ADR 0731). Its messages are there, and it takes no replies.
     * @return string|null
    */
    public function getMergedIntoId(): ?string {
        return $this->mergedIntoId;
    }

    /**
     * Gets the number property value. Org-sequential ticket number (rendered "#N")
     * @return float|null
    */
    public function getNumber(): ?float {
        return $this->number;
    }

    /**
     * Gets the requesterContactId property value. The requesterContactId property
     * @return string|null
    */
    public function getRequesterContactId(): ?string {
        return $this->requesterContactId;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
    }

    /**
     * Gets the sla property value. The sla property
     * @return TicketSlaResponse|null
    */
    public function getSla(): ?TicketSlaResponse {
        return $this->sla;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the type property value. The type property
     * @return ConversationTicketResponse_type|null
    */
    public function getType(): ?ConversationTicketResponse_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('ccContactIds', $this->getCcContactIds());
        $writer->writeEnumValue('channelOfOrigin', $this->getChannelOfOrigin());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeDateTimeValue('firstResponseAt', $this->getFirstResponseAt());
        $writer->writeCollectionOfPrimitiveValues('followerUserIds', $this->getFollowerUserIds());
        $writer->writeCollectionOfObjectValues('links', $this->getLinks());
        $writer->writeStringValue('mergedIntoId', $this->getMergedIntoId());
        $writer->writeFloatValue('number', $this->getNumber());
        $writer->writeStringValue('requesterContactId', $this->getRequesterContactId());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
        $writer->writeObjectValue('sla', $this->getSla());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the ccContactIds property value. The ccContactIds property
     * @param array<string>|null $value Value to set for the ccContactIds property.
    */
    public function setCcContactIds(?array $value): void {
        $this->ccContactIds = $value;
    }

    /**
     * Sets the channelOfOrigin property value. The channelOfOrigin property
     * @param ConversationTicketResponse_channelOfOrigin|null $value Value to set for the channelOfOrigin property.
    */
    public function setChannelOfOrigin(?ConversationTicketResponse_channelOfOrigin $value): void {
        $this->channelOfOrigin = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param ConversationTicketResponse_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?ConversationTicketResponse_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the firstResponseAt property value. The firstResponseAt property
     * @param DateTime|null $value Value to set for the firstResponseAt property.
    */
    public function setFirstResponseAt(?DateTime $value): void {
        $this->firstResponseAt = $value;
    }

    /**
     * Sets the followerUserIds property value. The followerUserIds property
     * @param array<string>|null $value Value to set for the followerUserIds property.
    */
    public function setFollowerUserIds(?array $value): void {
        $this->followerUserIds = $value;
    }

    /**
     * Sets the links property value. Merges and splits this ticket took part in, oldest first
     * @param array<TicketLinkResponse>|null $value Value to set for the links property.
    */
    public function setLinks(?array $value): void {
        $this->links = $value;
    }

    /**
     * Sets the mergedIntoId property value. The ticket this one was merged into (ADR 0731). Its messages are there, and it takes no replies.
     * @param string|null $value Value to set for the mergedIntoId property.
    */
    public function setMergedIntoId(?string $value): void {
        $this->mergedIntoId = $value;
    }

    /**
     * Sets the number property value. Org-sequential ticket number (rendered "#N")
     * @param float|null $value Value to set for the number property.
    */
    public function setNumber(?float $value): void {
        $this->number = $value;
    }

    /**
     * Sets the requesterContactId property value. The requesterContactId property
     * @param string|null $value Value to set for the requesterContactId property.
    */
    public function setRequesterContactId(?string $value): void {
        $this->requesterContactId = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the sla property value. The sla property
     * @param TicketSlaResponse|null $value Value to set for the sla property.
    */
    public function setSla(?TicketSlaResponse $value): void {
        $this->sla = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ConversationTicketResponse_type|null $value Value to set for the type property.
    */
    public function setType(?ConversationTicketResponse_type $value): void {
        $this->type = $value;
    }

}
