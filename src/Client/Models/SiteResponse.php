<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SiteResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt The archivedAt property
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this site
    */
    private ?string $archivedBy = null;
    
    /**
     * @var SiteBlogResponse|null $blog The blog served on this site (ADR 0400 decision 4)
    */
    private ?SiteBlogResponse $blog = null;
    
    /**
     * @var string|null $bookingUrl Optional URL used to book demos for this site
    */
    private ?string $bookingUrl = null;
    
    /**
     * @var SiteBrandResponse|null $brand The brand property
    */
    private ?SiteBrandResponse $brand = null;
    
    /**
     * @var SiteChatResponse|null $chat Optional chat configuration for this site
    */
    private ?SiteChatResponse $chat = null;
    
    /**
     * @var SiteCheckoutResponse|null $checkout Checkout flow display configuration for this site
    */
    private ?SiteCheckoutResponse $checkout = null;
    
    /**
     * @var SiteConsentResponse|null $consent The consent property
    */
    private ?SiteConsentResponse $consent = null;
    
    /**
     * @var SiteContentResponse|null $content Where the site's pages come from; absent means template (ADR 0618 decision 4)
    */
    private ?SiteContentResponse $content = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var SiteDefaultsResponse|null $defaults Default IDs/settings for this site
    */
    private ?SiteDefaultsResponse $defaults = null;
    
    /**
     * @var SiteDisclosuresResponse|null $disclosures Optional disclosures to show on the site
    */
    private ?SiteDisclosuresResponse $disclosures = null;
    
    /**
     * @var SiteDomainResponse|null $domain Marketing / landing hostname configuration
    */
    private ?SiteDomainResponse $domain = null;
    
    /**
     * @var SiteHelpdeskResponse|null $helpdesk The helpdesk served on this site as its help center (ADR 0400 decision 12)
    */
    private ?SiteHelpdeskResponse $helpdesk = null;
    
    /**
     * @var SiteHostingResponse|null $hosting The hosting property
    */
    private ?SiteHostingResponse $hosting = null;
    
    /**
     * @var string|null $id Site ID
    */
    private ?string $id = null;
    
    /**
     * @var SiteIndexNowRunResponse|null $lastIndexNowRun Status of the most recent IndexNow re-submission run
    */
    private ?SiteIndexNowRunResponse $lastIndexNowRun = null;
    
    /**
     * @var DateTime|null $lastIndexNowSubmittedAt Watermark for IndexNow submissions (last run start time). Null means never submitted.
    */
    private ?DateTime $lastIndexNowSubmittedAt = null;
    
    /**
     * @var SiteLegalResponse|null $legal Optional legal links (privacy policy / terms of service)
    */
    private ?SiteLegalResponse $legal = null;
    
    /**
     * @var array<SiteResponse_linesOfBusiness>|null $linesOfBusiness Lines of business this site serves. Empty means all lines.
    */
    private ?array $linesOfBusiness = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var SiteDomainResponse|null $portalDomain Customer apply wizard (portal) hostname configuration
    */
    private ?SiteDomainResponse $portalDomain = null;
    
    /**
     * @var array<string>|null $portalDomains Allowed portal hostnames for auth redirects (hostname only; protocol/port/path excluded).
    */
    private ?array $portalDomains = null;
    
    /**
     * @var PostApplicationFlow|null $postApplicationFlow Default post-application flow configuration for this site (reused from Forms DTO)
    */
    private ?PostApplicationFlow $postApplicationFlow = null;
    
    /**
     * @var string|null $primaryHost The primaryHost property
    */
    private ?string $primaryHost = null;
    
    /**
     * @var array<SiteRedirectResponse>|null $redirects The redirects property
    */
    private ?array $redirects = null;
    
    /**
     * @var SiteRepositoryResponse|null $repository The repository property
    */
    private ?SiteRepositoryResponse $repository = null;
    
    /**
     * @var SiteRoutingResponse|null $routing The routing property
    */
    private ?SiteRoutingResponse $routing = null;
    
    /**
     * @var SiteSeoResponse|null $seo The seo property
    */
    private ?SiteSeoResponse $seo = null;
    
    /**
     * @var SiteResponse_serving|null $serving Read-only serving state, the same values as GET /v1/sites/:id/hosting; null when the site answers not found. Absent on public reads.
    */
    private ?SiteResponse_serving $serving = null;
    
    /**
     * @var SiteResponse_siteType|null $siteType The siteType property
    */
    private ?SiteResponse_siteType $siteType = null;
    
    /**
     * @var string|null $slug Unique slug (lowercase, 3-50 chars, alnum + hyphen)
    */
    private ?string $slug = null;
    
    /**
     * @var SiteResponse_status|null $status The status property
    */
    private ?SiteResponse_status $status = null;
    
    /**
     * @var string|null $templateId The templateId property
    */
    private ?string $templateId = null;
    
    /**
     * @var SiteTrackingResponse|null $tracking Optional analytics/tag-management configuration
    */
    private ?SiteTrackingResponse $tracking = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new SiteResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteResponse {
        return new SiteResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. The archivedAt property
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this site
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
    }

    /**
     * Gets the blog property value. The blog served on this site (ADR 0400 decision 4)
     * @return SiteBlogResponse|null
    */
    public function getBlog(): ?SiteBlogResponse {
        return $this->blog;
    }

    /**
     * Gets the bookingUrl property value. Optional URL used to book demos for this site
     * @return string|null
    */
    public function getBookingUrl(): ?string {
        return $this->bookingUrl;
    }

    /**
     * Gets the brand property value. The brand property
     * @return SiteBrandResponse|null
    */
    public function getBrand(): ?SiteBrandResponse {
        return $this->brand;
    }

    /**
     * Gets the chat property value. Optional chat configuration for this site
     * @return SiteChatResponse|null
    */
    public function getChat(): ?SiteChatResponse {
        return $this->chat;
    }

    /**
     * Gets the checkout property value. Checkout flow display configuration for this site
     * @return SiteCheckoutResponse|null
    */
    public function getCheckout(): ?SiteCheckoutResponse {
        return $this->checkout;
    }

    /**
     * Gets the consent property value. The consent property
     * @return SiteConsentResponse|null
    */
    public function getConsent(): ?SiteConsentResponse {
        return $this->consent;
    }

    /**
     * Gets the content property value. Where the site's pages come from; absent means template (ADR 0618 decision 4)
     * @return SiteContentResponse|null
    */
    public function getContent(): ?SiteContentResponse {
        return $this->content;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the defaults property value. Default IDs/settings for this site
     * @return SiteDefaultsResponse|null
    */
    public function getDefaults(): ?SiteDefaultsResponse {
        return $this->defaults;
    }

    /**
     * Gets the disclosures property value. Optional disclosures to show on the site
     * @return SiteDisclosuresResponse|null
    */
    public function getDisclosures(): ?SiteDisclosuresResponse {
        return $this->disclosures;
    }

    /**
     * Gets the domain property value. Marketing / landing hostname configuration
     * @return SiteDomainResponse|null
    */
    public function getDomain(): ?SiteDomainResponse {
        return $this->domain;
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
            'blog' => fn(ParseNode $n) => $o->setBlog($n->getObjectValue([SiteBlogResponse::class, 'createFromDiscriminatorValue'])),
            'bookingUrl' => fn(ParseNode $n) => $o->setBookingUrl($n->getStringValue()),
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([SiteBrandResponse::class, 'createFromDiscriminatorValue'])),
            'chat' => fn(ParseNode $n) => $o->setChat($n->getObjectValue([SiteChatResponse::class, 'createFromDiscriminatorValue'])),
            'checkout' => fn(ParseNode $n) => $o->setCheckout($n->getObjectValue([SiteCheckoutResponse::class, 'createFromDiscriminatorValue'])),
            'consent' => fn(ParseNode $n) => $o->setConsent($n->getObjectValue([SiteConsentResponse::class, 'createFromDiscriminatorValue'])),
            'content' => fn(ParseNode $n) => $o->setContent($n->getObjectValue([SiteContentResponse::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'defaults' => fn(ParseNode $n) => $o->setDefaults($n->getObjectValue([SiteDefaultsResponse::class, 'createFromDiscriminatorValue'])),
            'disclosures' => fn(ParseNode $n) => $o->setDisclosures($n->getObjectValue([SiteDisclosuresResponse::class, 'createFromDiscriminatorValue'])),
            'domain' => fn(ParseNode $n) => $o->setDomain($n->getObjectValue([SiteDomainResponse::class, 'createFromDiscriminatorValue'])),
            'helpdesk' => fn(ParseNode $n) => $o->setHelpdesk($n->getObjectValue([SiteHelpdeskResponse::class, 'createFromDiscriminatorValue'])),
            'hosting' => fn(ParseNode $n) => $o->setHosting($n->getObjectValue([SiteHostingResponse::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastIndexNowRun' => fn(ParseNode $n) => $o->setLastIndexNowRun($n->getObjectValue([SiteIndexNowRunResponse::class, 'createFromDiscriminatorValue'])),
            'lastIndexNowSubmittedAt' => fn(ParseNode $n) => $o->setLastIndexNowSubmittedAt($n->getDateTimeValue()),
            'legal' => fn(ParseNode $n) => $o->setLegal($n->getObjectValue([SiteLegalResponse::class, 'createFromDiscriminatorValue'])),
            'linesOfBusiness' => fn(ParseNode $n) => $o->setLinesOfBusiness($n->getCollectionOfEnumValues(SiteResponse_linesOfBusiness::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'portalDomain' => fn(ParseNode $n) => $o->setPortalDomain($n->getObjectValue([SiteDomainResponse::class, 'createFromDiscriminatorValue'])),
            'portalDomains' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPortalDomains($val);
            },
            'postApplicationFlow' => fn(ParseNode $n) => $o->setPostApplicationFlow($n->getObjectValue([PostApplicationFlow::class, 'createFromDiscriminatorValue'])),
            'primaryHost' => fn(ParseNode $n) => $o->setPrimaryHost($n->getStringValue()),
            'redirects' => fn(ParseNode $n) => $o->setRedirects($n->getCollectionOfObjectValues([SiteRedirectResponse::class, 'createFromDiscriminatorValue'])),
            'repository' => fn(ParseNode $n) => $o->setRepository($n->getObjectValue([SiteRepositoryResponse::class, 'createFromDiscriminatorValue'])),
            'routing' => fn(ParseNode $n) => $o->setRouting($n->getObjectValue([SiteRoutingResponse::class, 'createFromDiscriminatorValue'])),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([SiteSeoResponse::class, 'createFromDiscriminatorValue'])),
            'serving' => fn(ParseNode $n) => $o->setServing($n->getObjectValue([SiteResponse_serving::class, 'createFromDiscriminatorValue'])),
            'siteType' => fn(ParseNode $n) => $o->setSiteType($n->getEnumValue(SiteResponse_siteType::class)),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SiteResponse_status::class)),
            'templateId' => fn(ParseNode $n) => $o->setTemplateId($n->getStringValue()),
            'tracking' => fn(ParseNode $n) => $o->setTracking($n->getObjectValue([SiteTrackingResponse::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the helpdesk property value. The helpdesk served on this site as its help center (ADR 0400 decision 12)
     * @return SiteHelpdeskResponse|null
    */
    public function getHelpdesk(): ?SiteHelpdeskResponse {
        return $this->helpdesk;
    }

    /**
     * Gets the hosting property value. The hosting property
     * @return SiteHostingResponse|null
    */
    public function getHosting(): ?SiteHostingResponse {
        return $this->hosting;
    }

    /**
     * Gets the id property value. Site ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastIndexNowRun property value. Status of the most recent IndexNow re-submission run
     * @return SiteIndexNowRunResponse|null
    */
    public function getLastIndexNowRun(): ?SiteIndexNowRunResponse {
        return $this->lastIndexNowRun;
    }

    /**
     * Gets the lastIndexNowSubmittedAt property value. Watermark for IndexNow submissions (last run start time). Null means never submitted.
     * @return DateTime|null
    */
    public function getLastIndexNowSubmittedAt(): ?DateTime {
        return $this->lastIndexNowSubmittedAt;
    }

    /**
     * Gets the legal property value. Optional legal links (privacy policy / terms of service)
     * @return SiteLegalResponse|null
    */
    public function getLegal(): ?SiteLegalResponse {
        return $this->legal;
    }

    /**
     * Gets the linesOfBusiness property value. Lines of business this site serves. Empty means all lines.
     * @return array<SiteResponse_linesOfBusiness>|null
    */
    public function getLinesOfBusiness(): ?array {
        return $this->linesOfBusiness;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the portalDomain property value. Customer apply wizard (portal) hostname configuration
     * @return SiteDomainResponse|null
    */
    public function getPortalDomain(): ?SiteDomainResponse {
        return $this->portalDomain;
    }

    /**
     * Gets the portalDomains property value. Allowed portal hostnames for auth redirects (hostname only; protocol/port/path excluded).
     * @return array<string>|null
    */
    public function getPortalDomains(): ?array {
        return $this->portalDomains;
    }

    /**
     * Gets the postApplicationFlow property value. Default post-application flow configuration for this site (reused from Forms DTO)
     * @return PostApplicationFlow|null
    */
    public function getPostApplicationFlow(): ?PostApplicationFlow {
        return $this->postApplicationFlow;
    }

    /**
     * Gets the primaryHost property value. The primaryHost property
     * @return string|null
    */
    public function getPrimaryHost(): ?string {
        return $this->primaryHost;
    }

    /**
     * Gets the redirects property value. The redirects property
     * @return array<SiteRedirectResponse>|null
    */
    public function getRedirects(): ?array {
        return $this->redirects;
    }

    /**
     * Gets the repository property value. The repository property
     * @return SiteRepositoryResponse|null
    */
    public function getRepository(): ?SiteRepositoryResponse {
        return $this->repository;
    }

    /**
     * Gets the routing property value. The routing property
     * @return SiteRoutingResponse|null
    */
    public function getRouting(): ?SiteRoutingResponse {
        return $this->routing;
    }

    /**
     * Gets the seo property value. The seo property
     * @return SiteSeoResponse|null
    */
    public function getSeo(): ?SiteSeoResponse {
        return $this->seo;
    }

    /**
     * Gets the serving property value. Read-only serving state, the same values as GET /v1/sites/:id/hosting; null when the site answers not found. Absent on public reads.
     * @return SiteResponse_serving|null
    */
    public function getServing(): ?SiteResponse_serving {
        return $this->serving;
    }

    /**
     * Gets the siteType property value. The siteType property
     * @return SiteResponse_siteType|null
    */
    public function getSiteType(): ?SiteResponse_siteType {
        return $this->siteType;
    }

    /**
     * Gets the slug property value. Unique slug (lowercase, 3-50 chars, alnum + hyphen)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return SiteResponse_status|null
    */
    public function getStatus(): ?SiteResponse_status {
        return $this->status;
    }

    /**
     * Gets the templateId property value. The templateId property
     * @return string|null
    */
    public function getTemplateId(): ?string {
        return $this->templateId;
    }

    /**
     * Gets the tracking property value. Optional analytics/tag-management configuration
     * @return SiteTrackingResponse|null
    */
    public function getTracking(): ?SiteTrackingResponse {
        return $this->tracking;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeObjectValue('blog', $this->getBlog());
        $writer->writeStringValue('bookingUrl', $this->getBookingUrl());
        $writer->writeObjectValue('brand', $this->getBrand());
        $writer->writeObjectValue('chat', $this->getChat());
        $writer->writeObjectValue('checkout', $this->getCheckout());
        $writer->writeObjectValue('consent', $this->getConsent());
        $writer->writeObjectValue('content', $this->getContent());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('defaults', $this->getDefaults());
        $writer->writeObjectValue('disclosures', $this->getDisclosures());
        $writer->writeObjectValue('domain', $this->getDomain());
        $writer->writeObjectValue('helpdesk', $this->getHelpdesk());
        $writer->writeObjectValue('hosting', $this->getHosting());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastIndexNowRun', $this->getLastIndexNowRun());
        $writer->writeDateTimeValue('lastIndexNowSubmittedAt', $this->getLastIndexNowSubmittedAt());
        $writer->writeObjectValue('legal', $this->getLegal());
        $writer->writeCollectionOfEnumValues('linesOfBusiness', $this->getLinesOfBusiness());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('portalDomain', $this->getPortalDomain());
        $writer->writeCollectionOfPrimitiveValues('portalDomains', $this->getPortalDomains());
        $writer->writeObjectValue('postApplicationFlow', $this->getPostApplicationFlow());
        $writer->writeStringValue('primaryHost', $this->getPrimaryHost());
        $writer->writeCollectionOfObjectValues('redirects', $this->getRedirects());
        $writer->writeObjectValue('repository', $this->getRepository());
        $writer->writeObjectValue('routing', $this->getRouting());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeObjectValue('serving', $this->getServing());
        $writer->writeEnumValue('siteType', $this->getSiteType());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('templateId', $this->getTemplateId());
        $writer->writeObjectValue('tracking', $this->getTracking());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the archivedAt property value. The archivedAt property
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this site
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
    }

    /**
     * Sets the blog property value. The blog served on this site (ADR 0400 decision 4)
     * @param SiteBlogResponse|null $value Value to set for the blog property.
    */
    public function setBlog(?SiteBlogResponse $value): void {
        $this->blog = $value;
    }

    /**
     * Sets the bookingUrl property value. Optional URL used to book demos for this site
     * @param string|null $value Value to set for the bookingUrl property.
    */
    public function setBookingUrl(?string $value): void {
        $this->bookingUrl = $value;
    }

    /**
     * Sets the brand property value. The brand property
     * @param SiteBrandResponse|null $value Value to set for the brand property.
    */
    public function setBrand(?SiteBrandResponse $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the chat property value. Optional chat configuration for this site
     * @param SiteChatResponse|null $value Value to set for the chat property.
    */
    public function setChat(?SiteChatResponse $value): void {
        $this->chat = $value;
    }

    /**
     * Sets the checkout property value. Checkout flow display configuration for this site
     * @param SiteCheckoutResponse|null $value Value to set for the checkout property.
    */
    public function setCheckout(?SiteCheckoutResponse $value): void {
        $this->checkout = $value;
    }

    /**
     * Sets the consent property value. The consent property
     * @param SiteConsentResponse|null $value Value to set for the consent property.
    */
    public function setConsent(?SiteConsentResponse $value): void {
        $this->consent = $value;
    }

    /**
     * Sets the content property value. Where the site's pages come from; absent means template (ADR 0618 decision 4)
     * @param SiteContentResponse|null $value Value to set for the content property.
    */
    public function setContent(?SiteContentResponse $value): void {
        $this->content = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the defaults property value. Default IDs/settings for this site
     * @param SiteDefaultsResponse|null $value Value to set for the defaults property.
    */
    public function setDefaults(?SiteDefaultsResponse $value): void {
        $this->defaults = $value;
    }

    /**
     * Sets the disclosures property value. Optional disclosures to show on the site
     * @param SiteDisclosuresResponse|null $value Value to set for the disclosures property.
    */
    public function setDisclosures(?SiteDisclosuresResponse $value): void {
        $this->disclosures = $value;
    }

    /**
     * Sets the domain property value. Marketing / landing hostname configuration
     * @param SiteDomainResponse|null $value Value to set for the domain property.
    */
    public function setDomain(?SiteDomainResponse $value): void {
        $this->domain = $value;
    }

    /**
     * Sets the helpdesk property value. The helpdesk served on this site as its help center (ADR 0400 decision 12)
     * @param SiteHelpdeskResponse|null $value Value to set for the helpdesk property.
    */
    public function setHelpdesk(?SiteHelpdeskResponse $value): void {
        $this->helpdesk = $value;
    }

    /**
     * Sets the hosting property value. The hosting property
     * @param SiteHostingResponse|null $value Value to set for the hosting property.
    */
    public function setHosting(?SiteHostingResponse $value): void {
        $this->hosting = $value;
    }

    /**
     * Sets the id property value. Site ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastIndexNowRun property value. Status of the most recent IndexNow re-submission run
     * @param SiteIndexNowRunResponse|null $value Value to set for the lastIndexNowRun property.
    */
    public function setLastIndexNowRun(?SiteIndexNowRunResponse $value): void {
        $this->lastIndexNowRun = $value;
    }

    /**
     * Sets the lastIndexNowSubmittedAt property value. Watermark for IndexNow submissions (last run start time). Null means never submitted.
     * @param DateTime|null $value Value to set for the lastIndexNowSubmittedAt property.
    */
    public function setLastIndexNowSubmittedAt(?DateTime $value): void {
        $this->lastIndexNowSubmittedAt = $value;
    }

    /**
     * Sets the legal property value. Optional legal links (privacy policy / terms of service)
     * @param SiteLegalResponse|null $value Value to set for the legal property.
    */
    public function setLegal(?SiteLegalResponse $value): void {
        $this->legal = $value;
    }

    /**
     * Sets the linesOfBusiness property value. Lines of business this site serves. Empty means all lines.
     * @param array<SiteResponse_linesOfBusiness>|null $value Value to set for the linesOfBusiness property.
    */
    public function setLinesOfBusiness(?array $value): void {
        $this->linesOfBusiness = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the portalDomain property value. Customer apply wizard (portal) hostname configuration
     * @param SiteDomainResponse|null $value Value to set for the portalDomain property.
    */
    public function setPortalDomain(?SiteDomainResponse $value): void {
        $this->portalDomain = $value;
    }

    /**
     * Sets the portalDomains property value. Allowed portal hostnames for auth redirects (hostname only; protocol/port/path excluded).
     * @param array<string>|null $value Value to set for the portalDomains property.
    */
    public function setPortalDomains(?array $value): void {
        $this->portalDomains = $value;
    }

    /**
     * Sets the postApplicationFlow property value. Default post-application flow configuration for this site (reused from Forms DTO)
     * @param PostApplicationFlow|null $value Value to set for the postApplicationFlow property.
    */
    public function setPostApplicationFlow(?PostApplicationFlow $value): void {
        $this->postApplicationFlow = $value;
    }

    /**
     * Sets the primaryHost property value. The primaryHost property
     * @param string|null $value Value to set for the primaryHost property.
    */
    public function setPrimaryHost(?string $value): void {
        $this->primaryHost = $value;
    }

    /**
     * Sets the redirects property value. The redirects property
     * @param array<SiteRedirectResponse>|null $value Value to set for the redirects property.
    */
    public function setRedirects(?array $value): void {
        $this->redirects = $value;
    }

    /**
     * Sets the repository property value. The repository property
     * @param SiteRepositoryResponse|null $value Value to set for the repository property.
    */
    public function setRepository(?SiteRepositoryResponse $value): void {
        $this->repository = $value;
    }

    /**
     * Sets the routing property value. The routing property
     * @param SiteRoutingResponse|null $value Value to set for the routing property.
    */
    public function setRouting(?SiteRoutingResponse $value): void {
        $this->routing = $value;
    }

    /**
     * Sets the seo property value. The seo property
     * @param SiteSeoResponse|null $value Value to set for the seo property.
    */
    public function setSeo(?SiteSeoResponse $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the serving property value. Read-only serving state, the same values as GET /v1/sites/:id/hosting; null when the site answers not found. Absent on public reads.
     * @param SiteResponse_serving|null $value Value to set for the serving property.
    */
    public function setServing(?SiteResponse_serving $value): void {
        $this->serving = $value;
    }

    /**
     * Sets the siteType property value. The siteType property
     * @param SiteResponse_siteType|null $value Value to set for the siteType property.
    */
    public function setSiteType(?SiteResponse_siteType $value): void {
        $this->siteType = $value;
    }

    /**
     * Sets the slug property value. Unique slug (lowercase, 3-50 chars, alnum + hyphen)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SiteResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?SiteResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the templateId property value. The templateId property
     * @param string|null $value Value to set for the templateId property.
    */
    public function setTemplateId(?string $value): void {
        $this->templateId = $value;
    }

    /**
     * Sets the tracking property value. Optional analytics/tag-management configuration
     * @param SiteTrackingResponse|null $value Value to set for the tracking property.
    */
    public function setTracking(?SiteTrackingResponse $value): void {
        $this->tracking = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
