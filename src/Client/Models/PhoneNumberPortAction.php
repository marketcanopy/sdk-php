<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PhoneNumberPortAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $fields request_changes, request_info: field keys to unlock
    */
    private ?array $fields = null;
    
    /**
     * @var string|null $focDate update_numbers: the date the carrier committed (FOC)
    */
    private ?string $focDate = null;
    
    /**
     * @var string|null $guidance reject
    */
    private ?string $guidance = null;
    
    /**
     * @var string|null $message request_changes, request_info: the message to the customer
    */
    private ?string $message = null;
    
    /**
     * @var string|null $note Shown on the timeline
    */
    private ?string $note = null;
    
    /**
     * @var bool|null $notify Email the customer about this change
    */
    private ?bool $notify = null;
    
    /**
     * @var array<string>|null $numbers request_info, mark_submitted, update_numbers, cancel: the numbers (E.164) the action applies to; all when omitted (except update_numbers, which requires them)
    */
    private ?array $numbers = null;
    
    /**
     * @var string|null $pin update_numbers: a PIN for these numbers only, overriding the port’s. Stored encrypted.
    */
    private ?string $pin = null;
    
    /**
     * @var array<PhoneNumberPortPricingInput>|null $pricing set_pricing: the numbers to re-price
    */
    private ?array $pricing = null;
    
    /**
     * @var string|null $providerNumberId update_numbers: the carrier’s id for the number
    */
    private ?string $providerNumberId = null;
    
    /**
     * @var string|null $providerOrderRef mark_submitted, update_numbers: the carrier’s order reference
    */
    private ?string $providerOrderRef = null;
    
    /**
     * @var string|null $reason reject
    */
    private ?string $reason = null;
    
    /**
     * @var PhoneNumberPortAction_reasonCode|null $reasonCode request_info, update_numbers
    */
    private ?PhoneNumberPortAction_reasonCode $reasonCode = null;
    
    /**
     * @var string|null $reasonMessage update_numbers: the reason in words
    */
    private ?string $reasonMessage = null;
    
    /**
     * @var bool|null $refundSetup cancel (reviewer): refund the setup fee too, even for numbers already filed
    */
    private ?bool $refundSetup = null;
    
    /**
     * @var PhoneNumberPortAction_status|null $status change_status: the port status; update_numbers: the numbers’ status
    */
    private ?PhoneNumberPortAction_status $status = null;
    
    /**
     * @var PhoneNumberPortAction_type|null $type The type property
    */
    private ?PhoneNumberPortAction_type $type = null;
    
    /**
     * Instantiates a new PhoneNumberPortAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setNotify(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortAction {
        return new PhoneNumberPortAction();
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
            'fields' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFields($val);
            },
            'focDate' => fn(ParseNode $n) => $o->setFocDate($n->getStringValue()),
            'guidance' => fn(ParseNode $n) => $o->setGuidance($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'notify' => fn(ParseNode $n) => $o->setNotify($n->getBooleanValue()),
            'numbers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNumbers($val);
            },
            'pin' => fn(ParseNode $n) => $o->setPin($n->getStringValue()),
            'pricing' => fn(ParseNode $n) => $o->setPricing($n->getCollectionOfObjectValues([PhoneNumberPortPricingInput::class, 'createFromDiscriminatorValue'])),
            'providerNumberId' => fn(ParseNode $n) => $o->setProviderNumberId($n->getStringValue()),
            'providerOrderRef' => fn(ParseNode $n) => $o->setProviderOrderRef($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'reasonCode' => fn(ParseNode $n) => $o->setReasonCode($n->getEnumValue(PhoneNumberPortAction_reasonCode::class)),
            'reasonMessage' => fn(ParseNode $n) => $o->setReasonMessage($n->getStringValue()),
            'refundSetup' => fn(ParseNode $n) => $o->setRefundSetup($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PhoneNumberPortAction_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PhoneNumberPortAction_type::class)),
        ];
    }

    /**
     * Gets the fields property value. request_changes, request_info: field keys to unlock
     * @return array<string>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the focDate property value. update_numbers: the date the carrier committed (FOC)
     * @return string|null
    */
    public function getFocDate(): ?string {
        return $this->focDate;
    }

    /**
     * Gets the guidance property value. reject
     * @return string|null
    */
    public function getGuidance(): ?string {
        return $this->guidance;
    }

    /**
     * Gets the message property value. request_changes, request_info: the message to the customer
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the note property value. Shown on the timeline
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the notify property value. Email the customer about this change
     * @return bool|null
    */
    public function getNotify(): ?bool {
        return $this->notify;
    }

    /**
     * Gets the numbers property value. request_info, mark_submitted, update_numbers, cancel: the numbers (E.164) the action applies to; all when omitted (except update_numbers, which requires them)
     * @return array<string>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
    }

    /**
     * Gets the pin property value. update_numbers: a PIN for these numbers only, overriding the port’s. Stored encrypted.
     * @return string|null
    */
    public function getPin(): ?string {
        return $this->pin;
    }

    /**
     * Gets the pricing property value. set_pricing: the numbers to re-price
     * @return array<PhoneNumberPortPricingInput>|null
    */
    public function getPricing(): ?array {
        return $this->pricing;
    }

    /**
     * Gets the providerNumberId property value. update_numbers: the carrier’s id for the number
     * @return string|null
    */
    public function getProviderNumberId(): ?string {
        return $this->providerNumberId;
    }

    /**
     * Gets the providerOrderRef property value. mark_submitted, update_numbers: the carrier’s order reference
     * @return string|null
    */
    public function getProviderOrderRef(): ?string {
        return $this->providerOrderRef;
    }

    /**
     * Gets the reason property value. reject
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the reasonCode property value. request_info, update_numbers
     * @return PhoneNumberPortAction_reasonCode|null
    */
    public function getReasonCode(): ?PhoneNumberPortAction_reasonCode {
        return $this->reasonCode;
    }

    /**
     * Gets the reasonMessage property value. update_numbers: the reason in words
     * @return string|null
    */
    public function getReasonMessage(): ?string {
        return $this->reasonMessage;
    }

    /**
     * Gets the refundSetup property value. cancel (reviewer): refund the setup fee too, even for numbers already filed
     * @return bool|null
    */
    public function getRefundSetup(): ?bool {
        return $this->refundSetup;
    }

    /**
     * Gets the status property value. change_status: the port status; update_numbers: the numbers’ status
     * @return PhoneNumberPortAction_status|null
    */
    public function getStatus(): ?PhoneNumberPortAction_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return PhoneNumberPortAction_type|null
    */
    public function getType(): ?PhoneNumberPortAction_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('fields', $this->getFields());
        $writer->writeStringValue('focDate', $this->getFocDate());
        $writer->writeStringValue('guidance', $this->getGuidance());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeBooleanValue('notify', $this->getNotify());
        $writer->writeCollectionOfPrimitiveValues('numbers', $this->getNumbers());
        $writer->writeStringValue('pin', $this->getPin());
        $writer->writeCollectionOfObjectValues('pricing', $this->getPricing());
        $writer->writeStringValue('providerNumberId', $this->getProviderNumberId());
        $writer->writeStringValue('providerOrderRef', $this->getProviderOrderRef());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeEnumValue('reasonCode', $this->getReasonCode());
        $writer->writeStringValue('reasonMessage', $this->getReasonMessage());
        $writer->writeBooleanValue('refundSetup', $this->getRefundSetup());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the fields property value. request_changes, request_info: field keys to unlock
     * @param array<string>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the focDate property value. update_numbers: the date the carrier committed (FOC)
     * @param string|null $value Value to set for the focDate property.
    */
    public function setFocDate(?string $value): void {
        $this->focDate = $value;
    }

    /**
     * Sets the guidance property value. reject
     * @param string|null $value Value to set for the guidance property.
    */
    public function setGuidance(?string $value): void {
        $this->guidance = $value;
    }

    /**
     * Sets the message property value. request_changes, request_info: the message to the customer
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the note property value. Shown on the timeline
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the notify property value. Email the customer about this change
     * @param bool|null $value Value to set for the notify property.
    */
    public function setNotify(?bool $value): void {
        $this->notify = $value;
    }

    /**
     * Sets the numbers property value. request_info, mark_submitted, update_numbers, cancel: the numbers (E.164) the action applies to; all when omitted (except update_numbers, which requires them)
     * @param array<string>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the pin property value. update_numbers: a PIN for these numbers only, overriding the port’s. Stored encrypted.
     * @param string|null $value Value to set for the pin property.
    */
    public function setPin(?string $value): void {
        $this->pin = $value;
    }

    /**
     * Sets the pricing property value. set_pricing: the numbers to re-price
     * @param array<PhoneNumberPortPricingInput>|null $value Value to set for the pricing property.
    */
    public function setPricing(?array $value): void {
        $this->pricing = $value;
    }

    /**
     * Sets the providerNumberId property value. update_numbers: the carrier’s id for the number
     * @param string|null $value Value to set for the providerNumberId property.
    */
    public function setProviderNumberId(?string $value): void {
        $this->providerNumberId = $value;
    }

    /**
     * Sets the providerOrderRef property value. mark_submitted, update_numbers: the carrier’s order reference
     * @param string|null $value Value to set for the providerOrderRef property.
    */
    public function setProviderOrderRef(?string $value): void {
        $this->providerOrderRef = $value;
    }

    /**
     * Sets the reason property value. reject
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the reasonCode property value. request_info, update_numbers
     * @param PhoneNumberPortAction_reasonCode|null $value Value to set for the reasonCode property.
    */
    public function setReasonCode(?PhoneNumberPortAction_reasonCode $value): void {
        $this->reasonCode = $value;
    }

    /**
     * Sets the reasonMessage property value. update_numbers: the reason in words
     * @param string|null $value Value to set for the reasonMessage property.
    */
    public function setReasonMessage(?string $value): void {
        $this->reasonMessage = $value;
    }

    /**
     * Sets the refundSetup property value. cancel (reviewer): refund the setup fee too, even for numbers already filed
     * @param bool|null $value Value to set for the refundSetup property.
    */
    public function setRefundSetup(?bool $value): void {
        $this->refundSetup = $value;
    }

    /**
     * Sets the status property value. change_status: the port status; update_numbers: the numbers’ status
     * @param PhoneNumberPortAction_status|null $value Value to set for the status property.
    */
    public function setStatus(?PhoneNumberPortAction_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PhoneNumberPortAction_type|null $value Value to set for the type property.
    */
    public function setType(?PhoneNumberPortAction_type $value): void {
        $this->type = $value;
    }

}
