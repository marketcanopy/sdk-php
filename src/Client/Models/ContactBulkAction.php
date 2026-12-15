<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactBulkAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var ContactBulkAction_action|null $action The action property
    */
    private ?ContactBulkAction_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $consentAttested set_email_subscription to subscribed: must be true, confirming every selected contact consented this way
    */
    private ?bool $consentAttested = null;
    
    /**
     * @var ContactBulkAction_consentSource|null $consentSource set_email_subscription to subscribed: how these contacts consented. You attest to it; it is stored on every address with your user id.
    */
    private ?ContactBulkAction_consentSource $consentSource = null;
    
    /**
     * @var string|null $ownerUserId assign_owner: an active member, or null for no owner
    */
    private ?string $ownerUserId = null;
    
    /**
     * @var ContactSelection|null $selection The selection property
    */
    private ?ContactSelection $selection = null;
    
    /**
     * @var ContactBulkAction_subscriptionStatus|null $subscriptionStatus set_email_subscription: the status for each contact's email
    */
    private ?ContactBulkAction_subscriptionStatus $subscriptionStatus = null;
    
    /**
     * @var string|null $subscriptionTypeId set_email_subscription: the subscription type; the organization's default when absent
    */
    private ?string $subscriptionTypeId = null;
    
    /**
     * @var array<string>|null $tagIds add_tags and remove_tags: the tags
    */
    private ?array $tagIds = null;
    
    /**
     * @var string|null $workflowId enroll_workflow: a published workflow that starts on a contact trigger. Each selected contact is enrolled once; one already in the workflow is left as it is. Needs `workflows.execute`.
    */
    private ?string $workflowId = null;
    
    /**
     * Instantiates a new ContactBulkAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactBulkAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactBulkAction {
        return new ContactBulkAction();
    }

    /**
     * Gets the action property value. The action property
     * @return ContactBulkAction_action|null
    */
    public function getAction(): ?ContactBulkAction_action {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consentAttested property value. set_email_subscription to subscribed: must be true, confirming every selected contact consented this way
     * @return bool|null
    */
    public function getConsentAttested(): ?bool {
        return $this->consentAttested;
    }

    /**
     * Gets the consentSource property value. set_email_subscription to subscribed: how these contacts consented. You attest to it; it is stored on every address with your user id.
     * @return ContactBulkAction_consentSource|null
    */
    public function getConsentSource(): ?ContactBulkAction_consentSource {
        return $this->consentSource;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(ContactBulkAction_action::class)),
            'consentAttested' => fn(ParseNode $n) => $o->setConsentAttested($n->getBooleanValue()),
            'consentSource' => fn(ParseNode $n) => $o->setConsentSource($n->getEnumValue(ContactBulkAction_consentSource::class)),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getStringValue()),
            'selection' => fn(ParseNode $n) => $o->setSelection($n->getObjectValue([ContactSelection::class, 'createFromDiscriminatorValue'])),
            'subscriptionStatus' => fn(ParseNode $n) => $o->setSubscriptionStatus($n->getEnumValue(ContactBulkAction_subscriptionStatus::class)),
            'subscriptionTypeId' => fn(ParseNode $n) => $o->setSubscriptionTypeId($n->getStringValue()),
            'tagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTagIds($val);
            },
            'workflowId' => fn(ParseNode $n) => $o->setWorkflowId($n->getStringValue()),
        ];
    }

    /**
     * Gets the ownerUserId property value. assign_owner: an active member, or null for no owner
     * @return string|null
    */
    public function getOwnerUserId(): ?string {
        return $this->ownerUserId;
    }

    /**
     * Gets the selection property value. The selection property
     * @return ContactSelection|null
    */
    public function getSelection(): ?ContactSelection {
        return $this->selection;
    }

    /**
     * Gets the subscriptionStatus property value. set_email_subscription: the status for each contact's email
     * @return ContactBulkAction_subscriptionStatus|null
    */
    public function getSubscriptionStatus(): ?ContactBulkAction_subscriptionStatus {
        return $this->subscriptionStatus;
    }

    /**
     * Gets the subscriptionTypeId property value. set_email_subscription: the subscription type; the organization's default when absent
     * @return string|null
    */
    public function getSubscriptionTypeId(): ?string {
        return $this->subscriptionTypeId;
    }

    /**
     * Gets the tagIds property value. add_tags and remove_tags: the tags
     * @return array<string>|null
    */
    public function getTagIds(): ?array {
        return $this->tagIds;
    }

    /**
     * Gets the workflowId property value. enroll_workflow: a published workflow that starts on a contact trigger. Each selected contact is enrolled once; one already in the workflow is left as it is. Needs `workflows.execute`.
     * @return string|null
    */
    public function getWorkflowId(): ?string {
        return $this->workflowId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeBooleanValue('consentAttested', $this->getConsentAttested());
        $writer->writeEnumValue('consentSource', $this->getConsentSource());
        $writer->writeStringValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeObjectValue('selection', $this->getSelection());
        $writer->writeEnumValue('subscriptionStatus', $this->getSubscriptionStatus());
        $writer->writeStringValue('subscriptionTypeId', $this->getSubscriptionTypeId());
        $writer->writeCollectionOfPrimitiveValues('tagIds', $this->getTagIds());
        $writer->writeStringValue('workflowId', $this->getWorkflowId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param ContactBulkAction_action|null $value Value to set for the action property.
    */
    public function setAction(?ContactBulkAction_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the consentAttested property value. set_email_subscription to subscribed: must be true, confirming every selected contact consented this way
     * @param bool|null $value Value to set for the consentAttested property.
    */
    public function setConsentAttested(?bool $value): void {
        $this->consentAttested = $value;
    }

    /**
     * Sets the consentSource property value. set_email_subscription to subscribed: how these contacts consented. You attest to it; it is stored on every address with your user id.
     * @param ContactBulkAction_consentSource|null $value Value to set for the consentSource property.
    */
    public function setConsentSource(?ContactBulkAction_consentSource $value): void {
        $this->consentSource = $value;
    }

    /**
     * Sets the ownerUserId property value. assign_owner: an active member, or null for no owner
     * @param string|null $value Value to set for the ownerUserId property.
    */
    public function setOwnerUserId(?string $value): void {
        $this->ownerUserId = $value;
    }

    /**
     * Sets the selection property value. The selection property
     * @param ContactSelection|null $value Value to set for the selection property.
    */
    public function setSelection(?ContactSelection $value): void {
        $this->selection = $value;
    }

    /**
     * Sets the subscriptionStatus property value. set_email_subscription: the status for each contact's email
     * @param ContactBulkAction_subscriptionStatus|null $value Value to set for the subscriptionStatus property.
    */
    public function setSubscriptionStatus(?ContactBulkAction_subscriptionStatus $value): void {
        $this->subscriptionStatus = $value;
    }

    /**
     * Sets the subscriptionTypeId property value. set_email_subscription: the subscription type; the organization's default when absent
     * @param string|null $value Value to set for the subscriptionTypeId property.
    */
    public function setSubscriptionTypeId(?string $value): void {
        $this->subscriptionTypeId = $value;
    }

    /**
     * Sets the tagIds property value. add_tags and remove_tags: the tags
     * @param array<string>|null $value Value to set for the tagIds property.
    */
    public function setTagIds(?array $value): void {
        $this->tagIds = $value;
    }

    /**
     * Sets the workflowId property value. enroll_workflow: a published workflow that starts on a contact trigger. Each selected contact is enrolled once; one already in the workflow is left as it is. Needs `workflows.execute`.
     * @param string|null $value Value to set for the workflowId property.
    */
    public function setWorkflowId(?string $value): void {
        $this->workflowId = $value;
    }

}
