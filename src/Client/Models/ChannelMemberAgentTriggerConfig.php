<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ChannelMemberAgentTriggerConfig implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $keywords The keywords property
    */
    private ?array $keywords = null;
    
    /**
     * @var ChannelMemberAgentTriggerConfig_respondTo|null $respondTo The respondTo property
    */
    private ?ChannelMemberAgentTriggerConfig_respondTo $respondTo = null;
    
    /**
     * @var array<string>|null $respondToUserIds The respondToUserIds property
    */
    private ?array $respondToUserIds = null;
    
    /**
     * @var ChannelMemberAgentTriggerConfig_triggerMode|null $triggerMode The triggerMode property
    */
    private ?ChannelMemberAgentTriggerConfig_triggerMode $triggerMode = null;
    
    /**
     * Instantiates a new ChannelMemberAgentTriggerConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMemberAgentTriggerConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMemberAgentTriggerConfig {
        return new ChannelMemberAgentTriggerConfig();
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
            'keywords' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setKeywords($val);
            },
            'respondTo' => fn(ParseNode $n) => $o->setRespondTo($n->getEnumValue(ChannelMemberAgentTriggerConfig_respondTo::class)),
            'respondToUserIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setRespondToUserIds($val);
            },
            'triggerMode' => fn(ParseNode $n) => $o->setTriggerMode($n->getEnumValue(ChannelMemberAgentTriggerConfig_triggerMode::class)),
        ];
    }

    /**
     * Gets the keywords property value. The keywords property
     * @return array<string>|null
    */
    public function getKeywords(): ?array {
        return $this->keywords;
    }

    /**
     * Gets the respondTo property value. The respondTo property
     * @return ChannelMemberAgentTriggerConfig_respondTo|null
    */
    public function getRespondTo(): ?ChannelMemberAgentTriggerConfig_respondTo {
        return $this->respondTo;
    }

    /**
     * Gets the respondToUserIds property value. The respondToUserIds property
     * @return array<string>|null
    */
    public function getRespondToUserIds(): ?array {
        return $this->respondToUserIds;
    }

    /**
     * Gets the triggerMode property value. The triggerMode property
     * @return ChannelMemberAgentTriggerConfig_triggerMode|null
    */
    public function getTriggerMode(): ?ChannelMemberAgentTriggerConfig_triggerMode {
        return $this->triggerMode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('keywords', $this->getKeywords());
        $writer->writeEnumValue('respondTo', $this->getRespondTo());
        $writer->writeCollectionOfPrimitiveValues('respondToUserIds', $this->getRespondToUserIds());
        $writer->writeEnumValue('triggerMode', $this->getTriggerMode());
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
     * Sets the keywords property value. The keywords property
     * @param array<string>|null $value Value to set for the keywords property.
    */
    public function setKeywords(?array $value): void {
        $this->keywords = $value;
    }

    /**
     * Sets the respondTo property value. The respondTo property
     * @param ChannelMemberAgentTriggerConfig_respondTo|null $value Value to set for the respondTo property.
    */
    public function setRespondTo(?ChannelMemberAgentTriggerConfig_respondTo $value): void {
        $this->respondTo = $value;
    }

    /**
     * Sets the respondToUserIds property value. The respondToUserIds property
     * @param array<string>|null $value Value to set for the respondToUserIds property.
    */
    public function setRespondToUserIds(?array $value): void {
        $this->respondToUserIds = $value;
    }

    /**
     * Sets the triggerMode property value. The triggerMode property
     * @param ChannelMemberAgentTriggerConfig_triggerMode|null $value Value to set for the triggerMode property.
    */
    public function setTriggerMode(?ChannelMemberAgentTriggerConfig_triggerMode $value): void {
        $this->triggerMode = $value;
    }

}
