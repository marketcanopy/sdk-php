<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberOrderResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $charged Amount charged for this number
    */
    private ?float $charged = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var string|null $error Failure reason when status is failed
    */
    private ?string $error = null;
    
    /**
     * @var VoipNumberOrderResult_errorCode|null $errorCode Set when an `includedOnly` order refused a number its plans would not pay for
    */
    private ?VoipNumberOrderResult_errorCode $errorCode = null;
    
    /**
     * @var VoipNumberOrderResult_includedReason|null $includedReason Why the plans did or did not pay for this number, from the order-time re-quote
    */
    private ?VoipNumberOrderResult_includedReason $includedReason = null;
    
    /**
     * @var string|null $phoneNumberId Persisted phone-number id (present when the order persisted)
    */
    private ?string $phoneNumberId = null;
    
    /**
     * @var string|null $providerOrderId Carrier order id (absent when failed)
    */
    private ?string $providerOrderId = null;
    
    /**
     * @var VoipNumberOrderResult_status|null $status `pending` means the carrier accepted the order but has not confirmed the number yet; it stays out of service until confirmation arrives.
    */
    private ?VoipNumberOrderResult_status $status = null;
    
    /**
     * Instantiates a new VoipNumberOrderResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberOrderResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberOrderResult {
        return new VoipNumberOrderResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the charged property value. Amount charged for this number
     * @return float|null
    */
    public function getCharged(): ?float {
        return $this->charged;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * Gets the error property value. Failure reason when status is failed
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the errorCode property value. Set when an `includedOnly` order refused a number its plans would not pay for
     * @return VoipNumberOrderResult_errorCode|null
    */
    public function getErrorCode(): ?VoipNumberOrderResult_errorCode {
        return $this->errorCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'charged' => fn(ParseNode $n) => $o->setCharged($n->getFloatValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getEnumValue(VoipNumberOrderResult_errorCode::class)),
            'includedReason' => fn(ParseNode $n) => $o->setIncludedReason($n->getEnumValue(VoipNumberOrderResult_includedReason::class)),
            'phoneNumberId' => fn(ParseNode $n) => $o->setPhoneNumberId($n->getStringValue()),
            'providerOrderId' => fn(ParseNode $n) => $o->setProviderOrderId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VoipNumberOrderResult_status::class)),
        ];
    }

    /**
     * Gets the includedReason property value. Why the plans did or did not pay for this number, from the order-time re-quote
     * @return VoipNumberOrderResult_includedReason|null
    */
    public function getIncludedReason(): ?VoipNumberOrderResult_includedReason {
        return $this->includedReason;
    }

    /**
     * Gets the phoneNumberId property value. Persisted phone-number id (present when the order persisted)
     * @return string|null
    */
    public function getPhoneNumberId(): ?string {
        return $this->phoneNumberId;
    }

    /**
     * Gets the providerOrderId property value. Carrier order id (absent when failed)
     * @return string|null
    */
    public function getProviderOrderId(): ?string {
        return $this->providerOrderId;
    }

    /**
     * Gets the status property value. `pending` means the carrier accepted the order but has not confirmed the number yet; it stays out of service until confirmation arrives.
     * @return VoipNumberOrderResult_status|null
    */
    public function getStatus(): ?VoipNumberOrderResult_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('charged', $this->getCharged());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeEnumValue('errorCode', $this->getErrorCode());
        $writer->writeEnumValue('includedReason', $this->getIncludedReason());
        $writer->writeStringValue('phoneNumberId', $this->getPhoneNumberId());
        $writer->writeStringValue('providerOrderId', $this->getProviderOrderId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the charged property value. Amount charged for this number
     * @param float|null $value Value to set for the charged property.
    */
    public function setCharged(?float $value): void {
        $this->charged = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the error property value. Failure reason when status is failed
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the errorCode property value. Set when an `includedOnly` order refused a number its plans would not pay for
     * @param VoipNumberOrderResult_errorCode|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?VoipNumberOrderResult_errorCode $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the includedReason property value. Why the plans did or did not pay for this number, from the order-time re-quote
     * @param VoipNumberOrderResult_includedReason|null $value Value to set for the includedReason property.
    */
    public function setIncludedReason(?VoipNumberOrderResult_includedReason $value): void {
        $this->includedReason = $value;
    }

    /**
     * Sets the phoneNumberId property value. Persisted phone-number id (present when the order persisted)
     * @param string|null $value Value to set for the phoneNumberId property.
    */
    public function setPhoneNumberId(?string $value): void {
        $this->phoneNumberId = $value;
    }

    /**
     * Sets the providerOrderId property value. Carrier order id (absent when failed)
     * @param string|null $value Value to set for the providerOrderId property.
    */
    public function setProviderOrderId(?string $value): void {
        $this->providerOrderId = $value;
    }

    /**
     * Sets the status property value. `pending` means the carrier accepted the order but has not confirmed the number yet; it stays out of service until confirmation arrives.
     * @param VoipNumberOrderResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?VoipNumberOrderResult_status $value): void {
        $this->status = $value;
    }

}
