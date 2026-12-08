<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationAssistantSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoReplyEnabled Whether texting numbers and inbound email addresses set to Auto may send without a person approving; absent means true. False makes every Auto binding behave as Draft.
    */
    private ?bool $autoReplyEnabled = null;
    
    /**
     * @var string|null $defaultProfileKey Profile key of the assistant a new session defaults to for this org (overrides the system fallback; a per-user default overrides this).
    */
    private ?string $defaultProfileKey = null;
    
    /**
     * @var OrganizationAssistantSettings_localMcp|null $localMcp Local MCP servers on desktops: allowPackageServers lets members launch package servers (npx, uvx, pipx, docker) after approving the exact command. Absent means false.
    */
    private ?OrganizationAssistantSettings_localMcp $localMcp = null;
    
    /**
     * @var array<string>|null $lockedToolKeys Tool keys whose organization mode is locked: a user cannot override them.
    */
    private ?array $lockedToolKeys = null;
    
    /**
     * @var OrganizationAssistantSettings_outsideAgents|null $outsideAgents Outside agents: canopyTools lets a member's own Codex or Claude Code call Canopy's tools, as the member and under their tool modes. Absent means true; only false turns it off.
    */
    private ?OrganizationAssistantSettings_outsideAgents $outsideAgents = null;
    
    /**
     * @var OrganizationAssistantSettings_toolModes|null $toolModes Per-tool mode overrides for the organization: allow runs, ask renders a confirm card, deny hides the tool. Keys are tool keys.
    */
    private ?OrganizationAssistantSettings_toolModes $toolModes = null;
    
    /**
     * Instantiates a new OrganizationAssistantSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAssistantSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAssistantSettings {
        return new OrganizationAssistantSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoReplyEnabled property value. Whether texting numbers and inbound email addresses set to Auto may send without a person approving; absent means true. False makes every Auto binding behave as Draft.
     * @return bool|null
    */
    public function getAutoReplyEnabled(): ?bool {
        return $this->autoReplyEnabled;
    }

    /**
     * Gets the defaultProfileKey property value. Profile key of the assistant a new session defaults to for this org (overrides the system fallback; a per-user default overrides this).
     * @return string|null
    */
    public function getDefaultProfileKey(): ?string {
        return $this->defaultProfileKey;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoReplyEnabled' => fn(ParseNode $n) => $o->setAutoReplyEnabled($n->getBooleanValue()),
            'defaultProfileKey' => fn(ParseNode $n) => $o->setDefaultProfileKey($n->getStringValue()),
            'localMcp' => fn(ParseNode $n) => $o->setLocalMcp($n->getObjectValue([OrganizationAssistantSettings_localMcp::class, 'createFromDiscriminatorValue'])),
            'lockedToolKeys' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLockedToolKeys($val);
            },
            'outsideAgents' => fn(ParseNode $n) => $o->setOutsideAgents($n->getObjectValue([OrganizationAssistantSettings_outsideAgents::class, 'createFromDiscriminatorValue'])),
            'toolModes' => fn(ParseNode $n) => $o->setToolModes($n->getObjectValue([OrganizationAssistantSettings_toolModes::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the localMcp property value. Local MCP servers on desktops: allowPackageServers lets members launch package servers (npx, uvx, pipx, docker) after approving the exact command. Absent means false.
     * @return OrganizationAssistantSettings_localMcp|null
    */
    public function getLocalMcp(): ?OrganizationAssistantSettings_localMcp {
        return $this->localMcp;
    }

    /**
     * Gets the lockedToolKeys property value. Tool keys whose organization mode is locked: a user cannot override them.
     * @return array<string>|null
    */
    public function getLockedToolKeys(): ?array {
        return $this->lockedToolKeys;
    }

    /**
     * Gets the outsideAgents property value. Outside agents: canopyTools lets a member's own Codex or Claude Code call Canopy's tools, as the member and under their tool modes. Absent means true; only false turns it off.
     * @return OrganizationAssistantSettings_outsideAgents|null
    */
    public function getOutsideAgents(): ?OrganizationAssistantSettings_outsideAgents {
        return $this->outsideAgents;
    }

    /**
     * Gets the toolModes property value. Per-tool mode overrides for the organization: allow runs, ask renders a confirm card, deny hides the tool. Keys are tool keys.
     * @return OrganizationAssistantSettings_toolModes|null
    */
    public function getToolModes(): ?OrganizationAssistantSettings_toolModes {
        return $this->toolModes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoReplyEnabled', $this->getAutoReplyEnabled());
        $writer->writeStringValue('defaultProfileKey', $this->getDefaultProfileKey());
        $writer->writeObjectValue('localMcp', $this->getLocalMcp());
        $writer->writeCollectionOfPrimitiveValues('lockedToolKeys', $this->getLockedToolKeys());
        $writer->writeObjectValue('outsideAgents', $this->getOutsideAgents());
        $writer->writeObjectValue('toolModes', $this->getToolModes());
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
     * Sets the autoReplyEnabled property value. Whether texting numbers and inbound email addresses set to Auto may send without a person approving; absent means true. False makes every Auto binding behave as Draft.
     * @param bool|null $value Value to set for the autoReplyEnabled property.
    */
    public function setAutoReplyEnabled(?bool $value): void {
        $this->autoReplyEnabled = $value;
    }

    /**
     * Sets the defaultProfileKey property value. Profile key of the assistant a new session defaults to for this org (overrides the system fallback; a per-user default overrides this).
     * @param string|null $value Value to set for the defaultProfileKey property.
    */
    public function setDefaultProfileKey(?string $value): void {
        $this->defaultProfileKey = $value;
    }

    /**
     * Sets the localMcp property value. Local MCP servers on desktops: allowPackageServers lets members launch package servers (npx, uvx, pipx, docker) after approving the exact command. Absent means false.
     * @param OrganizationAssistantSettings_localMcp|null $value Value to set for the localMcp property.
    */
    public function setLocalMcp(?OrganizationAssistantSettings_localMcp $value): void {
        $this->localMcp = $value;
    }

    /**
     * Sets the lockedToolKeys property value. Tool keys whose organization mode is locked: a user cannot override them.
     * @param array<string>|null $value Value to set for the lockedToolKeys property.
    */
    public function setLockedToolKeys(?array $value): void {
        $this->lockedToolKeys = $value;
    }

    /**
     * Sets the outsideAgents property value. Outside agents: canopyTools lets a member's own Codex or Claude Code call Canopy's tools, as the member and under their tool modes. Absent means true; only false turns it off.
     * @param OrganizationAssistantSettings_outsideAgents|null $value Value to set for the outsideAgents property.
    */
    public function setOutsideAgents(?OrganizationAssistantSettings_outsideAgents $value): void {
        $this->outsideAgents = $value;
    }

    /**
     * Sets the toolModes property value. Per-tool mode overrides for the organization: allow runs, ask renders a confirm card, deny hides the tool. Keys are tool keys.
     * @param OrganizationAssistantSettings_toolModes|null $value Value to set for the toolModes property.
    */
    public function setToolModes(?OrganizationAssistantSettings_toolModes $value): void {
        $this->toolModes = $value;
    }

}
