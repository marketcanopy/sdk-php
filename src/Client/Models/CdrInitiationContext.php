<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrInitiationContext implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $applicationId Application id the call is anchored to (AI outbound calls, ADR 0288)
    */
    private ?string $applicationId = null;
    
    /**
     * @var string|null $callerId Caller ID used to initiate the call (E.164 when applicable)
    */
    private ?string $callerId = null;
    
    /**
     * @var string|null $contactId Contact id the call is anchored to (AI outbound calls, ADR 0288)
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $initiatedAt When the call was initiated (platform time)
    */
    private ?DateTime $initiatedAt = null;
    
    /**
     * @var string|null $initiatedBy User id who initiated the call
    */
    private ?string $initiatedBy = null;
    
    /**
     * @var string|null $leadId Lead id associated to the initiation (if applicable)
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $quoteId Quote the call was placed from (quote-level attribution, ADR 0442)
    */
    private ?string $quoteId = null;
    
    /**
     * @var bool|null $recordingEnabled The recordingEnabled property
    */
    private ?bool $recordingEnabled = null;
    
    /**
     * Instantiates a new CdrInitiationContext and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRecordingEnabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrInitiationContext
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrInitiationContext {
        return new CdrInitiationContext();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applicationId property value. Application id the call is anchored to (AI outbound calls, ADR 0288)
     * @return string|null
    */
    public function getApplicationId(): ?string {
        return $this->applicationId;
    }

    /**
     * Gets the callerId property value. Caller ID used to initiate the call (E.164 when applicable)
     * @return string|null
    */
    public function getCallerId(): ?string {
        return $this->callerId;
    }

    /**
     * Gets the contactId property value. Contact id the call is anchored to (AI outbound calls, ADR 0288)
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applicationId' => fn(ParseNode $n) => $o->setApplicationId($n->getStringValue()),
            'callerId' => fn(ParseNode $n) => $o->setCallerId($n->getStringValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'initiatedAt' => fn(ParseNode $n) => $o->setInitiatedAt($n->getDateTimeValue()),
            'initiatedBy' => fn(ParseNode $n) => $o->setInitiatedBy($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'quoteId' => fn(ParseNode $n) => $o->setQuoteId($n->getStringValue()),
            'recordingEnabled' => fn(ParseNode $n) => $o->setRecordingEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the initiatedAt property value. When the call was initiated (platform time)
     * @return DateTime|null
    */
    public function getInitiatedAt(): ?DateTime {
        return $this->initiatedAt;
    }

    /**
     * Gets the initiatedBy property value. User id who initiated the call
     * @return string|null
    */
    public function getInitiatedBy(): ?string {
        return $this->initiatedBy;
    }

    /**
     * Gets the leadId property value. Lead id associated to the initiation (if applicable)
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the quoteId property value. Quote the call was placed from (quote-level attribution, ADR 0442)
     * @return string|null
    */
    public function getQuoteId(): ?string {
        return $this->quoteId;
    }

    /**
     * Gets the recordingEnabled property value. The recordingEnabled property
     * @return bool|null
    */
    public function getRecordingEnabled(): ?bool {
        return $this->recordingEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('applicationId', $this->getApplicationId());
        $writer->writeStringValue('callerId', $this->getCallerId());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('initiatedAt', $this->getInitiatedAt());
        $writer->writeStringValue('initiatedBy', $this->getInitiatedBy());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('quoteId', $this->getQuoteId());
        $writer->writeBooleanValue('recordingEnabled', $this->getRecordingEnabled());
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
     * Sets the applicationId property value. Application id the call is anchored to (AI outbound calls, ADR 0288)
     * @param string|null $value Value to set for the applicationId property.
    */
    public function setApplicationId(?string $value): void {
        $this->applicationId = $value;
    }

    /**
     * Sets the callerId property value. Caller ID used to initiate the call (E.164 when applicable)
     * @param string|null $value Value to set for the callerId property.
    */
    public function setCallerId(?string $value): void {
        $this->callerId = $value;
    }

    /**
     * Sets the contactId property value. Contact id the call is anchored to (AI outbound calls, ADR 0288)
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the initiatedAt property value. When the call was initiated (platform time)
     * @param DateTime|null $value Value to set for the initiatedAt property.
    */
    public function setInitiatedAt(?DateTime $value): void {
        $this->initiatedAt = $value;
    }

    /**
     * Sets the initiatedBy property value. User id who initiated the call
     * @param string|null $value Value to set for the initiatedBy property.
    */
    public function setInitiatedBy(?string $value): void {
        $this->initiatedBy = $value;
    }

    /**
     * Sets the leadId property value. Lead id associated to the initiation (if applicable)
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the quoteId property value. Quote the call was placed from (quote-level attribution, ADR 0442)
     * @param string|null $value Value to set for the quoteId property.
    */
    public function setQuoteId(?string $value): void {
        $this->quoteId = $value;
    }

    /**
     * Sets the recordingEnabled property value. The recordingEnabled property
     * @param bool|null $value Value to set for the recordingEnabled property.
    */
    public function setRecordingEnabled(?bool $value): void {
        $this->recordingEnabled = $value;
    }

}
