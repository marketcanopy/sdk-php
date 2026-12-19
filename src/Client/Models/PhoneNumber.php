<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumber implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberBilling|null $billing From the usage ledger: when the number renews and whether it is past due. Absent for a number with no ledger row (hosted, or not yet delivered).
    */
    private ?PhoneNumberBilling $billing = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $countryCode The countryCode property
    */
    private ?string $countryCode = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var bool|null $fax The fax property
    */
    private ?bool $fax = null;
    
    /**
     * @var PhoneNumber_funding|null $funding Who pays for the number: `plan` when the plan includes it, `wallet` when bought from the prepaid balance. Absent reads as `wallet`.
    */
    private ?PhoneNumber_funding $funding = null;
    
    /**
     * @var DateTime|null $fundingLapsedAt When the plan stopped covering this plan-funded number; it is released once the grace period has passed.
    */
    private ?DateTime $fundingLapsedAt = null;
    
    /**
     * @var string|null $id Phone number ID
    */
    private ?string $id = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var string|null $messagingProviderId Messaging provider override. Absent uses providerId.
    */
    private ?string $messagingProviderId = null;
    
    /**
     * @var bool|null $mms The mms property
    */
    private ?bool $mms = null;
    
    /**
     * @var string|null $organizationId Organization ID
    */
    private ?string $organizationId = null;
    
    /**
     * @var PhoneNumberOutboundCallers|null $outboundCallers Who may present this number as their outbound caller ID, whatever its inbound routing (ADR 0702). Absent = only the people its routing reaches.
    */
    private ?PhoneNumberOutboundCallers $outboundCallers = null;
    
    /**
     * @var string|null $providerId Provider catalog ID
    */
    private ?string $providerId = null;
    
    /**
     * @var string|null $providerName Number-provider registry slug that sourced this number
    */
    private ?string $providerName = null;
    
    /**
     * @var string|null $providerOrderId Provider identifier for this number
    */
    private ?string $providerOrderId = null;
    
    /**
     * @var ChannelAgentBinding|null $smsAgent The agent that answers inbound SMS to this number and its reply mode (ADR 0423). Absent = no agent.
    */
    private ?ChannelAgentBinding $smsAgent = null;
    
    /**
     * @var bool|null $smsInbound Can receive SMS
    */
    private ?bool $smsInbound = null;
    
    /**
     * @var bool|null $smsOutboundA2p Can send application-to-person SMS
    */
    private ?bool $smsOutboundA2p = null;
    
    /**
     * @var bool|null $smsOutboundP2p Can send person-to-person SMS
    */
    private ?bool $smsOutboundP2p = null;
    
    /**
     * @var PhoneNumber_smsVisibility|null $smsVisibility Who reads new text threads on this number when it is a member's work number (ADR 0704). Absent = private.
    */
    private ?PhoneNumber_smsVisibility $smsVisibility = null;
    
    /**
     * @var PhoneNumber_status|null $status The status property
    */
    private ?PhoneNumber_status $status = null;
    
    /**
     * @var bool|null $tollFree Persisted toll-free classification. Absent on pre-backfill records.
    */
    private ?bool $tollFree = null;
    
    /**
     * @var PhoneNumber_type|null $type The type property
    */
    private ?PhoneNumber_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var DateTime|null $validatedAt The validatedAt property
    */
    private ?DateTime $validatedAt = null;
    
    /**
     * @var bool|null $voice The voice property
    */
    private ?bool $voice = null;
    
    /**
     * @var VoipDestination|null $voipDestination VoIP routing destination for inbound calls to this number. Absent = not VoIP-routed.
    */
    private ?VoipDestination $voipDestination = null;
    
    /**
     * Instantiates a new PhoneNumber and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumber
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumber {
        return new PhoneNumber();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billing property value. From the usage ledger: when the number renews and whether it is past due. Absent for a number with no ledger row (hosted, or not yet delivered).
     * @return PhoneNumberBilling|null
    */
    public function getBilling(): ?PhoneNumberBilling {
        return $this->billing;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the countryCode property value. The countryCode property
     * @return string|null
    */
    public function getCountryCode(): ?string {
        return $this->countryCode;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * Gets the fax property value. The fax property
     * @return bool|null
    */
    public function getFax(): ?bool {
        return $this->fax;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billing' => fn(ParseNode $n) => $o->setBilling($n->getObjectValue([PhoneNumberBilling::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'countryCode' => fn(ParseNode $n) => $o->setCountryCode($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'fax' => fn(ParseNode $n) => $o->setFax($n->getBooleanValue()),
            'funding' => fn(ParseNode $n) => $o->setFunding($n->getEnumValue(PhoneNumber_funding::class)),
            'fundingLapsedAt' => fn(ParseNode $n) => $o->setFundingLapsedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'messagingProviderId' => fn(ParseNode $n) => $o->setMessagingProviderId($n->getStringValue()),
            'mms' => fn(ParseNode $n) => $o->setMms($n->getBooleanValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'outboundCallers' => fn(ParseNode $n) => $o->setOutboundCallers($n->getObjectValue([PhoneNumberOutboundCallers::class, 'createFromDiscriminatorValue'])),
            'providerId' => fn(ParseNode $n) => $o->setProviderId($n->getStringValue()),
            'providerName' => fn(ParseNode $n) => $o->setProviderName($n->getStringValue()),
            'providerOrderId' => fn(ParseNode $n) => $o->setProviderOrderId($n->getStringValue()),
            'smsAgent' => fn(ParseNode $n) => $o->setSmsAgent($n->getObjectValue([ChannelAgentBinding::class, 'createFromDiscriminatorValue'])),
            'smsInbound' => fn(ParseNode $n) => $o->setSmsInbound($n->getBooleanValue()),
            'smsOutboundA2p' => fn(ParseNode $n) => $o->setSmsOutboundA2p($n->getBooleanValue()),
            'smsOutboundP2p' => fn(ParseNode $n) => $o->setSmsOutboundP2p($n->getBooleanValue()),
            'smsVisibility' => fn(ParseNode $n) => $o->setSmsVisibility($n->getEnumValue(PhoneNumber_smsVisibility::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PhoneNumber_status::class)),
            'tollFree' => fn(ParseNode $n) => $o->setTollFree($n->getBooleanValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PhoneNumber_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'validatedAt' => fn(ParseNode $n) => $o->setValidatedAt($n->getDateTimeValue()),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getBooleanValue()),
            'voipDestination' => fn(ParseNode $n) => $o->setVoipDestination($n->getObjectValue([VoipDestination::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the funding property value. Who pays for the number: `plan` when the plan includes it, `wallet` when bought from the prepaid balance. Absent reads as `wallet`.
     * @return PhoneNumber_funding|null
    */
    public function getFunding(): ?PhoneNumber_funding {
        return $this->funding;
    }

    /**
     * Gets the fundingLapsedAt property value. When the plan stopped covering this plan-funded number; it is released once the grace period has passed.
     * @return DateTime|null
    */
    public function getFundingLapsedAt(): ?DateTime {
        return $this->fundingLapsedAt;
    }

    /**
     * Gets the id property value. Phone number ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the messagingProviderId property value. Messaging provider override. Absent uses providerId.
     * @return string|null
    */
    public function getMessagingProviderId(): ?string {
        return $this->messagingProviderId;
    }

    /**
     * Gets the mms property value. The mms property
     * @return bool|null
    */
    public function getMms(): ?bool {
        return $this->mms;
    }

    /**
     * Gets the organizationId property value. Organization ID
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the outboundCallers property value. Who may present this number as their outbound caller ID, whatever its inbound routing (ADR 0702). Absent = only the people its routing reaches.
     * @return PhoneNumberOutboundCallers|null
    */
    public function getOutboundCallers(): ?PhoneNumberOutboundCallers {
        return $this->outboundCallers;
    }

    /**
     * Gets the providerId property value. Provider catalog ID
     * @return string|null
    */
    public function getProviderId(): ?string {
        return $this->providerId;
    }

    /**
     * Gets the providerName property value. Number-provider registry slug that sourced this number
     * @return string|null
    */
    public function getProviderName(): ?string {
        return $this->providerName;
    }

    /**
     * Gets the providerOrderId property value. Provider identifier for this number
     * @return string|null
    */
    public function getProviderOrderId(): ?string {
        return $this->providerOrderId;
    }

    /**
     * Gets the smsAgent property value. The agent that answers inbound SMS to this number and its reply mode (ADR 0423). Absent = no agent.
     * @return ChannelAgentBinding|null
    */
    public function getSmsAgent(): ?ChannelAgentBinding {
        return $this->smsAgent;
    }

    /**
     * Gets the smsInbound property value. Can receive SMS
     * @return bool|null
    */
    public function getSmsInbound(): ?bool {
        return $this->smsInbound;
    }

    /**
     * Gets the smsOutboundA2p property value. Can send application-to-person SMS
     * @return bool|null
    */
    public function getSmsOutboundA2p(): ?bool {
        return $this->smsOutboundA2p;
    }

    /**
     * Gets the smsOutboundP2p property value. Can send person-to-person SMS
     * @return bool|null
    */
    public function getSmsOutboundP2p(): ?bool {
        return $this->smsOutboundP2p;
    }

    /**
     * Gets the smsVisibility property value. Who reads new text threads on this number when it is a member's work number (ADR 0704). Absent = private.
     * @return PhoneNumber_smsVisibility|null
    */
    public function getSmsVisibility(): ?PhoneNumber_smsVisibility {
        return $this->smsVisibility;
    }

    /**
     * Gets the status property value. The status property
     * @return PhoneNumber_status|null
    */
    public function getStatus(): ?PhoneNumber_status {
        return $this->status;
    }

    /**
     * Gets the tollFree property value. Persisted toll-free classification. Absent on pre-backfill records.
     * @return bool|null
    */
    public function getTollFree(): ?bool {
        return $this->tollFree;
    }

    /**
     * Gets the type property value. The type property
     * @return PhoneNumber_type|null
    */
    public function getType(): ?PhoneNumber_type {
        return $this->type;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the validatedAt property value. The validatedAt property
     * @return DateTime|null
    */
    public function getValidatedAt(): ?DateTime {
        return $this->validatedAt;
    }

    /**
     * Gets the voice property value. The voice property
     * @return bool|null
    */
    public function getVoice(): ?bool {
        return $this->voice;
    }

    /**
     * Gets the voipDestination property value. VoIP routing destination for inbound calls to this number. Absent = not VoIP-routed.
     * @return VoipDestination|null
    */
    public function getVoipDestination(): ?VoipDestination {
        return $this->voipDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('billing', $this->getBilling());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('countryCode', $this->getCountryCode());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeBooleanValue('fax', $this->getFax());
        $writer->writeEnumValue('funding', $this->getFunding());
        $writer->writeDateTimeValue('fundingLapsedAt', $this->getFundingLapsedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('messagingProviderId', $this->getMessagingProviderId());
        $writer->writeBooleanValue('mms', $this->getMms());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('outboundCallers', $this->getOutboundCallers());
        $writer->writeStringValue('providerId', $this->getProviderId());
        $writer->writeStringValue('providerName', $this->getProviderName());
        $writer->writeStringValue('providerOrderId', $this->getProviderOrderId());
        $writer->writeObjectValue('smsAgent', $this->getSmsAgent());
        $writer->writeBooleanValue('smsInbound', $this->getSmsInbound());
        $writer->writeBooleanValue('smsOutboundA2p', $this->getSmsOutboundA2p());
        $writer->writeBooleanValue('smsOutboundP2p', $this->getSmsOutboundP2p());
        $writer->writeEnumValue('smsVisibility', $this->getSmsVisibility());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeBooleanValue('tollFree', $this->getTollFree());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeDateTimeValue('validatedAt', $this->getValidatedAt());
        $writer->writeBooleanValue('voice', $this->getVoice());
        $writer->writeObjectValue('voipDestination', $this->getVoipDestination());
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
     * Sets the billing property value. From the usage ledger: when the number renews and whether it is past due. Absent for a number with no ledger row (hosted, or not yet delivered).
     * @param PhoneNumberBilling|null $value Value to set for the billing property.
    */
    public function setBilling(?PhoneNumberBilling $value): void {
        $this->billing = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the countryCode property value. The countryCode property
     * @param string|null $value Value to set for the countryCode property.
    */
    public function setCountryCode(?string $value): void {
        $this->countryCode = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the fax property value. The fax property
     * @param bool|null $value Value to set for the fax property.
    */
    public function setFax(?bool $value): void {
        $this->fax = $value;
    }

    /**
     * Sets the funding property value. Who pays for the number: `plan` when the plan includes it, `wallet` when bought from the prepaid balance. Absent reads as `wallet`.
     * @param PhoneNumber_funding|null $value Value to set for the funding property.
    */
    public function setFunding(?PhoneNumber_funding $value): void {
        $this->funding = $value;
    }

    /**
     * Sets the fundingLapsedAt property value. When the plan stopped covering this plan-funded number; it is released once the grace period has passed.
     * @param DateTime|null $value Value to set for the fundingLapsedAt property.
    */
    public function setFundingLapsedAt(?DateTime $value): void {
        $this->fundingLapsedAt = $value;
    }

    /**
     * Sets the id property value. Phone number ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the messagingProviderId property value. Messaging provider override. Absent uses providerId.
     * @param string|null $value Value to set for the messagingProviderId property.
    */
    public function setMessagingProviderId(?string $value): void {
        $this->messagingProviderId = $value;
    }

    /**
     * Sets the mms property value. The mms property
     * @param bool|null $value Value to set for the mms property.
    */
    public function setMms(?bool $value): void {
        $this->mms = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the outboundCallers property value. Who may present this number as their outbound caller ID, whatever its inbound routing (ADR 0702). Absent = only the people its routing reaches.
     * @param PhoneNumberOutboundCallers|null $value Value to set for the outboundCallers property.
    */
    public function setOutboundCallers(?PhoneNumberOutboundCallers $value): void {
        $this->outboundCallers = $value;
    }

    /**
     * Sets the providerId property value. Provider catalog ID
     * @param string|null $value Value to set for the providerId property.
    */
    public function setProviderId(?string $value): void {
        $this->providerId = $value;
    }

    /**
     * Sets the providerName property value. Number-provider registry slug that sourced this number
     * @param string|null $value Value to set for the providerName property.
    */
    public function setProviderName(?string $value): void {
        $this->providerName = $value;
    }

    /**
     * Sets the providerOrderId property value. Provider identifier for this number
     * @param string|null $value Value to set for the providerOrderId property.
    */
    public function setProviderOrderId(?string $value): void {
        $this->providerOrderId = $value;
    }

    /**
     * Sets the smsAgent property value. The agent that answers inbound SMS to this number and its reply mode (ADR 0423). Absent = no agent.
     * @param ChannelAgentBinding|null $value Value to set for the smsAgent property.
    */
    public function setSmsAgent(?ChannelAgentBinding $value): void {
        $this->smsAgent = $value;
    }

    /**
     * Sets the smsInbound property value. Can receive SMS
     * @param bool|null $value Value to set for the smsInbound property.
    */
    public function setSmsInbound(?bool $value): void {
        $this->smsInbound = $value;
    }

    /**
     * Sets the smsOutboundA2p property value. Can send application-to-person SMS
     * @param bool|null $value Value to set for the smsOutboundA2p property.
    */
    public function setSmsOutboundA2p(?bool $value): void {
        $this->smsOutboundA2p = $value;
    }

    /**
     * Sets the smsOutboundP2p property value. Can send person-to-person SMS
     * @param bool|null $value Value to set for the smsOutboundP2p property.
    */
    public function setSmsOutboundP2p(?bool $value): void {
        $this->smsOutboundP2p = $value;
    }

    /**
     * Sets the smsVisibility property value. Who reads new text threads on this number when it is a member's work number (ADR 0704). Absent = private.
     * @param PhoneNumber_smsVisibility|null $value Value to set for the smsVisibility property.
    */
    public function setSmsVisibility(?PhoneNumber_smsVisibility $value): void {
        $this->smsVisibility = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PhoneNumber_status|null $value Value to set for the status property.
    */
    public function setStatus(?PhoneNumber_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tollFree property value. Persisted toll-free classification. Absent on pre-backfill records.
     * @param bool|null $value Value to set for the tollFree property.
    */
    public function setTollFree(?bool $value): void {
        $this->tollFree = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PhoneNumber_type|null $value Value to set for the type property.
    */
    public function setType(?PhoneNumber_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the validatedAt property value. The validatedAt property
     * @param DateTime|null $value Value to set for the validatedAt property.
    */
    public function setValidatedAt(?DateTime $value): void {
        $this->validatedAt = $value;
    }

    /**
     * Sets the voice property value. The voice property
     * @param bool|null $value Value to set for the voice property.
    */
    public function setVoice(?bool $value): void {
        $this->voice = $value;
    }

    /**
     * Sets the voipDestination property value. VoIP routing destination for inbound calls to this number. Absent = not VoIP-routed.
     * @param VoipDestination|null $value Value to set for the voipDestination property.
    */
    public function setVoipDestination(?VoipDestination $value): void {
        $this->voipDestination = $value;
    }

}
