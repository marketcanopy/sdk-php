<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class TenDlcCampaign implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $adminMessage The adminMessage property
    */
    private ?string $adminMessage = null;
    
    /**
     * @var bool|null $ageGated The ageGated property
    */
    private ?bool $ageGated = null;
    
    /**
     * @var string|null $brandId The brandId property
    */
    private ?string $brandId = null;
    
    /**
     * @var string|null $brandName The brandName property
    */
    private ?string $brandName = null;
    
    /**
     * @var array<TenDlcCarrierReview>|null $carriers The carriers property
    */
    private ?array $carriers = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $directLending The directLending property
    */
    private ?bool $directLending = null;
    
    /**
     * @var bool|null $embeddedLink The embeddedLink property
    */
    private ?bool $embeddedLink = null;
    
    /**
     * @var string|null $embeddedLinkUrl The embeddedLinkUrl property
    */
    private ?string $embeddedLinkUrl = null;
    
    /**
     * @var bool|null $embeddedPhone The embeddedPhone property
    */
    private ?bool $embeddedPhone = null;
    
    /**
     * @var TenDlcCampaign_flags|null $flags Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
    */
    private ?TenDlcCampaign_flags $flags = null;
    
    /**
     * @var string|null $helpKeywords The helpKeywords property
    */
    private ?string $helpKeywords = null;
    
    /**
     * @var string|null $helpMessage The helpMessage property
    */
    private ?string $helpMessage = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $messageFlow The messageFlow property
    */
    private ?string $messageFlow = null;
    
    /**
     * @var float|null $monthlyFeeCents The monthlyFeeCents property
    */
    private ?float $monthlyFeeCents = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var bool|null $numberPooling The numberPooling property
    */
    private ?bool $numberPooling = null;
    
    /**
     * @var array<TenDlcCampaignNumber>|null $numbers The numbers property
    */
    private ?array $numbers = null;
    
    /**
     * @var string|null $optInKeywords The optInKeywords property
    */
    private ?string $optInKeywords = null;
    
    /**
     * @var string|null $optInMessage The optInMessage property
    */
    private ?string $optInMessage = null;
    
    /**
     * @var TenDlcCampaign_optInProof|null $optInProof The optInProof property
    */
    private ?TenDlcCampaign_optInProof $optInProof = null;
    
    /**
     * @var string|null $optOutKeywords The optOutKeywords property
    */
    private ?string $optOutKeywords = null;
    
    /**
     * @var string|null $optOutMessage The optOutMessage property
    */
    private ?string $optOutMessage = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * @var TenDlcCampaign_payment|null $payment The payment property
    */
    private ?TenDlcCampaign_payment $payment = null;
    
    /**
     * @var string|null $privacyPolicyUrl The privacyPolicyUrl property
    */
    private ?string $privacyPolicyUrl = null;
    
    /**
     * @var TenDlcCampaign_registration|null $registration Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
    */
    private ?TenDlcCampaign_registration $registration = null;
    
    /**
     * @var TenDlcCampaign_rejection|null $rejection The rejection property
    */
    private ?TenDlcCampaign_rejection $rejection = null;
    
    /**
     * @var array<string>|null $sampleMessages The sampleMessages property
    */
    private ?array $sampleMessages = null;
    
    /**
     * @var TenDlcCampaign_status|null $status The status property
    */
    private ?TenDlcCampaign_status $status = null;
    
    /**
     * @var string|null $submittedAt The submittedAt property
    */
    private ?string $submittedAt = null;
    
    /**
     * @var array<TenDlcCampaign_subUseCases>|null $subUseCases The subUseCases property
    */
    private ?array $subUseCases = null;
    
    /**
     * @var string|null $termsUrl The termsUrl property
    */
    private ?string $termsUrl = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var TenDlcCampaign_useCase|null $useCase The useCase property
    */
    private ?TenDlcCampaign_useCase $useCase = null;
    
    /**
     * Instantiates a new TenDlcCampaign and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcCampaign
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcCampaign {
        return new TenDlcCampaign();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the adminMessage property value. The adminMessage property
     * @return string|null
    */
    public function getAdminMessage(): ?string {
        return $this->adminMessage;
    }

    /**
     * Gets the ageGated property value. The ageGated property
     * @return bool|null
    */
    public function getAgeGated(): ?bool {
        return $this->ageGated;
    }

    /**
     * Gets the brandId property value. The brandId property
     * @return string|null
    */
    public function getBrandId(): ?string {
        return $this->brandId;
    }

    /**
     * Gets the brandName property value. The brandName property
     * @return string|null
    */
    public function getBrandName(): ?string {
        return $this->brandName;
    }

    /**
     * Gets the carriers property value. The carriers property
     * @return array<TenDlcCarrierReview>|null
    */
    public function getCarriers(): ?array {
        return $this->carriers;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the directLending property value. The directLending property
     * @return bool|null
    */
    public function getDirectLending(): ?bool {
        return $this->directLending;
    }

    /**
     * Gets the embeddedLink property value. The embeddedLink property
     * @return bool|null
    */
    public function getEmbeddedLink(): ?bool {
        return $this->embeddedLink;
    }

    /**
     * Gets the embeddedLinkUrl property value. The embeddedLinkUrl property
     * @return string|null
    */
    public function getEmbeddedLinkUrl(): ?string {
        return $this->embeddedLinkUrl;
    }

    /**
     * Gets the embeddedPhone property value. The embeddedPhone property
     * @return bool|null
    */
    public function getEmbeddedPhone(): ?bool {
        return $this->embeddedPhone;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'adminMessage' => fn(ParseNode $n) => $o->setAdminMessage($n->getStringValue()),
            'ageGated' => fn(ParseNode $n) => $o->setAgeGated($n->getBooleanValue()),
            'brandId' => fn(ParseNode $n) => $o->setBrandId($n->getStringValue()),
            'brandName' => fn(ParseNode $n) => $o->setBrandName($n->getStringValue()),
            'carriers' => fn(ParseNode $n) => $o->setCarriers($n->getCollectionOfObjectValues([TenDlcCarrierReview::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'directLending' => fn(ParseNode $n) => $o->setDirectLending($n->getBooleanValue()),
            'embeddedLink' => fn(ParseNode $n) => $o->setEmbeddedLink($n->getBooleanValue()),
            'embeddedLinkUrl' => fn(ParseNode $n) => $o->setEmbeddedLinkUrl($n->getStringValue()),
            'embeddedPhone' => fn(ParseNode $n) => $o->setEmbeddedPhone($n->getBooleanValue()),
            'flags' => fn(ParseNode $n) => $o->setFlags($n->getObjectValue([TenDlcCampaign_flags::class, 'createFromDiscriminatorValue'])),
            'helpKeywords' => fn(ParseNode $n) => $o->setHelpKeywords($n->getStringValue()),
            'helpMessage' => fn(ParseNode $n) => $o->setHelpMessage($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'messageFlow' => fn(ParseNode $n) => $o->setMessageFlow($n->getStringValue()),
            'monthlyFeeCents' => fn(ParseNode $n) => $o->setMonthlyFeeCents($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'numberPooling' => fn(ParseNode $n) => $o->setNumberPooling($n->getBooleanValue()),
            'numbers' => fn(ParseNode $n) => $o->setNumbers($n->getCollectionOfObjectValues([TenDlcCampaignNumber::class, 'createFromDiscriminatorValue'])),
            'optInKeywords' => fn(ParseNode $n) => $o->setOptInKeywords($n->getStringValue()),
            'optInMessage' => fn(ParseNode $n) => $o->setOptInMessage($n->getStringValue()),
            'optInProof' => fn(ParseNode $n) => $o->setOptInProof($n->getObjectValue([TenDlcCampaign_optInProof::class, 'createFromDiscriminatorValue'])),
            'optOutKeywords' => fn(ParseNode $n) => $o->setOptOutKeywords($n->getStringValue()),
            'optOutMessage' => fn(ParseNode $n) => $o->setOptOutMessage($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([TenDlcCampaign_payment::class, 'createFromDiscriminatorValue'])),
            'privacyPolicyUrl' => fn(ParseNode $n) => $o->setPrivacyPolicyUrl($n->getStringValue()),
            'registration' => fn(ParseNode $n) => $o->setRegistration($n->getObjectValue([TenDlcCampaign_registration::class, 'createFromDiscriminatorValue'])),
            'rejection' => fn(ParseNode $n) => $o->setRejection($n->getObjectValue([TenDlcCampaign_rejection::class, 'createFromDiscriminatorValue'])),
            'sampleMessages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSampleMessages($val);
            },
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TenDlcCampaign_status::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getStringValue()),
            'subUseCases' => fn(ParseNode $n) => $o->setSubUseCases($n->getCollectionOfEnumValues(TenDlcCampaign_subUseCases::class)),
            'termsUrl' => fn(ParseNode $n) => $o->setTermsUrl($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'useCase' => fn(ParseNode $n) => $o->setUseCase($n->getEnumValue(TenDlcCampaign_useCase::class)),
        ];
    }

    /**
     * Gets the flags property value. Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
     * @return TenDlcCampaign_flags|null
    */
    public function getFlags(): ?TenDlcCampaign_flags {
        return $this->flags;
    }

    /**
     * Gets the helpKeywords property value. The helpKeywords property
     * @return string|null
    */
    public function getHelpKeywords(): ?string {
        return $this->helpKeywords;
    }

    /**
     * Gets the helpMessage property value. The helpMessage property
     * @return string|null
    */
    public function getHelpMessage(): ?string {
        return $this->helpMessage;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the messageFlow property value. The messageFlow property
     * @return string|null
    */
    public function getMessageFlow(): ?string {
        return $this->messageFlow;
    }

    /**
     * Gets the monthlyFeeCents property value. The monthlyFeeCents property
     * @return float|null
    */
    public function getMonthlyFeeCents(): ?float {
        return $this->monthlyFeeCents;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the numberPooling property value. The numberPooling property
     * @return bool|null
    */
    public function getNumberPooling(): ?bool {
        return $this->numberPooling;
    }

    /**
     * Gets the numbers property value. The numbers property
     * @return array<TenDlcCampaignNumber>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
    }

    /**
     * Gets the optInKeywords property value. The optInKeywords property
     * @return string|null
    */
    public function getOptInKeywords(): ?string {
        return $this->optInKeywords;
    }

    /**
     * Gets the optInMessage property value. The optInMessage property
     * @return string|null
    */
    public function getOptInMessage(): ?string {
        return $this->optInMessage;
    }

    /**
     * Gets the optInProof property value. The optInProof property
     * @return TenDlcCampaign_optInProof|null
    */
    public function getOptInProof(): ?TenDlcCampaign_optInProof {
        return $this->optInProof;
    }

    /**
     * Gets the optOutKeywords property value. The optOutKeywords property
     * @return string|null
    */
    public function getOptOutKeywords(): ?string {
        return $this->optOutKeywords;
    }

    /**
     * Gets the optOutMessage property value. The optOutMessage property
     * @return string|null
    */
    public function getOptOutMessage(): ?string {
        return $this->optOutMessage;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. The organizationName property
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the payment property value. The payment property
     * @return TenDlcCampaign_payment|null
    */
    public function getPayment(): ?TenDlcCampaign_payment {
        return $this->payment;
    }

    /**
     * Gets the privacyPolicyUrl property value. The privacyPolicyUrl property
     * @return string|null
    */
    public function getPrivacyPolicyUrl(): ?string {
        return $this->privacyPolicyUrl;
    }

    /**
     * Gets the registration property value. Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
     * @return TenDlcCampaign_registration|null
    */
    public function getRegistration(): ?TenDlcCampaign_registration {
        return $this->registration;
    }

    /**
     * Gets the rejection property value. The rejection property
     * @return TenDlcCampaign_rejection|null
    */
    public function getRejection(): ?TenDlcCampaign_rejection {
        return $this->rejection;
    }

    /**
     * Gets the sampleMessages property value. The sampleMessages property
     * @return array<string>|null
    */
    public function getSampleMessages(): ?array {
        return $this->sampleMessages;
    }

    /**
     * Gets the status property value. The status property
     * @return TenDlcCampaign_status|null
    */
    public function getStatus(): ?TenDlcCampaign_status {
        return $this->status;
    }

    /**
     * Gets the submittedAt property value. The submittedAt property
     * @return string|null
    */
    public function getSubmittedAt(): ?string {
        return $this->submittedAt;
    }

    /**
     * Gets the subUseCases property value. The subUseCases property
     * @return array<TenDlcCampaign_subUseCases>|null
    */
    public function getSubUseCases(): ?array {
        return $this->subUseCases;
    }

    /**
     * Gets the termsUrl property value. The termsUrl property
     * @return string|null
    */
    public function getTermsUrl(): ?string {
        return $this->termsUrl;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the useCase property value. The useCase property
     * @return TenDlcCampaign_useCase|null
    */
    public function getUseCase(): ?TenDlcCampaign_useCase {
        return $this->useCase;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('adminMessage', $this->getAdminMessage());
        $writer->writeBooleanValue('ageGated', $this->getAgeGated());
        $writer->writeStringValue('brandId', $this->getBrandId());
        $writer->writeStringValue('brandName', $this->getBrandName());
        $writer->writeCollectionOfObjectValues('carriers', $this->getCarriers());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('directLending', $this->getDirectLending());
        $writer->writeBooleanValue('embeddedLink', $this->getEmbeddedLink());
        $writer->writeStringValue('embeddedLinkUrl', $this->getEmbeddedLinkUrl());
        $writer->writeBooleanValue('embeddedPhone', $this->getEmbeddedPhone());
        $writer->writeObjectValue('flags', $this->getFlags());
        $writer->writeStringValue('helpKeywords', $this->getHelpKeywords());
        $writer->writeStringValue('helpMessage', $this->getHelpMessage());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('messageFlow', $this->getMessageFlow());
        $writer->writeFloatValue('monthlyFeeCents', $this->getMonthlyFeeCents());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeBooleanValue('numberPooling', $this->getNumberPooling());
        $writer->writeCollectionOfObjectValues('numbers', $this->getNumbers());
        $writer->writeStringValue('optInKeywords', $this->getOptInKeywords());
        $writer->writeStringValue('optInMessage', $this->getOptInMessage());
        $writer->writeObjectValue('optInProof', $this->getOptInProof());
        $writer->writeStringValue('optOutKeywords', $this->getOptOutKeywords());
        $writer->writeStringValue('optOutMessage', $this->getOptOutMessage());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('privacyPolicyUrl', $this->getPrivacyPolicyUrl());
        $writer->writeObjectValue('registration', $this->getRegistration());
        $writer->writeObjectValue('rejection', $this->getRejection());
        $writer->writeCollectionOfPrimitiveValues('sampleMessages', $this->getSampleMessages());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('submittedAt', $this->getSubmittedAt());
        $writer->writeCollectionOfEnumValues('subUseCases', $this->getSubUseCases());
        $writer->writeStringValue('termsUrl', $this->getTermsUrl());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeEnumValue('useCase', $this->getUseCase());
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
     * Sets the adminMessage property value. The adminMessage property
     * @param string|null $value Value to set for the adminMessage property.
    */
    public function setAdminMessage(?string $value): void {
        $this->adminMessage = $value;
    }

    /**
     * Sets the ageGated property value. The ageGated property
     * @param bool|null $value Value to set for the ageGated property.
    */
    public function setAgeGated(?bool $value): void {
        $this->ageGated = $value;
    }

    /**
     * Sets the brandId property value. The brandId property
     * @param string|null $value Value to set for the brandId property.
    */
    public function setBrandId(?string $value): void {
        $this->brandId = $value;
    }

    /**
     * Sets the brandName property value. The brandName property
     * @param string|null $value Value to set for the brandName property.
    */
    public function setBrandName(?string $value): void {
        $this->brandName = $value;
    }

    /**
     * Sets the carriers property value. The carriers property
     * @param array<TenDlcCarrierReview>|null $value Value to set for the carriers property.
    */
    public function setCarriers(?array $value): void {
        $this->carriers = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the directLending property value. The directLending property
     * @param bool|null $value Value to set for the directLending property.
    */
    public function setDirectLending(?bool $value): void {
        $this->directLending = $value;
    }

    /**
     * Sets the embeddedLink property value. The embeddedLink property
     * @param bool|null $value Value to set for the embeddedLink property.
    */
    public function setEmbeddedLink(?bool $value): void {
        $this->embeddedLink = $value;
    }

    /**
     * Sets the embeddedLinkUrl property value. The embeddedLinkUrl property
     * @param string|null $value Value to set for the embeddedLinkUrl property.
    */
    public function setEmbeddedLinkUrl(?string $value): void {
        $this->embeddedLinkUrl = $value;
    }

    /**
     * Sets the embeddedPhone property value. The embeddedPhone property
     * @param bool|null $value Value to set for the embeddedPhone property.
    */
    public function setEmbeddedPhone(?bool $value): void {
        $this->embeddedPhone = $value;
    }

    /**
     * Sets the flags property value. Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
     * @param TenDlcCampaign_flags|null $value Value to set for the flags property.
    */
    public function setFlags(?TenDlcCampaign_flags $value): void {
        $this->flags = $value;
    }

    /**
     * Sets the helpKeywords property value. The helpKeywords property
     * @param string|null $value Value to set for the helpKeywords property.
    */
    public function setHelpKeywords(?string $value): void {
        $this->helpKeywords = $value;
    }

    /**
     * Sets the helpMessage property value. The helpMessage property
     * @param string|null $value Value to set for the helpMessage property.
    */
    public function setHelpMessage(?string $value): void {
        $this->helpMessage = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the messageFlow property value. The messageFlow property
     * @param string|null $value Value to set for the messageFlow property.
    */
    public function setMessageFlow(?string $value): void {
        $this->messageFlow = $value;
    }

    /**
     * Sets the monthlyFeeCents property value. The monthlyFeeCents property
     * @param float|null $value Value to set for the monthlyFeeCents property.
    */
    public function setMonthlyFeeCents(?float $value): void {
        $this->monthlyFeeCents = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the numberPooling property value. The numberPooling property
     * @param bool|null $value Value to set for the numberPooling property.
    */
    public function setNumberPooling(?bool $value): void {
        $this->numberPooling = $value;
    }

    /**
     * Sets the numbers property value. The numbers property
     * @param array<TenDlcCampaignNumber>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the optInKeywords property value. The optInKeywords property
     * @param string|null $value Value to set for the optInKeywords property.
    */
    public function setOptInKeywords(?string $value): void {
        $this->optInKeywords = $value;
    }

    /**
     * Sets the optInMessage property value. The optInMessage property
     * @param string|null $value Value to set for the optInMessage property.
    */
    public function setOptInMessage(?string $value): void {
        $this->optInMessage = $value;
    }

    /**
     * Sets the optInProof property value. The optInProof property
     * @param TenDlcCampaign_optInProof|null $value Value to set for the optInProof property.
    */
    public function setOptInProof(?TenDlcCampaign_optInProof $value): void {
        $this->optInProof = $value;
    }

    /**
     * Sets the optOutKeywords property value. The optOutKeywords property
     * @param string|null $value Value to set for the optOutKeywords property.
    */
    public function setOptOutKeywords(?string $value): void {
        $this->optOutKeywords = $value;
    }

    /**
     * Sets the optOutMessage property value. The optOutMessage property
     * @param string|null $value Value to set for the optOutMessage property.
    */
    public function setOptOutMessage(?string $value): void {
        $this->optOutMessage = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. The organizationName property
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the payment property value. The payment property
     * @param TenDlcCampaign_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?TenDlcCampaign_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the privacyPolicyUrl property value. The privacyPolicyUrl property
     * @param string|null $value Value to set for the privacyPolicyUrl property.
    */
    public function setPrivacyPolicyUrl(?string $value): void {
        $this->privacyPolicyUrl = $value;
    }

    /**
     * Sets the registration property value. Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
     * @param TenDlcCampaign_registration|null $value Value to set for the registration property.
    */
    public function setRegistration(?TenDlcCampaign_registration $value): void {
        $this->registration = $value;
    }

    /**
     * Sets the rejection property value. The rejection property
     * @param TenDlcCampaign_rejection|null $value Value to set for the rejection property.
    */
    public function setRejection(?TenDlcCampaign_rejection $value): void {
        $this->rejection = $value;
    }

    /**
     * Sets the sampleMessages property value. The sampleMessages property
     * @param array<string>|null $value Value to set for the sampleMessages property.
    */
    public function setSampleMessages(?array $value): void {
        $this->sampleMessages = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TenDlcCampaign_status|null $value Value to set for the status property.
    */
    public function setStatus(?TenDlcCampaign_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submittedAt property value. The submittedAt property
     * @param string|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?string $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the subUseCases property value. The subUseCases property
     * @param array<TenDlcCampaign_subUseCases>|null $value Value to set for the subUseCases property.
    */
    public function setSubUseCases(?array $value): void {
        $this->subUseCases = $value;
    }

    /**
     * Sets the termsUrl property value. The termsUrl property
     * @param string|null $value Value to set for the termsUrl property.
    */
    public function setTermsUrl(?string $value): void {
        $this->termsUrl = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the useCase property value. The useCase property
     * @param TenDlcCampaign_useCase|null $value Value to set for the useCase property.
    */
    public function setUseCase(?TenDlcCampaign_useCase $value): void {
        $this->useCase = $value;
    }

}
