<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationSatisfaction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ConversationSatisfaction_aiDrivers>|null $aiDrivers The aiDrivers property
    */
    private ?array $aiDrivers = null;
    
    /**
     * @var string|null $aiModel provider:model that answered
    */
    private ?string $aiModel = null;
    
    /**
     * @var string|null $aiReason The aiReason property
    */
    private ?string $aiReason = null;
    
    /**
     * @var float|null $aiScore AI estimate of the customer experience, 1 to 5. Null when the conversation was too short to score.
    */
    private ?float $aiScore = null;
    
    /**
     * @var DateTime|null $aiScoredAt The aiScoredAt property
    */
    private ?DateTime $aiScoredAt = null;
    
    /**
     * @var ConversationSatisfaction_aiSkipReason|null $aiSkipReason The aiSkipReason property
    */
    private ?ConversationSatisfaction_aiSkipReason $aiSkipReason = null;
    
    /**
     * @var string|null $comment The comment property
    */
    private ?string $comment = null;
    
    /**
     * @var DateTime|null $ratedAt The ratedAt property
    */
    private ?DateTime $ratedAt = null;
    
    /**
     * @var float|null $rating The customer's own rating, 1 (bad) to 5 (great).
    */
    private ?float $rating = null;
    
    /**
     * @var ConversationSatisfaction_ratingSource|null $ratingSource The ratingSource property
    */
    private ?ConversationSatisfaction_ratingSource $ratingSource = null;
    
    /**
     * Instantiates a new ConversationSatisfaction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationSatisfaction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationSatisfaction {
        return new ConversationSatisfaction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiDrivers property value. The aiDrivers property
     * @return array<ConversationSatisfaction_aiDrivers>|null
    */
    public function getAiDrivers(): ?array {
        return $this->aiDrivers;
    }

    /**
     * Gets the aiModel property value. provider:model that answered
     * @return string|null
    */
    public function getAiModel(): ?string {
        return $this->aiModel;
    }

    /**
     * Gets the aiReason property value. The aiReason property
     * @return string|null
    */
    public function getAiReason(): ?string {
        return $this->aiReason;
    }

    /**
     * Gets the aiScore property value. AI estimate of the customer experience, 1 to 5. Null when the conversation was too short to score.
     * @return float|null
    */
    public function getAiScore(): ?float {
        return $this->aiScore;
    }

    /**
     * Gets the aiScoredAt property value. The aiScoredAt property
     * @return DateTime|null
    */
    public function getAiScoredAt(): ?DateTime {
        return $this->aiScoredAt;
    }

    /**
     * Gets the aiSkipReason property value. The aiSkipReason property
     * @return ConversationSatisfaction_aiSkipReason|null
    */
    public function getAiSkipReason(): ?ConversationSatisfaction_aiSkipReason {
        return $this->aiSkipReason;
    }

    /**
     * Gets the comment property value. The comment property
     * @return string|null
    */
    public function getComment(): ?string {
        return $this->comment;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiDrivers' => fn(ParseNode $n) => $o->setAiDrivers($n->getCollectionOfEnumValues(ConversationSatisfaction_aiDrivers::class)),
            'aiModel' => fn(ParseNode $n) => $o->setAiModel($n->getStringValue()),
            'aiReason' => fn(ParseNode $n) => $o->setAiReason($n->getStringValue()),
            'aiScore' => fn(ParseNode $n) => $o->setAiScore($n->getFloatValue()),
            'aiScoredAt' => fn(ParseNode $n) => $o->setAiScoredAt($n->getDateTimeValue()),
            'aiSkipReason' => fn(ParseNode $n) => $o->setAiSkipReason($n->getEnumValue(ConversationSatisfaction_aiSkipReason::class)),
            'comment' => fn(ParseNode $n) => $o->setComment($n->getStringValue()),
            'ratedAt' => fn(ParseNode $n) => $o->setRatedAt($n->getDateTimeValue()),
            'rating' => fn(ParseNode $n) => $o->setRating($n->getFloatValue()),
            'ratingSource' => fn(ParseNode $n) => $o->setRatingSource($n->getEnumValue(ConversationSatisfaction_ratingSource::class)),
        ];
    }

    /**
     * Gets the ratedAt property value. The ratedAt property
     * @return DateTime|null
    */
    public function getRatedAt(): ?DateTime {
        return $this->ratedAt;
    }

    /**
     * Gets the rating property value. The customer's own rating, 1 (bad) to 5 (great).
     * @return float|null
    */
    public function getRating(): ?float {
        return $this->rating;
    }

    /**
     * Gets the ratingSource property value. The ratingSource property
     * @return ConversationSatisfaction_ratingSource|null
    */
    public function getRatingSource(): ?ConversationSatisfaction_ratingSource {
        return $this->ratingSource;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('aiDrivers', $this->getAiDrivers());
        $writer->writeStringValue('aiModel', $this->getAiModel());
        $writer->writeStringValue('aiReason', $this->getAiReason());
        $writer->writeFloatValue('aiScore', $this->getAiScore());
        $writer->writeDateTimeValue('aiScoredAt', $this->getAiScoredAt());
        $writer->writeEnumValue('aiSkipReason', $this->getAiSkipReason());
        $writer->writeStringValue('comment', $this->getComment());
        $writer->writeDateTimeValue('ratedAt', $this->getRatedAt());
        $writer->writeFloatValue('rating', $this->getRating());
        $writer->writeEnumValue('ratingSource', $this->getRatingSource());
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
     * Sets the aiDrivers property value. The aiDrivers property
     * @param array<ConversationSatisfaction_aiDrivers>|null $value Value to set for the aiDrivers property.
    */
    public function setAiDrivers(?array $value): void {
        $this->aiDrivers = $value;
    }

    /**
     * Sets the aiModel property value. provider:model that answered
     * @param string|null $value Value to set for the aiModel property.
    */
    public function setAiModel(?string $value): void {
        $this->aiModel = $value;
    }

    /**
     * Sets the aiReason property value. The aiReason property
     * @param string|null $value Value to set for the aiReason property.
    */
    public function setAiReason(?string $value): void {
        $this->aiReason = $value;
    }

    /**
     * Sets the aiScore property value. AI estimate of the customer experience, 1 to 5. Null when the conversation was too short to score.
     * @param float|null $value Value to set for the aiScore property.
    */
    public function setAiScore(?float $value): void {
        $this->aiScore = $value;
    }

    /**
     * Sets the aiScoredAt property value. The aiScoredAt property
     * @param DateTime|null $value Value to set for the aiScoredAt property.
    */
    public function setAiScoredAt(?DateTime $value): void {
        $this->aiScoredAt = $value;
    }

    /**
     * Sets the aiSkipReason property value. The aiSkipReason property
     * @param ConversationSatisfaction_aiSkipReason|null $value Value to set for the aiSkipReason property.
    */
    public function setAiSkipReason(?ConversationSatisfaction_aiSkipReason $value): void {
        $this->aiSkipReason = $value;
    }

    /**
     * Sets the comment property value. The comment property
     * @param string|null $value Value to set for the comment property.
    */
    public function setComment(?string $value): void {
        $this->comment = $value;
    }

    /**
     * Sets the ratedAt property value. The ratedAt property
     * @param DateTime|null $value Value to set for the ratedAt property.
    */
    public function setRatedAt(?DateTime $value): void {
        $this->ratedAt = $value;
    }

    /**
     * Sets the rating property value. The customer's own rating, 1 (bad) to 5 (great).
     * @param float|null $value Value to set for the rating property.
    */
    public function setRating(?float $value): void {
        $this->rating = $value;
    }

    /**
     * Sets the ratingSource property value. The ratingSource property
     * @param ConversationSatisfaction_ratingSource|null $value Value to set for the ratingSource property.
    */
    public function setRatingSource(?ConversationSatisfaction_ratingSource $value): void {
        $this->ratingSource = $value;
    }

}
