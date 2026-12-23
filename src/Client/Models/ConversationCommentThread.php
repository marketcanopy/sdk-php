<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCommentThread implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $accountLabel The account that published the post
    */
    private ?string $accountLabel = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $connectionId The connection that published the post
    */
    private ?string $connectionId = null;
    
    /**
     * @var float|null $maxReplyChars The longest reply the network accepts
    */
    private ?float $maxReplyChars = null;
    
    /**
     * @var float|null $maxReplyImages Pictures a reply can carry; absent when the network takes text only
    */
    private ?float $maxReplyImages = null;
    
    /**
     * @var string|null $network The network's name
    */
    private ?string $network = null;
    
    /**
     * @var string|null $postExternalId The post's id on the network
    */
    private ?string $postExternalId = null;
    
    /**
     * @var string|null $postPermalink The post's public address
    */
    private ?string $postPermalink = null;
    
    /**
     * Instantiates a new ConversationCommentThread and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCommentThread
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCommentThread {
        return new ConversationCommentThread();
    }

    /**
     * Gets the accountLabel property value. The account that published the post
     * @return string|null
    */
    public function getAccountLabel(): ?string {
        return $this->accountLabel;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the connectionId property value. The connection that published the post
     * @return string|null
    */
    public function getConnectionId(): ?string {
        return $this->connectionId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountLabel' => fn(ParseNode $n) => $o->setAccountLabel($n->getStringValue()),
            'connectionId' => fn(ParseNode $n) => $o->setConnectionId($n->getStringValue()),
            'maxReplyChars' => fn(ParseNode $n) => $o->setMaxReplyChars($n->getFloatValue()),
            'maxReplyImages' => fn(ParseNode $n) => $o->setMaxReplyImages($n->getFloatValue()),
            'network' => fn(ParseNode $n) => $o->setNetwork($n->getStringValue()),
            'postExternalId' => fn(ParseNode $n) => $o->setPostExternalId($n->getStringValue()),
            'postPermalink' => fn(ParseNode $n) => $o->setPostPermalink($n->getStringValue()),
        ];
    }

    /**
     * Gets the maxReplyChars property value. The longest reply the network accepts
     * @return float|null
    */
    public function getMaxReplyChars(): ?float {
        return $this->maxReplyChars;
    }

    /**
     * Gets the maxReplyImages property value. Pictures a reply can carry; absent when the network takes text only
     * @return float|null
    */
    public function getMaxReplyImages(): ?float {
        return $this->maxReplyImages;
    }

    /**
     * Gets the network property value. The network's name
     * @return string|null
    */
    public function getNetwork(): ?string {
        return $this->network;
    }

    /**
     * Gets the postExternalId property value. The post's id on the network
     * @return string|null
    */
    public function getPostExternalId(): ?string {
        return $this->postExternalId;
    }

    /**
     * Gets the postPermalink property value. The post's public address
     * @return string|null
    */
    public function getPostPermalink(): ?string {
        return $this->postPermalink;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accountLabel', $this->getAccountLabel());
        $writer->writeStringValue('connectionId', $this->getConnectionId());
        $writer->writeFloatValue('maxReplyChars', $this->getMaxReplyChars());
        $writer->writeFloatValue('maxReplyImages', $this->getMaxReplyImages());
        $writer->writeStringValue('network', $this->getNetwork());
        $writer->writeStringValue('postExternalId', $this->getPostExternalId());
        $writer->writeStringValue('postPermalink', $this->getPostPermalink());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountLabel property value. The account that published the post
     * @param string|null $value Value to set for the accountLabel property.
    */
    public function setAccountLabel(?string $value): void {
        $this->accountLabel = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the connectionId property value. The connection that published the post
     * @param string|null $value Value to set for the connectionId property.
    */
    public function setConnectionId(?string $value): void {
        $this->connectionId = $value;
    }

    /**
     * Sets the maxReplyChars property value. The longest reply the network accepts
     * @param float|null $value Value to set for the maxReplyChars property.
    */
    public function setMaxReplyChars(?float $value): void {
        $this->maxReplyChars = $value;
    }

    /**
     * Sets the maxReplyImages property value. Pictures a reply can carry; absent when the network takes text only
     * @param float|null $value Value to set for the maxReplyImages property.
    */
    public function setMaxReplyImages(?float $value): void {
        $this->maxReplyImages = $value;
    }

    /**
     * Sets the network property value. The network's name
     * @param string|null $value Value to set for the network property.
    */
    public function setNetwork(?string $value): void {
        $this->network = $value;
    }

    /**
     * Sets the postExternalId property value. The post's id on the network
     * @param string|null $value Value to set for the postExternalId property.
    */
    public function setPostExternalId(?string $value): void {
        $this->postExternalId = $value;
    }

    /**
     * Sets the postPermalink property value. The post's public address
     * @param string|null $value Value to set for the postPermalink property.
    */
    public function setPostPermalink(?string $value): void {
        $this->postPermalink = $value;
    }

}
