<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateTenDlcCampaign implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $ageGated The ageGated property
    */
    private ?bool $ageGated = null;
    
    /**
     * @var string|null $brandId A registered brand
    */
    private ?string $brandId = null;
    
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
     * @var string|null $embeddedLinkUrl Required when embeddedLink is true
    */
    private ?string $embeddedLinkUrl = null;
    
    /**
     * @var bool|null $embeddedPhone The embeddedPhone property
    */
    private ?bool $embeddedPhone = null;
    
    /**
     * @var string|null $helpKeywords The helpKeywords property
    */
    private ?string $helpKeywords = null;
    
    /**
     * @var string|null $helpMessage The helpMessage property
    */
    private ?string $helpMessage = null;
    
    /**
     * @var string|null $messageFlow The messageFlow property
    */
    private ?string $messageFlow = null;
    
    /**
     * @var bool|null $numberPooling The numberPooling property
    */
    private ?bool $numberPooling = null;
    
    /**
     * @var string|null $optInKeywords The optInKeywords property
    */
    private ?string $optInKeywords = null;
    
    /**
     * @var string|null $optInMessage The optInMessage property
    */
    private ?string $optInMessage = null;
    
    /**
     * @var CreateTenDlcCampaign_optInProof|null $optInProof The optInProof property
    */
    private ?CreateTenDlcCampaign_optInProof $optInProof = null;
    
    /**
     * @var string|null $optOutKeywords The optOutKeywords property
    */
    private ?string $optOutKeywords = null;
    
    /**
     * @var string|null $optOutMessage The optOutMessage property
    */
    private ?string $optOutMessage = null;
    
    /**
     * @var TenDlcPaymentInput|null $payment Required to submit (not for a draft): how to pay the vetting fee and first month
    */
    private ?TenDlcPaymentInput $payment = null;
    
    /**
     * @var string|null $privacyPolicyUrl The privacyPolicyUrl property
    */
    private ?string $privacyPolicyUrl = null;
    
    /**
     * @var array<string>|null $sampleMessages The sampleMessages property
    */
    private ?array $sampleMessages = null;
    
    /**
     * @var array<CreateTenDlcCampaign_subUseCases>|null $subUseCases Two to five, for the MIXED use case only
    */
    private ?array $subUseCases = null;
    
    /**
     * @var string|null $termsUrl The termsUrl property
    */
    private ?string $termsUrl = null;
    
    /**
     * @var CreateTenDlcCampaign_useCase|null $useCase The useCase property
    */
    private ?CreateTenDlcCampaign_useCase $useCase = null;
    
    /**
     * Instantiates a new CreateTenDlcCampaign and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateTenDlcCampaign
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateTenDlcCampaign {
        return new CreateTenDlcCampaign();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the ageGated property value. The ageGated property
     * @return bool|null
    */
    public function getAgeGated(): ?bool {
        return $this->ageGated;
    }

    /**
     * Gets the brandId property value. A registered brand
     * @return string|null
    */
    public function getBrandId(): ?string {
        return $this->brandId;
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
     * Gets the embeddedLinkUrl property value. Required when embeddedLink is true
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
            'ageGated' => fn(ParseNode $n) => $o->setAgeGated($n->getBooleanValue()),
            'brandId' => fn(ParseNode $n) => $o->setBrandId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'directLending' => fn(ParseNode $n) => $o->setDirectLending($n->getBooleanValue()),
            'embeddedLink' => fn(ParseNode $n) => $o->setEmbeddedLink($n->getBooleanValue()),
            'embeddedLinkUrl' => fn(ParseNode $n) => $o->setEmbeddedLinkUrl($n->getStringValue()),
            'embeddedPhone' => fn(ParseNode $n) => $o->setEmbeddedPhone($n->getBooleanValue()),
            'helpKeywords' => fn(ParseNode $n) => $o->setHelpKeywords($n->getStringValue()),
            'helpMessage' => fn(ParseNode $n) => $o->setHelpMessage($n->getStringValue()),
            'messageFlow' => fn(ParseNode $n) => $o->setMessageFlow($n->getStringValue()),
            'numberPooling' => fn(ParseNode $n) => $o->setNumberPooling($n->getBooleanValue()),
            'optInKeywords' => fn(ParseNode $n) => $o->setOptInKeywords($n->getStringValue()),
            'optInMessage' => fn(ParseNode $n) => $o->setOptInMessage($n->getStringValue()),
            'optInProof' => fn(ParseNode $n) => $o->setOptInProof($n->getObjectValue([CreateTenDlcCampaign_optInProof::class, 'createFromDiscriminatorValue'])),
            'optOutKeywords' => fn(ParseNode $n) => $o->setOptOutKeywords($n->getStringValue()),
            'optOutMessage' => fn(ParseNode $n) => $o->setOptOutMessage($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([TenDlcPaymentInput::class, 'createFromDiscriminatorValue'])),
            'privacyPolicyUrl' => fn(ParseNode $n) => $o->setPrivacyPolicyUrl($n->getStringValue()),
            'sampleMessages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSampleMessages($val);
            },
            'subUseCases' => fn(ParseNode $n) => $o->setSubUseCases($n->getCollectionOfEnumValues(CreateTenDlcCampaign_subUseCases::class)),
            'termsUrl' => fn(ParseNode $n) => $o->setTermsUrl($n->getStringValue()),
            'useCase' => fn(ParseNode $n) => $o->setUseCase($n->getEnumValue(CreateTenDlcCampaign_useCase::class)),
        ];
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
     * Gets the messageFlow property value. The messageFlow property
     * @return string|null
    */
    public function getMessageFlow(): ?string {
        return $this->messageFlow;
    }

    /**
     * Gets the numberPooling property value. The numberPooling property
     * @return bool|null
    */
    public function getNumberPooling(): ?bool {
        return $this->numberPooling;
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
     * @return CreateTenDlcCampaign_optInProof|null
    */
    public function getOptInProof(): ?CreateTenDlcCampaign_optInProof {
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
     * Gets the payment property value. Required to submit (not for a draft): how to pay the vetting fee and first month
     * @return TenDlcPaymentInput|null
    */
    public function getPayment(): ?TenDlcPaymentInput {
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
     * Gets the sampleMessages property value. The sampleMessages property
     * @return array<string>|null
    */
    public function getSampleMessages(): ?array {
        return $this->sampleMessages;
    }

    /**
     * Gets the subUseCases property value. Two to five, for the MIXED use case only
     * @return array<CreateTenDlcCampaign_subUseCases>|null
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
     * Gets the useCase property value. The useCase property
     * @return CreateTenDlcCampaign_useCase|null
    */
    public function getUseCase(): ?CreateTenDlcCampaign_useCase {
        return $this->useCase;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('ageGated', $this->getAgeGated());
        $writer->writeStringValue('brandId', $this->getBrandId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('directLending', $this->getDirectLending());
        $writer->writeBooleanValue('embeddedLink', $this->getEmbeddedLink());
        $writer->writeStringValue('embeddedLinkUrl', $this->getEmbeddedLinkUrl());
        $writer->writeBooleanValue('embeddedPhone', $this->getEmbeddedPhone());
        $writer->writeStringValue('helpKeywords', $this->getHelpKeywords());
        $writer->writeStringValue('helpMessage', $this->getHelpMessage());
        $writer->writeStringValue('messageFlow', $this->getMessageFlow());
        $writer->writeBooleanValue('numberPooling', $this->getNumberPooling());
        $writer->writeStringValue('optInKeywords', $this->getOptInKeywords());
        $writer->writeStringValue('optInMessage', $this->getOptInMessage());
        $writer->writeObjectValue('optInProof', $this->getOptInProof());
        $writer->writeStringValue('optOutKeywords', $this->getOptOutKeywords());
        $writer->writeStringValue('optOutMessage', $this->getOptOutMessage());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('privacyPolicyUrl', $this->getPrivacyPolicyUrl());
        $writer->writeCollectionOfPrimitiveValues('sampleMessages', $this->getSampleMessages());
        $writer->writeCollectionOfEnumValues('subUseCases', $this->getSubUseCases());
        $writer->writeStringValue('termsUrl', $this->getTermsUrl());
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
     * Sets the ageGated property value. The ageGated property
     * @param bool|null $value Value to set for the ageGated property.
    */
    public function setAgeGated(?bool $value): void {
        $this->ageGated = $value;
    }

    /**
     * Sets the brandId property value. A registered brand
     * @param string|null $value Value to set for the brandId property.
    */
    public function setBrandId(?string $value): void {
        $this->brandId = $value;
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
     * Sets the embeddedLinkUrl property value. Required when embeddedLink is true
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
     * Sets the messageFlow property value. The messageFlow property
     * @param string|null $value Value to set for the messageFlow property.
    */
    public function setMessageFlow(?string $value): void {
        $this->messageFlow = $value;
    }

    /**
     * Sets the numberPooling property value. The numberPooling property
     * @param bool|null $value Value to set for the numberPooling property.
    */
    public function setNumberPooling(?bool $value): void {
        $this->numberPooling = $value;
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
     * @param CreateTenDlcCampaign_optInProof|null $value Value to set for the optInProof property.
    */
    public function setOptInProof(?CreateTenDlcCampaign_optInProof $value): void {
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
     * Sets the payment property value. Required to submit (not for a draft): how to pay the vetting fee and first month
     * @param TenDlcPaymentInput|null $value Value to set for the payment property.
    */
    public function setPayment(?TenDlcPaymentInput $value): void {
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
     * Sets the sampleMessages property value. The sampleMessages property
     * @param array<string>|null $value Value to set for the sampleMessages property.
    */
    public function setSampleMessages(?array $value): void {
        $this->sampleMessages = $value;
    }

    /**
     * Sets the subUseCases property value. Two to five, for the MIXED use case only
     * @param array<CreateTenDlcCampaign_subUseCases>|null $value Value to set for the subUseCases property.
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
     * Sets the useCase property value. The useCase property
     * @param CreateTenDlcCampaign_useCase|null $value Value to set for the useCase property.
    */
    public function setUseCase(?CreateTenDlcCampaign_useCase $value): void {
        $this->useCase = $value;
    }

}
