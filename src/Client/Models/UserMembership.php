<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserMembership implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $isHome Whether this is the home membership
    */
    private ?bool $isHome = null;
    
    /**
     * @var UserMembership_kind|null $kind Portal kind derived from the role on this membership.
    */
    private ?UserMembership_kind $kind = null;
    
    /**
     * @var string|null $organizationId Organization the membership is in
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * @var string|null $roleId Role held in this organization
    */
    private ?string $roleId = null;
    
    /**
     * @var UserMembership_status|null $status Lifecycle status of the membership.
    */
    private ?UserMembership_status $status = null;
    
    /**
     * Instantiates a new UserMembership and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserMembership
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserMembership {
        return new UserMembership();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'isHome' => fn(ParseNode $n) => $o->setIsHome($n->getBooleanValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(UserMembership_kind::class)),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'roleId' => fn(ParseNode $n) => $o->setRoleId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UserMembership_status::class)),
        ];
    }

    /**
     * Gets the isHome property value. Whether this is the home membership
     * @return bool|null
    */
    public function getIsHome(): ?bool {
        return $this->isHome;
    }

    /**
     * Gets the kind property value. Portal kind derived from the role on this membership.
     * @return UserMembership_kind|null
    */
    public function getKind(): ?UserMembership_kind {
        return $this->kind;
    }

    /**
     * Gets the organizationId property value. Organization the membership is in
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. The organizationName property
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the roleId property value. Role held in this organization
     * @return string|null
    */
    public function getRoleId(): ?string {
        return $this->roleId;
    }

    /**
     * Gets the status property value. Lifecycle status of the membership.
     * @return UserMembership_status|null
    */
    public function getStatus(): ?UserMembership_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('isHome', $this->getIsHome());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeStringValue('roleId', $this->getRoleId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the isHome property value. Whether this is the home membership
     * @param bool|null $value Value to set for the isHome property.
    */
    public function setIsHome(?bool $value): void {
        $this->isHome = $value;
    }

    /**
     * Sets the kind property value. Portal kind derived from the role on this membership.
     * @param UserMembership_kind|null $value Value to set for the kind property.
    */
    public function setKind(?UserMembership_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the organizationId property value. Organization the membership is in
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. The organizationName property
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the roleId property value. Role held in this organization
     * @param string|null $value Value to set for the roleId property.
    */
    public function setRoleId(?string $value): void {
        $this->roleId = $value;
    }

    /**
     * Sets the status property value. Lifecycle status of the membership.
     * @param UserMembership_status|null $value Value to set for the status property.
    */
    public function setStatus(?UserMembership_status $value): void {
        $this->status = $value;
    }

}
