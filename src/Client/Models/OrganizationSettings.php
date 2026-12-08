<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationAdvertisingSettings|null $advertising Advertising-scoped org settings (instant-issue-only ad page feed switch today).
    */
    private ?OrganizationAdvertisingSettings $advertising = null;
    
    /**
     * @var OrganizationAiSettings|null $ai AI-scoped org settings (today: the model providers assistant turns may use).
    */
    private ?OrganizationAiSettings $ai = null;
    
    /**
     * @var OrganizationAssistantSettings|null $assistant Assistant-scoped org settings (today: the org default assistant profile).
    */
    private ?OrganizationAssistantSettings $assistant = null;
    
    /**
     * @var OrganizationBillingSettings|null $billing Billing-scoped org settings (payment-receipt auto-send today; expandable to other billing features).
    */
    private ?OrganizationBillingSettings $billing = null;
    
    /**
     * @var OrganizationCallerIdOverridesSettings|null $callerIdOverrides Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
    */
    private ?OrganizationCallerIdOverridesSettings $callerIdOverrides = null;
    
    /**
     * @var OrganizationCommandCenterSettings|null $commandCenter Canopy attention-feed thresholds in days.
    */
    private ?OrganizationCommandCenterSettings $commandCenter = null;
    
    /**
     * @var OrganizationSettingsContact|null $contact Internal contact user references for sales, support, and billing notifications.
    */
    private ?OrganizationSettingsContact $contact = null;
    
    /**
     * @var OrganizationConversationsSettings|null $conversations Conversations-scoped org settings (copilot knobs today; expandable to other conversation features).
    */
    private ?OrganizationConversationsSettings $conversations = null;
    
    /**
     * @var string|null $currency Default currency code (ISO 4217) for monetary values.
    */
    private ?string $currency = null;
    
    /**
     * @var OrganizationCustomerPortalSettings|null $customerPortal Customer-portal-scoped org settings (onboarding-email auto-send today).
    */
    private ?OrganizationCustomerPortalSettings $customerPortal = null;
    
    /**
     * @var string|null $dateFormat Default date format string for UI and exports.
    */
    private ?string $dateFormat = null;
    
    /**
     * @var OrganizationDialerSettings|null $dialer Embedded dialer feature toggles.
    */
    private ?OrganizationDialerSettings $dialer = null;
    
    /**
     * @var OrganizationEmailDefaults|null $emailDefaults Default outbound email identity templates for the organization.
    */
    private ?OrganizationEmailDefaults $emailDefaults = null;
    
    /**
     * @var OrganizationEngineeringSettings|null $engineering The engineering property
    */
    private ?OrganizationEngineeringSettings $engineering = null;
    
    /**
     * @var OrganizationLiveChatSettings|null $liveChat Live-chat-scoped org settings (today: the default schedule).
    */
    private ?OrganizationLiveChatSettings $liveChat = null;
    
    /**
     * @var string|null $locale Default BCP 47 locale for formatting.
    */
    private ?string $locale = null;
    
    /**
     * @var bool|null $membersMayAddPersonalPlugins Whether members may add personal plugins without an administrator (ADR 0401 decision 10). Default on.
    */
    private ?bool $membersMayAddPersonalPlugins = null;
    
    /**
     * @var OrganizationSchedulingSettings|null $scheduling Scheduling-scoped org settings (today: the default assistant calendar access).
    */
    private ?OrganizationSchedulingSettings $scheduling = null;
    
    /**
     * @var OrganizationTeamChatSettings|null $teamChat Team-chat-scoped org settings (vector indexing opt-in today; expandable to other chat features).
    */
    private ?OrganizationTeamChatSettings $teamChat = null;
    
    /**
     * @var string|null $timezone IANA timezone for the organization (e.g. scheduling and display).
    */
    private ?string $timezone = null;
    
    /**
     * @var OrganizationVoipSettings|null $voip VoIP-scoped org settings (today: the customer-webhook signing secret).
    */
    private ?OrganizationVoipSettings $voip = null;
    
    /**
     * Instantiates a new OrganizationSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMembersMayAddPersonalPlugins(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettings {
        return new OrganizationSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the advertising property value. Advertising-scoped org settings (instant-issue-only ad page feed switch today).
     * @return OrganizationAdvertisingSettings|null
    */
    public function getAdvertising(): ?OrganizationAdvertisingSettings {
        return $this->advertising;
    }

    /**
     * Gets the ai property value. AI-scoped org settings (today: the model providers assistant turns may use).
     * @return OrganizationAiSettings|null
    */
    public function getAi(): ?OrganizationAiSettings {
        return $this->ai;
    }

    /**
     * Gets the assistant property value. Assistant-scoped org settings (today: the org default assistant profile).
     * @return OrganizationAssistantSettings|null
    */
    public function getAssistant(): ?OrganizationAssistantSettings {
        return $this->assistant;
    }

    /**
     * Gets the billing property value. Billing-scoped org settings (payment-receipt auto-send today; expandable to other billing features).
     * @return OrganizationBillingSettings|null
    */
    public function getBilling(): ?OrganizationBillingSettings {
        return $this->billing;
    }

    /**
     * Gets the callerIdOverrides property value. Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
     * @return OrganizationCallerIdOverridesSettings|null
    */
    public function getCallerIdOverrides(): ?OrganizationCallerIdOverridesSettings {
        return $this->callerIdOverrides;
    }

    /**
     * Gets the commandCenter property value. Canopy attention-feed thresholds in days.
     * @return OrganizationCommandCenterSettings|null
    */
    public function getCommandCenter(): ?OrganizationCommandCenterSettings {
        return $this->commandCenter;
    }

    /**
     * Gets the contact property value. Internal contact user references for sales, support, and billing notifications.
     * @return OrganizationSettingsContact|null
    */
    public function getContact(): ?OrganizationSettingsContact {
        return $this->contact;
    }

    /**
     * Gets the conversations property value. Conversations-scoped org settings (copilot knobs today; expandable to other conversation features).
     * @return OrganizationConversationsSettings|null
    */
    public function getConversations(): ?OrganizationConversationsSettings {
        return $this->conversations;
    }

    /**
     * Gets the currency property value. Default currency code (ISO 4217) for monetary values.
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerPortal property value. Customer-portal-scoped org settings (onboarding-email auto-send today).
     * @return OrganizationCustomerPortalSettings|null
    */
    public function getCustomerPortal(): ?OrganizationCustomerPortalSettings {
        return $this->customerPortal;
    }

    /**
     * Gets the dateFormat property value. Default date format string for UI and exports.
     * @return string|null
    */
    public function getDateFormat(): ?string {
        return $this->dateFormat;
    }

    /**
     * Gets the dialer property value. Embedded dialer feature toggles.
     * @return OrganizationDialerSettings|null
    */
    public function getDialer(): ?OrganizationDialerSettings {
        return $this->dialer;
    }

    /**
     * Gets the emailDefaults property value. Default outbound email identity templates for the organization.
     * @return OrganizationEmailDefaults|null
    */
    public function getEmailDefaults(): ?OrganizationEmailDefaults {
        return $this->emailDefaults;
    }

    /**
     * Gets the engineering property value. The engineering property
     * @return OrganizationEngineeringSettings|null
    */
    public function getEngineering(): ?OrganizationEngineeringSettings {
        return $this->engineering;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'advertising' => fn(ParseNode $n) => $o->setAdvertising($n->getObjectValue([OrganizationAdvertisingSettings::class, 'createFromDiscriminatorValue'])),
            'ai' => fn(ParseNode $n) => $o->setAi($n->getObjectValue([OrganizationAiSettings::class, 'createFromDiscriminatorValue'])),
            'assistant' => fn(ParseNode $n) => $o->setAssistant($n->getObjectValue([OrganizationAssistantSettings::class, 'createFromDiscriminatorValue'])),
            'billing' => fn(ParseNode $n) => $o->setBilling($n->getObjectValue([OrganizationBillingSettings::class, 'createFromDiscriminatorValue'])),
            'callerIdOverrides' => fn(ParseNode $n) => $o->setCallerIdOverrides($n->getObjectValue([OrganizationCallerIdOverridesSettings::class, 'createFromDiscriminatorValue'])),
            'commandCenter' => fn(ParseNode $n) => $o->setCommandCenter($n->getObjectValue([OrganizationCommandCenterSettings::class, 'createFromDiscriminatorValue'])),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([OrganizationSettingsContact::class, 'createFromDiscriminatorValue'])),
            'conversations' => fn(ParseNode $n) => $o->setConversations($n->getObjectValue([OrganizationConversationsSettings::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerPortal' => fn(ParseNode $n) => $o->setCustomerPortal($n->getObjectValue([OrganizationCustomerPortalSettings::class, 'createFromDiscriminatorValue'])),
            'dateFormat' => fn(ParseNode $n) => $o->setDateFormat($n->getStringValue()),
            'dialer' => fn(ParseNode $n) => $o->setDialer($n->getObjectValue([OrganizationDialerSettings::class, 'createFromDiscriminatorValue'])),
            'emailDefaults' => fn(ParseNode $n) => $o->setEmailDefaults($n->getObjectValue([OrganizationEmailDefaults::class, 'createFromDiscriminatorValue'])),
            'engineering' => fn(ParseNode $n) => $o->setEngineering($n->getObjectValue([OrganizationEngineeringSettings::class, 'createFromDiscriminatorValue'])),
            'liveChat' => fn(ParseNode $n) => $o->setLiveChat($n->getObjectValue([OrganizationLiveChatSettings::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'membersMayAddPersonalPlugins' => fn(ParseNode $n) => $o->setMembersMayAddPersonalPlugins($n->getBooleanValue()),
            'scheduling' => fn(ParseNode $n) => $o->setScheduling($n->getObjectValue([OrganizationSchedulingSettings::class, 'createFromDiscriminatorValue'])),
            'teamChat' => fn(ParseNode $n) => $o->setTeamChat($n->getObjectValue([OrganizationTeamChatSettings::class, 'createFromDiscriminatorValue'])),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'voip' => fn(ParseNode $n) => $o->setVoip($n->getObjectValue([OrganizationVoipSettings::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the liveChat property value. Live-chat-scoped org settings (today: the default schedule).
     * @return OrganizationLiveChatSettings|null
    */
    public function getLiveChat(): ?OrganizationLiveChatSettings {
        return $this->liveChat;
    }

    /**
     * Gets the locale property value. Default BCP 47 locale for formatting.
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the membersMayAddPersonalPlugins property value. Whether members may add personal plugins without an administrator (ADR 0401 decision 10). Default on.
     * @return bool|null
    */
    public function getMembersMayAddPersonalPlugins(): ?bool {
        return $this->membersMayAddPersonalPlugins;
    }

    /**
     * Gets the scheduling property value. Scheduling-scoped org settings (today: the default assistant calendar access).
     * @return OrganizationSchedulingSettings|null
    */
    public function getScheduling(): ?OrganizationSchedulingSettings {
        return $this->scheduling;
    }

    /**
     * Gets the teamChat property value. Team-chat-scoped org settings (vector indexing opt-in today; expandable to other chat features).
     * @return OrganizationTeamChatSettings|null
    */
    public function getTeamChat(): ?OrganizationTeamChatSettings {
        return $this->teamChat;
    }

    /**
     * Gets the timezone property value. IANA timezone for the organization (e.g. scheduling and display).
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the voip property value. VoIP-scoped org settings (today: the customer-webhook signing secret).
     * @return OrganizationVoipSettings|null
    */
    public function getVoip(): ?OrganizationVoipSettings {
        return $this->voip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('advertising', $this->getAdvertising());
        $writer->writeObjectValue('ai', $this->getAi());
        $writer->writeObjectValue('assistant', $this->getAssistant());
        $writer->writeObjectValue('billing', $this->getBilling());
        $writer->writeObjectValue('callerIdOverrides', $this->getCallerIdOverrides());
        $writer->writeObjectValue('commandCenter', $this->getCommandCenter());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeObjectValue('conversations', $this->getConversations());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('customerPortal', $this->getCustomerPortal());
        $writer->writeStringValue('dateFormat', $this->getDateFormat());
        $writer->writeObjectValue('dialer', $this->getDialer());
        $writer->writeObjectValue('emailDefaults', $this->getEmailDefaults());
        $writer->writeObjectValue('engineering', $this->getEngineering());
        $writer->writeObjectValue('liveChat', $this->getLiveChat());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeBooleanValue('membersMayAddPersonalPlugins', $this->getMembersMayAddPersonalPlugins());
        $writer->writeObjectValue('scheduling', $this->getScheduling());
        $writer->writeObjectValue('teamChat', $this->getTeamChat());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeObjectValue('voip', $this->getVoip());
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
     * Sets the advertising property value. Advertising-scoped org settings (instant-issue-only ad page feed switch today).
     * @param OrganizationAdvertisingSettings|null $value Value to set for the advertising property.
    */
    public function setAdvertising(?OrganizationAdvertisingSettings $value): void {
        $this->advertising = $value;
    }

    /**
     * Sets the ai property value. AI-scoped org settings (today: the model providers assistant turns may use).
     * @param OrganizationAiSettings|null $value Value to set for the ai property.
    */
    public function setAi(?OrganizationAiSettings $value): void {
        $this->ai = $value;
    }

    /**
     * Sets the assistant property value. Assistant-scoped org settings (today: the org default assistant profile).
     * @param OrganizationAssistantSettings|null $value Value to set for the assistant property.
    */
    public function setAssistant(?OrganizationAssistantSettings $value): void {
        $this->assistant = $value;
    }

    /**
     * Sets the billing property value. Billing-scoped org settings (payment-receipt auto-send today; expandable to other billing features).
     * @param OrganizationBillingSettings|null $value Value to set for the billing property.
    */
    public function setBilling(?OrganizationBillingSettings $value): void {
        $this->billing = $value;
    }

    /**
     * Sets the callerIdOverrides property value. Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
     * @param OrganizationCallerIdOverridesSettings|null $value Value to set for the callerIdOverrides property.
    */
    public function setCallerIdOverrides(?OrganizationCallerIdOverridesSettings $value): void {
        $this->callerIdOverrides = $value;
    }

    /**
     * Sets the commandCenter property value. Canopy attention-feed thresholds in days.
     * @param OrganizationCommandCenterSettings|null $value Value to set for the commandCenter property.
    */
    public function setCommandCenter(?OrganizationCommandCenterSettings $value): void {
        $this->commandCenter = $value;
    }

    /**
     * Sets the contact property value. Internal contact user references for sales, support, and billing notifications.
     * @param OrganizationSettingsContact|null $value Value to set for the contact property.
    */
    public function setContact(?OrganizationSettingsContact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the conversations property value. Conversations-scoped org settings (copilot knobs today; expandable to other conversation features).
     * @param OrganizationConversationsSettings|null $value Value to set for the conversations property.
    */
    public function setConversations(?OrganizationConversationsSettings $value): void {
        $this->conversations = $value;
    }

    /**
     * Sets the currency property value. Default currency code (ISO 4217) for monetary values.
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerPortal property value. Customer-portal-scoped org settings (onboarding-email auto-send today).
     * @param OrganizationCustomerPortalSettings|null $value Value to set for the customerPortal property.
    */
    public function setCustomerPortal(?OrganizationCustomerPortalSettings $value): void {
        $this->customerPortal = $value;
    }

    /**
     * Sets the dateFormat property value. Default date format string for UI and exports.
     * @param string|null $value Value to set for the dateFormat property.
    */
    public function setDateFormat(?string $value): void {
        $this->dateFormat = $value;
    }

    /**
     * Sets the dialer property value. Embedded dialer feature toggles.
     * @param OrganizationDialerSettings|null $value Value to set for the dialer property.
    */
    public function setDialer(?OrganizationDialerSettings $value): void {
        $this->dialer = $value;
    }

    /**
     * Sets the emailDefaults property value. Default outbound email identity templates for the organization.
     * @param OrganizationEmailDefaults|null $value Value to set for the emailDefaults property.
    */
    public function setEmailDefaults(?OrganizationEmailDefaults $value): void {
        $this->emailDefaults = $value;
    }

    /**
     * Sets the engineering property value. The engineering property
     * @param OrganizationEngineeringSettings|null $value Value to set for the engineering property.
    */
    public function setEngineering(?OrganizationEngineeringSettings $value): void {
        $this->engineering = $value;
    }

    /**
     * Sets the liveChat property value. Live-chat-scoped org settings (today: the default schedule).
     * @param OrganizationLiveChatSettings|null $value Value to set for the liveChat property.
    */
    public function setLiveChat(?OrganizationLiveChatSettings $value): void {
        $this->liveChat = $value;
    }

    /**
     * Sets the locale property value. Default BCP 47 locale for formatting.
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the membersMayAddPersonalPlugins property value. Whether members may add personal plugins without an administrator (ADR 0401 decision 10). Default on.
     * @param bool|null $value Value to set for the membersMayAddPersonalPlugins property.
    */
    public function setMembersMayAddPersonalPlugins(?bool $value): void {
        $this->membersMayAddPersonalPlugins = $value;
    }

    /**
     * Sets the scheduling property value. Scheduling-scoped org settings (today: the default assistant calendar access).
     * @param OrganizationSchedulingSettings|null $value Value to set for the scheduling property.
    */
    public function setScheduling(?OrganizationSchedulingSettings $value): void {
        $this->scheduling = $value;
    }

    /**
     * Sets the teamChat property value. Team-chat-scoped org settings (vector indexing opt-in today; expandable to other chat features).
     * @param OrganizationTeamChatSettings|null $value Value to set for the teamChat property.
    */
    public function setTeamChat(?OrganizationTeamChatSettings $value): void {
        $this->teamChat = $value;
    }

    /**
     * Sets the timezone property value. IANA timezone for the organization (e.g. scheduling and display).
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the voip property value. VoIP-scoped org settings (today: the customer-webhook signing secret).
     * @param OrganizationVoipSettings|null $value Value to set for the voip property.
    */
    public function setVoip(?OrganizationVoipSettings $value): void {
        $this->voip = $value;
    }

}
