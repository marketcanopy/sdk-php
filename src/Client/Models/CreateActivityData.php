<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateActivityData implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CreateActivityData_direction|null $direction The direction property
    */
    private ?CreateActivityData_direction $direction = null;
    
    /**
     * @var float|null $durationSec The durationSec property
    */
    private ?float $durationSec = null;
    
    /**
     * @var CreateActivityExternalRef|null $externalRef The externalRef property
    */
    private ?CreateActivityExternalRef $externalRef = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $outcome The outcome property
    */
    private ?string $outcome = null;
    
    /**
     * @var string|null $paymentPlanId Related payment plan id
    */
    private ?string $paymentPlanId = null;
    
    /**
     * @var string|null $phoneNumber The phoneNumber property
    */
    private ?string $phoneNumber = null;
    
    /**
     * @var string|null $policyId Related policy id
    */
    private ?string $policyId = null;
    
    /**
     * @var string|null $quoteId Related quote id
    */
    private ?string $quoteId = null;
    
    /**
     * @var string|null $reason Optional free-text reason
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $to The to property
    */
    private ?string $to = null;
    
    /**
     * Instantiates a new CreateActivityData and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateActivityData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateActivityData {
        return new CreateActivityData();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the direction property value. The direction property
     * @return CreateActivityData_direction|null
    */
    public function getDirection(): ?CreateActivityData_direction {
        return $this->direction;
    }

    /**
     * Gets the durationSec property value. The durationSec property
     * @return float|null
    */
    public function getDurationSec(): ?float {
        return $this->durationSec;
    }

    /**
     * Gets the externalRef property value. The externalRef property
     * @return CreateActivityExternalRef|null
    */
    public function getExternalRef(): ?CreateActivityExternalRef {
        return $this->externalRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(CreateActivityData_direction::class)),
            'durationSec' => fn(ParseNode $n) => $o->setDurationSec($n->getFloatValue()),
            'externalRef' => fn(ParseNode $n) => $o->setExternalRef($n->getObjectValue([CreateActivityExternalRef::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getStringValue()),
            'paymentPlanId' => fn(ParseNode $n) => $o->setPaymentPlanId($n->getStringValue()),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'policyId' => fn(ParseNode $n) => $o->setPolicyId($n->getStringValue()),
            'quoteId' => fn(ParseNode $n) => $o->setQuoteId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return string|null
    */
    public function getOutcome(): ?string {
        return $this->outcome;
    }

    /**
     * Gets the paymentPlanId property value. Related payment plan id
     * @return string|null
    */
    public function getPaymentPlanId(): ?string {
        return $this->paymentPlanId;
    }

    /**
     * Gets the phoneNumber property value. The phoneNumber property
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        return $this->phoneNumber;
    }

    /**
     * Gets the policyId property value. Related policy id
     * @return string|null
    */
    public function getPolicyId(): ?string {
        return $this->policyId;
    }

    /**
     * Gets the quoteId property value. Related quote id
     * @return string|null
    */
    public function getQuoteId(): ?string {
        return $this->quoteId;
    }

    /**
     * Gets the reason property value. Optional free-text reason
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the to property value. The to property
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeFloatValue('durationSec', $this->getDurationSec());
        $writer->writeObjectValue('externalRef', $this->getExternalRef());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('outcome', $this->getOutcome());
        $writer->writeStringValue('paymentPlanId', $this->getPaymentPlanId());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('policyId', $this->getPolicyId());
        $writer->writeStringValue('quoteId', $this->getQuoteId());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('to', $this->getTo());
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
     * Sets the direction property value. The direction property
     * @param CreateActivityData_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?CreateActivityData_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the durationSec property value. The durationSec property
     * @param float|null $value Value to set for the durationSec property.
    */
    public function setDurationSec(?float $value): void {
        $this->durationSec = $value;
    }

    /**
     * Sets the externalRef property value. The externalRef property
     * @param CreateActivityExternalRef|null $value Value to set for the externalRef property.
    */
    public function setExternalRef(?CreateActivityExternalRef $value): void {
        $this->externalRef = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param string|null $value Value to set for the outcome property.
    */
    public function setOutcome(?string $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the paymentPlanId property value. Related payment plan id
     * @param string|null $value Value to set for the paymentPlanId property.
    */
    public function setPaymentPlanId(?string $value): void {
        $this->paymentPlanId = $value;
    }

    /**
     * Sets the phoneNumber property value. The phoneNumber property
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->phoneNumber = $value;
    }

    /**
     * Sets the policyId property value. Related policy id
     * @param string|null $value Value to set for the policyId property.
    */
    public function setPolicyId(?string $value): void {
        $this->policyId = $value;
    }

    /**
     * Sets the quoteId property value. Related quote id
     * @param string|null $value Value to set for the quoteId property.
    */
    public function setQuoteId(?string $value): void {
        $this->quoteId = $value;
    }

    /**
     * Sets the reason property value. Optional free-text reason
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the to property value. The to property
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

}
