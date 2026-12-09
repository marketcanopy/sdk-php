<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ProductTemplate implements AdditionalDataHolder, Parsable 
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
     * @var CheckoutSettings|null $checkout Default public checkout layout (single-step form, inline payment) for products of this template. May be overridden per Product.
    */
    private ?CheckoutSettings $checkout = null;
    
    /**
     * @var CoverageDates|null $coverageDates How the quote effective date is resolved and how long quotes stay valid. Default for products built from this template; may be overridden per Product. See ADR 0066.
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
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var DocumentSettings|null $documentSettings Per-product document settings: how bound policy documents are emailed to the customer (attach vs. mail + download link), product-specific instructions, and which document types are visible in the customer portal. May be overridden per Product.
    */
    private ?DocumentSettings $documentSettings = null;
    
    /**
     * @var ProductEmailContent|null $emailContent Product-specific text for customer emails (renewal reminders, carrier non-renewal) for products built from this template; each section may be overridden per Product.
    */
    private ?ProductEmailContent $emailContent = null;
    
    /**
     * @var string|null $fieldSetId Single FieldSet reference (stages handled via FieldSetItem.requiredAtStageId)
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $fulfillmentProfileId Default FulfillmentProfile for products built from this template. Surfaces selectable shipping/fulfillment options at checkout. May be overridden per Product via `Product.fulfillmentProfileId`.
    */
    private ?string $fulfillmentProfileId = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var ProductTemplate_longDescription|null $longDescription Long description for the product detail page (markdown)
    */
    private ?ProductTemplate_longDescription $longDescription = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var ProductCategory|null $productCategory Populated ProductCategory (virtual; not stored on ProductTemplate)
    */
    private ?ProductCategory $productCategory = null;
    
    /**
     * @var string|null $productCategoryId ProductCategory ID
    */
    private ?string $productCategoryId = null;
    
    /**
     * @var RenewalLeadDays|null $renewalLeadDays Renewal timing (charge and notice lead days) for products built from this template; may be overridden per Product. Each unset field inherits from the selling organization.
    */
    private ?RenewalLeadDays $renewalLeadDays = null;
    
    /**
     * @var string|null $slug URL-safe kebab-case identifier (lowercase letters, digits, hyphens)
    */
    private ?string $slug = null;
    
    /**
     * @var SourceRef|null $sourceRef The sourceRef property
    */
    private ?SourceRef $sourceRef = null;
    
    /**
     * @var ProductTemplate_status|null $status The status property
    */
    private ?ProductTemplate_status $status = null;
    
    /**
     * @var array<ProductTemplate_supportedFinanceCompanyTypes>|null $supportedFinanceCompanyTypes Finance company types this template permits for term-based financing offers. Each value is matched against `FinanceCompany.type`. May be overridden at the Product level via `Product.supportedFinanceCompanyTypes`. When the resolved set is empty/undefined, financing offers are disabled for this product.
    */
    private ?array $supportedFinanceCompanyTypes = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new ProductTemplate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new ProductTemplate_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductTemplate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductTemplate {
        return new ProductTemplate();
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
     * Gets the checkout property value. Default public checkout layout (single-step form, inline payment) for products of this template. May be overridden per Product.
     * @return CheckoutSettings|null
    */
    public function getCheckout(): ?CheckoutSettings {
        return $this->checkout;
    }

    /**
     * Gets the coverageDates property value. How the quote effective date is resolved and how long quotes stay valid. Default for products built from this template; may be overridden per Product. See ADR 0066.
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
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the documentSettings property value. Per-product document settings: how bound policy documents are emailed to the customer (attach vs. mail + download link), product-specific instructions, and which document types are visible in the customer portal. May be overridden per Product.
     * @return DocumentSettings|null
    */
    public function getDocumentSettings(): ?DocumentSettings {
        return $this->documentSettings;
    }

    /**
     * Gets the emailContent property value. Product-specific text for customer emails (renewal reminders, carrier non-renewal) for products built from this template; each section may be overridden per Product.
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
            'checkout' => fn(ParseNode $n) => $o->setCheckout($n->getObjectValue([CheckoutSettings::class, 'createFromDiscriminatorValue'])),
            'coverageDates' => fn(ParseNode $n) => $o->setCoverageDates($n->getObjectValue([CoverageDates::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'documentSettings' => fn(ParseNode $n) => $o->setDocumentSettings($n->getObjectValue([DocumentSettings::class, 'createFromDiscriminatorValue'])),
            'emailContent' => fn(ParseNode $n) => $o->setEmailContent($n->getObjectValue([ProductEmailContent::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'fulfillmentProfileId' => fn(ParseNode $n) => $o->setFulfillmentProfileId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'longDescription' => fn(ParseNode $n) => $o->setLongDescription($n->getObjectValue([ProductTemplate_longDescription::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'productCategory' => fn(ParseNode $n) => $o->setProductCategory($n->getObjectValue([ProductCategory::class, 'createFromDiscriminatorValue'])),
            'productCategoryId' => fn(ParseNode $n) => $o->setProductCategoryId($n->getStringValue()),
            'renewalLeadDays' => fn(ParseNode $n) => $o->setRenewalLeadDays($n->getObjectValue([RenewalLeadDays::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([SourceRef::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ProductTemplate_status::class)),
            'supportedFinanceCompanyTypes' => fn(ParseNode $n) => $o->setSupportedFinanceCompanyTypes($n->getCollectionOfEnumValues(ProductTemplate_supportedFinanceCompanyTypes::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. Single FieldSet reference (stages handled via FieldSetItem.requiredAtStageId)
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the fulfillmentProfileId property value. Default FulfillmentProfile for products built from this template. Surfaces selectable shipping/fulfillment options at checkout. May be overridden per Product via `Product.fulfillmentProfileId`.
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
     * Gets the longDescription property value. Long description for the product detail page (markdown)
     * @return ProductTemplate_longDescription|null
    */
    public function getLongDescription(): ?ProductTemplate_longDescription {
        return $this->longDescription;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the productCategory property value. Populated ProductCategory (virtual; not stored on ProductTemplate)
     * @return ProductCategory|null
    */
    public function getProductCategory(): ?ProductCategory {
        return $this->productCategory;
    }

    /**
     * Gets the productCategoryId property value. ProductCategory ID
     * @return string|null
    */
    public function getProductCategoryId(): ?string {
        return $this->productCategoryId;
    }

    /**
     * Gets the renewalLeadDays property value. Renewal timing (charge and notice lead days) for products built from this template; may be overridden per Product. Each unset field inherits from the selling organization.
     * @return RenewalLeadDays|null
    */
    public function getRenewalLeadDays(): ?RenewalLeadDays {
        return $this->renewalLeadDays;
    }

    /**
     * Gets the slug property value. URL-safe kebab-case identifier (lowercase letters, digits, hyphens)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return SourceRef|null
    */
    public function getSourceRef(): ?SourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the status property value. The status property
     * @return ProductTemplate_status|null
    */
    public function getStatus(): ?ProductTemplate_status {
        return $this->status;
    }

    /**
     * Gets the supportedFinanceCompanyTypes property value. Finance company types this template permits for term-based financing offers. Each value is matched against `FinanceCompany.type`. May be overridden at the Product level via `Product.supportedFinanceCompanyTypes`. When the resolved set is empty/undefined, financing offers are disabled for this product.
     * @return array<ProductTemplate_supportedFinanceCompanyTypes>|null
    */
    public function getSupportedFinanceCompanyTypes(): ?array {
        return $this->supportedFinanceCompanyTypes;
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
        $writer->writeObjectValue('checkout', $this->getCheckout());
        $writer->writeObjectValue('coverageDates', $this->getCoverageDates());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('documentSettings', $this->getDocumentSettings());
        $writer->writeObjectValue('emailContent', $this->getEmailContent());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('fulfillmentProfileId', $this->getFulfillmentProfileId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('longDescription', $this->getLongDescription());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('productCategory', $this->getProductCategory());
        $writer->writeStringValue('productCategoryId', $this->getProductCategoryId());
        $writer->writeObjectValue('renewalLeadDays', $this->getRenewalLeadDays());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfEnumValues('supportedFinanceCompanyTypes', $this->getSupportedFinanceCompanyTypes());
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
     * Sets the checkout property value. Default public checkout layout (single-step form, inline payment) for products of this template. May be overridden per Product.
     * @param CheckoutSettings|null $value Value to set for the checkout property.
    */
    public function setCheckout(?CheckoutSettings $value): void {
        $this->checkout = $value;
    }

    /**
     * Sets the coverageDates property value. How the quote effective date is resolved and how long quotes stay valid. Default for products built from this template; may be overridden per Product. See ADR 0066.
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the documentSettings property value. Per-product document settings: how bound policy documents are emailed to the customer (attach vs. mail + download link), product-specific instructions, and which document types are visible in the customer portal. May be overridden per Product.
     * @param DocumentSettings|null $value Value to set for the documentSettings property.
    */
    public function setDocumentSettings(?DocumentSettings $value): void {
        $this->documentSettings = $value;
    }

    /**
     * Sets the emailContent property value. Product-specific text for customer emails (renewal reminders, carrier non-renewal) for products built from this template; each section may be overridden per Product.
     * @param ProductEmailContent|null $value Value to set for the emailContent property.
    */
    public function setEmailContent(?ProductEmailContent $value): void {
        $this->emailContent = $value;
    }

    /**
     * Sets the fieldSetId property value. Single FieldSet reference (stages handled via FieldSetItem.requiredAtStageId)
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the fulfillmentProfileId property value. Default FulfillmentProfile for products built from this template. Surfaces selectable shipping/fulfillment options at checkout. May be overridden per Product via `Product.fulfillmentProfileId`.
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
     * Sets the longDescription property value. Long description for the product detail page (markdown)
     * @param ProductTemplate_longDescription|null $value Value to set for the longDescription property.
    */
    public function setLongDescription(?ProductTemplate_longDescription $value): void {
        $this->longDescription = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the productCategory property value. Populated ProductCategory (virtual; not stored on ProductTemplate)
     * @param ProductCategory|null $value Value to set for the productCategory property.
    */
    public function setProductCategory(?ProductCategory $value): void {
        $this->productCategory = $value;
    }

    /**
     * Sets the productCategoryId property value. ProductCategory ID
     * @param string|null $value Value to set for the productCategoryId property.
    */
    public function setProductCategoryId(?string $value): void {
        $this->productCategoryId = $value;
    }

    /**
     * Sets the renewalLeadDays property value. Renewal timing (charge and notice lead days) for products built from this template; may be overridden per Product. Each unset field inherits from the selling organization.
     * @param RenewalLeadDays|null $value Value to set for the renewalLeadDays property.
    */
    public function setRenewalLeadDays(?RenewalLeadDays $value): void {
        $this->renewalLeadDays = $value;
    }

    /**
     * Sets the slug property value. URL-safe kebab-case identifier (lowercase letters, digits, hyphens)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param SourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?SourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ProductTemplate_status|null $value Value to set for the status property.
    */
    public function setStatus(?ProductTemplate_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the supportedFinanceCompanyTypes property value. Finance company types this template permits for term-based financing offers. Each value is matched against `FinanceCompany.type`. May be overridden at the Product level via `Product.supportedFinanceCompanyTypes`. When the resolved set is empty/undefined, financing offers are disabled for this product.
     * @param array<ProductTemplate_supportedFinanceCompanyTypes>|null $value Value to set for the supportedFinanceCompanyTypes property.
    */
    public function setSupportedFinanceCompanyTypes(?array $value): void {
        $this->supportedFinanceCompanyTypes = $value;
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
