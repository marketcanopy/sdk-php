<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationConversationsSatisfaction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $aiScoreEnabled Score every ended conversation 1 to 5 with the utility model, charged to the organization.
    */
    private ?bool $aiScoreEnabled = null;
    
    /**
     * @var float|null $idleHours Hours without a message after which an open conversation counts as ended and is scored.
    */
    private ?float $idleHours = null;
    
    /**
     * @var bool|null $surveyEnabled Ask the visitor to rate a live chat when it is closed while they are looking at it.
    */
    private ?bool $surveyEnabled = null;
    
    /**
     * @var string|null $surveyQuestion The question the rating card asks.
    */
    private ?string $surveyQuestion = null;
    
    /**
     * Instantiates a new OrganizationConversationsSatisfaction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAiScoreEnabled(false);
        $this->setIdleHours(24);
        $this->setSurveyEnabled(false);
        $this->setSurveyQuestion('How would you rate this conversation?');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationConversationsSatisfaction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationConversationsSatisfaction {
        return new OrganizationConversationsSatisfaction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiScoreEnabled property value. Score every ended conversation 1 to 5 with the utility model, charged to the organization.
     * @return bool|null
    */
    public function getAiScoreEnabled(): ?bool {
        return $this->aiScoreEnabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiScoreEnabled' => fn(ParseNode $n) => $o->setAiScoreEnabled($n->getBooleanValue()),
            'idleHours' => fn(ParseNode $n) => $o->setIdleHours($n->getFloatValue()),
            'surveyEnabled' => fn(ParseNode $n) => $o->setSurveyEnabled($n->getBooleanValue()),
            'surveyQuestion' => fn(ParseNode $n) => $o->setSurveyQuestion($n->getStringValue()),
        ];
    }

    /**
     * Gets the idleHours property value. Hours without a message after which an open conversation counts as ended and is scored.
     * @return float|null
    */
    public function getIdleHours(): ?float {
        return $this->idleHours;
    }

    /**
     * Gets the surveyEnabled property value. Ask the visitor to rate a live chat when it is closed while they are looking at it.
     * @return bool|null
    */
    public function getSurveyEnabled(): ?bool {
        return $this->surveyEnabled;
    }

    /**
     * Gets the surveyQuestion property value. The question the rating card asks.
     * @return string|null
    */
    public function getSurveyQuestion(): ?string {
        return $this->surveyQuestion;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('aiScoreEnabled', $this->getAiScoreEnabled());
        $writer->writeFloatValue('idleHours', $this->getIdleHours());
        $writer->writeBooleanValue('surveyEnabled', $this->getSurveyEnabled());
        $writer->writeStringValue('surveyQuestion', $this->getSurveyQuestion());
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
     * Sets the aiScoreEnabled property value. Score every ended conversation 1 to 5 with the utility model, charged to the organization.
     * @param bool|null $value Value to set for the aiScoreEnabled property.
    */
    public function setAiScoreEnabled(?bool $value): void {
        $this->aiScoreEnabled = $value;
    }

    /**
     * Sets the idleHours property value. Hours without a message after which an open conversation counts as ended and is scored.
     * @param float|null $value Value to set for the idleHours property.
    */
    public function setIdleHours(?float $value): void {
        $this->idleHours = $value;
    }

    /**
     * Sets the surveyEnabled property value. Ask the visitor to rate a live chat when it is closed while they are looking at it.
     * @param bool|null $value Value to set for the surveyEnabled property.
    */
    public function setSurveyEnabled(?bool $value): void {
        $this->surveyEnabled = $value;
    }

    /**
     * Sets the surveyQuestion property value. The question the rating card asks.
     * @param string|null $value Value to set for the surveyQuestion property.
    */
    public function setSurveyQuestion(?string $value): void {
        $this->surveyQuestion = $value;
    }

}
