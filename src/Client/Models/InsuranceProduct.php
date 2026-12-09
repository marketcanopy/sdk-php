<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class InsuranceProduct implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt When this record was archived
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this record
    */
    private ?string $archivedBy = null;
    
    /**
     * @var bool|null $autoRenew Whether this product supports auto-renewal via the platform-owned renewal scheduler. When true, the customer-facing checkout surfaces an auto-renew opt-in. Stripe Subscriptions are NOT used; renewals are scheduled by the platform.
    */
    private ?bool $autoRenew = null;
    
    /**
     * @var InsuranceProduct_carrierPricing|null $carrierPricing Per-carrier pricing configuration, keyed by carrierId
    */
    private ?InsuranceProduct_carrierPricing $carrierPricing = null;
    
    /**
     * @var CheckoutSettings|null $checkout Optional override of the ProductTemplate checkout layout (single-step form, inline payment). Resolved product-over-template per flag.
    */
    private ?CheckoutSettings $checkout = null;
    
    /**
     * @var CoverageDates|null $coverageDates Optional override of the ProductTemplate coverage-dates config (effective-date resolution mode + quote validity window). See ADR 0066.
    */
    private ?CoverageDates $coverageDates = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var array<AdditionalFee>|null $defaultAdditionalFees Default fees used when carrier-specific fees not defined
    */
    private ?array $defaultAdditionalFees = null;
    
    /**
     * @var string|null $defaultCurrency Default currency code for all pricing
    */
    private ?string $defaultCurrency = null;
    
    /**
     * @var string|null $defaultTermName Default term name for UI/quote creation (must match a term name if set)
    */
    private ?string $defaultTermName = null;
    
    /**
     * @var string|null $description Optional organization-specific description. If omitted, defaults from template at create time.
    */
    private ?string $description = null;
    
    /**
     * @var DisplaySettings|null $displaySettings Display configuration for quotes, forms, etc.
    */
    private ?DisplaySettings $displaySettings = null;
    
    /**
     * @var DocumentSettings|null $documentSettings Optional override of the ProductTemplate document settings (email delivery + customer-portal visibility + product-specific instructions).
    */
    private ?DocumentSettings $documentSettings = null;
    
    /**
     * @var ProductEmailContent|null $emailContent Optional override of the ProductTemplate email content; each empty section inherits from the template.
    */
    private ?ProductEmailContent $emailContent = null;
    
    /**
     * @var InsuranceProduct_fieldSet|null $fieldSet Populated FieldSet (only when requested via ?populate=fieldSetId). Uses the same shape as public forms fieldSet.
    */
    private ?InsuranceProduct_fieldSet $fieldSet = null;
    
    /**
     * @var string|null $fieldSetId Optional FieldSet ID override. If set, this value is used instead of ProductTemplate.fieldSetId when resolving a derived field set.
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $fulfillmentProfileId Optional product-level override of the template `fulfillmentProfileId`. When set, this FulfillmentProfile FULLY REPLACES the template default for resolving checkout fulfillment options. When `undefined`, the template value is used.
    */
    private ?string $fulfillmentProfileId = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var ProductPricing|null $legacyPricing @deprecated Legacy persisted pricing configuration. Use pricingStrategy, preferredCarrierId, defaultCurrency, defaultAdditionalFees, and carrierPricing instead.
    */
    private ?ProductPricing $legacyPricing = null;
    
    /**
     * @var ProductListingSummaryDto|null $listingSummary Listing summary with coverage amounts and premium indication (public endpoints only)
    */
    private ?ProductListingSummaryDto $listingSummary = null;
    
    /**
     * @var bool|null $lockName When `true`, carrier catalog sync does not overwrite `name` from the catalog unless `name` is unset (omitted, null, or blank). When not strictly `true`, sync keeps `name` aligned with the carrier catalog title. Defaults to not locked for legacy documents.
    */
    private ?bool $lockName = null;
    
    /**
     * @var array<InsuranceProduct_modules>|null $modules Optional module allowlist. If omitted or empty, treat as available to all modules.
    */
    private ?array $modules = null;
    
    /**
     * @var string|null $name Optional organization-specific product name. If omitted, defaults from template at create time.
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId Organization ID (owner org)
    */
    private ?string $organizationId = null;
    
    /**
     * @var InsuranceProduct_preferredCarrierId|null $preferredCarrierId Carrier ID used when pricingStrategy is preferred. Null falls back to lowest pricing.
    */
    private ?InsuranceProduct_preferredCarrierId $preferredCarrierId = null;
    
    /**
     * @var ProductDisplayPricingDto|null $pricing Derived default display pricing for public surfaces. Legacy persisted pricing, when present, is exposed as legacyPricing.
    */
    private ?ProductDisplayPricingDto $pricing = null;
    
    /**
     * @var InsuranceProduct_pricingStrategy|null $pricingStrategy Admin-controlled strategy used to derive the top-level display pricing.
    */
    private ?InsuranceProduct_pricingStrategy $pricingStrategy = null;
    
    /**
     * @var RenewalLeadDays|null $renewalLeadDays Optional override of the ProductTemplate renewal timing (charge and notice lead days); each unset field inherits from the template, then the organization.
    */
    private ?RenewalLeadDays $renewalLeadDays = null;
    
    /**
     * @var string|null $requiredBy Optional regulator or obligee label for display (e.g. state board, county). Generalized beyond surety obligees for future non-bond products.
    */
    private ?string $requiredBy = null;
    
    /**
     * @var string|null $slug URL-friendly unique identifier (lowercase kebab-case)
    */
    private ?string $slug = null;
    
    /**
     * @var ProductSourceRef|null $sourceRef The sourceRef property
    */
    private ?ProductSourceRef $sourceRef = null;
    
    /**
     * @var InsuranceProduct_stateConfig|null $stateConfig Per-state product configuration, keyed by uppercase state code. Currently holds coverage amounts; extensible for future per-state fields (term length, filing requirements, etc.).
    */
    private ?InsuranceProduct_stateConfig $stateConfig = null;
    
    /**
     * @var array<InsuranceProduct_states>|null $states Optional state allowlist. If omitted, treat as all states allowed by template/business rules.
    */
    private ?array $states = null;
    
    /**
     * @var InsuranceProduct_status|null $status The status property
    */
    private ?InsuranceProduct_status $status = null;
    
    /**
     * @var string|null $subtitle Optional variant or form title for bond-finder disambiguation (e.g. Merchants obligation title). Distinct from short `name` (activity) and marketing `description`.
    */
    private ?string $subtitle = null;
    
    /**
     * @var array<InsuranceProduct_supportedFinanceCompanyTypes>|null $supportedFinanceCompanyTypes Optional product-level override of the template `supportedFinanceCompanyTypes`. When defined (including as an empty array), this value FULLY REPLACES the template value — this is an array-typed override, not a merge. Use `[]` to explicitly disable financing for an org. When `undefined`, the template value is used.
    */
    private ?array $supportedFinanceCompanyTypes = null;
    
    /**
     * @var array<string>|null $tagSlugs Slugs of the tags applied to this product's ProductTemplate, sorted alphabetically (public list endpoints only). Surfaced so ad page feeds can label products by their template classification (e.g. auto-dealer-bond).
    */
    private ?array $tagSlugs = null;
    
    /**
     * @var ProductTemplate|null $template Populated ProductTemplate (virtual; not stored on Product)
    */
    private ?ProductTemplate $template = null;
    
    /**
     * @var string|null $templateId ProductTemplate ID (canonical definition)
    */
    private ?string $templateId = null;
    
    /**
     * @var array<ProductTerm>|null $terms Configurable terms for this product (value objects; copied to downstream entities)
    */
    private ?array $terms = null;
    
    /**
     * @var ProductUnderwriting|null $underwriting Underwriting characteristics of the product (e.g. instant approval). Extensible for future underwriting flags.
    */
    private ?ProductUnderwriting $underwriting = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new InsuranceProduct and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoRenew(false);
        $this->setDefaultCurrency('USD');
        $this->setLockName(false);
        $this->setPricingStrategy(new InsuranceProduct_pricingStrategy('lowest'));
        $this->setStatus(new InsuranceProduct_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InsuranceProduct
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InsuranceProduct {
        return new InsuranceProduct();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. When this record was archived
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this record
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
    }

    /**
     * Gets the autoRenew property value. Whether this product supports auto-renewal via the platform-owned renewal scheduler. When true, the customer-facing checkout surfaces an auto-renew opt-in. Stripe Subscriptions are NOT used; renewals are scheduled by the platform.
     * @return bool|null
    */
    public function getAutoRenew(): ?bool {
        return $this->autoRenew;
    }

    /**
     * Gets the carrierPricing property value. Per-carrier pricing configuration, keyed by carrierId
     * @return InsuranceProduct_carrierPricing|null
    */
    public function getCarrierPricing(): ?InsuranceProduct_carrierPricing {
        return $this->carrierPricing;
    }

    /**
     * Gets the checkout property value. Optional override of the ProductTemplate checkout layout (single-step form, inline payment). Resolved product-over-template per flag.
     * @return CheckoutSettings|null
    */
    public function getCheckout(): ?CheckoutSettings {
        return $this->checkout;
    }

    /**
     * Gets the coverageDates property value. Optional override of the ProductTemplate coverage-dates config (effective-date resolution mode + quote validity window). See ADR 0066.
     * @return CoverageDates|null
    */
    public function getCoverageDates(): ?CoverageDates {
        return $this->coverageDates;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the defaultAdditionalFees property value. Default fees used when carrier-specific fees not defined
     * @return array<AdditionalFee>|null
    */
    public function getDefaultAdditionalFees(): ?array {
        return $this->defaultAdditionalFees;
    }

    /**
     * Gets the defaultCurrency property value. Default currency code for all pricing
     * @return string|null
    */
    public function getDefaultCurrency(): ?string {
        return $this->defaultCurrency;
    }

    /**
     * Gets the defaultTermName property value. Default term name for UI/quote creation (must match a term name if set)
     * @return string|null
    */
    public function getDefaultTermName(): ?string {
        return $this->defaultTermName;
    }

    /**
     * Gets the description property value. Optional organization-specific description. If omitted, defaults from template at create time.
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displaySettings property value. Display configuration for quotes, forms, etc.
     * @return DisplaySettings|null
    */
    public function getDisplaySettings(): ?DisplaySettings {
        return $this->displaySettings;
    }

    /**
     * Gets the documentSettings property value. Optional override of the ProductTemplate document settings (email delivery + customer-portal visibility + product-specific instructions).
     * @return DocumentSettings|null
    */
    public function getDocumentSettings(): ?DocumentSettings {
        return $this->documentSettings;
    }

    /**
     * Gets the emailContent property value. Optional override of the ProductTemplate email content; each empty section inherits from the template.
     * @return ProductEmailContent|null
    */
    public function getEmailContent(): ?ProductEmailContent {
        return $this->emailContent;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'autoRenew' => fn(ParseNode $n) => $o->setAutoRenew($n->getBooleanValue()),
            'carrierPricing' => fn(ParseNode $n) => $o->setCarrierPricing($n->getObjectValue([InsuranceProduct_carrierPricing::class, 'createFromDiscriminatorValue'])),
            'checkout' => fn(ParseNode $n) => $o->setCheckout($n->getObjectValue([CheckoutSettings::class, 'createFromDiscriminatorValue'])),
            'coverageDates' => fn(ParseNode $n) => $o->setCoverageDates($n->getObjectValue([CoverageDates::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'defaultAdditionalFees' => fn(ParseNode $n) => $o->setDefaultAdditionalFees($n->getCollectionOfObjectValues([AdditionalFee::class, 'createFromDiscriminatorValue'])),
            'defaultCurrency' => fn(ParseNode $n) => $o->setDefaultCurrency($n->getStringValue()),
            'defaultTermName' => fn(ParseNode $n) => $o->setDefaultTermName($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displaySettings' => fn(ParseNode $n) => $o->setDisplaySettings($n->getObjectValue([DisplaySettings::class, 'createFromDiscriminatorValue'])),
            'documentSettings' => fn(ParseNode $n) => $o->setDocumentSettings($n->getObjectValue([DocumentSettings::class, 'createFromDiscriminatorValue'])),
            'emailContent' => fn(ParseNode $n) => $o->setEmailContent($n->getObjectValue([ProductEmailContent::class, 'createFromDiscriminatorValue'])),
            'fieldSet' => fn(ParseNode $n) => $o->setFieldSet($n->getObjectValue([InsuranceProduct_fieldSet::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'fulfillmentProfileId' => fn(ParseNode $n) => $o->setFulfillmentProfileId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legacyPricing' => fn(ParseNode $n) => $o->setLegacyPricing($n->getObjectValue([ProductPricing::class, 'createFromDiscriminatorValue'])),
            'listingSummary' => fn(ParseNode $n) => $o->setListingSummary($n->getObjectValue([ProductListingSummaryDto::class, 'createFromDiscriminatorValue'])),
            'lockName' => fn(ParseNode $n) => $o->setLockName($n->getBooleanValue()),
            'modules' => fn(ParseNode $n) => $o->setModules($n->getCollectionOfEnumValues(InsuranceProduct_modules::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'preferredCarrierId' => fn(ParseNode $n) => $o->setPreferredCarrierId($n->getObjectValue([InsuranceProduct_preferredCarrierId::class, 'createFromDiscriminatorValue'])),
            'pricing' => fn(ParseNode $n) => $o->setPricing($n->getObjectValue([ProductDisplayPricingDto::class, 'createFromDiscriminatorValue'])),
            'pricingStrategy' => fn(ParseNode $n) => $o->setPricingStrategy($n->getEnumValue(InsuranceProduct_pricingStrategy::class)),
            'renewalLeadDays' => fn(ParseNode $n) => $o->setRenewalLeadDays($n->getObjectValue([RenewalLeadDays::class, 'createFromDiscriminatorValue'])),
            'requiredBy' => fn(ParseNode $n) => $o->setRequiredBy($n->getStringValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([ProductSourceRef::class, 'createFromDiscriminatorValue'])),
            'stateConfig' => fn(ParseNode $n) => $o->setStateConfig($n->getObjectValue([InsuranceProduct_stateConfig::class, 'createFromDiscriminatorValue'])),
            'states' => fn(ParseNode $n) => $o->setStates($n->getCollectionOfEnumValues(InsuranceProduct_states::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(InsuranceProduct_status::class)),
            'subtitle' => fn(ParseNode $n) => $o->setSubtitle($n->getStringValue()),
            'supportedFinanceCompanyTypes' => fn(ParseNode $n) => $o->setSupportedFinanceCompanyTypes($n->getCollectionOfEnumValues(InsuranceProduct_supportedFinanceCompanyTypes::class)),
            'tagSlugs' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTagSlugs($val);
            },
            'template' => fn(ParseNode $n) => $o->setTemplate($n->getObjectValue([ProductTemplate::class, 'createFromDiscriminatorValue'])),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'terms' => fn(ParseNode $n) => $o->setTerms($n->getCollectionOfObjectValues([ProductTerm::class, 'createFromDiscriminatorValue'])),
            'underwriting' => fn(ParseNode $n) => $o->setUnderwriting($n->getObjectValue([ProductUnderwriting::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSet property value. Populated FieldSet (only when requested via ?populate=fieldSetId). Uses the same shape as public forms fieldSet.
     * @return InsuranceProduct_fieldSet|null
    */
    public function getFieldSet(): ?InsuranceProduct_fieldSet {
        return $this->fieldSet;
    }

    /**
     * Gets the fieldSetId property value. Optional FieldSet ID override. If set, this value is used instead of ProductTemplate.fieldSetId when resolving a derived field set.
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the fulfillmentProfileId property value. Optional product-level override of the template `fulfillmentProfileId`. When set, this FulfillmentProfile FULLY REPLACES the template default for resolving checkout fulfillment options. When `undefined`, the template value is used.
     * @return string|null
    */
    public function getFulfillmentProfileId(): ?string {
        return $this->fulfillmentProfileId;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the legacyPricing property value. @deprecated Legacy persisted pricing configuration. Use pricingStrategy, preferredCarrierId, defaultCurrency, defaultAdditionalFees, and carrierPricing instead.
     * @return ProductPricing|null
    */
    public function getLegacyPricing(): ?ProductPricing {
        return $this->legacyPricing;
    }

    /**
     * Gets the listingSummary property value. Listing summary with coverage amounts and premium indication (public endpoints only)
     * @return ProductListingSummaryDto|null
    */
    public function getListingSummary(): ?ProductListingSummaryDto {
        return $this->listingSummary;
    }

    /**
     * Gets the lockName property value. When `true`, carrier catalog sync does not overwrite `name` from the catalog unless `name` is unset (omitted, null, or blank). When not strictly `true`, sync keeps `name` aligned with the carrier catalog title. Defaults to not locked for legacy documents.
     * @return bool|null
    */
    public function getLockName(): ?bool {
        return $this->lockName;
    }

    /**
     * Gets the modules property value. Optional module allowlist. If omitted or empty, treat as available to all modules.
     * @return array<InsuranceProduct_modules>|null
    */
    public function getModules(): ?array {
        return $this->modules;
    }

    /**
     * Gets the name property value. Optional organization-specific product name. If omitted, defaults from template at create time.
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. Organization ID (owner org)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the preferredCarrierId property value. Carrier ID used when pricingStrategy is preferred. Null falls back to lowest pricing.
     * @return InsuranceProduct_preferredCarrierId|null
    */
    public function getPreferredCarrierId(): ?InsuranceProduct_preferredCarrierId {
        return $this->preferredCarrierId;
    }

    /**
     * Gets the pricing property value. Derived default display pricing for public surfaces. Legacy persisted pricing, when present, is exposed as legacyPricing.
     * @return ProductDisplayPricingDto|null
    */
    public function getPricing(): ?ProductDisplayPricingDto {
        return $this->pricing;
    }

    /**
     * Gets the pricingStrategy property value. Admin-controlled strategy used to derive the top-level display pricing.
     * @return InsuranceProduct_pricingStrategy|null
    */
    public function getPricingStrategy(): ?InsuranceProduct_pricingStrategy {
        return $this->pricingStrategy;
    }

    /**
     * Gets the renewalLeadDays property value. Optional override of the ProductTemplate renewal timing (charge and notice lead days); each unset field inherits from the template, then the organization.
     * @return RenewalLeadDays|null
    */
    public function getRenewalLeadDays(): ?RenewalLeadDays {
        return $this->renewalLeadDays;
    }

    /**
     * Gets the requiredBy property value. Optional regulator or obligee label for display (e.g. state board, county). Generalized beyond surety obligees for future non-bond products.
     * @return string|null
    */
    public function getRequiredBy(): ?string {
        return $this->requiredBy;
    }

    /**
     * Gets the slug property value. URL-friendly unique identifier (lowercase kebab-case)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return ProductSourceRef|null
    */
    public function getSourceRef(): ?ProductSourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the stateConfig property value. Per-state product configuration, keyed by uppercase state code. Currently holds coverage amounts; extensible for future per-state fields (term length, filing requirements, etc.).
     * @return InsuranceProduct_stateConfig|null
    */
    public function getStateConfig(): ?InsuranceProduct_stateConfig {
        return $this->stateConfig;
    }

    /**
     * Gets the states property value. Optional state allowlist. If omitted, treat as all states allowed by template/business rules.
     * @return array<InsuranceProduct_states>|null
    */
    public function getStates(): ?array {
        return $this->states;
    }

    /**
     * Gets the status property value. The status property
     * @return InsuranceProduct_status|null
    */
    public function getStatus(): ?InsuranceProduct_status {
        return $this->status;
    }

    /**
     * Gets the subtitle property value. Optional variant or form title for bond-finder disambiguation (e.g. Merchants obligation title). Distinct from short `name` (activity) and marketing `description`.
     * @return string|null
    */
    public function getSubtitle(): ?string {
        return $this->subtitle;
    }

    /**
     * Gets the supportedFinanceCompanyTypes property value. Optional product-level override of the template `supportedFinanceCompanyTypes`. When defined (including as an empty array), this value FULLY REPLACES the template value — this is an array-typed override, not a merge. Use `[]` to explicitly disable financing for an org. When `undefined`, the template value is used.
     * @return array<InsuranceProduct_supportedFinanceCompanyTypes>|null
    */
    public function getSupportedFinanceCompanyTypes(): ?array {
        return $this->supportedFinanceCompanyTypes;
    }

    /**
     * Gets the tagSlugs property value. Slugs of the tags applied to this product's ProductTemplate, sorted alphabetically (public list endpoints only). Surfaced so ad page feeds can label products by their template classification (e.g. auto-dealer-bond).
     * @return array<string>|null
    */
    public function getTagSlugs(): ?array {
        return $this->tagSlugs;
    }

    /**
     * Gets the template property value. Populated ProductTemplate (virtual; not stored on Product)
     * @return ProductTemplate|null
    */
    public function getTemplate(): ?ProductTemplate {
        return $this->template;
    }

    /**
     * Gets the templateId property value. ProductTemplate ID (canonical definition)
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Gets the terms property value. Configurable terms for this product (value objects; copied to downstream entities)
     * @return array<ProductTerm>|null
    */
    public function getTerms(): ?array {
        return $this->terms;
    }

    /**
     * Gets the underwriting property value. Underwriting characteristics of the product (e.g. instant approval). Extensible for future underwriting flags.
     * @return ProductUnderwriting|null
    */
    public function getUnderwriting(): ?ProductUnderwriting {
        return $this->underwriting;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeBooleanValue('autoRenew', $this->getAutoRenew());
        $writer->writeObjectValue('carrierPricing', $this->getCarrierPricing());
        $writer->writeObjectValue('checkout', $this->getCheckout());
        $writer->writeObjectValue('coverageDates', $this->getCoverageDates());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeCollectionOfObjectValues('defaultAdditionalFees', $this->getDefaultAdditionalFees());
        $writer->writeStringValue('defaultCurrency', $this->getDefaultCurrency());
        $writer->writeStringValue('defaultTermName', $this->getDefaultTermName());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('displaySettings', $this->getDisplaySettings());
        $writer->writeObjectValue('documentSettings', $this->getDocumentSettings());
        $writer->writeObjectValue('emailContent', $this->getEmailContent());
        $writer->writeObjectValue('fieldSet', $this->getFieldSet());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('fulfillmentProfileId', $this->getFulfillmentProfileId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('legacyPricing', $this->getLegacyPricing());
        $writer->writeObjectValue('listingSummary', $this->getListingSummary());
        $writer->writeBooleanValue('lockName', $this->getLockName());
        $writer->writeCollectionOfEnumValues('modules', $this->getModules());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('preferredCarrierId', $this->getPreferredCarrierId());
        $writer->writeObjectValue('pricing', $this->getPricing());
        $writer->writeEnumValue('pricingStrategy', $this->getPricingStrategy());
        $writer->writeObjectValue('renewalLeadDays', $this->getRenewalLeadDays());
        $writer->writeStringValue('requiredBy', $this->getRequiredBy());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeObjectValue('stateConfig', $this->getStateConfig());
        $writer->writeCollectionOfEnumValues('states', $this->getStates());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('subtitle', $this->getSubtitle());
        $writer->writeCollectionOfEnumValues('supportedFinanceCompanyTypes', $this->getSupportedFinanceCompanyTypes());
        $writer->writeCollectionOfPrimitiveValues('tagSlugs', $this->getTagSlugs());
        $writer->writeObjectValue('template', $this->getTemplate());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeCollectionOfObjectValues('terms', $this->getTerms());
        $writer->writeObjectValue('underwriting', $this->getUnderwriting());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the archivedAt property value. When this record was archived
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this record
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
    }

    /**
     * Sets the autoRenew property value. Whether this product supports auto-renewal via the platform-owned renewal scheduler. When true, the customer-facing checkout surfaces an auto-renew opt-in. Stripe Subscriptions are NOT used; renewals are scheduled by the platform.
     * @param bool|null $value Value to set for the autoRenew property.
    */
    public function setAutoRenew(?bool $value): void {
        $this->autoRenew = $value;
    }

    /**
     * Sets the carrierPricing property value. Per-carrier pricing configuration, keyed by carrierId
     * @param InsuranceProduct_carrierPricing|null $value Value to set for the carrierPricing property.
    */
    public function setCarrierPricing(?InsuranceProduct_carrierPricing $value): void {
        $this->carrierPricing = $value;
    }

    /**
     * Sets the checkout property value. Optional override of the ProductTemplate checkout layout (single-step form, inline payment). Resolved product-over-template per flag.
     * @param CheckoutSettings|null $value Value to set for the checkout property.
    */
    public function setCheckout(?CheckoutSettings $value): void {
        $this->checkout = $value;
    }

    /**
     * Sets the coverageDates property value. Optional override of the ProductTemplate coverage-dates config (effective-date resolution mode + quote validity window). See ADR 0066.
     * @param CoverageDates|null $value Value to set for the coverageDates property.
    */
    public function setCoverageDates(?CoverageDates $value): void {
        $this->coverageDates = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the defaultAdditionalFees property value. Default fees used when carrier-specific fees not defined
     * @param array<AdditionalFee>|null $value Value to set for the defaultAdditionalFees property.
    */
    public function setDefaultAdditionalFees(?array $value): void {
        $this->defaultAdditionalFees = $value;
    }

    /**
     * Sets the defaultCurrency property value. Default currency code for all pricing
     * @param string|null $value Value to set for the defaultCurrency property.
    */
    public function setDefaultCurrency(?string $value): void {
        $this->defaultCurrency = $value;
    }

    /**
     * Sets the defaultTermName property value. Default term name for UI/quote creation (must match a term name if set)
     * @param string|null $value Value to set for the defaultTermName property.
    */
    public function setDefaultTermName(?string $value): void {
        $this->defaultTermName = $value;
    }

    /**
     * Sets the description property value. Optional organization-specific description. If omitted, defaults from template at create time.
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displaySettings property value. Display configuration for quotes, forms, etc.
     * @param DisplaySettings|null $value Value to set for the displaySettings property.
    */
    public function setDisplaySettings(?DisplaySettings $value): void {
        $this->displaySettings = $value;
    }

    /**
     * Sets the documentSettings property value. Optional override of the ProductTemplate document settings (email delivery + customer-portal visibility + product-specific instructions).
     * @param DocumentSettings|null $value Value to set for the documentSettings property.
    */
    public function setDocumentSettings(?DocumentSettings $value): void {
        $this->documentSettings = $value;
    }

    /**
     * Sets the emailContent property value. Optional override of the ProductTemplate email content; each empty section inherits from the template.
     * @param ProductEmailContent|null $value Value to set for the emailContent property.
    */
    public function setEmailContent(?ProductEmailContent $value): void {
        $this->emailContent = $value;
    }

    /**
     * Sets the fieldSet property value. Populated FieldSet (only when requested via ?populate=fieldSetId). Uses the same shape as public forms fieldSet.
     * @param InsuranceProduct_fieldSet|null $value Value to set for the fieldSet property.
    */
    public function setFieldSet(?InsuranceProduct_fieldSet $value): void {
        $this->fieldSet = $value;
    }

    /**
     * Sets the fieldSetId property value. Optional FieldSet ID override. If set, this value is used instead of ProductTemplate.fieldSetId when resolving a derived field set.
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the fulfillmentProfileId property value. Optional product-level override of the template `fulfillmentProfileId`. When set, this FulfillmentProfile FULLY REPLACES the template default for resolving checkout fulfillment options. When `undefined`, the template value is used.
     * @param string|null $value Value to set for the fulfillmentProfileId property.
    */
    public function setFulfillmentProfileId(?string $value): void {
        $this->fulfillmentProfileId = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the legacyPricing property value. @deprecated Legacy persisted pricing configuration. Use pricingStrategy, preferredCarrierId, defaultCurrency, defaultAdditionalFees, and carrierPricing instead.
     * @param ProductPricing|null $value Value to set for the legacyPricing property.
    */
    public function setLegacyPricing(?ProductPricing $value): void {
        $this->legacyPricing = $value;
    }

    /**
     * Sets the listingSummary property value. Listing summary with coverage amounts and premium indication (public endpoints only)
     * @param ProductListingSummaryDto|null $value Value to set for the listingSummary property.
    */
    public function setListingSummary(?ProductListingSummaryDto $value): void {
        $this->listingSummary = $value;
    }

    /**
     * Sets the lockName property value. When `true`, carrier catalog sync does not overwrite `name` from the catalog unless `name` is unset (omitted, null, or blank). When not strictly `true`, sync keeps `name` aligned with the carrier catalog title. Defaults to not locked for legacy documents.
     * @param bool|null $value Value to set for the lockName property.
    */
    public function setLockName(?bool $value): void {
        $this->lockName = $value;
    }

    /**
     * Sets the modules property value. Optional module allowlist. If omitted or empty, treat as available to all modules.
     * @param array<InsuranceProduct_modules>|null $value Value to set for the modules property.
    */
    public function setModules(?array $value): void {
        $this->modules = $value;
    }

    /**
     * Sets the name property value. Optional organization-specific product name. If omitted, defaults from template at create time.
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (owner org)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the preferredCarrierId property value. Carrier ID used when pricingStrategy is preferred. Null falls back to lowest pricing.
     * @param InsuranceProduct_preferredCarrierId|null $value Value to set for the preferredCarrierId property.
    */
    public function setPreferredCarrierId(?InsuranceProduct_preferredCarrierId $value): void {
        $this->preferredCarrierId = $value;
    }

    /**
     * Sets the pricing property value. Derived default display pricing for public surfaces. Legacy persisted pricing, when present, is exposed as legacyPricing.
     * @param ProductDisplayPricingDto|null $value Value to set for the pricing property.
    */
    public function setPricing(?ProductDisplayPricingDto $value): void {
        $this->pricing = $value;
    }

    /**
     * Sets the pricingStrategy property value. Admin-controlled strategy used to derive the top-level display pricing.
     * @param InsuranceProduct_pricingStrategy|null $value Value to set for the pricingStrategy property.
    */
    public function setPricingStrategy(?InsuranceProduct_pricingStrategy $value): void {
        $this->pricingStrategy = $value;
    }

    /**
     * Sets the renewalLeadDays property value. Optional override of the ProductTemplate renewal timing (charge and notice lead days); each unset field inherits from the template, then the organization.
     * @param RenewalLeadDays|null $value Value to set for the renewalLeadDays property.
    */
    public function setRenewalLeadDays(?RenewalLeadDays $value): void {
        $this->renewalLeadDays = $value;
    }

    /**
     * Sets the requiredBy property value. Optional regulator or obligee label for display (e.g. state board, county). Generalized beyond surety obligees for future non-bond products.
     * @param string|null $value Value to set for the requiredBy property.
    */
    public function setRequiredBy(?string $value): void {
        $this->requiredBy = $value;
    }

    /**
     * Sets the slug property value. URL-friendly unique identifier (lowercase kebab-case)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param ProductSourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?ProductSourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the stateConfig property value. Per-state product configuration, keyed by uppercase state code. Currently holds coverage amounts; extensible for future per-state fields (term length, filing requirements, etc.).
     * @param InsuranceProduct_stateConfig|null $value Value to set for the stateConfig property.
    */
    public function setStateConfig(?InsuranceProduct_stateConfig $value): void {
        $this->stateConfig = $value;
    }

    /**
     * Sets the states property value. Optional state allowlist. If omitted, treat as all states allowed by template/business rules.
     * @param array<InsuranceProduct_states>|null $value Value to set for the states property.
    */
    public function setStates(?array $value): void {
        $this->states = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param InsuranceProduct_status|null $value Value to set for the status property.
    */
    public function setStatus(?InsuranceProduct_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subtitle property value. Optional variant or form title for bond-finder disambiguation (e.g. Merchants obligation title). Distinct from short `name` (activity) and marketing `description`.
     * @param string|null $value Value to set for the subtitle property.
    */
    public function setSubtitle(?string $value): void {
        $this->subtitle = $value;
    }

    /**
     * Sets the supportedFinanceCompanyTypes property value. Optional product-level override of the template `supportedFinanceCompanyTypes`. When defined (including as an empty array), this value FULLY REPLACES the template value — this is an array-typed override, not a merge. Use `[]` to explicitly disable financing for an org. When `undefined`, the template value is used.
     * @param array<InsuranceProduct_supportedFinanceCompanyTypes>|null $value Value to set for the supportedFinanceCompanyTypes property.
    */
    public function setSupportedFinanceCompanyTypes(?array $value): void {
        $this->supportedFinanceCompanyTypes = $value;
    }

    /**
     * Sets the tagSlugs property value. Slugs of the tags applied to this product's ProductTemplate, sorted alphabetically (public list endpoints only). Surfaced so ad page feeds can label products by their template classification (e.g. auto-dealer-bond).
     * @param array<string>|null $value Value to set for the tagSlugs property.
    */
    public function setTagSlugs(?array $value): void {
        $this->tagSlugs = $value;
    }

    /**
     * Sets the template property value. Populated ProductTemplate (virtual; not stored on Product)
     * @param ProductTemplate|null $value Value to set for the template property.
    */
    public function setTemplate(?ProductTemplate $value): void {
        $this->template = $value;
    }

    /**
     * Sets the templateId property value. ProductTemplate ID (canonical definition)
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the terms property value. Configurable terms for this product (value objects; copied to downstream entities)
     * @param array<ProductTerm>|null $value Value to set for the terms property.
    */
    public function setTerms(?array $value): void {
        $this->terms = $value;
    }

    /**
     * Sets the underwriting property value. Underwriting characteristics of the product (e.g. instant approval). Extensible for future underwriting flags.
     * @param ProductUnderwriting|null $value Value to set for the underwriting property.
    */
    public function setUnderwriting(?ProductUnderwriting $value): void {
        $this->underwriting = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

}
