<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationTeammateQuestion implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $answer The answer property
    */
    private ?string $answer = null;
    
    /**
     * @var DateTime|null $answeredAt The answeredAt property
    */
    private ?DateTime $answeredAt = null;
    
    /**
     * @var string|null $answeredByName Name of the teammate who answered
    */
    private ?string $answeredByName = null;
    
    /**
     * @var DateTime|null $askedAt The askedAt property
    */
    private ?DateTime $askedAt = null;
    
    /**
     * @var ConversationTeammateQuestion_decision|null $decision The decision property
    */
    private ?ConversationTeammateQuestion_decision $decision = null;
    
    /**
     * @var DateTime|null $deliveredAt When the agent told the customer the outcome
    */
    private ?DateTime $deliveredAt = null;
    
    /**
     * @var DateTime|null $expiresAt When the agent stops waiting
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id Question id
    */
    private ?string $id = null;
    
    /**
     * @var ConversationTeammateQuestion_kind|null $kind `answer` needs a fact; `approval` needs a yes or a no
    */
    private ?ConversationTeammateQuestion_kind $kind = null;
    
    /**
     * @var string|null $question The question property
    */
    private ?string $question = null;
    
    /**
     * @var ConversationTeammateQuestion_status|null $status The status property
    */
    private ?ConversationTeammateQuestion_status $status = null;
    
    /**
     * Instantiates a new ConversationTeammateQuestion and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationTeammateQuestion
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationTeammateQuestion {
        return new ConversationTeammateQuestion();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the answer property value. The answer property
     * @return string|null
    */
    public function getAnswer(): ?string {
        return $this->answer;
    }

    /**
     * Gets the answeredAt property value. The answeredAt property
     * @return DateTime|null
    */
    public function getAnsweredAt(): ?DateTime {
        return $this->answeredAt;
    }

    /**
     * Gets the answeredByName property value. Name of the teammate who answered
     * @return string|null
    */
    public function getAnsweredByName(): ?string {
        return $this->answeredByName;
    }

    /**
     * Gets the askedAt property value. The askedAt property
     * @return DateTime|null
    */
    public function getAskedAt(): ?DateTime {
        return $this->askedAt;
    }

    /**
     * Gets the decision property value. The decision property
     * @return ConversationTeammateQuestion_decision|null
    */
    public function getDecision(): ?ConversationTeammateQuestion_decision {
        return $this->decision;
    }

    /**
     * Gets the deliveredAt property value. When the agent told the customer the outcome
     * @return DateTime|null
    */
    public function getDeliveredAt(): ?DateTime {
        return $this->deliveredAt;
    }

    /**
     * Gets the expiresAt property value. When the agent stops waiting
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'answer' => fn(ParseNode $n) => $o->setAnswer($n->getStringValue()),
            'answeredAt' => fn(ParseNode $n) => $o->setAnsweredAt($n->getDateTimeValue()),
            'answeredByName' => fn(ParseNode $n) => $o->setAnsweredByName($n->getStringValue()),
            'askedAt' => fn(ParseNode $n) => $o->setAskedAt($n->getDateTimeValue()),
            'decision' => fn(ParseNode $n) => $o->setDecision($n->getEnumValue(ConversationTeammateQuestion_decision::class)),
            'deliveredAt' => fn(ParseNode $n) => $o->setDeliveredAt($n->getDateTimeValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ConversationTeammateQuestion_kind::class)),
            'question' => fn(ParseNode $n) => $o->setQuestion($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationTeammateQuestion_status::class)),
        ];
    }

    /**
     * Gets the id property value. Question id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. `answer` needs a fact; `approval` needs a yes or a no
     * @return ConversationTeammateQuestion_kind|null
    */
    public function getKind(): ?ConversationTeammateQuestion_kind {
        return $this->kind;
    }

    /**
     * Gets the question property value. The question property
     * @return string|null
    */
    public function getQuestion(): ?string {
        return $this->question;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationTeammateQuestion_status|null
    */
    public function getStatus(): ?ConversationTeammateQuestion_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('answer', $this->getAnswer());
        $writer->writeDateTimeValue('answeredAt', $this->getAnsweredAt());
        $writer->writeStringValue('answeredByName', $this->getAnsweredByName());
        $writer->writeDateTimeValue('askedAt', $this->getAskedAt());
        $writer->writeEnumValue('decision', $this->getDecision());
        $writer->writeDateTimeValue('deliveredAt', $this->getDeliveredAt());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('question', $this->getQuestion());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the answer property value. The answer property
     * @param string|null $value Value to set for the answer property.
    */
    public function setAnswer(?string $value): void {
        $this->answer = $value;
    }

    /**
     * Sets the answeredAt property value. The answeredAt property
     * @param DateTime|null $value Value to set for the answeredAt property.
    */
    public function setAnsweredAt(?DateTime $value): void {
        $this->answeredAt = $value;
    }

    /**
     * Sets the answeredByName property value. Name of the teammate who answered
     * @param string|null $value Value to set for the answeredByName property.
    */
    public function setAnsweredByName(?string $value): void {
        $this->answeredByName = $value;
    }

    /**
     * Sets the askedAt property value. The askedAt property
     * @param DateTime|null $value Value to set for the askedAt property.
    */
    public function setAskedAt(?DateTime $value): void {
        $this->askedAt = $value;
    }

    /**
     * Sets the decision property value. The decision property
     * @param ConversationTeammateQuestion_decision|null $value Value to set for the decision property.
    */
    public function setDecision(?ConversationTeammateQuestion_decision $value): void {
        $this->decision = $value;
    }

    /**
     * Sets the deliveredAt property value. When the agent told the customer the outcome
     * @param DateTime|null $value Value to set for the deliveredAt property.
    */
    public function setDeliveredAt(?DateTime $value): void {
        $this->deliveredAt = $value;
    }

    /**
     * Sets the expiresAt property value. When the agent stops waiting
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the id property value. Question id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. `answer` needs a fact; `approval` needs a yes or a no
     * @param ConversationTeammateQuestion_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ConversationTeammateQuestion_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the question property value. The question property
     * @param string|null $value Value to set for the question property.
    */
    public function setQuestion(?string $value): void {
        $this->question = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationTeammateQuestion_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationTeammateQuestion_status $value): void {
        $this->status = $value;
    }

}
