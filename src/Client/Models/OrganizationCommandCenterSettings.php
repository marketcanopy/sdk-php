<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationCommandCenterSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var OrganizationCommandCenterSettings_accessFloor|null $accessFloor The accessFloor property
    */
    private ?OrganizationCommandCenterSettings_accessFloor $accessFloor = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationCommandCenterAutoRules|null $autoRules The autoRules property
    */
    private ?OrganizationCommandCenterAutoRules $autoRules = null;
    
    /**
     * @var OrganizationBriefSettings|null $brief The brief property
    */
    private ?OrganizationBriefSettings $brief = null;
    
    /**
     * @var OrganizationBrowserAgentSettings|null $browserAgent The browserAgent property
    */
    private ?OrganizationBrowserAgentSettings $browserAgent = null;
    
    /**
     * @var array<string>|null $cardKindsDisabled Card kinds an administrator turned off for everyone in the organization (ADR 0514 decision 4). Off-only: a kind listed here is hidden whatever a person chose.
    */
    private ?array $cardKindsDisabled = null;
    
    /**
     * @var ObjectId|null $clientProfileId Platform operator only: the external assistant profile that answers every business's clients in the client app's Ask Canopy (ADR 0666 decision 5 as amended 2026-12-06). Unset hides Ask Canopy for every client. Ignored in any other organization.
    */
    private ?ObjectId $clientProfileId = null;
    
    /**
     * @var float|null $invoiceUnpaidDays An open invoice sent longer ago than this many days is unpaid.
    */
    private ?float $invoiceUnpaidDays = null;
    
    /**
     * @var float|null $leadUntouchedDays A lead assigned to me with no activity for this many days is untouched.
    */
    private ?float $leadUntouchedDays = null;
    
    /**
     * @var ObjectId|null $profileId The assistant profile Canopy runs for this organization when a person has not selected one (ADR 0310 decision 1).
    */
    private ?ObjectId $profileId = null;
    
    /**
     * @var OrganizationProjectsCeilings|null $projects The projects property
    */
    private ?OrganizationProjectsCeilings $projects = null;
    
    /**
     * @var float|null $quoteAwaitingCustomerDays A quote sent longer ago than this many days is awaiting the customer.
    */
    private ?float $quoteAwaitingCustomerDays = null;
    
    /**
     * Instantiates a new OrganizationCommandCenterSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setInvoiceUnpaidDays(14);
        $this->setLeadUntouchedDays(3);
        $this->setQuoteAwaitingCustomerDays(5);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCommandCenterSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCommandCenterSettings {
        return new OrganizationCommandCenterSettings();
    }

    /**
     * Gets the accessFloor property value. The accessFloor property
     * @return OrganizationCommandCenterSettings_accessFloor|null
    */
    public function getAccessFloor(): ?OrganizationCommandCenterSettings_accessFloor {
        return $this->accessFloor;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoRules property value. The autoRules property
     * @return OrganizationCommandCenterAutoRules|null
    */
    public function getAutoRules(): ?OrganizationCommandCenterAutoRules {
        return $this->autoRules;
    }

    /**
     * Gets the brief property value. The brief property
     * @return OrganizationBriefSettings|null
    */
    public function getBrief(): ?OrganizationBriefSettings {
        return $this->brief;
    }

    /**
     * Gets the browserAgent property value. The browserAgent property
     * @return OrganizationBrowserAgentSettings|null
    */
    public function getBrowserAgent(): ?OrganizationBrowserAgentSettings {
        return $this->browserAgent;
    }

    /**
     * Gets the cardKindsDisabled property value. Card kinds an administrator turned off for everyone in the organization (ADR 0514 decision 4). Off-only: a kind listed here is hidden whatever a person chose.
     * @return array<string>|null
    */
    public function getCardKindsDisabled(): ?array {
        return $this->cardKindsDisabled;
    }

    /**
     * Gets the clientProfileId property value. Platform operator only: the external assistant profile that answers every business's clients in the client app's Ask Canopy (ADR 0666 decision 5 as amended 2026-12-06). Unset hides Ask Canopy for every client. Ignored in any other organization.
     * @return ObjectId|null
    */
    public function getClientProfileId(): ?ObjectId {
        return $this->clientProfileId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessFloor' => fn(ParseNode $n) => $o->setAccessFloor($n->getEnumValue(OrganizationCommandCenterSettings_accessFloor::class)),
            'autoRules' => fn(ParseNode $n) => $o->setAutoRules($n->getObjectValue([OrganizationCommandCenterAutoRules::class, 'createFromDiscriminatorValue'])),
            'brief' => fn(ParseNode $n) => $o->setBrief($n->getObjectValue([OrganizationBriefSettings::class, 'createFromDiscriminatorValue'])),
            'browserAgent' => fn(ParseNode $n) => $o->setBrowserAgent($n->getObjectValue([OrganizationBrowserAgentSettings::class, 'createFromDiscriminatorValue'])),
            'cardKindsDisabled' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCardKindsDisabled($val);
            },
            'clientProfileId' => fn(ParseNode $n) => $o->setClientProfileId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'invoiceUnpaidDays' => fn(ParseNode $n) => $o->setInvoiceUnpaidDays($n->getFloatValue()),
            'leadUntouchedDays' => fn(ParseNode $n) => $o->setLeadUntouchedDays($n->getFloatValue()),
            'profileId' => fn(ParseNode $n) => $o->setProfileId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'projects' => fn(ParseNode $n) => $o->setProjects($n->getObjectValue([OrganizationProjectsCeilings::class, 'createFromDiscriminatorValue'])),
            'quoteAwaitingCustomerDays' => fn(ParseNode $n) => $o->setQuoteAwaitingCustomerDays($n->getFloatValue()),
        ];
    }

    /**
     * Gets the invoiceUnpaidDays property value. An open invoice sent longer ago than this many days is unpaid.
     * @return float|null
    */
    public function getInvoiceUnpaidDays(): ?float {
        return $this->invoiceUnpaidDays;
    }

    /**
     * Gets the leadUntouchedDays property value. A lead assigned to me with no activity for this many days is untouched.
     * @return float|null
    */
    public function getLeadUntouchedDays(): ?float {
        return $this->leadUntouchedDays;
    }

    /**
     * Gets the profileId property value. The assistant profile Canopy runs for this organization when a person has not selected one (ADR 0310 decision 1).
     * @return ObjectId|null
    */
    public function getProfileId(): ?ObjectId {
        return $this->profileId;
    }

    /**
     * Gets the projects property value. The projects property
     * @return OrganizationProjectsCeilings|null
    */
    public function getProjects(): ?OrganizationProjectsCeilings {
        return $this->projects;
    }

    /**
     * Gets the quoteAwaitingCustomerDays property value. A quote sent longer ago than this many days is awaiting the customer.
     * @return float|null
    */
    public function getQuoteAwaitingCustomerDays(): ?float {
        return $this->quoteAwaitingCustomerDays;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('accessFloor', $this->getAccessFloor());
        $writer->writeObjectValue('autoRules', $this->getAutoRules());
        $writer->writeObjectValue('brief', $this->getBrief());
        $writer->writeObjectValue('browserAgent', $this->getBrowserAgent());
        $writer->writeCollectionOfPrimitiveValues('cardKindsDisabled', $this->getCardKindsDisabled());
        $writer->writeObjectValue('clientProfileId', $this->getClientProfileId());
        $writer->writeFloatValue('invoiceUnpaidDays', $this->getInvoiceUnpaidDays());
        $writer->writeFloatValue('leadUntouchedDays', $this->getLeadUntouchedDays());
        $writer->writeObjectValue('profileId', $this->getProfileId());
        $writer->writeObjectValue('projects', $this->getProjects());
        $writer->writeFloatValue('quoteAwaitingCustomerDays', $this->getQuoteAwaitingCustomerDays());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessFloor property value. The accessFloor property
     * @param OrganizationCommandCenterSettings_accessFloor|null $value Value to set for the accessFloor property.
    */
    public function setAccessFloor(?OrganizationCommandCenterSettings_accessFloor $value): void {
        $this->accessFloor = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the autoRules property value. The autoRules property
     * @param OrganizationCommandCenterAutoRules|null $value Value to set for the autoRules property.
    */
    public function setAutoRules(?OrganizationCommandCenterAutoRules $value): void {
        $this->autoRules = $value;
    }

    /**
     * Sets the brief property value. The brief property
     * @param OrganizationBriefSettings|null $value Value to set for the brief property.
    */
    public function setBrief(?OrganizationBriefSettings $value): void {
        $this->brief = $value;
    }

    /**
     * Sets the browserAgent property value. The browserAgent property
     * @param OrganizationBrowserAgentSettings|null $value Value to set for the browserAgent property.
    */
    public function setBrowserAgent(?OrganizationBrowserAgentSettings $value): void {
        $this->browserAgent = $value;
    }

    /**
     * Sets the cardKindsDisabled property value. Card kinds an administrator turned off for everyone in the organization (ADR 0514 decision 4). Off-only: a kind listed here is hidden whatever a person chose.
     * @param array<string>|null $value Value to set for the cardKindsDisabled property.
    */
    public function setCardKindsDisabled(?array $value): void {
        $this->cardKindsDisabled = $value;
    }

    /**
     * Sets the clientProfileId property value. Platform operator only: the external assistant profile that answers every business's clients in the client app's Ask Canopy (ADR 0666 decision 5 as amended 2026-12-06). Unset hides Ask Canopy for every client. Ignored in any other organization.
     * @param ObjectId|null $value Value to set for the clientProfileId property.
    */
    public function setClientProfileId(?ObjectId $value): void {
        $this->clientProfileId = $value;
    }

    /**
     * Sets the invoiceUnpaidDays property value. An open invoice sent longer ago than this many days is unpaid.
     * @param float|null $value Value to set for the invoiceUnpaidDays property.
    */
    public function setInvoiceUnpaidDays(?float $value): void {
        $this->invoiceUnpaidDays = $value;
    }

    /**
     * Sets the leadUntouchedDays property value. A lead assigned to me with no activity for this many days is untouched.
     * @param float|null $value Value to set for the leadUntouchedDays property.
    */
    public function setLeadUntouchedDays(?float $value): void {
        $this->leadUntouchedDays = $value;
    }

    /**
     * Sets the profileId property value. The assistant profile Canopy runs for this organization when a person has not selected one (ADR 0310 decision 1).
     * @param ObjectId|null $value Value to set for the profileId property.
    */
    public function setProfileId(?ObjectId $value): void {
        $this->profileId = $value;
    }

    /**
     * Sets the projects property value. The projects property
     * @param OrganizationProjectsCeilings|null $value Value to set for the projects property.
    */
    public function setProjects(?OrganizationProjectsCeilings $value): void {
        $this->projects = $value;
    }

    /**
     * Sets the quoteAwaitingCustomerDays property value. A quote sent longer ago than this many days is awaiting the customer.
     * @param float|null $value Value to set for the quoteAwaitingCustomerDays property.
    */
    public function setQuoteAwaitingCustomerDays(?float $value): void {
        $this->quoteAwaitingCustomerDays = $value;
    }

}
