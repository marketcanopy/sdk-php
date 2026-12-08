<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserOrganizationContext implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserOrganizationContext_defaults|null $defaults Org defaults visible in `/users/me` context (SMS, dialer, and direct outbound caller-id ids among others). Caller-id defaults pair with `settings.callerIdOverrides` for resolution order.
    */
    private ?UserOrganizationContext_defaults $defaults = null;
    
    /**
     * @var string|null $id Organization ID
    */
    private ?string $id = null;
    
    /**
     * @var UserOrganizationContext_logoUrl|null $logoUrl Organization logo URL (downloadable)
    */
    private ?UserOrganizationContext_logoUrl $logoUrl = null;
    
    /**
     * @var string|null $name Organization name
    */
    private ?string $name = null;
    
    /**
     * @var UserOrganizationSettings|null $settings Org settings mirrored for the signed-in user (e.g. caller-id override gates).
    */
    private ?UserOrganizationSettings $settings = null;
    
    /**
     * @var string|null $slug Organization slug (URL-friendly unique identifier)
    */
    private ?string $slug = null;
    
    /**
     * Instantiates a new UserOrganizationContext and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserOrganizationContext
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserOrganizationContext {
        return new UserOrganizationContext();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaults property value. Org defaults visible in `/users/me` context (SMS, dialer, and direct outbound caller-id ids among others). Caller-id defaults pair with `settings.callerIdOverrides` for resolution order.
     * @return UserOrganizationContext_defaults|null
    */
    public function getDefaults(): ?UserOrganizationContext_defaults {
        return $this->defaults;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaults' => fn(ParseNode $n) => $o->setDefaults($n->getObjectValue([UserOrganizationContext_defaults::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'logoUrl' => fn(ParseNode $n) => $o->setLogoUrl($n->getObjectValue([UserOrganizationContext_logoUrl::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([UserOrganizationSettings::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Organization ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the logoUrl property value. Organization logo URL (downloadable)
     * @return UserOrganizationContext_logoUrl|null
    */
    public function getLogoUrl(): ?UserOrganizationContext_logoUrl {
        return $this->logoUrl;
    }

    /**
     * Gets the name property value. Organization name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the settings property value. Org settings mirrored for the signed-in user (e.g. caller-id override gates).
     * @return UserOrganizationSettings|null
    */
    public function getSettings(): ?UserOrganizationSettings {
        return $this->settings;
    }

    /**
     * Gets the slug property value. Organization slug (URL-friendly unique identifier)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('defaults', $this->getDefaults());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('logoUrl', $this->getLogoUrl());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeStringValue('slug', $this->getSlug());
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
     * Sets the defaults property value. Org defaults visible in `/users/me` context (SMS, dialer, and direct outbound caller-id ids among others). Caller-id defaults pair with `settings.callerIdOverrides` for resolution order.
     * @param UserOrganizationContext_defaults|null $value Value to set for the defaults property.
    */
    public function setDefaults(?UserOrganizationContext_defaults $value): void {
        $this->defaults = $value;
    }

    /**
     * Sets the id property value. Organization ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the logoUrl property value. Organization logo URL (downloadable)
     * @param UserOrganizationContext_logoUrl|null $value Value to set for the logoUrl property.
    */
    public function setLogoUrl(?UserOrganizationContext_logoUrl $value): void {
        $this->logoUrl = $value;
    }

    /**
     * Sets the name property value. Organization name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the settings property value. Org settings mirrored for the signed-in user (e.g. caller-id override gates).
     * @param UserOrganizationSettings|null $value Value to set for the settings property.
    */
    public function setSettings(?UserOrganizationSettings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the slug property value. Organization slug (URL-friendly unique identifier)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

}
