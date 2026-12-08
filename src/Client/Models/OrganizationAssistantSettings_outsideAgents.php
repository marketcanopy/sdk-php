<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Outside agents: canopyTools lets a member's own Codex or Claude Code call Canopy's tools, as the member and under their tool modes. Absent means true; only false turns it off.
*/
class OrganizationAssistantSettings_outsideAgents implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $canopyTools The canopyTools property
    */
    private ?bool $canopyTools = null;
    
    /**
     * Instantiates a new OrganizationAssistantSettings_outsideAgents and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAssistantSettings_outsideAgents
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAssistantSettings_outsideAgents {
        return new OrganizationAssistantSettings_outsideAgents();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canopyTools property value. The canopyTools property
     * @return bool|null
    */
    public function getCanopyTools(): ?bool {
        return $this->canopyTools;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'canopyTools' => fn(ParseNode $n) => $o->setCanopyTools($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('canopyTools', $this->getCanopyTools());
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
     * Sets the canopyTools property value. The canopyTools property
     * @param bool|null $value Value to set for the canopyTools property.
    */
    public function setCanopyTools(?bool $value): void {
        $this->canopyTools = $value;
    }

}
