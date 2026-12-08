<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UpdatePhoneNumberPort implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $accountHolderName The name on the losing account
    */
    private ?string $accountHolderName = null;
    
    /**
     * @var UpdatePhoneNumberPort_accountHolderType|null $accountHolderType The accountHolderType property
    */
    private ?UpdatePhoneNumberPort_accountHolderType $accountHolderType = null;
    
    /**
     * @var string|null $accountNumber Account number at the losing carrier
    */
    private ?string $accountNumber = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortAuthorizedPersonInput|null $authorizedPerson The authorizedPerson property
    */
    private ?PhoneNumberPortAuthorizedPersonInput $authorizedPerson = null;
    
    /**
     * @var string|null $billingTelephoneNumber The billingTelephoneNumber property
    */
    private ?string $billingTelephoneNumber = null;
    
    /**
     * @var PhoneNumberPortDocumentsInput|null $documents The documents property
    */
    private ?PhoneNumberPortDocumentsInput $documents = null;
    
    /**
     * @var bool|null $earliest Port on the earliest date the carrier allows instead
    */
    private ?bool $earliest = null;
    
    /**
     * @var string|null $losingCarrierName The losingCarrierName property
    */
    private ?string $losingCarrierName = null;
    
    /**
     * @var array<string>|null $numbers Numbers to port, in E.164, all on one losing account
    */
    private ?array $numbers = null;
    
    /**
     * @var string|null $pin Account PIN or port-out passcode at the losing carrier. Stored encrypted, never returned (`hasPin`).
    */
    private ?string $pin = null;
    
    /**
     * @var string|null $requestedDate The date to port on, inside the window POST /v1/phone-numbers/ports/check returns. A date outside it is a 400.
    */
    private ?string $requestedDate = null;
    
    /**
     * @var PostalAddressDto|null $serviceAddress The service address on the losing carrier account
    */
    private ?PostalAddressDto $serviceAddress = null;
    
    /**
     * @var PhoneNumberVoipDestinationInput|null $voipDestination Where the numbers route when they arrive: any destination a phone number can have (ADR 0408), and the record it names must be the organization’s. A `fax` destination takes one number per port. Omitted: the numbers arrive unrouted.
    */
    private ?PhoneNumberVoipDestinationInput $voipDestination = null;
    
    /**
     * Instantiates a new UpdatePhoneNumberPort and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdatePhoneNumberPort
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdatePhoneNumberPort {
        return new UpdatePhoneNumberPort();
    }

    /**
     * Gets the accountHolderName property value. The name on the losing account
     * @return string|null
    */
    public function getAccountHolderName(): ?string {
        return $this->accountHolderName;
    }

    /**
     * Gets the accountHolderType property value. The accountHolderType property
     * @return UpdatePhoneNumberPort_accountHolderType|null
    */
    public function getAccountHolderType(): ?UpdatePhoneNumberPort_accountHolderType {
        return $this->accountHolderType;
    }

    /**
     * Gets the accountNumber property value. Account number at the losing carrier
     * @return string|null
    */
    public function getAccountNumber(): ?string {
        return $this->accountNumber;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorizedPerson property value. The authorizedPerson property
     * @return PhoneNumberPortAuthorizedPersonInput|null
    */
    public function getAuthorizedPerson(): ?PhoneNumberPortAuthorizedPersonInput {
        return $this->authorizedPerson;
    }

    /**
     * Gets the billingTelephoneNumber property value. The billingTelephoneNumber property
     * @return string|null
    */
    public function getBillingTelephoneNumber(): ?string {
        return $this->billingTelephoneNumber;
    }

    /**
     * Gets the documents property value. The documents property
     * @return PhoneNumberPortDocumentsInput|null
    */
    public function getDocuments(): ?PhoneNumberPortDocumentsInput {
        return $this->documents;
    }

    /**
     * Gets the earliest property value. Port on the earliest date the carrier allows instead
     * @return bool|null
    */
    public function getEarliest(): ?bool {
        return $this->earliest;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountHolderName' => fn(ParseNode $n) => $o->setAccountHolderName($n->getStringValue()),
            'accountHolderType' => fn(ParseNode $n) => $o->setAccountHolderType($n->getEnumValue(UpdatePhoneNumberPort_accountHolderType::class)),
            'accountNumber' => fn(ParseNode $n) => $o->setAccountNumber($n->getStringValue()),
            'authorizedPerson' => fn(ParseNode $n) => $o->setAuthorizedPerson($n->getObjectValue([PhoneNumberPortAuthorizedPersonInput::class, 'createFromDiscriminatorValue'])),
            'billingTelephoneNumber' => fn(ParseNode $n) => $o->setBillingTelephoneNumber($n->getStringValue()),
            'documents' => fn(ParseNode $n) => $o->setDocuments($n->getObjectValue([PhoneNumberPortDocumentsInput::class, 'createFromDiscriminatorValue'])),
            'earliest' => fn(ParseNode $n) => $o->setEarliest($n->getBooleanValue()),
            'losingCarrierName' => fn(ParseNode $n) => $o->setLosingCarrierName($n->getStringValue()),
            'numbers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNumbers($val);
            },
            'pin' => fn(ParseNode $n) => $o->setPin($n->getStringValue()),
            'requestedDate' => fn(ParseNode $n) => $o->setRequestedDate($n->getStringValue()),
            'serviceAddress' => fn(ParseNode $n) => $o->setServiceAddress($n->getObjectValue([PostalAddressDto::class, 'createFromDiscriminatorValue'])),
            'voipDestination' => fn(ParseNode $n) => $o->setVoipDestination($n->getObjectValue([PhoneNumberVoipDestinationInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the losingCarrierName property value. The losingCarrierName property
     * @return string|null
    */
    public function getLosingCarrierName(): ?string {
        return $this->losingCarrierName;
    }

    /**
     * Gets the numbers property value. Numbers to port, in E.164, all on one losing account
     * @return array<string>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
    }

    /**
     * Gets the pin property value. Account PIN or port-out passcode at the losing carrier. Stored encrypted, never returned (`hasPin`).
     * @return string|null
    */
    public function getPin(): ?string {
        return $this->pin;
    }

    /**
     * Gets the requestedDate property value. The date to port on, inside the window POST /v1/phone-numbers/ports/check returns. A date outside it is a 400.
     * @return string|null
    */
    public function getRequestedDate(): ?string {
        return $this->requestedDate;
    }

    /**
     * Gets the serviceAddress property value. The service address on the losing carrier account
     * @return PostalAddressDto|null
    */
    public function getServiceAddress(): ?PostalAddressDto {
        return $this->serviceAddress;
    }

    /**
     * Gets the voipDestination property value. Where the numbers route when they arrive: any destination a phone number can have (ADR 0408), and the record it names must be the organization’s. A `fax` destination takes one number per port. Omitted: the numbers arrive unrouted.
     * @return PhoneNumberVoipDestinationInput|null
    */
    public function getVoipDestination(): ?PhoneNumberVoipDestinationInput {
        return $this->voipDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accountHolderName', $this->getAccountHolderName());
        $writer->writeEnumValue('accountHolderType', $this->getAccountHolderType());
        $writer->writeStringValue('accountNumber', $this->getAccountNumber());
        $writer->writeObjectValue('authorizedPerson', $this->getAuthorizedPerson());
        $writer->writeStringValue('billingTelephoneNumber', $this->getBillingTelephoneNumber());
        $writer->writeObjectValue('documents', $this->getDocuments());
        $writer->writeBooleanValue('earliest', $this->getEarliest());
        $writer->writeStringValue('losingCarrierName', $this->getLosingCarrierName());
        $writer->writeCollectionOfPrimitiveValues('numbers', $this->getNumbers());
        $writer->writeStringValue('pin', $this->getPin());
        $writer->writeStringValue('requestedDate', $this->getRequestedDate());
        $writer->writeObjectValue('serviceAddress', $this->getServiceAddress());
        $writer->writeObjectValue('voipDestination', $this->getVoipDestination());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountHolderName property value. The name on the losing account
     * @param string|null $value Value to set for the accountHolderName property.
    */
    public function setAccountHolderName(?string $value): void {
        $this->accountHolderName = $value;
    }

    /**
     * Sets the accountHolderType property value. The accountHolderType property
     * @param UpdatePhoneNumberPort_accountHolderType|null $value Value to set for the accountHolderType property.
    */
    public function setAccountHolderType(?UpdatePhoneNumberPort_accountHolderType $value): void {
        $this->accountHolderType = $value;
    }

    /**
     * Sets the accountNumber property value. Account number at the losing carrier
     * @param string|null $value Value to set for the accountNumber property.
    */
    public function setAccountNumber(?string $value): void {
        $this->accountNumber = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the authorizedPerson property value. The authorizedPerson property
     * @param PhoneNumberPortAuthorizedPersonInput|null $value Value to set for the authorizedPerson property.
    */
    public function setAuthorizedPerson(?PhoneNumberPortAuthorizedPersonInput $value): void {
        $this->authorizedPerson = $value;
    }

    /**
     * Sets the billingTelephoneNumber property value. The billingTelephoneNumber property
     * @param string|null $value Value to set for the billingTelephoneNumber property.
    */
    public function setBillingTelephoneNumber(?string $value): void {
        $this->billingTelephoneNumber = $value;
    }

    /**
     * Sets the documents property value. The documents property
     * @param PhoneNumberPortDocumentsInput|null $value Value to set for the documents property.
    */
    public function setDocuments(?PhoneNumberPortDocumentsInput $value): void {
        $this->documents = $value;
    }

    /**
     * Sets the earliest property value. Port on the earliest date the carrier allows instead
     * @param bool|null $value Value to set for the earliest property.
    */
    public function setEarliest(?bool $value): void {
        $this->earliest = $value;
    }

    /**
     * Sets the losingCarrierName property value. The losingCarrierName property
     * @param string|null $value Value to set for the losingCarrierName property.
    */
    public function setLosingCarrierName(?string $value): void {
        $this->losingCarrierName = $value;
    }

    /**
     * Sets the numbers property value. Numbers to port, in E.164, all on one losing account
     * @param array<string>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the pin property value. Account PIN or port-out passcode at the losing carrier. Stored encrypted, never returned (`hasPin`).
     * @param string|null $value Value to set for the pin property.
    */
    public function setPin(?string $value): void {
        $this->pin = $value;
    }

    /**
     * Sets the requestedDate property value. The date to port on, inside the window POST /v1/phone-numbers/ports/check returns. A date outside it is a 400.
     * @param string|null $value Value to set for the requestedDate property.
    */
    public function setRequestedDate(?string $value): void {
        $this->requestedDate = $value;
    }

    /**
     * Sets the serviceAddress property value. The service address on the losing carrier account
     * @param PostalAddressDto|null $value Value to set for the serviceAddress property.
    */
    public function setServiceAddress(?PostalAddressDto $value): void {
        $this->serviceAddress = $value;
    }

    /**
     * Sets the voipDestination property value. Where the numbers route when they arrive: any destination a phone number can have (ADR 0408), and the record it names must be the organization’s. A `fax` destination takes one number per port. Omitted: the numbers arrive unrouted.
     * @param PhoneNumberVoipDestinationInput|null $value Value to set for the voipDestination property.
    */
    public function setVoipDestination(?PhoneNumberVoipDestinationInput $value): void {
        $this->voipDestination = $value;
    }

}
