<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationCopilotSummary implements AdditionalDataHolder, Parsable 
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
     * @var ConversationCopilotError|null $error The error property
    */
    private ?ConversationCopilotError $error = null;
    
    /**
     * @var DateTime|null $generatedAt The generatedAt property
    */
    private ?DateTime $generatedAt = null;
    
    /**
     * @var string|null $generatedByVersion The generatedByVersion property
    */
    private ?string $generatedByVersion = null;
    
    /**
     * @var float|null $messageCount The messageCount property
    */
    private ?float $messageCount = null;
    
    /**
     * @var string|null $refreshedByUserId User who triggered the most recent manual refresh
    */
    private ?string $refreshedByUserId = null;
    
    /**
     * @var ConversationCopilotSummary_sentiment|null $sentiment The sentiment property
    */
    private ?ConversationCopilotSummary_sentiment $sentiment = null;
    
    /**
     * @var string|null $sessionId AssistantSession that produced the summary
    */
    private ?string $sessionId = null;
    
    /**
     * @var float|null $spanHours The spanHours property
    */
    private ?float $spanHours = null;
    
    /**
     * @var ConversationCopilotSummary_status|null $status The status property
    */
    private ?ConversationCopilotSummary_status $status = null;
    
    /**
     * @var string|null $traceId DecisionTrace for the producing turn
    */
    private ?string $traceId = null;
    
    /**
     * Instantiates a new ConversationCopilotSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationCopilotSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationCopilotSummary {
        return new ConversationCopilotSummary();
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
     * Gets the error property value. The error property
     * @return ConversationCopilotError|null
    */
    public function getError(): ?ConversationCopilotError {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getObjectValue([ConversationCopilotError::class, 'createFromDiscriminatorValue'])),
            'generatedAt' => fn(ParseNode $n) => $o->setGeneratedAt($n->getDateTimeValue()),
            'generatedByVersion' => fn(ParseNode $n) => $o->setGeneratedByVersion($n->getStringValue()),
            'messageCount' => fn(ParseNode $n) => $o->setMessageCount($n->getFloatValue()),
            'refreshedByUserId' => fn(ParseNode $n) => $o->setRefreshedByUserId($n->getStringValue()),
            'sentiment' => fn(ParseNode $n) => $o->setSentiment($n->getEnumValue(ConversationCopilotSummary_sentiment::class)),
            'sessionId' => fn(ParseNode $n) => $o->setSessionId($n->getStringValue()),
            'spanHours' => fn(ParseNode $n) => $o->setSpanHours($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationCopilotSummary_status::class)),
            'traceId' => fn(ParseNode $n) => $o->setTraceId($n->getStringValue()),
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
     * Gets the generatedByVersion property value. The generatedByVersion property
     * @return string|null
    */
    public function getGeneratedByVersion(): ?string {
        return $this->generatedByVersion;
    }

    /**
     * Gets the messageCount property value. The messageCount property
     * @return float|null
    */
    public function getMessageCount(): ?float {
        return $this->messageCount;
    }

    /**
     * Gets the refreshedByUserId property value. User who triggered the most recent manual refresh
     * @return string|null
    */
    public function getRefreshedByUserId(): ?string {
        return $this->refreshedByUserId;
    }

    /**
     * Gets the sentiment property value. The sentiment property
     * @return ConversationCopilotSummary_sentiment|null
    */
    public function getSentiment(): ?ConversationCopilotSummary_sentiment {
        return $this->sentiment;
    }

    /**
     * Gets the sessionId property value. AssistantSession that produced the summary
     * @return string|null
    */
    public function getSessionId(): ?string {
        return $this->sessionId;
    }

    /**
     * Gets the spanHours property value. The spanHours property
     * @return float|null
    */
    public function getSpanHours(): ?float {
        return $this->spanHours;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationCopilotSummary_status|null
    */
    public function getStatus(): ?ConversationCopilotSummary_status {
        return $this->status;
    }

    /**
     * Gets the traceId property value. DecisionTrace for the producing turn
     * @return string|null
    */
    public function getTraceId(): ?string {
        return $this->traceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeObjectValue('error', $this->getError());
        $writer->writeDateTimeValue('generatedAt', $this->getGeneratedAt());
        $writer->writeStringValue('generatedByVersion', $this->getGeneratedByVersion());
        $writer->writeFloatValue('messageCount', $this->getMessageCount());
        $writer->writeStringValue('refreshedByUserId', $this->getRefreshedByUserId());
        $writer->writeEnumValue('sentiment', $this->getSentiment());
        $writer->writeStringValue('sessionId', $this->getSessionId());
        $writer->writeFloatValue('spanHours', $this->getSpanHours());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('traceId', $this->getTraceId());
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
     * Sets the error property value. The error property
     * @param ConversationCopilotError|null $value Value to set for the error property.
    */
    public function setError(?ConversationCopilotError $value): void {
        $this->error = $value;
    }

    /**
     * Sets the generatedAt property value. The generatedAt property
     * @param DateTime|null $value Value to set for the generatedAt property.
    */
    public function setGeneratedAt(?DateTime $value): void {
        $this->generatedAt = $value;
    }

    /**
     * Sets the generatedByVersion property value. The generatedByVersion property
     * @param string|null $value Value to set for the generatedByVersion property.
    */
    public function setGeneratedByVersion(?string $value): void {
        $this->generatedByVersion = $value;
    }

    /**
     * Sets the messageCount property value. The messageCount property
     * @param float|null $value Value to set for the messageCount property.
    */
    public function setMessageCount(?float $value): void {
        $this->messageCount = $value;
    }

    /**
     * Sets the refreshedByUserId property value. User who triggered the most recent manual refresh
     * @param string|null $value Value to set for the refreshedByUserId property.
    */
    public function setRefreshedByUserId(?string $value): void {
        $this->refreshedByUserId = $value;
    }

    /**
     * Sets the sentiment property value. The sentiment property
     * @param ConversationCopilotSummary_sentiment|null $value Value to set for the sentiment property.
    */
    public function setSentiment(?ConversationCopilotSummary_sentiment $value): void {
        $this->sentiment = $value;
    }

    /**
     * Sets the sessionId property value. AssistantSession that produced the summary
     * @param string|null $value Value to set for the sessionId property.
    */
    public function setSessionId(?string $value): void {
        $this->sessionId = $value;
    }

    /**
     * Sets the spanHours property value. The spanHours property
     * @param float|null $value Value to set for the spanHours property.
    */
    public function setSpanHours(?float $value): void {
        $this->spanHours = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationCopilotSummary_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationCopilotSummary_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the traceId property value. DecisionTrace for the producing turn
     * @param string|null $value Value to set for the traceId property.
    */
    public function setTraceId(?string $value): void {
        $this->traceId = $value;
    }

}
