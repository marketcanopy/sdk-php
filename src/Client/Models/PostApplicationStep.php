<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PostApplicationStep implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostApplicationStep_config|null $config Step configuration (shape depends on type). For `type=bind`, config supports terminal behavior:- terminal?: boolean (default false) — when true, this is the final step; do not proceed to next step in flow- ctaLabel?: string — CTA button label (e.g., "Done"); if null/undefined and terminal=true, hide the button- ctaUrl?: string — URL to redirect to when CTA is clicked; if null/undefined, just closes/ends the flow
    */
    private ?PostApplicationStep_config $config = null;
    
    /**
     * @var PostApplicationStep_type|null $type The type property
    */
    private ?PostApplicationStep_type $type = null;
    
    /**
     * Instantiates a new PostApplicationStep and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PostApplicationStep
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PostApplicationStep {
        return new PostApplicationStep();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the config property value. Step configuration (shape depends on type). For `type=bind`, config supports terminal behavior:- terminal?: boolean (default false) — when true, this is the final step; do not proceed to next step in flow- ctaLabel?: string — CTA button label (e.g., "Done"); if null/undefined and terminal=true, hide the button- ctaUrl?: string — URL to redirect to when CTA is clicked; if null/undefined, just closes/ends the flow
     * @return PostApplicationStep_config|null
    */
    public function getConfig(): ?PostApplicationStep_config {
        return $this->config;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'config' => fn(ParseNode $n) => $o->setConfig($n->getObjectValue([PostApplicationStep_config::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PostApplicationStep_type::class)),
        ];
    }

    /**
     * Gets the type property value. The type property
     * @return PostApplicationStep_type|null
    */
    public function getType(): ?PostApplicationStep_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('config', $this->getConfig());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the config property value. Step configuration (shape depends on type). For `type=bind`, config supports terminal behavior:- terminal?: boolean (default false) — when true, this is the final step; do not proceed to next step in flow- ctaLabel?: string — CTA button label (e.g., "Done"); if null/undefined and terminal=true, hide the button- ctaUrl?: string — URL to redirect to when CTA is clicked; if null/undefined, just closes/ends the flow
     * @param PostApplicationStep_config|null $value Value to set for the config property.
    */
    public function setConfig(?PostApplicationStep_config $value): void {
        $this->config = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PostApplicationStep_type|null $value Value to set for the type property.
    */
    public function setType(?PostApplicationStep_type $value): void {
        $this->type = $value;
    }

}
