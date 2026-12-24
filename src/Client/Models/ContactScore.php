<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactScore implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $activity What the person did, fading with time
    */
    private ?float $activity = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $askedUntil Set while the contact is hot because they asked to be contacted; the 48 hours end then
    */
    private ?DateTime $askedUntil = null;
    
    /**
     * @var LeadScoreBand|null $band hot from 60, or for 48 hours after the person asked to be contacted; warm from 30; cold below
    */
    private ?LeadScoreBand $band = null;
    
    /**
     * @var float|null $fit How well the person matches what the business sells
    */
    private ?float $fit = null;
    
    /**
     * @var DateTime|null $purchasedAt When the person last bought. Set only while they ask for nothing else, so they are a customer and not a lead: show this instead of the score.
    */
    private ?DateTime $purchasedAt = null;
    
    /**
     * @var array<ContactScoreReason>|null $reasons What the score is made of, largest first
    */
    private ?array $reasons = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var float|null $value The value property
    */
    private ?float $value = null;
    
    /**
     * Instantiates a new ContactScore and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactScore
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactScore {
        return new ContactScore();
    }

    /**
     * Gets the activity property value. What the person did, fading with time
     * @return float|null
    */
    public function getActivity(): ?float {
        return $this->activity;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the askedUntil property value. Set while the contact is hot because they asked to be contacted; the 48 hours end then
     * @return DateTime|null
    */
    public function getAskedUntil(): ?DateTime {
        return $this->askedUntil;
    }

    /**
     * Gets the band property value. hot from 60, or for 48 hours after the person asked to be contacted; warm from 30; cold below
     * @return LeadScoreBand|null
    */
    public function getBand(): ?LeadScoreBand {
        return $this->band;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activity' => fn(ParseNode $n) => $o->setActivity($n->getFloatValue()),
            'askedUntil' => fn(ParseNode $n) => $o->setAskedUntil($n->getDateTimeValue()),
            'band' => fn(ParseNode $n) => $o->setBand($n->getEnumValue(LeadScoreBand::class)),
            'fit' => fn(ParseNode $n) => $o->setFit($n->getFloatValue()),
            'purchasedAt' => fn(ParseNode $n) => $o->setPurchasedAt($n->getDateTimeValue()),
            'reasons' => fn(ParseNode $n) => $o->setReasons($n->getCollectionOfObjectValues([ContactScoreReason::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fit property value. How well the person matches what the business sells
     * @return float|null
    */
    public function getFit(): ?float {
        return $this->fit;
    }

    /**
     * Gets the purchasedAt property value. When the person last bought. Set only while they ask for nothing else, so they are a customer and not a lead: show this instead of the score.
     * @return DateTime|null
    */
    public function getPurchasedAt(): ?DateTime {
        return $this->purchasedAt;
    }

    /**
     * Gets the reasons property value. What the score is made of, largest first
     * @return array<ContactScoreReason>|null
    */
    public function getReasons(): ?array {
        return $this->reasons;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the value property value. The value property
     * @return float|null
    */
    public function getValue(): ?float {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('activity', $this->getActivity());
        $writer->writeDateTimeValue('askedUntil', $this->getAskedUntil());
        $writer->writeEnumValue('band', $this->getBand());
        $writer->writeFloatValue('fit', $this->getFit());
        $writer->writeDateTimeValue('purchasedAt', $this->getPurchasedAt());
        $writer->writeCollectionOfObjectValues('reasons', $this->getReasons());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeFloatValue('value', $this->getValue());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activity property value. What the person did, fading with time
     * @param float|null $value Value to set for the activity property.
    */
    public function setActivity(?float $value): void {
        $this->activity = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the askedUntil property value. Set while the contact is hot because they asked to be contacted; the 48 hours end then
     * @param DateTime|null $value Value to set for the askedUntil property.
    */
    public function setAskedUntil(?DateTime $value): void {
        $this->askedUntil = $value;
    }

    /**
     * Sets the band property value. hot from 60, or for 48 hours after the person asked to be contacted; warm from 30; cold below
     * @param LeadScoreBand|null $value Value to set for the band property.
    */
    public function setBand(?LeadScoreBand $value): void {
        $this->band = $value;
    }

    /**
     * Sets the fit property value. How well the person matches what the business sells
     * @param float|null $value Value to set for the fit property.
    */
    public function setFit(?float $value): void {
        $this->fit = $value;
    }

    /**
     * Sets the purchasedAt property value. When the person last bought. Set only while they ask for nothing else, so they are a customer and not a lead: show this instead of the score.
     * @param DateTime|null $value Value to set for the purchasedAt property.
    */
    public function setPurchasedAt(?DateTime $value): void {
        $this->purchasedAt = $value;
    }

    /**
     * Sets the reasons property value. What the score is made of, largest first
     * @param array<ContactScoreReason>|null $value Value to set for the reasons property.
    */
    public function setReasons(?array $value): void {
        $this->reasons = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param float|null $value Value to set for the value property.
    */
    public function setValue(?float $value): void {
        $this->value = $value;
    }

}
