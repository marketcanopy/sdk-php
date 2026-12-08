<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AdminAuditEvent implements AdditionalDataHolder, Parsable 
{
    /**
     * @var AdminAuditEvent_action|null $action The action property
    */
    private ?AdminAuditEvent_action $action = null;
    
    /**
     * @var string|null $activeOrganizationId The activeOrganizationId property
    */
    private ?string $activeOrganizationId = null;
    
    /**
     * @var string|null $actorEmail The actor's email, alongside `actorName`.
    */
    private ?string $actorEmail = null;
    
    /**
     * @var string|null $actorName The actor's name, when the reader may see it: a person who is or was a member of the organization (any actor, for a platform super admin).
    */
    private ?string $actorName = null;
    
    /**
     * @var string|null $actorUserId The actorUserId property
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AdminAuditEvent_after|null $after The after property
    */
    private ?AdminAuditEvent_after $after = null;
    
    /**
     * @var AdminAuditEvent_before|null $before The before property
    */
    private ?AdminAuditEvent_before $before = null;
    
    /**
     * @var string|null $billingOrganizationId The billingOrganizationId property
    */
    private ?string $billingOrganizationId = null;
    
    /**
     * @var string|null $correlationId The correlationId property
    */
    private ?string $correlationId = null;
    
    /**
     * @var string|null $credentialId The credentialId property
    */
    private ?string $credentialId = null;
    
    /**
     * @var AdminAuditEvent_credentialKind|null $credentialKind The credentialKind property
    */
    private ?AdminAuditEvent_credentialKind $credentialKind = null;
    
    /**
     * @var string|null $homeOrganizationId The homeOrganizationId property
    */
    private ?string $homeOrganizationId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $impersonatorUserId The impersonatorUserId property
    */
    private ?string $impersonatorUserId = null;
    
    /**
     * @var bool|null $integrityValid False when the stored digest does not match the stored content — the row was edited outside the append-only write path and is not sound evidence.
    */
    private ?bool $integrityValid = null;
    
    /**
     * @var AdminAuditEvent_metadata|null $metadata The metadata property
    */
    private ?AdminAuditEvent_metadata $metadata = null;
    
    /**
     * @var string|null $occurredAt The occurredAt property
    */
    private ?string $occurredAt = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $reason The reason property
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $subjectId The subjectId property
    */
    private ?string $subjectId = null;
    
    /**
     * @var string|null $subjectType The subjectType property
    */
    private ?string $subjectType = null;
    
    /**
     * Instantiates a new AdminAuditEvent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdminAuditEvent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdminAuditEvent {
        return new AdminAuditEvent();
    }

    /**
     * Gets the action property value. The action property
     * @return AdminAuditEvent_action|null
    */
    public function getAction(): ?AdminAuditEvent_action {
        return $this->action;
    }

    /**
     * Gets the activeOrganizationId property value. The activeOrganizationId property
     * @return string|null
    */
    public function getActiveOrganizationId(): ?string {
        return $this->activeOrganizationId;
    }

    /**
     * Gets the actorEmail property value. The actor's email, alongside `actorName`.
     * @return string|null
    */
    public function getActorEmail(): ?string {
        return $this->actorEmail;
    }

    /**
     * Gets the actorName property value. The actor's name, when the reader may see it: a person who is or was a member of the organization (any actor, for a platform super admin).
     * @return string|null
    */
    public function getActorName(): ?string {
        return $this->actorName;
    }

    /**
     * Gets the actorUserId property value. The actorUserId property
     * @return string|null
    */
    public function getActorUserId(): ?string {
        return $this->actorUserId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the after property value. The after property
     * @return AdminAuditEvent_after|null
    */
    public function getAfter(): ?AdminAuditEvent_after {
        return $this->after;
    }

    /**
     * Gets the before property value. The before property
     * @return AdminAuditEvent_before|null
    */
    public function getBefore(): ?AdminAuditEvent_before {
        return $this->before;
    }

    /**
     * Gets the billingOrganizationId property value. The billingOrganizationId property
     * @return string|null
    */
    public function getBillingOrganizationId(): ?string {
        return $this->billingOrganizationId;
    }

    /**
     * Gets the correlationId property value. The correlationId property
     * @return string|null
    */
    public function getCorrelationId(): ?string {
        return $this->correlationId;
    }

    /**
     * Gets the credentialId property value. The credentialId property
     * @return string|null
    */
    public function getCredentialId(): ?string {
        return $this->credentialId;
    }

    /**
     * Gets the credentialKind property value. The credentialKind property
     * @return AdminAuditEvent_credentialKind|null
    */
    public function getCredentialKind(): ?AdminAuditEvent_credentialKind {
        return $this->credentialKind;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(AdminAuditEvent_action::class)),
            'activeOrganizationId' => fn(ParseNode $n) => $o->setActiveOrganizationId($n->getStringValue()),
            'actorEmail' => fn(ParseNode $n) => $o->setActorEmail($n->getStringValue()),
            'actorName' => fn(ParseNode $n) => $o->setActorName($n->getStringValue()),
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'after' => fn(ParseNode $n) => $o->setAfter($n->getObjectValue([AdminAuditEvent_after::class, 'createFromDiscriminatorValue'])),
            'before' => fn(ParseNode $n) => $o->setBefore($n->getObjectValue([AdminAuditEvent_before::class, 'createFromDiscriminatorValue'])),
            'billingOrganizationId' => fn(ParseNode $n) => $o->setBillingOrganizationId($n->getStringValue()),
            'correlationId' => fn(ParseNode $n) => $o->setCorrelationId($n->getStringValue()),
            'credentialId' => fn(ParseNode $n) => $o->setCredentialId($n->getStringValue()),
            'credentialKind' => fn(ParseNode $n) => $o->setCredentialKind($n->getEnumValue(AdminAuditEvent_credentialKind::class)),
            'homeOrganizationId' => fn(ParseNode $n) => $o->setHomeOrganizationId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'impersonatorUserId' => fn(ParseNode $n) => $o->setImpersonatorUserId($n->getStringValue()),
            'integrityValid' => fn(ParseNode $n) => $o->setIntegrityValid($n->getBooleanValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([AdminAuditEvent_metadata::class, 'createFromDiscriminatorValue'])),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'subjectId' => fn(ParseNode $n) => $o->setSubjectId($n->getStringValue()),
            'subjectType' => fn(ParseNode $n) => $o->setSubjectType($n->getStringValue()),
        ];
    }

    /**
     * Gets the homeOrganizationId property value. The homeOrganizationId property
     * @return string|null
    */
    public function getHomeOrganizationId(): ?string {
        return $this->homeOrganizationId;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the impersonatorUserId property value. The impersonatorUserId property
     * @return string|null
    */
    public function getImpersonatorUserId(): ?string {
        return $this->impersonatorUserId;
    }

    /**
     * Gets the integrityValid property value. False when the stored digest does not match the stored content — the row was edited outside the append-only write path and is not sound evidence.
     * @return bool|null
    */
    public function getIntegrityValid(): ?bool {
        return $this->integrityValid;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return AdminAuditEvent_metadata|null
    */
    public function getMetadata(): ?AdminAuditEvent_metadata {
        return $this->metadata;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return string|null
    */
    public function getOccurredAt(): ?string {
        return $this->occurredAt;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the reason property value. The reason property
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the subjectId property value. The subjectId property
     * @return string|null
    */
    public function getSubjectId(): ?string {
        return $this->subjectId;
    }

    /**
     * Gets the subjectType property value. The subjectType property
     * @return string|null
    */
    public function getSubjectType(): ?string {
        return $this->subjectType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeStringValue('activeOrganizationId', $this->getActiveOrganizationId());
        $writer->writeStringValue('actorEmail', $this->getActorEmail());
        $writer->writeStringValue('actorName', $this->getActorName());
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeObjectValue('after', $this->getAfter());
        $writer->writeObjectValue('before', $this->getBefore());
        $writer->writeStringValue('billingOrganizationId', $this->getBillingOrganizationId());
        $writer->writeStringValue('correlationId', $this->getCorrelationId());
        $writer->writeStringValue('credentialId', $this->getCredentialId());
        $writer->writeEnumValue('credentialKind', $this->getCredentialKind());
        $writer->writeStringValue('homeOrganizationId', $this->getHomeOrganizationId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('impersonatorUserId', $this->getImpersonatorUserId());
        $writer->writeBooleanValue('integrityValid', $this->getIntegrityValid());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('occurredAt', $this->getOccurredAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('subjectId', $this->getSubjectId());
        $writer->writeStringValue('subjectType', $this->getSubjectType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param AdminAuditEvent_action|null $value Value to set for the action property.
    */
    public function setAction(?AdminAuditEvent_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the activeOrganizationId property value. The activeOrganizationId property
     * @param string|null $value Value to set for the activeOrganizationId property.
    */
    public function setActiveOrganizationId(?string $value): void {
        $this->activeOrganizationId = $value;
    }

    /**
     * Sets the actorEmail property value. The actor's email, alongside `actorName`.
     * @param string|null $value Value to set for the actorEmail property.
    */
    public function setActorEmail(?string $value): void {
        $this->actorEmail = $value;
    }

    /**
     * Sets the actorName property value. The actor's name, when the reader may see it: a person who is or was a member of the organization (any actor, for a platform super admin).
     * @param string|null $value Value to set for the actorName property.
    */
    public function setActorName(?string $value): void {
        $this->actorName = $value;
    }

    /**
     * Sets the actorUserId property value. The actorUserId property
     * @param string|null $value Value to set for the actorUserId property.
    */
    public function setActorUserId(?string $value): void {
        $this->actorUserId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the after property value. The after property
     * @param AdminAuditEvent_after|null $value Value to set for the after property.
    */
    public function setAfter(?AdminAuditEvent_after $value): void {
        $this->after = $value;
    }

    /**
     * Sets the before property value. The before property
     * @param AdminAuditEvent_before|null $value Value to set for the before property.
    */
    public function setBefore(?AdminAuditEvent_before $value): void {
        $this->before = $value;
    }

    /**
     * Sets the billingOrganizationId property value. The billingOrganizationId property
     * @param string|null $value Value to set for the billingOrganizationId property.
    */
    public function setBillingOrganizationId(?string $value): void {
        $this->billingOrganizationId = $value;
    }

    /**
     * Sets the correlationId property value. The correlationId property
     * @param string|null $value Value to set for the correlationId property.
    */
    public function setCorrelationId(?string $value): void {
        $this->correlationId = $value;
    }

    /**
     * Sets the credentialId property value. The credentialId property
     * @param string|null $value Value to set for the credentialId property.
    */
    public function setCredentialId(?string $value): void {
        $this->credentialId = $value;
    }

    /**
     * Sets the credentialKind property value. The credentialKind property
     * @param AdminAuditEvent_credentialKind|null $value Value to set for the credentialKind property.
    */
    public function setCredentialKind(?AdminAuditEvent_credentialKind $value): void {
        $this->credentialKind = $value;
    }

    /**
     * Sets the homeOrganizationId property value. The homeOrganizationId property
     * @param string|null $value Value to set for the homeOrganizationId property.
    */
    public function setHomeOrganizationId(?string $value): void {
        $this->homeOrganizationId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the impersonatorUserId property value. The impersonatorUserId property
     * @param string|null $value Value to set for the impersonatorUserId property.
    */
    public function setImpersonatorUserId(?string $value): void {
        $this->impersonatorUserId = $value;
    }

    /**
     * Sets the integrityValid property value. False when the stored digest does not match the stored content — the row was edited outside the append-only write path and is not sound evidence.
     * @param bool|null $value Value to set for the integrityValid property.
    */
    public function setIntegrityValid(?bool $value): void {
        $this->integrityValid = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param AdminAuditEvent_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?AdminAuditEvent_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param string|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?string $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the subjectId property value. The subjectId property
     * @param string|null $value Value to set for the subjectId property.
    */
    public function setSubjectId(?string $value): void {
        $this->subjectId = $value;
    }

    /**
     * Sets the subjectType property value. The subjectType property
     * @param string|null $value Value to set for the subjectType property.
    */
    public function setSubjectType(?string $value): void {
        $this->subjectType = $value;
    }

}
