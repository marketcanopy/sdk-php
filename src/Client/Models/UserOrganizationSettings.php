<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserOrganizationSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserOrganizationCallerIdOverridesSettings|null $callerIdOverrides Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
    */
    private ?UserOrganizationCallerIdOverridesSettings $callerIdOverrides = null;
    
    /**
     * Instantiates a new UserOrganizationSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserOrganizationSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserOrganizationSettings {
        return new UserOrganizationSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the callerIdOverrides property value. Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
     * @return UserOrganizationCallerIdOverridesSettings|null
    */
    public function getCallerIdOverrides(): ?UserOrganizationCallerIdOverridesSettings {
        return $this->callerIdOverrides;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'callerIdOverrides' => fn(ParseNode $n) => $o->setCallerIdOverrides($n->getObjectValue([UserOrganizationCallerIdOverridesSettings::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('callerIdOverrides', $this->getCallerIdOverrides());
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
     * Sets the callerIdOverrides property value. Org-level gates for per-user caller-id overrides. Flags are read at **resolution time** with `CallerIdResolverService`; they do not strip stored user fields when false.
     * @param UserOrganizationCallerIdOverridesSettings|null $value Value to set for the callerIdOverrides property.
    */
    public function setCallerIdOverrides(?UserOrganizationCallerIdOverridesSettings $value): void {
        $this->callerIdOverrides = $value;
    }

}
