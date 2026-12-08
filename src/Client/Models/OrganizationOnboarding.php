<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationOnboarding implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationSignupAttribution|null $attribution The attribution property
    */
    private ?OrganizationSignupAttribution $attribution = null;
    
    /**
     * @var string|null $clientAppId The client app the organization was registered from, when it is a registered app. For reporting and support; grants nothing.
    */
    private ?string $clientAppId = null;
    
    /**
     * @var DateTime|null $completedAt Written once, idempotently, when every required step of the profile derives complete. Unset while the organization is provisional.
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var OrganizationOnboarding_profile|null $profile The profile property
    */
    private ?OrganizationOnboarding_profile $profile = null;
    
    /**
     * @var OrganizationPurchaseIntent|null $purchaseIntent The purchaseIntent property
    */
    private ?OrganizationPurchaseIntent $purchaseIntent = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * Instantiates a new OrganizationOnboarding and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationOnboarding
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationOnboarding {
        return new OrganizationOnboarding();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attribution property value. The attribution property
     * @return OrganizationSignupAttribution|null
    */
    public function getAttribution(): ?OrganizationSignupAttribution {
        return $this->attribution;
    }

    /**
     * Gets the clientAppId property value. The client app the organization was registered from, when it is a registered app. For reporting and support; grants nothing.
     * @return string|null
    */
    public function getClientAppId(): ?string {
        return $this->clientAppId;
    }

    /**
     * Gets the completedAt property value. Written once, idempotently, when every required step of the profile derives complete. Unset while the organization is provisional.
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attribution' => fn(ParseNode $n) => $o->setAttribution($n->getObjectValue([OrganizationSignupAttribution::class, 'createFromDiscriminatorValue'])),
            'clientAppId' => fn(ParseNode $n) => $o->setClientAppId($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'profile' => fn(ParseNode $n) => $o->setProfile($n->getEnumValue(OrganizationOnboarding_profile::class)),
            'purchaseIntent' => fn(ParseNode $n) => $o->setPurchaseIntent($n->getObjectValue([OrganizationPurchaseIntent::class, 'createFromDiscriminatorValue'])),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the profile property value. The profile property
     * @return OrganizationOnboarding_profile|null
    */
    public function getProfile(): ?OrganizationOnboarding_profile {
        return $this->profile;
    }

    /**
     * Gets the purchaseIntent property value. The purchaseIntent property
     * @return OrganizationPurchaseIntent|null
    */
    public function getPurchaseIntent(): ?OrganizationPurchaseIntent {
        return $this->purchaseIntent;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('attribution', $this->getAttribution());
        $writer->writeStringValue('clientAppId', $this->getClientAppId());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeEnumValue('profile', $this->getProfile());
        $writer->writeObjectValue('purchaseIntent', $this->getPurchaseIntent());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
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
     * Sets the attribution property value. The attribution property
     * @param OrganizationSignupAttribution|null $value Value to set for the attribution property.
    */
    public function setAttribution(?OrganizationSignupAttribution $value): void {
        $this->attribution = $value;
    }

    /**
     * Sets the clientAppId property value. The client app the organization was registered from, when it is a registered app. For reporting and support; grants nothing.
     * @param string|null $value Value to set for the clientAppId property.
    */
    public function setClientAppId(?string $value): void {
        $this->clientAppId = $value;
    }

    /**
     * Sets the completedAt property value. Written once, idempotently, when every required step of the profile derives complete. Unset while the organization is provisional.
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the profile property value. The profile property
     * @param OrganizationOnboarding_profile|null $value Value to set for the profile property.
    */
    public function setProfile(?OrganizationOnboarding_profile $value): void {
        $this->profile = $value;
    }

    /**
     * Sets the purchaseIntent property value. The purchaseIntent property
     * @param OrganizationPurchaseIntent|null $value Value to set for the purchaseIntent property.
    */
    public function setPurchaseIntent(?OrganizationPurchaseIntent $value): void {
        $this->purchaseIntent = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

}
