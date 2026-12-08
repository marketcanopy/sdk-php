<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class TenDlcAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $fields request_changes: field keys to unlock
    */
    private ?array $fields = null;
    
    /**
     * @var string|null $guidance reject
    */
    private ?string $guidance = null;
    
    /**
     * @var TenDlcAction_identityStatus|null $identityStatus approve and set_identity_status (brand)
    */
    private ?TenDlcAction_identityStatus $identityStatus = null;
    
    /**
     * @var string|null $message request_changes
    */
    private ?string $message = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var bool|null $notify Email and notify the customer about this change
    */
    private ?bool $notify = null;
    
    /**
     * @var string|null $phoneNumberId unassign_number
    */
    private ?string $phoneNumberId = null;
    
    /**
     * @var array<string>|null $phoneNumberIds assign_numbers
    */
    private ?array $phoneNumberIds = null;
    
    /**
     * @var string|null $reason reject
    */
    private ?string $reason = null;
    
    /**
     * @var TenDlcAction_status|null $status change_status
    */
    private ?TenDlcAction_status $status = null;
    
    /**
     * @var TenDlcAction_tier|null $tier order_vetting
    */
    private ?TenDlcAction_tier $tier = null;
    
    /**
     * @var TenDlcAction_type|null $type The type property
    */
    private ?TenDlcAction_type $type = null;
    
    /**
     * Instantiates a new TenDlcAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcAction {
        return new TenDlcAction();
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
            'guidance' => fn(ParseNode $n) => $o->setGuidance($n->getStringValue()),
            'identityStatus' => fn(ParseNode $n) => $o->setIdentityStatus($n->getEnumValue(TenDlcAction_identityStatus::class)),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'notify' => fn(ParseNode $n) => $o->setNotify($n->getBooleanValue()),
            'phoneNumberId' => fn(ParseNode $n) => $o->setPhoneNumberId($n->getStringValue()),
            'phoneNumberIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPhoneNumberIds($val);
            },
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TenDlcAction_status::class)),
            'tier' => fn(ParseNode $n) => $o->setTier($n->getEnumValue(TenDlcAction_tier::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(TenDlcAction_type::class)),
        ];
    }

    /**
     * Gets the fields property value. request_changes: field keys to unlock
     * @return array<string>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the guidance property value. reject
     * @return string|null
    */
    public function getGuidance(): ?string {
        return $this->guidance;
    }

    /**
     * Gets the identityStatus property value. approve and set_identity_status (brand)
     * @return TenDlcAction_identityStatus|null
    */
    public function getIdentityStatus(): ?TenDlcAction_identityStatus {
        return $this->identityStatus;
    }

    /**
     * Gets the message property value. request_changes
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the notify property value. Email and notify the customer about this change
     * @return bool|null
    */
    public function getNotify(): ?bool {
        return $this->notify;
    }

    /**
     * Gets the phoneNumberId property value. unassign_number
     * @return string|null
    */
    public function getPhoneNumberId(): ?string {
        return $this->phoneNumberId;
    }

    /**
     * Gets the phoneNumberIds property value. assign_numbers
     * @return array<string>|null
    */
    public function getPhoneNumberIds(): ?array {
        return $this->phoneNumberIds;
    }

    /**
     * Gets the reason property value. reject
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the status property value. change_status
     * @return TenDlcAction_status|null
    */
    public function getStatus(): ?TenDlcAction_status {
        return $this->status;
    }

    /**
     * Gets the tier property value. order_vetting
     * @return TenDlcAction_tier|null
    */
    public function getTier(): ?TenDlcAction_tier {
        return $this->tier;
    }

    /**
     * Gets the type property value. The type property
     * @return TenDlcAction_type|null
    */
    public function getType(): ?TenDlcAction_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('fields', $this->getFields());
        $writer->writeStringValue('guidance', $this->getGuidance());
        $writer->writeEnumValue('identityStatus', $this->getIdentityStatus());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeBooleanValue('notify', $this->getNotify());
        $writer->writeStringValue('phoneNumberId', $this->getPhoneNumberId());
        $writer->writeCollectionOfPrimitiveValues('phoneNumberIds', $this->getPhoneNumberIds());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('tier', $this->getTier());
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
     * Sets the fields property value. request_changes: field keys to unlock
     * @param array<string>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the guidance property value. reject
     * @param string|null $value Value to set for the guidance property.
    */
    public function setGuidance(?string $value): void {
        $this->guidance = $value;
    }

    /**
     * Sets the identityStatus property value. approve and set_identity_status (brand)
     * @param TenDlcAction_identityStatus|null $value Value to set for the identityStatus property.
    */
    public function setIdentityStatus(?TenDlcAction_identityStatus $value): void {
        $this->identityStatus = $value;
    }

    /**
     * Sets the message property value. request_changes
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the notify property value. Email and notify the customer about this change
     * @param bool|null $value Value to set for the notify property.
    */
    public function setNotify(?bool $value): void {
        $this->notify = $value;
    }

    /**
     * Sets the phoneNumberId property value. unassign_number
     * @param string|null $value Value to set for the phoneNumberId property.
    */
    public function setPhoneNumberId(?string $value): void {
        $this->phoneNumberId = $value;
    }

    /**
     * Sets the phoneNumberIds property value. assign_numbers
     * @param array<string>|null $value Value to set for the phoneNumberIds property.
    */
    public function setPhoneNumberIds(?array $value): void {
        $this->phoneNumberIds = $value;
    }

    /**
     * Sets the reason property value. reject
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the status property value. change_status
     * @param TenDlcAction_status|null $value Value to set for the status property.
    */
    public function setStatus(?TenDlcAction_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tier property value. order_vetting
     * @param TenDlcAction_tier|null $value Value to set for the tier property.
    */
    public function setTier(?TenDlcAction_tier $value): void {
        $this->tier = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param TenDlcAction_type|null $value Value to set for the type property.
    */
    public function setType(?TenDlcAction_type $value): void {
        $this->type = $value;
    }

}
