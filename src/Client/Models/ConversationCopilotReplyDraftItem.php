<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCopilotReplyDraftItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var DateTime|null $generatedAt The generatedAt property
    */
    private ?DateTime $generatedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $intent Optional intent label (e.g., acknowledge, request-info)
    */
    private ?string $intent = null;
    
    /**
     * @var ConversationCopilotReplyDraftItem_riskLevel|null $riskLevel The riskLevel property
    */
    private ?ConversationCopilotReplyDraftItem_riskLevel $riskLevel = null;
    
    /**
     * Instantiates a new ConversationCopilotReplyDraftItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCopilotReplyDraftItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCopilotReplyDraftItem {
        return new ConversationCopilotReplyDraftItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'generatedAt' => fn(ParseNode $n) => $o->setGeneratedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'intent' => fn(ParseNode $n) => $o->setIntent($n->getStringValue()),
            'riskLevel' => fn(ParseNode $n) => $o->setRiskLevel($n->getEnumValue(ConversationCopilotReplyDraftItem_riskLevel::class)),
        ];
    }

    /**
     * Gets the generatedAt property value. The generatedAt property
     * @return DateTime|null
    */
    public function getGeneratedAt(): ?DateTime {
        return $this->generatedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the intent property value. Optional intent label (e.g., acknowledge, request-info)
     * @return string|null
    */
    public function getIntent(): ?string {
        return $this->intent;
    }

    /**
     * Gets the riskLevel property value. The riskLevel property
     * @return ConversationCopilotReplyDraftItem_riskLevel|null
    */
    public function getRiskLevel(): ?ConversationCopilotReplyDraftItem_riskLevel {
        return $this->riskLevel;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeDateTimeValue('generatedAt', $this->getGeneratedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('intent', $this->getIntent());
        $writer->writeEnumValue('riskLevel', $this->getRiskLevel());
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
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the generatedAt property value. The generatedAt property
     * @param DateTime|null $value Value to set for the generatedAt property.
    */
    public function setGeneratedAt(?DateTime $value): void {
        $this->generatedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the intent property value. Optional intent label (e.g., acknowledge, request-info)
     * @param string|null $value Value to set for the intent property.
    */
    public function setIntent(?string $value): void {
        $this->intent = $value;
    }

    /**
     * Sets the riskLevel property value. The riskLevel property
     * @param ConversationCopilotReplyDraftItem_riskLevel|null $value Value to set for the riskLevel property.
    */
    public function setRiskLevel(?ConversationCopilotReplyDraftItem_riskLevel $value): void {
        $this->riskLevel = $value;
    }

}
