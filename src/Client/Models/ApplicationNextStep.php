<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApplicationNextStep implements AdditionalDataHolder, Parsable 
{
    /**
     * @var ApplicationNextStepAction|null $action call and write are to the person; quote means they still wait for one
    */
    private ?ApplicationNextStepAction $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at When it happened
    */
    private ?DateTime $at = null;
    
    /**
     * @var ApplicationNextStepReason|null $reason The reason property
    */
    private ?ApplicationNextStepReason $reason = null;
    
    /**
     * @var float|null $score The person's lead score, to sort by
    */
    private ?float $score = null;
    
    /**
     * Instantiates a new ApplicationNextStep and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApplicationNextStep
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApplicationNextStep {
        return new ApplicationNextStep();
    }

    /**
     * Gets the action property value. call and write are to the person; quote means they still wait for one
     * @return ApplicationNextStepAction|null
    */
    public function getAction(): ?ApplicationNextStepAction {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. When it happened
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(ApplicationNextStepAction::class)),
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(ApplicationNextStepReason::class)),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return ApplicationNextStepReason|null
    */
    public function getReason(): ?ApplicationNextStepReason {
        return $this->reason;
    }

    /**
     * Gets the score property value. The person's lead score, to sort by
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. call and write are to the person; quote means they still wait for one
     * @param ApplicationNextStepAction|null $value Value to set for the action property.
    */
    public function setAction(?ApplicationNextStepAction $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the at property value. When it happened
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param ApplicationNextStepReason|null $value Value to set for the reason property.
    */
    public function setReason(?ApplicationNextStepReason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the score property value. The person's lead score, to sort by
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

}
