<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationCustomerPortalSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoSendOnboardingEmail When true, customer accounts auto-provisioned by automation (e.g. quote acceptance) are sent an onboarding/invite email. Off by default until operators opt in; explicit portal invites always send regardless.
    */
    private ?bool $autoSendOnboardingEmail = null;
    
    /**
     * @var OrganizationCustomerPortalSettings_reminderDocumentDelivery|null $reminderDocumentDelivery How documents attached to portal reminders are delivered on reminder emails: attached as files, or as expiring download links (same choice as product document delivery).
    */
    private ?OrganizationCustomerPortalSettings_reminderDocumentDelivery $reminderDocumentDelivery = null;
    
    /**
     * Instantiates a new OrganizationCustomerPortalSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoSendOnboardingEmail(false);
        $this->setReminderDocumentDelivery(new OrganizationCustomerPortalSettings_reminderDocumentDelivery('attach_document'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCustomerPortalSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCustomerPortalSettings {
        return new OrganizationCustomerPortalSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoSendOnboardingEmail property value. When true, customer accounts auto-provisioned by automation (e.g. quote acceptance) are sent an onboarding/invite email. Off by default until operators opt in; explicit portal invites always send regardless.
     * @return bool|null
    */
    public function getAutoSendOnboardingEmail(): ?bool {
        return $this->autoSendOnboardingEmail;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoSendOnboardingEmail' => fn(ParseNode $n) => $o->setAutoSendOnboardingEmail($n->getBooleanValue()),
            'reminderDocumentDelivery' => fn(ParseNode $n) => $o->setReminderDocumentDelivery($n->getEnumValue(OrganizationCustomerPortalSettings_reminderDocumentDelivery::class)),
        ];
    }

    /**
     * Gets the reminderDocumentDelivery property value. How documents attached to portal reminders are delivered on reminder emails: attached as files, or as expiring download links (same choice as product document delivery).
     * @return OrganizationCustomerPortalSettings_reminderDocumentDelivery|null
    */
    public function getReminderDocumentDelivery(): ?OrganizationCustomerPortalSettings_reminderDocumentDelivery {
        return $this->reminderDocumentDelivery;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoSendOnboardingEmail', $this->getAutoSendOnboardingEmail());
        $writer->writeEnumValue('reminderDocumentDelivery', $this->getReminderDocumentDelivery());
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
     * Sets the autoSendOnboardingEmail property value. When true, customer accounts auto-provisioned by automation (e.g. quote acceptance) are sent an onboarding/invite email. Off by default until operators opt in; explicit portal invites always send regardless.
     * @param bool|null $value Value to set for the autoSendOnboardingEmail property.
    */
    public function setAutoSendOnboardingEmail(?bool $value): void {
        $this->autoSendOnboardingEmail = $value;
    }

    /**
     * Sets the reminderDocumentDelivery property value. How documents attached to portal reminders are delivered on reminder emails: attached as files, or as expiring download links (same choice as product document delivery).
     * @param OrganizationCustomerPortalSettings_reminderDocumentDelivery|null $value Value to set for the reminderDocumentDelivery property.
    */
    public function setReminderDocumentDelivery(?OrganizationCustomerPortalSettings_reminderDocumentDelivery $value): void {
        $this->reminderDocumentDelivery = $value;
    }

}
