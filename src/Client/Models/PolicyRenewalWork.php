<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyRenewalWork implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $followUpAt When to work this renewal next. Before it the policy is snoozed; at or after it the follow-up is due.
    */
    private ?DateTime $followUpAt = null;
    
    /**
     * @var string|null $followUpNote The followUpNote property
    */
    private ?string $followUpNote = null;
    
    /**
     * @var ObjectId|null $ownerUserId Member who owns this renewal
    */
    private ?ObjectId $ownerUserId = null;
    
    /**
     * @var PolicyRenewalWork_stage|null $stage The stage property
    */
    private ?PolicyRenewalWork_stage $stage = null;
    
    /**
     * @var DateTime|null $updatedAt When renewal work last changed
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var ObjectId|null $updatedByUserId Who last changed renewal work. Absent when the system changed it (auto-renew).
    */
    private ?ObjectId $updatedByUserId = null;
    
    /**
     * Instantiates a new PolicyRenewalWork and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStage(new PolicyRenewalWork_stage('not_started'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyRenewalWork
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyRenewalWork {
        return new PolicyRenewalWork();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'followUpAt' => fn(ParseNode $n) => $o->setFollowUpAt($n->getDateTimeValue()),
            'followUpNote' => fn(ParseNode $n) => $o->setFollowUpNote($n->getStringValue()),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'stage' => fn(ParseNode $n) => $o->setStage($n->getEnumValue(PolicyRenewalWork_stage::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedByUserId' => fn(ParseNode $n) => $o->setUpdatedByUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the followUpAt property value. When to work this renewal next. Before it the policy is snoozed; at or after it the follow-up is due.
     * @return DateTime|null
    */
    public function getFollowUpAt(): ?DateTime {
        return $this->followUpAt;
    }

    /**
     * Gets the followUpNote property value. The followUpNote property
     * @return string|null
    */
    public function getFollowUpNote(): ?string {
        return $this->followUpNote;
    }

    /**
     * Gets the ownerUserId property value. Member who owns this renewal
     * @return ObjectId|null
    */
    public function getOwnerUserId(): ?ObjectId {
        return $this->ownerUserId;
    }

    /**
     * Gets the stage property value. The stage property
     * @return PolicyRenewalWork_stage|null
    */
    public function getStage(): ?PolicyRenewalWork_stage {
        return $this->stage;
    }

    /**
     * Gets the updatedAt property value. When renewal work last changed
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedByUserId property value. Who last changed renewal work. Absent when the system changed it (auto-renew).
     * @return ObjectId|null
    */
    public function getUpdatedByUserId(): ?ObjectId {
        return $this->updatedByUserId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('followUpAt', $this->getFollowUpAt());
        $writer->writeStringValue('followUpNote', $this->getFollowUpNote());
        $writer->writeObjectValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeEnumValue('stage', $this->getStage());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('updatedByUserId', $this->getUpdatedByUserId());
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
     * Sets the followUpAt property value. When to work this renewal next. Before it the policy is snoozed; at or after it the follow-up is due.
     * @param DateTime|null $value Value to set for the followUpAt property.
    */
    public function setFollowUpAt(?DateTime $value): void {
        $this->followUpAt = $value;
    }

    /**
     * Sets the followUpNote property value. The followUpNote property
     * @param string|null $value Value to set for the followUpNote property.
    */
    public function setFollowUpNote(?string $value): void {
        $this->followUpNote = $value;
    }

    /**
     * Sets the ownerUserId property value. Member who owns this renewal
     * @param ObjectId|null $value Value to set for the ownerUserId property.
    */
    public function setOwnerUserId(?ObjectId $value): void {
        $this->ownerUserId = $value;
    }

    /**
     * Sets the stage property value. The stage property
     * @param PolicyRenewalWork_stage|null $value Value to set for the stage property.
    */
    public function setStage(?PolicyRenewalWork_stage $value): void {
        $this->stage = $value;
    }

    /**
     * Sets the updatedAt property value. When renewal work last changed
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedByUserId property value. Who last changed renewal work. Absent when the system changed it (auto-renew).
     * @param ObjectId|null $value Value to set for the updatedByUserId property.
    */
    public function setUpdatedByUserId(?ObjectId $value): void {
        $this->updatedByUserId = $value;
    }

}
