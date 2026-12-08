<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AutomationAiPillConfig implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $brandVoice The brandVoice property
    */
    private ?string $brandVoice = null;
    
    /**
     * @var float|null $cacheTtlMinutes The cacheTtlMinutes property
    */
    private ?float $cacheTtlMinutes = null;
    
    /**
     * @var bool|null $groundInKnowledgeBase The groundInKnowledgeBase property
    */
    private ?bool $groundInKnowledgeBase = null;
    
    /**
     * @var float|null $max The max property
    */
    private ?float $max = null;
    
    /**
     * @var float|null $maxLabelChars The maxLabelChars property
    */
    private ?float $maxLabelChars = null;
    
    /**
     * @var float|null $maxPromptChars The maxPromptChars property
    */
    private ?float $maxPromptChars = null;
    
    /**
     * @var array<string>|null $topicAllowList The topicAllowList property
    */
    private ?array $topicAllowList = null;
    
    /**
     * @var array<string>|null $topicDenyList The topicDenyList property
    */
    private ?array $topicDenyList = null;
    
    /**
     * @var bool|null $usePageJourney The usePageJourney property
    */
    private ?bool $usePageJourney = null;
    
    /**
     * Instantiates a new AutomationAiPillConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationAiPillConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationAiPillConfig {
        return new AutomationAiPillConfig();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the brandVoice property value. The brandVoice property
     * @return string|null
    */
    public function getBrandVoice(): ?string {
        return $this->brandVoice;
    }

    /**
     * Gets the cacheTtlMinutes property value. The cacheTtlMinutes property
     * @return float|null
    */
    public function getCacheTtlMinutes(): ?float {
        return $this->cacheTtlMinutes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'brandVoice' => fn(ParseNode $n) => $o->setBrandVoice($n->getStringValue()),
            'cacheTtlMinutes' => fn(ParseNode $n) => $o->setCacheTtlMinutes($n->getFloatValue()),
            'groundInKnowledgeBase' => fn(ParseNode $n) => $o->setGroundInKnowledgeBase($n->getBooleanValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'maxLabelChars' => fn(ParseNode $n) => $o->setMaxLabelChars($n->getFloatValue()),
            'maxPromptChars' => fn(ParseNode $n) => $o->setMaxPromptChars($n->getFloatValue()),
            'topicAllowList' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTopicAllowList($val);
            },
            'topicDenyList' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTopicDenyList($val);
            },
            'usePageJourney' => fn(ParseNode $n) => $o->setUsePageJourney($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the groundInKnowledgeBase property value. The groundInKnowledgeBase property
     * @return bool|null
    */
    public function getGroundInKnowledgeBase(): ?bool {
        return $this->groundInKnowledgeBase;
    }

    /**
     * Gets the max property value. The max property
     * @return float|null
    */
    public function getMax(): ?float {
        return $this->max;
    }

    /**
     * Gets the maxLabelChars property value. The maxLabelChars property
     * @return float|null
    */
    public function getMaxLabelChars(): ?float {
        return $this->maxLabelChars;
    }

    /**
     * Gets the maxPromptChars property value. The maxPromptChars property
     * @return float|null
    */
    public function getMaxPromptChars(): ?float {
        return $this->maxPromptChars;
    }

    /**
     * Gets the topicAllowList property value. The topicAllowList property
     * @return array<string>|null
    */
    public function getTopicAllowList(): ?array {
        return $this->topicAllowList;
    }

    /**
     * Gets the topicDenyList property value. The topicDenyList property
     * @return array<string>|null
    */
    public function getTopicDenyList(): ?array {
        return $this->topicDenyList;
    }

    /**
     * Gets the usePageJourney property value. The usePageJourney property
     * @return bool|null
    */
    public function getUsePageJourney(): ?bool {
        return $this->usePageJourney;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('brandVoice', $this->getBrandVoice());
        $writer->writeFloatValue('cacheTtlMinutes', $this->getCacheTtlMinutes());
        $writer->writeBooleanValue('groundInKnowledgeBase', $this->getGroundInKnowledgeBase());
        $writer->writeFloatValue('max', $this->getMax());
        $writer->writeFloatValue('maxLabelChars', $this->getMaxLabelChars());
        $writer->writeFloatValue('maxPromptChars', $this->getMaxPromptChars());
        $writer->writeCollectionOfPrimitiveValues('topicAllowList', $this->getTopicAllowList());
        $writer->writeCollectionOfPrimitiveValues('topicDenyList', $this->getTopicDenyList());
        $writer->writeBooleanValue('usePageJourney', $this->getUsePageJourney());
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
     * Sets the brandVoice property value. The brandVoice property
     * @param string|null $value Value to set for the brandVoice property.
    */
    public function setBrandVoice(?string $value): void {
        $this->brandVoice = $value;
    }

    /**
     * Sets the cacheTtlMinutes property value. The cacheTtlMinutes property
     * @param float|null $value Value to set for the cacheTtlMinutes property.
    */
    public function setCacheTtlMinutes(?float $value): void {
        $this->cacheTtlMinutes = $value;
    }

    /**
     * Sets the groundInKnowledgeBase property value. The groundInKnowledgeBase property
     * @param bool|null $value Value to set for the groundInKnowledgeBase property.
    */
    public function setGroundInKnowledgeBase(?bool $value): void {
        $this->groundInKnowledgeBase = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param float|null $value Value to set for the max property.
    */
    public function setMax(?float $value): void {
        $this->max = $value;
    }

    /**
     * Sets the maxLabelChars property value. The maxLabelChars property
     * @param float|null $value Value to set for the maxLabelChars property.
    */
    public function setMaxLabelChars(?float $value): void {
        $this->maxLabelChars = $value;
    }

    /**
     * Sets the maxPromptChars property value. The maxPromptChars property
     * @param float|null $value Value to set for the maxPromptChars property.
    */
    public function setMaxPromptChars(?float $value): void {
        $this->maxPromptChars = $value;
    }

    /**
     * Sets the topicAllowList property value. The topicAllowList property
     * @param array<string>|null $value Value to set for the topicAllowList property.
    */
    public function setTopicAllowList(?array $value): void {
        $this->topicAllowList = $value;
    }

    /**
     * Sets the topicDenyList property value. The topicDenyList property
     * @param array<string>|null $value Value to set for the topicDenyList property.
    */
    public function setTopicDenyList(?array $value): void {
        $this->topicDenyList = $value;
    }

    /**
     * Sets the usePageJourney property value. The usePageJourney property
     * @param bool|null $value Value to set for the usePageJourney property.
    */
    public function setUsePageJourney(?bool $value): void {
        $this->usePageJourney = $value;
    }

}
