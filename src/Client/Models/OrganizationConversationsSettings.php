<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationConversationsSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationConversationsCopilot|null $copilot Conversations copilot operational knobs (reply chip debounce + auto-send governance).
    */
    private ?OrganizationConversationsCopilot $copilot = null;
    
    /**
     * @var OrganizationConversationsSatisfaction|null $satisfaction Customer satisfaction survey and AI conversation score (ADR 0681).
    */
    private ?OrganizationConversationsSatisfaction $satisfaction = null;
    
    /**
     * @var string|null $ticketEmailTemplateId Email template used to wrap outbound ticket-update emails (ref: EmailTemplate). Points at a system template (or the org override of one). When unset, the system default ticket template is used.
    */
    private ?string $ticketEmailTemplateId = null;
    
    /**
     * @var OrganizationConversationsTopics|null $topics Topic insights across conversations (ADR 0725).
    */
    private ?OrganizationConversationsTopics $topics = null;
    
    /**
     * @var OrganizationConversationsTriage|null $triage AI triage of new tickets (ADR 0102).
    */
    private ?OrganizationConversationsTriage $triage = null;
    
    /**
     * Instantiates a new OrganizationConversationsSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationConversationsSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationConversationsSettings {
        return new OrganizationConversationsSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the copilot property value. Conversations copilot operational knobs (reply chip debounce + auto-send governance).
     * @return OrganizationConversationsCopilot|null
    */
    public function getCopilot(): ?OrganizationConversationsCopilot {
        return $this->copilot;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'copilot' => fn(ParseNode $n) => $o->setCopilot($n->getObjectValue([OrganizationConversationsCopilot::class, 'createFromDiscriminatorValue'])),
            'satisfaction' => fn(ParseNode $n) => $o->setSatisfaction($n->getObjectValue([OrganizationConversationsSatisfaction::class, 'createFromDiscriminatorValue'])),
            'ticketEmailTemplateId' => fn(ParseNode $n) => $o->setTicketEmailTemplateId($n->getStringValue()),
            'topics' => fn(ParseNode $n) => $o->setTopics($n->getObjectValue([OrganizationConversationsTopics::class, 'createFromDiscriminatorValue'])),
            'triage' => fn(ParseNode $n) => $o->setTriage($n->getObjectValue([OrganizationConversationsTriage::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the satisfaction property value. Customer satisfaction survey and AI conversation score (ADR 0681).
     * @return OrganizationConversationsSatisfaction|null
    */
    public function getSatisfaction(): ?OrganizationConversationsSatisfaction {
        return $this->satisfaction;
    }

    /**
     * Gets the ticketEmailTemplateId property value. Email template used to wrap outbound ticket-update emails (ref: EmailTemplate). Points at a system template (or the org override of one). When unset, the system default ticket template is used.
     * @return string|null
    */
    public function getTicketEmailTemplateId(): ?string {
        return $this->ticketEmailTemplateId;
    }

    /**
     * Gets the topics property value. Topic insights across conversations (ADR 0725).
     * @return OrganizationConversationsTopics|null
    */
    public function getTopics(): ?OrganizationConversationsTopics {
        return $this->topics;
    }

    /**
     * Gets the triage property value. AI triage of new tickets (ADR 0102).
     * @return OrganizationConversationsTriage|null
    */
    public function getTriage(): ?OrganizationConversationsTriage {
        return $this->triage;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('copilot', $this->getCopilot());
        $writer->writeObjectValue('satisfaction', $this->getSatisfaction());
        $writer->writeStringValue('ticketEmailTemplateId', $this->getTicketEmailTemplateId());
        $writer->writeObjectValue('topics', $this->getTopics());
        $writer->writeObjectValue('triage', $this->getTriage());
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
     * Sets the copilot property value. Conversations copilot operational knobs (reply chip debounce + auto-send governance).
     * @param OrganizationConversationsCopilot|null $value Value to set for the copilot property.
    */
    public function setCopilot(?OrganizationConversationsCopilot $value): void {
        $this->copilot = $value;
    }

    /**
     * Sets the satisfaction property value. Customer satisfaction survey and AI conversation score (ADR 0681).
     * @param OrganizationConversationsSatisfaction|null $value Value to set for the satisfaction property.
    */
    public function setSatisfaction(?OrganizationConversationsSatisfaction $value): void {
        $this->satisfaction = $value;
    }

    /**
     * Sets the ticketEmailTemplateId property value. Email template used to wrap outbound ticket-update emails (ref: EmailTemplate). Points at a system template (or the org override of one). When unset, the system default ticket template is used.
     * @param string|null $value Value to set for the ticketEmailTemplateId property.
    */
    public function setTicketEmailTemplateId(?string $value): void {
        $this->ticketEmailTemplateId = $value;
    }

    /**
     * Sets the topics property value. Topic insights across conversations (ADR 0725).
     * @param OrganizationConversationsTopics|null $value Value to set for the topics property.
    */
    public function setTopics(?OrganizationConversationsTopics $value): void {
        $this->topics = $value;
    }

    /**
     * Sets the triage property value. AI triage of new tickets (ADR 0102).
     * @param OrganizationConversationsTriage|null $value Value to set for the triage property.
    */
    public function setTriage(?OrganizationConversationsTriage $value): void {
        $this->triage = $value;
    }

}
